<?php
include 'config.php';
$data = $conn->query("SELECT id, name as course_name, color, icon FROM `CODE-NOTES`");
echo json_encode($data->fetch_all(MYSQLI_ASSOC));
