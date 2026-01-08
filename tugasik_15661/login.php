<?php
session_start();
include 'koneksi.php';

// Jika user sudah masuk, langsung arahkan ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    // Cek ketersediaan user
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        // Verifikasi password hash
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id'] = $row['id'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - TUGASIK</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-wrapper { display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .login-box { max-width: 400px !important; flex: none !important; width: 100%; text-align: center; }
    </style>
</head>
<body>
    <script>
        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark-mode");
        }
    </script>
    
    <div class="login-wrapper">
        <div class="box login-box">
            <h2>🔑 Login TUGASIK</h2>
            
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil') : ?>
                <p style="color: green; font-weight: bold;">Registrasi Berhasil! Silakan Login.</p>
            <?php endif; ?>

            <?php if(isset($error)) : ?>
                <p style="color: var(--danger); font-style: italic;">Username / Password Salah!</p>
            <?php endif; ?>

            <form action="" method="post">
                <input type="text" name="username" placeholder="Username" required autofocus>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Masuk ke Dashboard</button>
            </form>
            
            <p style="font-size: 14px;">Belum punya akun? <a href="register.php">Daftar Akun</a></p>
        </div>
    </div>
</body>
</html>