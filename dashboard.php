<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<h2>Dashboard User</h2>
<p>Halo, <?php echo $_SESSION['name']; ?></p>

<a href="logout.php">Logout</a>
</div>
</body>
</html>
