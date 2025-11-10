<?php
include "config.php";
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); }

$role = $_SESSION['role'];

$q = ($role == "admin")
    ? $conn->query("SELECT files.*, users.name FROM files JOIN users ON users.id = files.user_id ORDER BY files.id DESC")
    : $conn->query("SELECT * FROM files WHERE user_id=".$_SESSION['user_id']);
?>

<!DOCTYPE html>
<html>
<head>
<title>List File</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
<h2>Data File</h2>

<table border="1" width="100%">
<tr>
    <th>Nama File</th>
    <th>Uploader</th>
    <th>Aksi</th>
</tr>

<?php while($row = $q->fetch_assoc()){ ?>
<tr>
    <td><?= $row['filename'] ?></td>
    <td><?= $row['name'] ?? '-' ?></td>
    <td>
        <a href="uploads/<?= $row['filename'] ?>" download>Download</a>
        
        <?php if($role == "admin"){ ?>
        | <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>

<a href="dashboard.php">Kembali</a>
</div>

</body>
</html>
