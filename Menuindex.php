<?php
include 'blok.php';
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Index</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: #333;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header .user-info {
            font-size: 14px;
        }

        header .user-info p {
            margin: 0;
            font-weight: normal;
        }

        .menu {
            background-color: #333;
            color: white;
            padding: 10px 0;
            text-align: center;
        }

        .menu h1 {
            margin: 0;
            font-size: 24px;
        }

        .menu ul {
            list-style-type: none;
            padding: 0;
        }

        .menu ul li {
            display: inline;
            margin-right: 20px;
        }

        .menu ul li a {
            color: white;
            text-decoration: none;
            font-size: 18px;
        }

        .menu ul li a:hover {
            text-decoration: underline;
        }

        .section {
            padding: 20px;
            margin: 10px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <header>
        <div class="user-info">
            <p>Intan Sri Dayanti</p>
            <p>202404007</p>
            <p>Teknologi Rekayasa Perangkat Lunak</p>
        </div>
    </header>

    <div class="menu">
        <h1>Menu Utama</h1>
        <ul>
            <li><a href="Dosen/Dosen.php">Dosen</a></li>
            <li><a href="Mahasiswa/Mahasiswa.php">Mahasiswa</a></li>
            <li><a href="Matkul/Matkul.php">Mata Kuliah</a></li>
            <li><a href="Nilai/Nilai.php">Nilai</a></li>
            <li><a href="logout.php">Logout</a></li>

        </ul>
    </div>

    <div class="section">
        <h2>Selamat datang di Aplikasi Manajemen Data</h2>
        <p>Silakan pilih menu di atas untuk mengakses halaman terkait.</p>
    </div>
</body>

</html>