<?php
include '../blok.php';
if ($_SESSION['role'] == 'mhs') {
    header('Location: Dosen.php');
    exit();
}
include '../koneksi.php'; // Masukkan koneksi database

if (isset($_GET['nidn'])) {
    $nidn = $_GET['nidn'];

    // Query untuk menghapus data dosen berdasarkan NIDN
    $queryHapus = "DELETE FROM tbl_dosen WHERE nidn = '$nidn'";

    if (mysqli_query($conn, $queryHapus)) {
        header('Location: Dosen.php'); // Arahkan kembali ke halaman dosen
    } else {
        die('Gagal menghapus data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
