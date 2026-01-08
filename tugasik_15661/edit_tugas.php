<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM tugas WHERE id=$id");
$d = mysqli_fetch_assoc($res);

if (isset($_POST['save'])) {
    $j = mysqli_real_escape_string($conn, $_POST['judul']);
    $dl = $_POST['deadline'];
    $c = mysqli_real_escape_string($conn, $_POST['catatan']);
    mysqli_query($conn, "UPDATE tugas SET judul='$j', deadline='$dl', catatan='$c' WHERE id=$id");
    header("Location: dashboard.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas - TUGASIK</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <script>
        if (localStorage.getItem("theme") === "dark") { document.body.classList.add("dark-mode"); }
    </script>
    <div class="container" style="justify-content:center; align-items:center; min-height:80vh;">
        <div class="box" style="max-width:500px; flex:none; width:100%;">
            <h2 style="text-align:center;">📝 Edit Tugas</h2>
            <form method="post">
                <label>Judul Tugas</label>
                <input type="text" name="judul" value="<?= $d['judul'] ?>" required>
                <label>Deadline</label>
                <input type="date" name="deadline" value="<?= $d['deadline'] ?>" required>
                <label>Catatan</label>
                <textarea name="catatan" rows="4"><?= $d['catatan'] ?></textarea>
                <button type="submit" name="save">Simpan Perubahan</button>
                <a href="dashboard.php" style="display:block; text-align:center; margin-top:10px; font-size:12px; color:gray; text-decoration:none;">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>