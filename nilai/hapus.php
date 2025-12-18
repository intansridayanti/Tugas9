<?php
include '../blok.php';
if ($_SESSION['role'] == 'mhs') {
    header('Location: nilai.php');
    exit();
}
include '../koneksi.php'; // Masukkan koneksi database

if (isset($_GET['id_nilai'])) {
    $id_nilai = $_GET['id_nilai'];

    // Query untuk menghapus data dosen berdasarkan NIDN
    $queryHapus = "DELETE FROM tbl_nilai WHERE id_nilai = '$id_nilai'";

    if (mysqli_query($conn, $queryHapus)) {
        header('Location: nilai.php'); // Arahkan kembali ke halaman dosen
    } else {
        die('Gagal menghapus data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
