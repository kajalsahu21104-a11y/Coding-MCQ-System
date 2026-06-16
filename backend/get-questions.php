<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include 'config.php';

$course_id = $_GET['course_id'];
$data = $conn->query("SELECT * FROM `CODE-NOTES_qun` WHERE course_id=$course_id");
$questions = $data->fetch_all(MYSQLI_ASSOC);
$formatted = array_map(function($q) {
    return [
        'q' => $q['question'],
        'a' => [$q['option1'], $q['option2'], $q['option3'], $q['option4']],
        'c' => $q['correct_option']
    ];
}, $questions);
echo json_encode($formatted);


