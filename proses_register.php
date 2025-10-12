<?php
session_start();
include "koneksi.php";

//$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];

$sql = "INSERT INTO user(username, password) VALUES ('$username', md5('$password'))";
$query = mysqli_query($koneksi,$sql);

if ($query) {
    header ("location:login.php?silahkanlogin");
    exit;
} else {
    header ("location:register.php?gagal");
    exit;
}

?>