<?php
include '../blok.php';
if ($_SESSION['role'] == 'mhs') {
    header('Location: Mahasiswa.php');
    exit();
}
include '../koneksi.php'; // Masukkan koneksi database

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    // Query untuk menghapus data mahasiswa berdasarkan Nim
    $queryHapus = "DELETE FROM tbl_mahasiswa WHERE nim = '$nim'";

    if (mysqli_query($conn, $queryHapus)) {
        header('Location: Mahasiswa.php'); // Arahkan kembali ke halaman mahasiswa
    } else {
        die('Gagal menghapus data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
