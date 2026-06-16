<?php
session_start();
echo "<h2>Session Debug</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
if (isset($_SESSION['user_id'])) {
    echo "Logged in as ID: " . $_SESSION['user_id'];
} else {
    echo "NO SESSION - Not logged in";
}
?>

