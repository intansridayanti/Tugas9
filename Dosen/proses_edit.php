<?php
include '../blok.php';
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $email = $_POST['email'];

    // Query untuk mengupdate data dosen
    $queryUpdate = "UPDATE tbl_dosen SET nama = '$nama', prodi = '$prodi', email = '$email' WHERE nidn = '$nidn'";

    if (mysqli_query($conn, $queryUpdate)) {
        header('Location: Dosen.php'); // Arahkan kembali ke halaman dosen setelah update
    } else {
        die('Gagal memperbarui data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
