<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // Cek duplikasi username
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        if ($password === $confirm) {
            $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$hashed_pass')");
            header("Location: login.php?pesan=berhasil");
            exit;
        } else {
            $error = "Konfirmasi password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - TUGASIK</title>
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
            <h2>📝 Daftar Akun</h2>
            <?php if(isset($error)) : ?>
                <p style="color: var(--danger); font-style: italic;"><?= $error; ?></p>
            <?php endif; ?>
            <form action="" method="post">
                <input type="text" name="username" placeholder="Buat Username" required>
                <input type="password" name="password" placeholder="Buat Password" required>
                <input type="password" name="confirm" placeholder="Konfirmasi Password" required>
                <button type="submit" name="register">Buat Akun Sekarang</button>
            </form>
            <p style="font-size: 14px;">Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>