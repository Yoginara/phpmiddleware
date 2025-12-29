<?php
session_start();
include "middleware.php"; // agar fungsi writeLog tersedia
redirectToLogin();

// Catat log logout jika user login
if (isset($_SESSION['user'])) {
    writeLog("USER LOGOUT");
}

// Hapus semua session
session_unset();
session_destroy();

// Set header supaya browser tidak menyimpan halaman lama
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// Redirect ke login dengan pesan logout
header("Location: /login.php?msg=logout");
exit;
?>
