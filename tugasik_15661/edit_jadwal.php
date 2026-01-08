<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM jadwal WHERE id=$id");
$d = mysqli_fetch_assoc($res);

// Update Jadwal
if (isset($_POST['save'])) {
    $m = mysqli_real_escape_string($conn, $_POST['matkul']);
    $j = $_POST['jam'];
    $r = mysqli_real_escape_string($conn, $_POST['ruang']);
    mysqli_query($conn, "UPDATE jadwal SET matkul='$m', jam='$j', ruang='$r' WHERE id=$id");
    header("Location: dashboard.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal - TUGASIK</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <script>
        if (localStorage.getItem("theme") === "dark") { document.body.classList.add("dark-mode"); }
    </script>
    <div class="container" style="justify-content:center; align-items:center; min-height:80vh;">
        <div class="box" style="max-width:500px; flex:none; width:100%;">
            <h2 style="text-align:center;">✏️ Edit Jadwal</h2>
            <form method="post">
                <label>Mata Kuliah</label>
                <input type="text" name="matkul" value="<?= $d['matkul'] ?>" required>
                <label>Jam</label>
                <input type="time" name="jam" value="<?= $d['jam'] ?>" required>
                <label>Ruangan</label>
                <input type="text" name="ruang" value="<?= $d['ruang'] ?>" required>
                <button type="submit" name="save">Update Jadwal</button>
                <a href="dashboard.php" style="display:block; text-align:center; margin-top:10px; font-size:12px; color:gray; text-decoration:none;">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>