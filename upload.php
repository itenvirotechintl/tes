<?php
include "config.php";
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); }

if(isset($_POST['upload'])){
    $file = $_FILES['file']['name'];
    $tmp  = $_FILES['file']['tmp_name'];

    $path = "uploads/" . $file;
    move_uploaded_file($tmp, $path);

    $uid = $_SESSION['user_id'];
    $conn->query("INSERT INTO files(filename,user_id) VALUES('$file','$uid')");

    header("Location: downloads.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
<h2>Upload File</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button name="upload">Upload</button>
</form>
<a href="dashboard.php">Kembali</a>
</div>

</body>
</html>
