<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include "config.php";

$alert = ''; // Pesan modal
$alertType = 'error'; // 'error' atau 'success'

// <-- Tambahkan kode ini di sini -->
if (isset($_GET['msg']) && $_GET['msg'] === 'logout') {
    $alert = "Anda telah logout!";
    $alertType = 'success';
}

if (isset($_POST['login'])) {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if ($user === '' || $pass === '') {
        $alert = "Silahkan masukkan username dan password dengan benar";
        $alertType = 'error';
    } else {
        $user = mysqli_real_escape_string($conn, $user);
        $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
        $data = mysqli_fetch_assoc($q);

        if ($data && password_verify($pass, $data['password'])) {
            if ($data['role'] !== 'admin') {
                $alert = "Anda bukan admin!";
                $alertType = 'error';
            } else {
                $_SESSION['user'] = [
                    'username' => $data['username'],
                    'role' => $data['role']
                ];
                $alert = "Login berhasil!";
                $alertType = 'success';
                header("Refresh:1; url=dashboard.php"); // redirect setelah 1 detik
            }
        } else {
            $alert = "Username atau password salah!";
            $alertType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
form { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 300px; }
input { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
button { width: 100%; padding: 10px; background: #4CAF50; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
button:hover { background: #45a049; }

/* Modal overlay */
.modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto;
         background-color: rgba(0,0,0,0.5); animation: fadeIn 0.3s; }
.modal-content { background-color: #fff; margin: 15% auto; padding: 20px; border-radius: 10px; width: 80%; max-width: 400px; text-align: center;
                 animation: scaleUp 0.3s; }
.modal-content p { margin: 10px 0 20px; font-size: 16px; color: #333; }
.close-btn { background: #4CAF50; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
.close-btn:hover { background: #45a049; }

/* Icon */
.icon { font-size: 50px; margin-bottom: 10px; display: block; }
.icon.error { color: #e74c3c; }
.icon.success { color: #2ecc71; }

/* Animasi */
@keyframes scaleUp {
    from { transform: scale(0.7); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>
</head>
<body>

<form method="POST">
    <h2>Login</h2>
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button name="login">Login</button>
</form>

<!-- Modal -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span id="modal-icon" class="icon"></span>
        <p id="modal-text"></p>
        <button class="close-btn" onclick="closeModal()">OK</button>
    </div>
</div>

<script>
function closeModal() {
    document.getElementById('modal').style.display = "none";
}

<?php if ($alert !== ''): ?>
    document.getElementById('modal-text').innerText = "<?= $alert ?>";
    var icon = document.getElementById('modal-icon');
    <?php if ($alertType === 'error'): ?>
        icon.innerText = "❌";
        icon.classList.add('error');
    <?php else: ?>
        icon.innerText = "✅";
        icon.classList.add('success');
    <?php endif; ?>
    document.getElementById('modal').style.display = "block";

    // Jika login sukses, otomatis tutup modal dan redirect
    <?php if ($alertType === 'success'): ?>
        setTimeout(closeModal, 1000);
    <?php endif; ?>
<?php endif; ?>
</script>

</body>
</html>
