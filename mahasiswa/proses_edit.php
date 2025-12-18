<?php
include '../blok.php';
include '../koneksi.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $email = $_POST['email'];

    // Query untuk mengupdate data mahasiswa
    $queryUpdate = "UPDATE tbl_mahasiswa SET nama = '$nama', prodi = '$prodi', email = '$email' WHERE nim = '$nim'";

    if (mysqli_query($conn, $queryUpdate)) {
        header('Location: mahasiswa.php');
    } else {
        die('Gagal memperbarui data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>