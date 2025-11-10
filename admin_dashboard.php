<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<h2>Dashboard Admin</h2>
<p>Selamat datang, <?php echo $_SESSION['name']; ?></p>

<a href="manage_users.php">Kelola User</a><br>
<a href="logout.php">Logout</a>
</div>
</body>
</html>
