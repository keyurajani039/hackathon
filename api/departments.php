<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError('Method not allowed', 405);
}

// No authentication required for fetching departments
// as students need to see them during complaint submission

try {
    $pdo = getDBConnection();
    
    $sql = "
        SELECT 
            id,
            name,
            description,
            contact_email,
            is_active
        FROM departments 
        WHERE is_active = 1 
        ORDER BY name ASC
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    $departments = $stmt->fetchAll();
    
    sendResponse([
        'success' => true,
        'departments' => $departments,
        'count' => count($departments)
    ]);
    
} catch (PDOException $e) {
    logMessage("Database error in get departments: " . $e->getMessage());
    sendError('Failed to fetch departments', 500);
}
?>
