<?php
include '../blok.php';
if ($_SESSION['role'] == 'mhs') {
    header('Location: matkul.php');
    exit();
}
// Buka koneksi ke database
include '../koneksi.php';

// Ambil data kode_matkul sebagai acuan
$kode_matkul = $_GET['kodeMatkul'];

// Panggil data yang akan diubah berdasarkan kode_matkul
$data = mysqli_query($conn, "SELECT * FROM tbl_matkul WHERE kodeMatkul='$kode_matkul'");

// Pindahkan data ke variabel baru
$matkul = mysqli_fetch_array($data);

// Ambil data NIDN dari tabel dosen
$dosen_data = mysqli_query($conn, "SELECT nidn, nama FROM tbl_dosen");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit Mata Kuliah</title>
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

        h3 {
            text-align: center;
            color: #333;
            font-size: 20px;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table input[type="text"], table input[type="number"], table select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            background-color: #f9f9f9;
        }

        table input[type="submit"] {
            padding: 10px 20px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }

        table input[type="submit"]:hover {
            background-color: #555;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
        }

        .footer a {
            text-decoration: none;
            color: #333;
            font-size: 16px;
        }

        .footer a:hover {
            color: #007BFF;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="menu">
            <h1>Edit Mata Kuliah</h1>
        </div>
        <form action="proses_edit.php" method="post">
            <table>
                <tr>
                    <td>Kode Mata Kuliah</td>
                    <td><input type="text" name="kodeMatkul" value="<?= $matkul['kodeMatkul']; ?>" readonly></td>
                </tr>
                <tr>
                    <td>Nama Mata Kuliah</td>
                    <td><input type="text" name="namaMatkul" value="<?= $matkul['namaMatkul']; ?>"></td>
                </tr>
                <tr>
                    <td>SKS</td>
                    <td><input type="number" name="sks" value="<?= $matkul['sks']; ?>"></td>
                </tr>
                <tr>
                    <td>NIDN</td>
                    <td>
                        <select name="nidn">
                            <option value="">---Pilih NIDN---</option>
                            <?php while ($dosen = mysqli_fetch_array($dosen_data)) : ?>
                                <option value="<?= $dosen['nidn']; ?>" <?= $dosen['nidn'] == $matkul['nidn'] ? 'selected' : ''; ?>>
                                    <?= $dosen['nidn'] . " - " . $dosen['nama']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center;">
                        <input type="submit" value="Update">
                    </td>
                </tr>
            </table>
        </form>
    </div>

</body>
</html>
