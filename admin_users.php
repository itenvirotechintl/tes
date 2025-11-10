<?php
include "config.php";
if($_SESSION['role'] != "admin") die("Tidak boleh");

$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box" style="width:700px;">
<h2>Manajemen User</h2>

<a href="admin_add_user.php">+ Tambah User</a>
<br><br>

<table border="1" width="100%">
<tr>
    <th>Nama</th>
    <th>Email</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php while($u = $users->fetch_assoc()){ ?>
<tr>
    <td><?= $u['name'] ?></td>
    <td><?= $u['email'] ?></td>
    <td><?= $u['role'] ?></td>
    <td>
        <a href="admin_edit_user.php?id=<?= $u['id'] ?>">Edit</a> | 
        <a href="admin_delete_user.php?id=<?= $u['id'] ?>" onclick="return confirm('Hapus user?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

<a href="admin_dashboard.php">Kembali</a>

</div>
</body>
</html>
