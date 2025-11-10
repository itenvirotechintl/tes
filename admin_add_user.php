<?php
include "config.php";
if($_SESSION['role'] != "admin") die("Tidak boleh");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = md5($_POST['password']);
    $role = $_POST['role'];

    $conn->query("INSERT INTO users(name,email,password,role) VALUES('$name','$email','$pass','$role')");
    header("Location: admin_users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
<h2>Tambah User</h2>

<form method="POST">
    <input name="name" placeholder="Nama" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>

    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>

    <button name="add">Simpan</button>
</form>

<a href="admin_users.php">Kembali</a>
</div>

</body>
</html>
