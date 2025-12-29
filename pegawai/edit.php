<?php
include "../middleware.php";
include "../config.php";
requireRole('admin');

// Ambil ID
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan!");
}

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM pegawai WHERE id=$id");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Data pegawai tidak ditemukan!");
}

// Proses update
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "UPDATE pegawai SET 
        nama='$nama', 
        jabatan='$jabatan', 
        alamat='$alamat' 
        WHERE id=$id");

    header("Location: list.php?msg=updated");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pegawai</title>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 400px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #555;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #6c63ff;
            outline: none;
            box-shadow: 0 0 5px rgba(108, 99, 255, 0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background-color: #6c63ff;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #5848c2;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Pegawai</h2>

        <form method="post" id="formPegawai">

            <div class="form-group">
                <label>Nama:</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
            </div>

            <div class="form-group">
                <label>Jabatan:</label>
                <input type="text" name="jabatan" value="<?= htmlspecialchars($data['jabatan']) ?>" required>
            </div>

            <div class="form-group">
                <label>Alamat:</label>
                <textarea name="alamat" rows="4" required><?= htmlspecialchars($data['alamat']) ?></textarea>
            </div>

            <!-- tombol tidak langsung submit -->
            <button type="button" onclick="konfirmasiUpdate()">Update</button>

            <!-- hidden input untuk submit -->
            <input type="hidden" name="update" value="1">

        </form>
    </div>

<script>
function konfirmasiUpdate() {
    Swal.fire({
        title: "Anda yakin mau melakukan perubahan?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Batal"
    }).then((result) => {
        if (result.isConfirmed) {

            Swal.fire({
                title: "Berhasil mengupdate!",
                icon: "success",
                showConfirmButton: false,
                timer: 1500
            });

            setTimeout(() => {
                document.getElementById("formPegawai").submit();
            }, 1500);
        }
    });
}
</script>

</body>
</html>
