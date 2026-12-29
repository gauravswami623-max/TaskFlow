<?php
session_start();

if(!isset($_SESSION["user_id"])){
    header("location:index.php");
    exit();
}

if($_SESSION["role"] != "admin"){
    header("location:dashboard.php");
    exit();
}

?>

<h2>WELCOME ADMIN</h2>
   <a href="create_task.php">Assign Task</a> 