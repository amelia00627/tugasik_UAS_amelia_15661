<?php
// Menghapus sesi untuk keluar sistem
session_start();
session_destroy();
header("Location: index.php");
exit;
?>