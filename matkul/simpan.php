<?php
include '../blok.php';
include '../koneksi.php'; // Masukkan koneksi database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $kodeMatkul = $_POST['kodeMatkul'];
    $namaMatkul = $_POST['namaMatkul'];
    $sks = $_POST['sks'];
    $nidn = $_POST['nidn'];

    // Query untuk menyimpan data MATKUL
    $querySimpan = "INSERT INTO tbl_matkul(kodeMatkul, namaMatkul, sks, nidn) 
    VALUES ('$kodeMatkul', '$namaMatkul', '$sks', '$nidn')";

    if (mysqli_query($conn, $querySimpan)) {
        header('Location: matkul.php'); // Arahkan kembali ke halaman MATKUL setelah simpan
    } else {
        die('Gagal menyimpan data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
