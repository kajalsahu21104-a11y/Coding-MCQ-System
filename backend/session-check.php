<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
include 'config.php';
session_start();
if (isset($_SESSION['user_id']) && isset($_SESSION['user_name'])) {
    echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
} else {
    echo json_encode(['status' => 'not_logged_in']);
}
?>

