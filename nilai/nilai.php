<?php
include '../blok.php';
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "kampus";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die("Gagal Terhubung MySQL: " . mysqli_connect_error());
}
$sql = "SELECT * FROM tbl_nilai";
$query = mysqli_query($conn, $sql);
if (!$query) {
    die('SQL Error: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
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

        .table-container {
            padding: 20px;
            margin: 10px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #333;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="menu">
        <h2>Menu Utama</h2>
        <a href="tambah.php"><button style="position: relative; left: 94%" href="nilai/tambah.php">Tambah</button></a>
        <ul>
            <li><a href="../Menuindex.php">Beranda</a></li>
            <li><a href="../Dosen/Dosen.php">Dosen</a></li>
            <li><a href="../Mahasiswa/Mahasiswa.php">Mahasiswa</a></li>
            <li><a href="../matkul/matkul.php">Mata Kuliah</a></li>
            <li><a href="../nilai/nilai.php">Nilai</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="table-container">
        <h2>Data Nilai</h2>
        <p>user ini : <?= $_SESSION['login_user'] ?></p>
        <P>role ini : <?= $_SESSION['role'] ?></P>
        <a href="tambah.php"><button style="position: relative; left: 94%" href="nilai/tambah.php">Tambah</button></a>
        <br><br>
        <table>
            <thead>
                <tr>
                    <th>ID Nilai</th>
                    <th>Nilai</th>
                    <th>Nilai Huruf</th>
                    <th>Kode Matkul</th>
                    <th>NIM</th>
                    <th>NIDN</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($query)) : ?>
                    <tr>
                        <td><?php echo $row['id_nilai']; ?></td>
                        <td><?php echo $row['nilai']; ?></td>
                        <td><?php echo $row['nilaiHuruf']; ?></td>
                        <td><?php echo $row['kodeMatkul']; ?></td>
                        <td><?php echo $row['nim']; ?></td>
                        <td><?php echo $row['nidn']; ?></td>
                        <td>
                            <a href="edit.php?id_nilai=<?php echo $row['id_nilai']; ?>">Edit</a>
                            <a href="hapus.php?id_nilai=<?php echo $row['id_nilai']; ?>">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
mysqli_free_result($query);
?>
