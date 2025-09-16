<?php
include "koneksi.php";

$nama_film = $_POST['nama_film'];
$genre     = $_POST['genre'];
$sutradara = $_POST['sutradara'];
$durasi    = $_POST['durasi'];
$sinopsis  = $_POST['sinopsis'];
$status    = 'up coming';

$posterName = $_FILES['poster']['name'];
$posterTmp  = $_FILES['poster']['tmp_name'];
$posterDir  = "uploads/";               // folder penyimpanan poster
$posterPath = $posterDir . basename($posterName);

if (move_uploaded_file($posterTmp, $posterPath)) {
    
    $sql = "INSERT INTO film 
            (nama_film, genre, sutradara, durasi, poster, sinopsis, status) 
            VALUES 
            ('$nama_film','$genre','$sutradara','$durasi','$posterName','$sinopsis','$status')";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        header("Location: index.php?tambah=sukses");
        exit;
    } else {
        // Hapus file jika gagal insert
        unlink($posterPath);
        header("Location: index.php?tambah=gagal");
        exit;
    }
} else {
    // Upload gagal
    header("Location: index.php?tambah=gagal_upload");
    exit;
}
?>
