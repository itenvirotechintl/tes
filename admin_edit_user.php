<?php
include "config.php";
if($_SESSION['role'] != "admin") die("Tidak boleh");

$id = $_GET['id'];
$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $conn->query("UPDATE users SET name='$name', email='$email', role='$role' WHERE id=$id");
    header("Location: admin_users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
<h2>Edit User</h2>

<form method="POST">
    <input name="name" value="<?= $user['name'] ?>" required>
    <input name="email" value="<?= $user['email'] ?>" required>
    <select name="role">
        <option value="user" <?= $user['role']=="user"?"selected":"" ?>>User</option>
        <option value="admin" <?= $user['role']=="admin"?"selected":"" ?>>Admin</option>
    </select>

    <button name="update">Update</button>
</form>

<a href="admin_users.php">Kembali</a>
</div>

</body>
</html>
