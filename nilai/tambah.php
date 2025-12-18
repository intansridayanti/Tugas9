<?php
include '../blok.php';
if ($_SESSION['role'] == 'mhs') {
    header('Location: nilai.php');
    exit();
}
include '../koneksi.php';

$queryDosen = "SELECT tbl_dosen.nidn, tbl_dosen.nama FROM tbl_dosen";
$resultDosen = mysqli_query($conn, $queryDosen);

$queryMahasiswa = "SELECT nim, nama FROM tbl_mahasiswa";
$resultMahasiswa = mysqli_query($conn, $queryMahasiswa);

$queryMatkul = "SELECT kodeMatkul, namaMatkul FROM tbl_matkul";
$resultMatkul = mysqli_query($conn, $queryMatkul);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nilai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 600px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        .menu {
            background-color: #333;
            color: white;
            padding: 15px 0;
            text-align: center;
            width: 100%;
            margin-bottom: 20px;
            border-radius: 8px 8px 0 0;
        }

        .menu h1 {
            margin: 0;
            font-size: 24px;
        }

        .form-container {
            padding: 20px;
        }

        .form-container label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
        }

        .form-container input,
        .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-container button {
            width: 100%;
            padding: 12px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .form-container button:hover {
            background-color: #555;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="menu">
            <h1>Tambah Nilai</h1>
        </div>

        <div class="form-container">
            <form action="simpan.php" method="POST">
                <label for="id_nilai">ID Nilai</label>
                <input type="text" id="id_nilai" name="id_nilai" required>

                <label for="nilai">Nilai</label>
                <input type="text" id="nilai" name="nilai" required>

                <label for="nilaiHuruf">Nilai Huruf</label>
                <input type="text" id="nilaiHuruf" name="nilaiHuruf" required>

                <label for="kodeMatkul">Kode Mata Kuliah</label>
                <select name="kodeMatkul" id="kodeMatkul" required>
                    <?php while ($matkul = mysqli_fetch_assoc($resultMatkul)) : ?>
                        <option value="<?= $matkul['kodeMatkul']; ?>"><?= $matkul['kodeMatkul']; ?> - <?= $matkul['namaMatkul']; ?></option>
                    <?php endwhile; ?>
                </select>

                 <label for="nim">NIM Mahasiswa</label>
                <select name="nim" id="nim" required>
                    <?php while ($mahasiswa = mysqli_fetch_assoc($resultMahasiswa)) : ?>
                        <option value="<?= $mahasiswa['nim']; ?>"><?= $mahasiswa['nim']; ?> - <?= $mahasiswa['nama']; ?></option>
                    <?php endwhile; ?>
                </select>

                <label for="nidn">NIDN</label>
                <select name="nidn" id="nidn">
                    <?php while ($dosen = mysqli_fetch_assoc($resultDosen)) : ?>
                        <option value="<?= $dosen['nidn']; ?>"><?= $dosen['nidn']; ?> - <?= $dosen['nama']; ?></option>
                    <?php endwhile; ?>
                </select>

                <button type="submit">Simpan</button>
            </form>
        </div>
    </div>
</body>

</html>