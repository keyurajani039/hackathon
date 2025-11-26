<?php
echo "<h1>🧪 API Testing Dashboard</h1>";
echo "<p>Testing all authentication APIs...</p>";

// Test Registration
echo "<h2>1. Registration Test</h2>";
$url = 'http://localhost/hexagon_squad/api/register.php';
$data = array(
    'name' => 'API Test User',
    'email' => 'apitest' . time() . '@hexagonsquad.com',
    'password' => 'test123',
    'confirmPassword' => 'test123',
    'role' => 'student',
    'department' => 'Computer Science'
);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<div style='background: " . ($http_code == 201 ? '#d4edda' : '#f8d7da') . "; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
echo "<p><strong>Status:</strong> " . ($http_code == 201 ? '✅ SUCCESS' : '❌ FAILED') . " (HTTP: $http_code)</p>";
echo "<p><strong>Response:</strong></p>";
echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 4px; font-size: 12px;'>" . htmlspecialchars($response) . "</pre>";
echo "</div>";

// Test Login with existing credentials
echo "<h2>2. Login Test</h2>";
$url = 'http://localhost/hexagon_squad/api/login.php';
$data = array(
    'email' => 'alice.student@hexagonsquad.com',
    'password' => 'student123'
);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<div style='background: " . ($http_code == 200 ? '#d4edda' : '#f8d7da') . "; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
echo "<p><strong>Status:</strong> " . ($http_code == 200 ? '✅ SUCCESS' : '❌ FAILED') . " (HTTP: $http_code)</p>";
echo "<p><strong>Response:</strong></p>";
echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 4px; font-size: 12px;'>" . htmlspecialchars($response) . "</pre>";
echo "</div>";

// Test Database Connection
echo "<h2>3. Database Connection Test</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=complaint_system", "root", "");
    $stmt = $pdo->query("SELECT COUNT(*) as user_count FROM users");
    $result = $stmt->fetch();
    
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    echo "<p><strong>Status:</strong> ✅ DATABASE CONNECTED</p>";
    echo "<p><strong>Total Users:</strong> " . $result['user_count'] . "</p>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    echo "<p><strong>Status:</strong> ❌ DATABASE ERROR</p>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<h3>🚀 Next Steps:</h3>";
echo "<ul>";
echo "<li>If all tests pass, try registration from React app</li>";
echo "<li>Check browser console for detailed error messages</li>";
echo "<li>Make sure React app is pointing to correct API URL</li>";
echo "</ul>";
?>
