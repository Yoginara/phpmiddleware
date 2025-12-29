<?php
include "../middleware.php";
include "../config.php";
requireRole('admin');

// Jika tombol simpan ditekan
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO pegawai (nama, jabatan, alamat)
                         VALUES ('$nama', '$jabatan', '$alamat')");

    header("Location: list.php?msg=added");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pegawai</title>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }
        .container {
            width: 450px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background: #0069d9;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Tambah Pegawai</h2>

    <form method="POST" id="formPegawai">

        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Jabatan</label>
        <input type="text" name="jabatan" required>

        <label>Alamat</label>
        <textarea name="alamat" required></textarea>

        <!-- tombol SweetAlert -->
        <button type="button" onclick="konfirmasiSimpan()">Simpan</button>

        <input type="hidden" name="simpan" value="1">
    </form>
</div>

<script>
function konfirmasiSimpan() {
    Swal.fire({
        title: "Anda yakin mau menyimpan?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Batal"
    }).then((result) => {
        if (result.isConfirmed) {

            Swal.fire({
                title: "Berhasil menambahkan!",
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
