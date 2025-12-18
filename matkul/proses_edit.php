<?php
include '../blok.php';
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kodeMatkul = $_POST['kodeMatkul'];
    $namaMatkul = $_POST['namaMatkul'];
    $sks = $_POST['sks'];
    $nidn = $_POST['nidn'];

    // Query untuk mengupdate data mata kuliah
    $queryUpdate = "UPDATE tbl_matkul SET namaMatkul = '$namaMatkul', sks = '$sks', nidn = '$nidn' WHERE kodeMatkul = '$kodeMatkul'";

    if (mysqli_query($conn, $queryUpdate)) {
        header('Location: matkul.php');
    } else {
        die('Gagal memperbarui data: ' . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>