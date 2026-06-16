<?php
$conn = new mysqli("localhost", "root", "", "coding_platform");

if ($conn->connect_error) {
    die("Database Connection Failed");
}
session_start();
?>
