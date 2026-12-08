<?php
require_once __DIR__ . '/includes/config.php';

$host     = (string) env('DB_HOST', 'localhost');
$port     = (string) env('DB_PORT', '3306');
$dbname   = (string) env('DB_NAME', 'uncle_danborg');
$username = (string) env('DB_USER', 'root');
$password = (string) env('DB_PASS', '');

try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Uncle Danborg DB Connection Error: " . $e->getMessage());
    if (env('APP_ENV') === 'development' || env('APP_DEBUG') === true) {
        die("Database connection failed: " . htmlspecialchars($e->getMessage()));
    } else {
        http_response_code(503);
        die("Service temporarily unavailable. Please try again shortly.");
    }
}
?>
