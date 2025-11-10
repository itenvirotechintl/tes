<?php
include "config.php";

define('ADMIN_SECRET_CODE', 'ADMIN2024');

if(isset($_POST['register'])){
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $admin_code = trim($_POST['admin_code'] ?? '');

    // validasi sederhana
    if(empty($name) || empty($email) || empty($password)){
        $error = "Semua field wajib diisi.";
    } else {
        // cek email sudah terdaftar
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            $error = "Email sudah terdaftar.";
        } else {
            $role = 'user';
            if(!empty($admin_code) && $admin_code === ADMIN_SECRET_CODE){
                $role = 'admin';
            }

            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $stmt2->bind_param("ssss", $name, $email, $hashed, $role);
            if($stmt2->execute()){
                header("Location: login.php?registered=1&role=".$role);
                exit;
            } else {
                $error = "Gagal membuat akun. Silakan coba lagi.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- ✅ CSS DIGABUNG DI SINI -->
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #4a90e2, #003973);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            width: 360px;
            background: #ffffffcc;
            backdrop-filter: blur(8px);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-align: center;
        }

        .box h2 {
            margin-bottom: 20px;
            font-size: 26px;
            color: #003973;
            font-weight: 600;
        }

        .box form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 5px;
        }

        .box input {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 15px;
            transition: 0.2s;
        }

        .box input:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 5px rgba(74,144,226,0.4);
        }

        .box button {
            padding: 12px;
            background: #4a90e2;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .box button:hover {
            background: #357ABD;
        }

        .box a {
            display: inline-block;
            margin-top: 15px;
            color: #003973;
            font-size: 14px;
            text-decoration: none;
            transition: 0.2s;
        }

        .box a:hover {
            text-decoration: underline;
        }

        label {
            font-size: 13px;
            color: #003973;
            margin-top: 5px;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Registrasi</h2>

        <?php if(!empty($error)): ?>
            <div style="color:red;margin-bottom:10px;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input name="name" placeholder="Nama" required>
            <input name="email" type="email" placeholder="Email" required>
            <input name="password" type="password" placeholder="Password" required>

            <label>Kode Admin (opsional)</label>
            <input name="admin_code" type="password" placeholder="ADMIN CODE jika ingin Admin">

            <button name="register">Daftar</button>
        </form>

        <a href="login.php">Sudah punya akun? Login</a>
    </div>
</body>
</html>
