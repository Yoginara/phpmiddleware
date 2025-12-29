<?php
include "middleware.php";
requireRole('admin');
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        /* Reset dasar */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header dengan gradient */
        header {
            background: linear-gradient(90deg, #4b6cb7, #182848);
            color: #fff;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        header h2 {
            margin: 0;
            font-size: 22px;
            letter-spacing: 1px;
        }

        /* Konten utama */
        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            text-align: center;
            background: #fff;
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 35px rgba(0,0,0,0.25);
        }

        .welcome {
            margin-bottom: 25px;
            font-size: 20px;
            color: #333;
        }

        /* Tombol */
        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(45deg, #1e90ff, #00bfff);
            color: #fff;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #00bfff, #1e90ff);
            transform: scale(1.05);
        }

        .btn-danger {
            background: linear-gradient(45deg, #ff4b5c, #ff1e3c);
            color: #fff;
        }

        .btn-danger:hover {
            background: linear-gradient(45deg, #ff1e3c, #ff4b5c);
            transform: scale(1.05);
        }

        /* Modal */
        #logoutModal {
            display: none;
            position: fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background: rgba(0,0,0,0.5);
            justify-content:center;
            align-items:center;
            z-index: 999;
        }

        #logoutModal .modal-content {
            background: #fff;
            padding: 30px 35px;
            border-radius: 12px;
            width: 360px;
            max-width: 90%;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            animation: slideDown 0.4s ease-out;
        }

        #logoutModal h3 {
            margin-top: 0;
            color: #333;
            font-size: 22px;
        }

        #logoutModal p {
            color: #555;
            margin: 20px 0;
            font-size: 16px;
        }

        #logoutModal .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        @keyframes slideDown {
            from { transform: translateY(-60px); opacity:0; }
            to { transform: translateY(0); opacity:1; }
        }
    </style>
</head>
<body>

<header>
    <h2>Dashboard</h2>
    <button id="logoutBtn" class="btn btn-danger">Logout</button>
</header>

<div class="main">
    <div class="container">
        <div class="welcome">
            Halo, <strong><?= htmlspecialchars($user['username']) ?></strong> (<?= htmlspecialchars($user['role']) ?>)
        </div>

        <?php if ($user['role'] === 'admin'): ?>
            <a href="pegawai/list.php" class="btn btn-primary">Kelola Pegawai</a>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Logout -->
<div id="logoutModal">
    <div class="modal-content">
        <h3>Konfirmasi Logout</h3>
        <p>Apakah Anda yakin ingin logout?</p>
        <div class="modal-buttons">
            <button id="confirmLogout" class="btn btn-danger">Logout</button>
            <button id="cancelLogout" class="btn btn-primary">Batal</button>
        </div>
    </div>
</div>

<script>
const logoutBtn = document.getElementById('logoutBtn');
const logoutModal = document.getElementById('logoutModal');
const confirmLogout = document.getElementById('confirmLogout');
const cancelLogout = document.getElementById('cancelLogout');

logoutBtn.addEventListener('click', () => {
    logoutModal.style.display = 'flex';
});

cancelLogout.addEventListener('click', () => {
    logoutModal.style.display = 'none';
});

confirmLogout.addEventListener('click', () => {
    window.location.href = 'logout.php';
});
</script>

</body>
</html>
