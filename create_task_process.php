<?php
session_start();

if(!isset($_SESSION["user_id"])){
    header("location:index.php");
    exit();
}

if($_SESSION["role"] != "admin"){
    header("location: dashboard.php");
    exit();
}
if(empty($_POST["title"]) || empty($_POST["description"]) || empty($_POST["assigned_to"])){
    header("location:create_task.php?empty=1");
    exit();
}

$title = $_POST["title"];
$description = $_POST["description"];
$assigned_to = $_POST["assigned_to"];

require "db.php";

$sql = "SELECT sn FROM users WHERE sn = :sn AND role = :role";
$stmt = $pdo -> prepare($sql);
$stmt -> execute([
    
 :sn => $assigned_to;
 :role => 'member';

]);
?>