<?php
session_start();
// Proteksi halaman: jika belum login, tendang ke login.php
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

include 'koneksi.php';
$user_id = $_SESSION['user_id']; 

// --- LOGIKA TAMBAH DATA JADWAL ---
if (isset($_POST['tambah_jadwal'])) {
    $matkul = mysqli_real_escape_string($conn, $_POST['matkul']);
    $jam    = $_POST['jam'];
    $ruang  = mysqli_real_escape_string($conn, $_POST['ruang']);
    
    mysqli_query($conn, "INSERT INTO jadwal (user_id, matkul, jam, ruang) VALUES ('$user_id', '$matkul', '$jam', '$ruang')");
    header("Location: dashboard.php"); 
    exit;
}

// --- LOGIKA TAMBAH DATA TUGAS ---
if (isset($_POST['tambah_tugas'])) {
    $judul    = mysqli_real_escape_string($conn, $_POST['judul']);
    $deadline = $_POST['deadline'];
    $catatan  = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    mysqli_query($conn, "INSERT INTO tugas (user_id, judul, deadline, catatan) VALUES ('$user_id', '$judul', '$deadline', '$catatan')");
    header("Location: dashboard.php"); 
    exit;
}

// --- LOGIKA HAPUS DATA ---
if (isset($_GET['hapus_jadwal'])) {
    $id = $_GET['hapus_jadwal'];
    mysqli_query($conn, "DELETE FROM jadwal WHERE id=$id AND user_id='$user_id'");
    header("Location: dashboard.php"); 
    exit;
}

if (isset($_GET['hapus_tugas'])) {
    $id = $_GET['hapus_tugas'];
    mysqli_query($conn, "DELETE FROM tugas WHERE id=$id AND user_id='$user_id'");
    header("Location: dashboard.php"); 
    exit;
}

// Ambil data untuk ditampilkan
$query_jadwal = mysqli_query($conn, "SELECT * FROM jadwal WHERE user_id = '$user_id' ORDER BY jam ASC");
$query_tugas  = mysqli_query($conn, "SELECT * FROM tugas WHERE user_id = '$user_id' ORDER BY deadline ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TUGASIK</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <script>
        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark-mode");
        }
    </script>

    <header>
        <div class="header-content">
            <div class="logo-area">
                <h1>TUGASIK</h1>
                <p>Welcome back, <span><?= htmlspecialchars($_SESSION['username']); ?></span>! 👋</p>
            </div>
            <div class="mode-buttons">
                <button id="lightBtn">Light</button>
                <button id="darkBtn">Dark</button>
                <a href="logout.php" class="btn-logout" onclick="return confirm('Logout dari sistem?')">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="box">
            <h2>📅 Jadwal Kuliah</h2>
            <form action="" method="post">
                <input type="text" name="matkul" placeholder="Mata Kuliah" required>
                <input type="time" name="jam" required>
                <input type="text" name="ruang" placeholder="Ruangan" required>
                <button type="submit" name="tambah_jadwal">Tambah Jadwal</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>Waktu</th>
                        <th>Ruangan</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query_jadwal) > 0) : ?>
                        <?php while($row = mysqli_fetch_assoc($query_jadwal)) : ?>
                            <tr>
                                <td><?= htmlspecialchars($row['matkul']); ?></td>
                                <td><?= htmlspecialchars($row['jam']); ?></td>
                                <td><?= htmlspecialchars($row['ruang']); ?></td>
                                <td>
                                    <a href="edit_jadwal.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="?hapus_jadwal=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4" style="text-align: center; opacity: 0.5; padding: 30px;">
                                <span style="font-size: 24px;">📅</span><br>Belum ada jadwal kuliah.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="box">
            <h2>📝 Daftar Tugas</h2>
            <form action="" method="post">
                <input type="text" name="judul" placeholder="Judul Tugas" required>
                <input type="date" name="deadline" required>
                <textarea name="catatan" placeholder="Catatan tugas..."></textarea>
                <button type="submit" name="tambah_tugas">Tambah Tugas</button>
            </form>

            <ul class="task-list">
                <?php if (mysqli_num_rows($query_tugas) > 0) : ?>
                    <?php while($row_tugas = mysqli_fetch_assoc($query_tugas)): 
                        // Logic penghitungan sisa waktu (Deadline)
                        $deadline = new DateTime($row_tugas['deadline']);
                        $hari_ini = new DateTime(date('Y-m-d'));
                        $selisih  = $hari_ini->diff($deadline);
                        $sisa_hari = $selisih->days;

                        if ($deadline < $hari_ini) {
                            $pesan_waktu = "Terlewat!";
                            $label_class = "label-bahaya";
                        } elseif ($sisa_hari == 0) {
                            $pesan_waktu = "Hari Ini!";
                            $label_class = "label-bahaya";
                        } elseif ($sisa_hari <= 1) {
                            $pesan_waktu = "Besok!";
                            $label_class = "label-bahaya";
                        } elseif ($sisa_hari <= 3) {
                            $pesan_waktu = "$sisa_hari Hari Lagi";
                            $label_class = "label-peringatan";
                        } else {
                            $pesan_waktu = "$sisa_hari Hari Lagi";
                            $label_class = "label-aman";
                        }
                    ?>
                        <li>
                            <div style="max-width: 70%;">
                                <strong><?= htmlspecialchars($row_tugas['judul']); ?></strong>
                                <span class="badge-waktu <?= $label_class; ?>"><?= $pesan_waktu; ?></span>
                                <br>
                                <small>📅 <?= date('d M Y', strtotime($row_tugas['deadline'])); ?></small>
                                <div class="task-notes"><?= htmlspecialchars($row_tugas['catatan']); ?></div>
                            </div>
                            <div>
                                <a href="edit_tugas.php?id=<?= $row_tugas['id']; ?>" class="btn-edit">Edit</a>
                                <a href="?hapus_tugas=<?= $row_tugas['id']; ?>" class="btn-delete" onclick="return confirm('Hapus tugas?')">Hapus</a>
                            </div>
                        </li>
                    <?php endwhile; ?>
                <?php else : ?>
                    <li style="justify-content: center; flex-direction: column; text-align: center; opacity: 0.5; padding: 20px; border: 1px dashed #ccc; border-radius: 10px;">
                        <span style="font-size: 24px;">📝</span><br>Tidak ada tugas tercatat.
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <footer>© 2026 TUGASIK — Created by Amelia Ramadhani</footer>
    <script src="script.js"></script>
</body>
</html>