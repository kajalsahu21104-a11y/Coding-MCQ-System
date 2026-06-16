<?php
// Clean output buffer
if (ob_get_level()) ob_clean();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../config.php';

if (session_status() == PHP_SESSION_NONE) session_start();

if (isset($_SESSION['user_id']) || isset($_SESSION['admin_logged_in']) || isset($_SESSION['admin'])) {
    if (isset($_SESSION['user_name'])) {
        $user_id = (int)$_SESSION['user_id'];
        $count_stmt = $conn->prepare("SELECT login_count FROM users WHERE id = ?");
        $count_stmt->bind_param("i", $user_id);
        $count_stmt->execute();
        $count_result = $count_stmt->get_result()->fetch_assoc();
        $count_stmt->close();
        $login_count = $count_result ? $count_result['login_count'] : 0;
        echo json_encode([
            'loggedIn' => true, 
            'user' => [
                'name' => $_SESSION['user_name'], 
                'email' => $_SESSION['user_email'] ?? '',
                'login_count' => (int)$login_count
            ],
            'isAdmin' => false
        ]);
    } else {
        echo json_encode([
            'loggedIn' => true,
            'user' => ['name' => 'Admin', 'login_count' => 0],
            'isAdmin' => true
        ]);
    }
} else {
    echo json_encode(['loggedIn' => false]);
}
?>

