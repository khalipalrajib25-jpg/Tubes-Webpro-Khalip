<?php
session_start();

if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
$admin_user = "admin";
$admin_pass_hash = password_hash("admin123", PASSWORD_DEFAULT);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    if ($user === $admin_user && password_verify($pass, $admin_pass_hash)) {
        $_SESSION['admin'] = true;
        $_SESSION['admin_nama'] = "Admin";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau password admin salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Resep Kita - Login</title>
    <link rel="stylesheet" href="../style.css?v=9">
</head>
<body>
    <div class="container">
        <main class="main" style="display: flex; align-items: center; justify-content: center;">
            <div class="content-box" style="width: 100%; max-width: 400px;">
                <h2 style="margin-bottom: 0.4rem;">Login Panel Admin</h2>
                <p style="font-size: 0.85rem; color: #6b4423; margin-bottom: 1.2rem;">Khusus pengelola website Resep Kita.</p>

                <?php if ($error): ?>
                    <div class="error" style="margin-bottom: 0.8rem; font-size: 0.85rem;"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Masukkan username">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Masukkan password">
                    </div>

                    <button type="submit">Masuk</button>
                </form>
                <p style="margin-top: 1rem; text-align: center; font-size: 0.82rem;">
                    <a href="../index.php" style="color: #d95e16; text-decoration: none;">← Kembali ke Website</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>