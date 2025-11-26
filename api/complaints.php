<?php
require_once 'config.php';

// Handle different HTTP methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        handleGetComplaints();
        break;
    case 'POST':
        handleCreateComplaint();
        break;
    case 'PUT':
        handleUpdateComplaint();
        break;
    default:
        sendError('Method not allowed', 405);
}

function handleGetComplaints() {
    $user = requireAuth(['student', 'teacher', 'admin']);
    
    try {
        $pdo = getDBConnection();
        
        if ($user['role'] === 'student') {
            // Students can only see their own complaints
            $sql = "
                SELECT 
                    c.*,
                    d.name as department_name,
                    u.name as student_name,
                    t.name as teacher_name
                FROM complaints c
                LEFT JOIN departments d ON c.department_id = d.id
                LEFT JOIN users u ON c.student_id = u.id
                LEFT JOIN users t ON c.assigned_teacher_id = t.id
                WHERE c.student_id = ?
                ORDER BY c.created_at DESC
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user['user_id']]);
            
        } elseif ($user['role'] === 'teacher') {
            // Teachers can see complaints assigned to them or their department
            $sql = "
                SELECT 
                    c.*,
                    d.name as department_name,
                    u.name as student_name,
                    t.name as teacher_name
                FROM complaints c
                LEFT JOIN departments d ON c.department_id = d.id
                LEFT JOIN users u ON c.student_id = u.id
                LEFT JOIN users t ON c.assigned_teacher_id = t.id
                WHERE c.assigned_teacher_id = ? OR d.name = ?
                ORDER BY c.created_at DESC
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user['user_id'], $user['department']]);
            
        } else {
            // Admins can see all complaints
            $sql = "
                SELECT 
                    c.*,
                    d.name as department_name,
                    u.name as student_name,
                    t.name as teacher_name
                FROM complaints c
                LEFT JOIN departments d ON c.department_id = d.id
                LEFT JOIN users u ON c.student_id = u.id
                LEFT JOIN users t ON c.assigned_teacher_id = t.id
                ORDER BY c.created_at DESC
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        }
        
        $complaints = $stmt->fetchAll();
        
        sendResponse([
            'success' => true,
            'complaints' => $complaints,
            'count' => count($complaints)
        ]);
        
    } catch (PDOException $e) {
        logMessage("Database error in get complaints: " . $e->getMessage());
        sendError('Failed to fetch complaints', 500);
    }
}

function handleCreateComplaint() {
    $user = requireAuth(['student']);
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!validateRequired($input, ['title', 'description', 'department_id'])) {
        sendError('Title, description, and department are required');
    }
    
    $title = trim($input['title']);
    $description = trim($input['description']);
    $department_id = (int)$input['department_id'];
    $category = trim($input['category'] ?? 'General');
    $priority = $input['priority'] ?? 'Medium';
    
    // Validate inputs
    if (strlen($title) < 5) {
        sendError('Title must be at least 5 characters long');
    }
    
    if (strlen($description) < 10) {
        sendError('Description must be at least 10 characters long');
    }
    
    if (!in_array($priority, ['Low', 'Medium', 'High', 'Critical'])) {
        sendError('Invalid priority level');
    }
    
    try {
        $pdo = getDBConnection();
        
        // Verify department exists
        $stmt = $pdo->prepare("SELECT id, name FROM departments WHERE id = ?");
        $stmt->execute([$department_id]);
        $department = $stmt->fetch();
        
        if (!$department) {
            sendError('Invalid department selected');
        }
        
        // Insert complaint
        $sql = "
            INSERT INTO complaints (
                title, description, category, priority, status,
                student_id, department_id, created_at, updated_at
            ) VALUES (?, ?, ?, ?, 'Pending', ?, ?, NOW(), NOW())
        ";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $title,
            $description,
            $category,
            $priority,
            $user['user_id'],
            $department_id
        ]);
        
        $complaint_id = $pdo->lastInsertId();
        
        // Add initial status update
        $updateSql = "
            INSERT INTO complaint_updates (
                complaint_id, status, comment, updated_by, update_type, created_at
            ) VALUES (?, 'Pending', 'Complaint submitted by student', ?, 'status_change', NOW())
        ";
        $updateStmt = $pdo->prepare($updateSql);
        $updateStmt->execute([$complaint_id, $user['user_id']]);
        
        logMessage("New complaint submitted: ID $complaint_id by user " . $user['user_id']);
        
        sendResponse([
            'success' => true,
            'message' => 'Complaint submitted successfully',
            'complaint_id' => $complaint_id,
            'department' => $department['name']
        ], 201);
        
    } catch (PDOException $e) {
        logMessage("Database error in create complaint: " . $e->getMessage());
        sendError('Failed to submit complaint', 500);
    }
}

