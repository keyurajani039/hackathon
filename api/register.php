<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Method not allowed', 405);
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!validateRequired($input, ['name', 'email', 'password', 'role', 'department'])) {
    sendError('All fields are required: name, email, password, role, department');
}

$name = trim($input['name']);
$email = trim($input['email']);
$password = $input['password'];
$confirmPassword = $input['confirmPassword'] ?? '';
$role = $input['role'];
$department = trim($input['department']);

// Validate email format
if (!validateEmail($email)) {
    sendError('Invalid email format');
}

// Validate password confirmation if provided
if (!empty($confirmPassword) && $password !== $confirmPassword) {
    sendError('Passwords do not match');
}

// Validate password length
if (strlen($password) < 6) {
    sendError('Password must be at least 6 characters long');
}

// Validate role
$validRoles = ['student', 'teacher', 'admin'];
if (!in_array($role, $validRoles)) {
    sendError('Invalid role. Must be student, teacher, or admin');
}

// Validate name length
if (strlen($name) < 2) {
    sendError('Name must be at least 2 characters long');
}

// Validate department length
if (strlen($department) < 2) {
    sendError('Department must be at least 2 characters long');
}

try {
    $pdo = getDBConnection();
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        sendError('Email already exists. Please use a different email address.', 409);
    }
    
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Generate appropriate ID based on role
    $employeeId = null;
    $studentId = null;
    
    if ($role === 'student') {
        // Generate student ID
        $year = date('Y');
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'student' AND student_id LIKE ?");
        $stmt->execute(["STU{$year}%"]);
        $count = $stmt->fetchColumn();
        $studentId = "STU{$year}" . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
    } else {
        // Generate employee ID for teachers and admins
        $prefix = $role === 'admin' ? 'ADM' : 'EMP';
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role IN ('teacher', 'admin') AND employee_id LIKE ?");
        $stmt->execute(["{$prefix}%"]);
        $count = $stmt->fetchColumn();
        $employeeId = $prefix . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
    }
    
    // Insert new user
    $sql = "INSERT INTO users (name, email, password, role, department, employee_id, student_id, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $name,
        $email,
        $hashedPassword,
        $role,
        $department,
        $employeeId,
        $studentId
    ]);
    
    $userId = $pdo->lastInsertId();
    
    logMessage("User registered successfully: {$email} ({$role}) - ID: {$userId}");
    
    // Return success response
    sendResponse([
        'success' => true,
        'message' => 'Registration successful! You can now login with your credentials.',
        'user' => [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'department' => $department,
            'employee_id' => $employeeId,
            'student_id' => $studentId
        ]
    ], 201);
    
} catch (PDOException $e) {
    logMessage("Database error in registration: " . $e->getMessage());
    
    // Check for duplicate email error
    if ($e->getCode() == 23000) {
        sendError('Email already exists. Please use a different email address.', 409);
    }
    
    sendError('Database error occurred during registration', 500);
} catch (Exception $e) {
    logMessage("General error in registration: " . $e->getMessage());
    sendError('An error occurred during registration. Please try again.', 500);
}
?>
