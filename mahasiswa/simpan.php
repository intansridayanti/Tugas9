<?php
include '../blok.php';
include '../koneksi.php'; // Masukkan koneksi database

$namaFile = $_FILES['fileFoto']['name'];
$lokasiSementara = $_FILES['fileFoto']['tmp_name'];
$lokasiTujuan = "../folderFoto/" . $namaFile;

$terupload = move_uploaded_file($lokasiSementara, $lokasiTujuan);
echo $terupload;

if ($terupload) 
{
$vnim = $_POST['nim'];
$vnama = $_POST['nama'];
$vprodi = $_POST['prodi'];
$vemail = $_POST['email'];
$vfoto = $lokasiTujuan;

//sintak query untuk insert data ke table
$querySimpan ="INSERT INTO tbl_mahasiswa (nim,nama,prodi,email,foto) 
VALUES ('$vnim','$vnama','$vprodi','$vemail','$vfoto')";
mysqli_query($conn, $querySimpan);


header('location:mahasiswa.php');
} else {
    echo "Upload  Gagal";
}
mysqli_close($conn);
?>
