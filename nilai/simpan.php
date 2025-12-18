<?php
include '../blok.php';
include '../koneksi.php'; // Masukkan koneksi database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id_nilai = $_POST['id_nilai'];
    $nilai = $_POST['nilai'];
    $nilaiHuruf = $_POST['nilaiHuruf'];
    $kodeMatkul = $_POST['kodeMatkul'];
    $nim = $_POST['nim'];
    $nidn = $_POST['nidn'];

    // Query untuk menyimpan data nilai
    $querySimpan = "INSERT INTO tbl_nilai (id_nilai, nilai, nilaiHuruf, kodeMatkul, nim, nidn) 
    VALUES ('$id_nilai', '$nilai', '$nilaiHuruf', '$kodeMatkul', '$nim', '$nidn')";

    if (mysqli_query($conn, $querySimpan)) {
        header('Location: nilai.php'); 
        die('Gagal menyimpan data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
