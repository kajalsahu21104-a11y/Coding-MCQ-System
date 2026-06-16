<?php
include 'config.php';
if(!isset($_SESSION['admin'])) exit;

$name = $_POST['course_name'];

$sql = "INSERT INTO courses(course_name) VALUES(?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$name);

echo $stmt->execute() ? "success" : "error";
