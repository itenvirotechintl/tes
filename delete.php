<?php
include "config.php";
if($_SESSION['role'] != "admin"){ die("Tidak boleh"); }

$id = $_GET['id'];

$q = $conn->query("SELECT * FROM files WHERE id=$id");
$f = $q->fetch_assoc();

unlink("uploads/" . $f['filename']);
$conn->query("DELETE FROM files WHERE id=$id");

header("Location: downloads.php");
?>
