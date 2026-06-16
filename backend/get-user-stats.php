<?php
// Clean all previous output
if (ob_get_level()) ob_clean();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

include 'config.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Login count from DB
$login_stmt = $conn->prepare("SELECT login_count FROM users WHERE id = ?");
$login_stmt->bind_param("i", $user_id);
$login_stmt->execute();
$login_result = $login_stmt->get_result()->fetch_assoc();
$login_stmt->close();
$login_count = $login_result['login_count'] ?? 0;

// Total quizzes & avg score
$total_stmt = $conn->prepare("SELECT COUNT(*) as total_quizzes, AVG(score/total_questions*100) as avg_score FROM results WHERE user_id = ?");
$total_stmt->bind_param("i", $user_id);
$total_stmt->execute();
$total_result = $total_stmt->get_result()->fetch_assoc();
$total_stmt->close();
$total_quizzes = (int)$total_result['total_quizzes'];
$avg_score = round((float)($total_result['avg_score'] ?? 0), 1);

// Recent quizzes
$recent_stmt = $conn->prepare("SELECT r.*, c.name as course_name FROM results r LEFT JOIN `CODE-NOTES` c ON r.course_id = c.id WHERE r.user_id = ? ORDER BY r.id DESC LIMIT 10");
$recent_stmt->bind_param("i", $user_id);
$recent_stmt->execute();
$recent_quizzes = $recent_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$recent_stmt->close();

echo json_encode([
    'login_count' => (int)$login_count,
    'total_quizzes' => $total_quizzes,
    'avg_score' => $avg_score,
    'recent_quizzes' => $recent_quizzes
], JSON_UNESCAPED_SLASHES);
?>

