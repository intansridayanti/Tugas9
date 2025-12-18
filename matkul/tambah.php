
<?php
include '../blok.php';
if ($_SESSION['role'] == 'mhs') {
    header('Location: matkul.php');
    exit();
}
include '../koneksi.php';

$queryDosen = "SELECT tbl_dosen.nidn, tbl_dosen.nama FROM tbl_dosen";
$resultDosen = mysqli_query($conn, $queryDosen);

$queryMatkul = "SELECT kodeMatkul, namaMatkul FROM tbl_matkul";
$resultMatkul = mysqli_query($conn, $queryMatkul);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Kuliah</title>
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

        .form-container input, .form-container select {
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
            <h1>Tambah Mata Kuliah</h1>
        </div>

        <div class="form-container">
            <form action="simpan.php" method="POST">
                 <label for="KodeMatakul">Kode Matakuliah</label>
                <input type="text" id="kodeMatkul" name="kodeMatkul" required>

                <label for="Nama Matakuliah">Nama Matakuliah</label>
                <input type="text" id="namaMatkul" name="namaMatkul" required>
                

                <label for="nidn">NIDN</label>
                <select name="nidn" id="nidn">
                    <?php while ($dosen = mysqli_fetch_assoc($resultDosen)) : ?>
                        <option value="<?= $dosen['nidn']; ?>"><?= $dosen['nidn']; ?> - <?= $dosen['nama']; ?></option>
                    <?php endwhile; ?>
                </select>
                <label for="sks">SKS</label>
                <input type="number" id="sks" name="sks" required>

                <button type="submit">Simpan</button>
            </form>
        </div>
    </div>
</body>
</html>
