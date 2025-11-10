<?php
include "config.php";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, role, name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['name'] = $row['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Email atau password salah";
        }
    } else {
        $error = "Email atau password salah";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- ✅ CSS Digabung -->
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
    </style>
</head>

<body>
    <div class="box">
        <h2>Login</h2>

        <?php if (isset($_GET['registered'])): ?>
            <?php $role = htmlspecialchars($_GET['role'] ?? 'user'); ?>
            <div style="color:green; margin-bottom:10px;">
                Akun berhasil dibuat sebagai <b><?php echo $role; ?></b>. Silakan login.
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div style="color:red; margin-bottom:10px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input 
                type="email" 
                name="email" 
                placeholder="Email" 
                required
                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
            >
            <input 
                type="password" 
                name="password" 
                placeholder="Password" 
                required
            >
            <button type="submit" name="login">Login</button>
        </form>

        <a href="register.php">Register</a>
    </div>
</body>
</html>
