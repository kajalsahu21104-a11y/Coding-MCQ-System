<?php
include 'config.php';

$result = $conn->query("SELECT c.course_name, COUNT(q.id) as count FROM courses c LEFT JOIN questions q ON c.id = q.course_id GROUP BY c.id, c.course_name");

echo "Question counts per course:\n";
while($row = $result->fetch_assoc()) {
    echo $row['course_name'] . ": " . $row['count'] . " questions\n";
}

$total = $conn->query("SELECT COUNT(*) as total FROM questions")->fetch_assoc()['total'];
echo "\nTotal questions: " . $total;
