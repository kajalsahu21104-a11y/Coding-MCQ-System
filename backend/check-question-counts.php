<?php
include 'config.php';

$result = $conn->query("SHOW TABLES LIKE 'questions_%'");
$tables = [];
while ($row = $result->fetch_array()) {
    $tables[] = $row[0];
}

echo "Question counts per course table:\n";
foreach ($tables as $table) {
    $count_result = $conn->query("SELECT COUNT(*) as count FROM `$table`");
    $count = $count_result->fetch_assoc()['count'];
    $course_name = str_replace('questions_', '', $table);
    $course_name = str_replace('_', ' ', $course_name);
    echo "$course_name: $count questions\n";
}

$total_result = $conn->query("SELECT SUM(table_rows) as total FROM information_schema.tables WHERE table_schema = 'coding_platform' AND table_name LIKE 'questions_%'");
$total = $total_result->fetch_assoc()['total'];
echo "\nTotal questions across all course tables: $total\n";
