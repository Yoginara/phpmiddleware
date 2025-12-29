<?php
session_start();
include "config.php";

/* ==== Auto Logout 10 Menit ==== */
$timeout = 600;

if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > $timeout) {
        writeLog("AUTO LOGOUT (IDLE 10 MENIT)");

        session_unset();
        session_destroy();

        header("Location: /login.php?msg=timeout");
        exit;
    }
}

$_SESSION['last_activity'] = time();
/* ============================== */


/*
|--------------------------------------------------------------------------
| 1. HALAMAN YANG BOLEH DIAKSES TANPA LOGIN
|--------------------------------------------------------------------------
*/
$allowedPages = [
    '/login.php',
    '/register.php'
];

/*
|--------------------------------------------------------------------------
| 2. CEK LOGIN (AUTHENTICATION)
|--------------------------------------------------------------------------
*/
$currentPage = $_SERVER['PHP_SELF'];

if (!in_array($currentPage, $allowedPages) && !isset($_SESSION['user'])) {
    header("Location: /login.php?msg=notlogin");
    exit;
}

/*
|--------------------------------------------------------------------------
| 3. CEK ROLE (AUTHORIZATION)
| Cara pakai:
|    requireRole('admin');    // hanya admin
|    requireRole(['admin','staff']); // multi role
|--------------------------------------------------------------------------
*/
function requireRole($roles)
{
    if (!isset($_SESSION['user'])) {
        header("Location: /login.php?msg=notlogin");
        exit;
    }

    if (!is_array($roles)) {
        $roles = [$roles];
    }

    if (!in_array($_SESSION['user']['role'], $roles)) {
        writeLog("AKSES DITOLAK (ROLE TIDAK SESUAI)");
        http_response_code(403);
        die("<h2>Akses ditolak! Kamu tidak punya izin membuka halaman ini.</h2>");
    }
}

/*
|--------------------------------------------------------------------------
| 4. HEADER KEAMANAN (SECURITY)
|--------------------------------------------------------------------------
*/
header("X-Frame-Options: DENY");                // Anti Clickjacking
header("X-XSS-Protection: 1; mode=block");      // Anti XSS
header("X-Content-Type-Options: nosniff");      // Anti MIME sniffing
header("Referrer-Policy: no-referrer-when-downgrade");

/*
|--------------------------------------------------------------------------
| 5. ANTI CACHED PAGE SETELAH LOGOUT (BACK BUTTON PROTECTION)
|--------------------------------------------------------------------------
*/
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

/*
|--------------------------------------------------------------------------
| 6. LOG AKTIVITAS (ACTIVITY LOG)
|--------------------------------------------------------------------------
*/
function writeLog($aksi)
{
    if (isset($_SESSION['user'])) {
        $username = $_SESSION['user']['username'];
        $role     = $_SESSION['user']['role'];
    } else {
        $username = "GUEST";
        $role     = "-";
    }

    $halaman = $_SERVER['REQUEST_URI'];
    $ip      = $_SERVER['REMOTE_ADDR'];
    $waktu   = date("Y-m-d H:i:s");

    $line = "[$waktu] USER:$username | ROLE:$role | AKSI:$aksi | HALAMAN:$halaman | IP:$ip\n";
    file_put_contents(__DIR__ . "/logs/activity.log", $line, FILE_APPEND);
}

// Catat setiap halaman yang diakses
writeLog("HALAMAN DIAKSES");

/*
|--------------------------------------------------------------------------
| 7. FUNGSI LOGOUT AMAN → REDIRECT KE LOGIN
|--------------------------------------------------------------------------
*/
function redirectToLogin()
{
    writeLog("LOGOUT");

    session_unset();
    session_destroy();

    header("Location: /login.php?msg=logout");
    exit;
}

?>
