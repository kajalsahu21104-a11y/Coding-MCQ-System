<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include 'config.php';
session_start();
if(!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$sql = "INSERT INTO results(user_id,course_id,score,total_questions, created_at) VALUES(?,?,?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "iiii",
    $_SESSION['user_id'],
    $_POST['course_id'],
    $_POST['score'],
    $_POST['total']
);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Save failed']);
}
$stmt->close();
