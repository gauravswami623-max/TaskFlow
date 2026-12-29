<?php

if(empty($_POST["fname"]) || empty($_POST["lname"]) || empty($_POST["email"]) || empty($_POST["pass"])){
    header("location:registration.php?empty=1");
    exit();
}

if(strlen($_POST["pass"]) < 6){
    header("location:registration.php?short=1");
    exit();
}

require "db.php";

$fname = $_POST["fname"];
$lname = $_POST["lname"];
$email = $_POST["email"];
$pass = $_POST["pass"];

$stmt = $pdo -> prepare("SELECT sn FROM users WHERE email = :email");
$stmt -> execute([':email' => $email]);
if($stmt->fetch()){
    header("location:registration.php?exists=1");
    exit();
}

$hashed_pass = password_hash($pass,PASSWORD_DEFAULT);

$sql = "INSERT INTO users(first_name,last_name,email,password)
VALUES (:fname,:lname,:email,:pass)";

$stmt = $pdo ->prepare($sql);

$stmt -> execute([

    ':fname' => $fname,
    ':lname' => $lname,
    ':email' => $email,
    ':pass' => $hashed_pass,

]);
header("location:index.php?successfull=1");
exit();

?>
  