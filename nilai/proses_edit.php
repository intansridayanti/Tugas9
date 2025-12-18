<?php
include '../blok.php';
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_nilai = $_POST['id_nilai'];
    $nilai = $_POST['nilai'];
    $nilaiHuruf = $_POST['nilaiHuruf'];
    $kodeMatkul = $_POST['kodeMatkul'];
    $nim = $_POST['nim'];
    $nidn = $_POST['nidn'];

    // Query untuk mengupdate data nilai
    $queryUpdate = "UPDATE tbl_nilai SET nilai = '$nilai', nilaiHuruf = '$nilaiHuruf', kodeMatkul = '$kodeMatkul', nim = '$nim', nidn = '$nidn' WHERE id_nilai = '$id_nilai'";

    if (mysqli_query($conn, $queryUpdate)) {
        header('Location: nilai.php'); 
    } else {
        die('Gagal memperbarui data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
