<?php
include '../blok.php';
include '../koneksi.php'; // Masukkan koneksi database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $email = $_POST['email'];

    // Query untuk menyimpan data dosen
    $querySimpan = "INSERT INTO tbl_dosen (nidn, nama, prodi, email) VALUES ('$nidn', '$nama', '$prodi', '$email')";

    if (mysqli_query($conn, $querySimpan)) {
        header('Location: Dosen.php'); // Arahkan kembali ke halaman dosen setelah simpan
    } else {
        die('Gagal menyimpan data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
