<?php
require '../config/koneksi.php';

$id = $_GET['id'];

try {
    $stmt = mysqli_prepare($connection, "DELETE FROM kategori_obat WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: index.php");
} catch (mysqli_sql_exception $e) {
    // Menangkap error jika kategori masih berelasi dengan tabel obat (ON DELETE RESTRICT)
    header("Location: index.php?error=relasi");
}
exit;
?>
