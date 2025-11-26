<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Method not allowed', 405);
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!validateRequired($input, ['email', 'password'])) {
    sendError('Email and password are required');
}

$email = trim($input['email']);
$password = $input['password'];

// Validate email format
if (!validateEmail($email)) {
    sendError('Invalid email format');
}

try {
    $pdo = getDBConnection();
    
    // Get user from database
    $stmt = $pdo->prepare("
        SELECT 
            id, 
            name, 
            email, 
            password, 
            role, 
            department,
            employee_id,
            student_id,
            is_active
        FROM users 
        WHERE email = ? AND is_active = 1
    ");
    
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    // Check if user exists and password is correct
    if (!$user || !password_verify($password, $user['password'])) {
        sendError('Invalid email or password', 401);
    }
    
    // Generate JWT token
    $payload = [
        'user_id' => $user['id'],
        'email' => $user['email'],
        'role' => $user['role'],
        'name' => $user['name'],
        'department' => $user['department'],
        'iat' => time(),
        'exp' => time() + (24 * 60 * 60) // 24 hours
    ];
    
    $token = generateJWT($payload);
    
    // Update last login
    $stmt = $pdo->prepare("UPDATE users SET updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$user['id']]);
    
    // Prepare response data
    $responseData = [
        'success' => true,
        'message' => 'Login successful',
        'token' => $token,
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'department' => $user['department'],
            'employee_id' => $user['employee_id'],
            'student_id' => $user['student_id']
        ]
    ];
    
    // Role-specific redirect URLs
    $redirectUrls = [
        'admin' => '/admin',
        'teacher' => '/teacher', 
        'student' => '/student'
    ];
    
    $responseData['redirect'] = $redirectUrls[$user['role']] ?? '/login';
    
    logMessage("User login successful: {$user['email']} ({$user['role']})");
    sendResponse($responseData);
    
} catch (PDOException $e) {
    logMessage("Database error in login: " . $e->getMessage());
    sendError('Database error occurred', 500);
} catch (Exception $e) {
    logMessage("General error in login: " . $e->getMessage());
    sendError('An error occurred during login', 500);
}
?>
