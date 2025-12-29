<?php
include "../middleware.php";
include "../config.php";
requireRole('admin');

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM pegawai WHERE id=$id");

// Hapus 1 data
mysqli_query($conn, "DELETE FROM pegawai WHERE id=$id");

// Rapikan ulang ID biar mulai dari 1 urut rapi
mysqli_query($conn, "SET @num := 0");
mysqli_query($conn, "UPDATE pegawai SET id = (@num := @num + 1) ORDER BY id");
mysqli_query($conn, "ALTER TABLE pegawai AUTO_INCREMENT = 1");


header("Location: list.php");
?>
