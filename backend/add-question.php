<?php
include 'config.php';
header('Content-Type: application/json');

if(!isset($_SESSION['admin'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$course_name = trim($_POST['course_name'] ?? '');
if(empty($course_name)) {
    echo json_encode(['error' => 'Course name required']);
    exit;
}

$stmt_course = $conn->prepare("SELECT id FROM `CODE-NOTES` WHERE name = ?");
$stmt_course->bind_param("s", $course_name);
$stmt_course->execute();
$course_result = $stmt_course->get_result();
if($course_result->num_rows == 0) {
    echo json_encode(['error' => 'Course not found']);
    exit;
}
$course_id = $course_result->fetch_assoc()['id'];
$stmt_course->close();

$question = trim($_POST['question'] ?? '');
$o1 = trim($_POST['o1'] ?? '');
$o2 = trim($_POST['o2'] ?? '');
$o3 = trim($_POST['o3'] ?? '');
$o4 = trim($_POST['o4'] ?? '');
$raw_correct = $_POST['correct'] ?? -1;
$correct = (int)$raw_correct;

if(empty($question) || empty($o1) || empty($o2) || empty($o3) || empty($o4)) {
    echo json_encode(['error' => 'All fields required']);
    exit;
}
if($correct < 0 || $correct > 3) {
    echo json_encode(['error' => 'Correct option must be 0-3']);
    exit;
}

$sql = "INSERT INTO `CODE-NOTES_qun`(course_id,question,option1,option2,option3,option4,correct_option)
VALUES(?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "isssssi",
    $course_id,
    $question,
    $o1,
    $o2,
    $o3,
    $o4,
    $correct
);

$success = $stmt->execute();
echo $success ? json_encode(['success' => true]) : json_encode(['error' => $stmt->error]);
$stmt->close();
