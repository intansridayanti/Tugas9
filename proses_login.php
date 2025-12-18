<?php
include('koneksi.php');

session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM tbl_user WHERE username='$user' and password='$pass'";

    $hasil = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($hasil);

    if ($count == 1) {
        $row = mysqli_fetch_assoc($hasil);
        $_SESSION['login_user'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        header("Location: Menuindex.php");
    } else {
        $error = "username atau password salah";
    }
}
