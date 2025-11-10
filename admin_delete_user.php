<?php
include "config.php";
if($_SESSION['role'] != "admin") die("Tidak boleh");

$id = $_GET['id'];
$conn->query("DELETE FROM users WHERE id=$id");

header("Location: admin_users.php");
?>
