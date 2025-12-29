<?php
include "../middleware.php";
include "../config.php";
requireRole('admin');

$data = mysqli_query($conn, "SELECT * FROM pegawai");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pegawai</title>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #333;
        }

        a.button {
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 6px;
            margin-right: 10px;
            font-weight: 600;
            transition: 0.3s;
            color: #fff;
        }

        a.add { background: #1e90ff; }
        a.add:hover { background: #007acc; }

        a.back { background: #6c757d; }
        a.back:hover { background: #5a6268; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
        }

        table th {
            background: #4b6cb7;
            color: #fff;
        }

        table tr:nth-child(even) {
            background: #f7f7f7;
        }

        table tr:hover {
            background: #dfe6ff;
        }

        .icon-btn {
            text-decoration: none;
            font-size: 18px;
            margin-right: 8px;
            transition: 0.3s;
            cursor: pointer;
        }

        .icon-edit { color: #28a745; }
        .icon-edit:hover { color: #1e7e34; }

        .icon-delete { color: #dc3545; }
        .icon-delete:hover { color: #a71d2a; }
    </style>
</head>

<body>

<h2>Daftar Pegawai</h2>

<a href="add.php" class="button add">Tambah Pegawai</a>
<a href="../dashboard.php" class="button back">Kembali</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Jabatan</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    <?php while ($d = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $d['id'] ?></td>
        <td><?= $d['nama'] ?></td>
        <td><?= $d['jabatan'] ?></td>
        <td><?= $d['alamat'] ?></td>
        <td>
            <a href="edit.php?id=<?= $d['id'] ?>" class="icon-btn icon-edit" title="Edit">✏️</a>

            <!-- Delete pakai SweetAlert -->
            <span onclick="hapusPegawai(<?= $d['id'] ?>)" class="icon-btn icon-delete" title="Delete">🗑️</span>
        </td>
    </tr>
    <?php } ?>
</table>


<script>
function hapusPegawai(id) {
    Swal.fire({
        title: "Anda yakin mau menghapus?",
        text: "Data tidak bisa dikembalikan setelah dihapus.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, hapus",
        cancelButtonText: "Batal"
    }).then((result) => {
        if (result.isConfirmed) {
            
            Swal.fire({
                title: "Berhasil dihapus!",
                icon: "success",
                showConfirmButton: false,
                timer: 1500
            });

            setTimeout(() => {
                window.location.href = "delete.php?id=" + id;
            }, 1500);
        }
    });
}
</script>

</body>
</html>
