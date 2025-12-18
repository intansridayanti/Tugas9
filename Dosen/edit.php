<?php
include '../blok.php';
if ($_SESSION['role'] == 'mhs') {
    header('Location: Dosen.php');
    exit();
}
// Buka koneksi ke database
include '../koneksi.php';

// Ambil data nidn sebagai acuan
$xnidn = $_GET['nidn'];

// Panggil data yang akan diubah berdasarkan nidn
$data = mysqli_query($conn, "SELECT * FROM tbl_dosen WHERE nidn='$xnidn'");

// Pindahkan data ke variabel baru
$dosen = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit Dosen</title>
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

        table input[type="text"], table input[type="email"], table select {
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
            <h1>Tambah Dosen</h1>
        </div>
        
        <h3>Edit Data Dosen</h3>
        <form action="proses_edit.php" method="post">
            <table>
                <tr>
                    <td>NIDN</td>
                    <td><input type="text" name="nidn" value="<?= $dosen['nidn']; ?>" readonly></td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td><input type="text" name="nama" value="<?= $dosen['nama']; ?>"></td>
                </tr>
                <tr>
                    <td>Prodi</td>
                    <td>
                        <select name="prodi">
                            <option value="">---Pilih Prodi---</option>
                            <option value="TL" <?= $dosen['prodi'] == 'TL' ? 'selected' : ''; ?>>TL</option>
                            <option value="TRPL" <?= $dosen['prodi'] == 'TRPL' ? 'selected' : ''; ?>>TRPL</option>
                            <option value="TRM" <?= $dosen['prodi'] == 'TRM' ? 'selected' : ''; ?>>TRM</option>
                            <option value="TRMK" <?= $dosen['prodi'] == 'TRMK' ? 'selected' : ''; ?>>TRMK</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="email" name="email" value="<?= $dosen['email']; ?>"></td>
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
