<?php
include 'config.php';

if($_POST['password'] === "admin123"){
$_SESSION['admin_logged_in'] = true;
    echo "success";
}else{
    echo "error";
}
