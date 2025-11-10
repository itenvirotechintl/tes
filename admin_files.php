<?php
include "config.php";
if($_SESSION['role'] != "admin") die("Tidak boleh");

$q = $conn->query("
    SELECT files.*, users.name 
    FROM files 
    JOIN users ON users.id = files.user_id 
    ORDER BY files.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola File</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box" style="width:700px;">
<h2>Manajemen File</h2>

<table border="1" width="100%">
<tr>
    <th>Nama File</th>
    <th>Uploader</th>
    <th>Aksi</th>
</tr>

<?php while($row = $q->fetch_assoc()){ ?>
<tr>
    <td><?= $row['filename'] ?></td>
    <td><?= $row['name'] ?></td>
    <td>
        <a href="uploads/<?= $row['filename'] ?>" download>Download</a> |
        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus file?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

<a href="admin_dashboard.php">Kembali</a>
</div>

</body>
</html>
