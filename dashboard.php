<?php
session_start();

if(!isset($_SESSION["user_id"])){
    header("location:index.php");
    exit();
}
?>

<h2>WELCOME<h2>
<a href="logout.php">Logout</a>