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



require "db.php";

$sql = "SELECT sn , first_name , last_name FROM users WHERE role = :role";
$stmt = $pdo -> prepare($sql);
$stmt -> execute([':role' => "member"]);
$user = $stmt ->fetchAll();

?>


<form method="post" action="create_task_process.php">

<label>Task Title : </label>
<input type="text" name="title" required>
<br>

<label>Description : </label>
<textarea name ="description" placeholder="write something about task here..." required></textarea>
<br>

<label>Assign To : </label>
<select name="assigned_to" required>

<?php foreach($user as $u){ ?>
    <option value="<?php echo $u['sn'];?>"><?php echo $u['first_name'] . " " .$u['last_name']; ?></option>
<?php
};
?>
</select><br>
<button type = "submit" >Create Task</button>



</form>