function handleUpdateComplaint() {
    $user = requireAuth(['teacher', 'admin']);
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!validateRequired($input, ['complaint_id', 'status'])) {
        sendError('Complaint ID and status are required');
    }
    
    $complaint_id = (int)$input['complaint_id'];
    $status = $input['status'];
    $comment = trim($input['comment'] ?? '');
    $teacher_notes = trim($input['teacher_notes'] ?? '');
    $resolution = trim($input['resolution'] ?? '');
    
    $validStatuses = ['Pending', 'Assigned', 'In Progress', 'Under Review', 'Resolved', 'Closed', 'Rejected'];
    if (!in_array($status, $validStatuses)) {
        sendError('Invalid status');
    }
    
    try {
        $pdo = getDBConnection();
        
        // Get current complaint
        $stmt = $pdo->prepare("SELECT * FROM complaints WHERE id = ?");
        $stmt->execute([$complaint_id]);
        $complaint = $stmt->fetch();
        
        if (!$complaint) {
            sendError('Complaint not found', 404);
        }
        
        // Check permissions
        if ($user['role'] === 'teacher') {
            // Teachers can only update complaints assigned to them or in their department
            $stmt = $pdo->prepare("
                SELECT c.* FROM complaints c
                LEFT JOIN departments d ON c.department_id = d.id
                WHERE c.id = ? AND (c.assigned_teacher_id = ? OR d.name = ?)
            ");
            $stmt->execute([$complaint_id, $user['user_id'], $user['department']]);
            if (!$stmt->fetch()) {
                sendError('You do not have permission to update this complaint', 403);
            }
        }
        
        // Update complaint
        $updateSql = "
            UPDATE complaints 
            SET status = ?, teacher_notes = ?, resolution = ?, updated_at = NOW()
        ";
        $params = [$status, $teacher_notes, $resolution];
        
        // If assigning to teacher, update assigned_teacher_id
        if ($status === 'Assigned' && $user['role'] === 'admin' && isset($input['assigned_teacher_id'])) {
            $updateSql .= ", assigned_teacher_id = ?";
            $params[] = (int)$input['assigned_teacher_id'];
        }
        
        // If resolving, set completion time
        if ($status === 'Resolved' || $status === 'Closed') {
            $updateSql .= ", completed_at = NOW()";
        }
        
        $updateSql .= " WHERE id = ?";
        $params[] = $complaint_id;
        
        $stmt = $pdo->prepare($updateSql);
        $stmt->execute($params);
        
        // Add status update record
        $updateType = !empty($resolution) ? 'resolution' : 
                     (!empty($comment) ? 'comment' : 'status_change');
        
        $finalComment = !empty($resolution) ? $resolution : 
                       (!empty($comment) ? $comment : "Status updated to: $status");
        
        $historySql = "
            INSERT INTO complaint_updates (
                complaint_id, status, comment, updated_by, update_type, created_at
            ) VALUES (?, ?, ?, ?, ?, NOW())
        ";
        $stmt = $pdo->prepare($historySql);
        $stmt->execute([$complaint_id, $status, $finalComment, $user['user_id'], $updateType]);
        
        logMessage("Complaint $complaint_id updated to $status by user " . $user['user_id']);
        
        sendResponse([
            'success' => true,
            'message' => 'Complaint updated successfully',
            'complaint_id' => $complaint_id,
            'new_status' => $status
        ]);
        
    } catch (PDOException $e) {
        logMessage("Database error in update complaint: " . $e->getMessage());
        sendError('Failed to update complaint', 500);
    }
}
?>
