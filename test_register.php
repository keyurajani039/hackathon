<?php
// Simple test for registration endpoint
$url = 'http://localhost/hexagon_squad/api/register.php';

$data = array(
    'name' => 'Test User',
    'email' => 'test' . time() . '@example.com', // Make email unique
    'password' => 'test123',
    'confirmPassword' => 'test123',
    'role' => 'student',
    'department' => 'Computer Science'
);

$json_data = json_encode($data);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen($json_data)
));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<h2>Registration Test</h2>";
echo "<p><strong>HTTP Code:</strong> $http_code</p>";
echo "<p><strong>Request Data:</strong></p>";
echo "<pre>" . htmlspecialchars($json_data) . "</pre>";
echo "<p><strong>Response:</strong></p>";
echo "<pre>" . htmlspecialchars($response) . "</pre>";

if ($http_code == 201) {
    echo "<p style='color: green;'><strong>✅ Registration Test Successful!</strong></p>";
} else {
    echo "<p style='color: red;'><strong>❌ Registration Test Failed</strong></p>";
}
?>
