<?php
include '../blok.php';
if ($_SESSION['role'] == 'mhs') {
    header('Location: matkul.php');
    exit();
}
include '../koneksi.php'; // Masukkan koneksi database

if (isset($_GET['kodeMatkul'])) {
    $kodeMatkul = $_GET['kodeMatkul'];

    // Query untuk menghapus data mahasiswa berdasarkan Nim
    $queryHapus = "DELETE FROM tbl_matkul WHERE kodeMatkul = '$kodeMatkul'";
    if (mysqli_query($conn, $queryHapus)) {
        header('Location: matkul.php'); // Arahkan kembali ke halaman mahasiswa
    } else {
        die('Gagal menghapus data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
