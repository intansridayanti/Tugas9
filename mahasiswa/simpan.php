<?php
include '../blok.php';
include '../koneksi.php'; // Masukkan koneksi database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $email = $_POST['email'];

    // Query untuk menyimpan data dosen
    $querySimpan = "INSERT INTO tbl_mahasiswa(nim, nama, prodi, email) VALUES ('$nim', '$nama', '$prodi', '$email')";

    if (mysqli_query($conn, $querySimpan)) {
        header('Location: mahasiswa.php'); // Arahkan kembali ke halaman dosen setelah simpan
    } else {
        die('Gagal menyimpan data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
