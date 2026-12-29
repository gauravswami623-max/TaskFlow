<?php
session_start();

if(empty($_POST["email"]) || empty($_POST["pass"])){
    header("location:index.php?empty=1");
    exit();
}

$email = $_POST["email"];
$pass = $_POST["pass"];

require "db.php";

$sql = "SELECT * FROM users WHERE email=:email";
$stmt = $pdo -> prepare($sql);
$stmt -> execute([':email'=>$email]);
$user = $stmt -> fetch();


if($user && password_verify($pass,$user["password"])){
    $_SESSION["user_id"] = $user["sn"];
    $_SESSION["role"] = $user["role"];
    
    if($user["role"] == "admin"){
    header("location:admin_dashboard.php");
    exit();
    }
    else{
        header("location:dashboard.php");
        exit();
    }

}
else{
    header("location:index.php");
    exit();
}


?>