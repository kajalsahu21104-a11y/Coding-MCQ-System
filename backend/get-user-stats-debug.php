<?php
header('Content-Type: application/json');
include 'config.php';

echo json_encode([
    'php_ok' => true,
    'db_error' => $conn->connect_error,
    'session_user_id' => $_SESSION['user_id'] ?? 'no_session',
    'tables' => [
        'users' => !empty($conn->query("SHOW TABLES LIKE 'users'")->fetch_array()),
        'results' => !empty($conn->query("SHOW TABLES LIKE 'results'")->fetch_array()),
        'courses_or_notes' => !empty($conn->query("SHOW TABLES LIKE 'courses'")->fetch_array()) || !empty($conn->query("SHOW TABLES LIKE 'CODE-NOTES'")->fetch_array())
    ]
]);
?>

