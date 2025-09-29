<?php
include "koneksi.php";

$id     = (int)$_POST['id'];
$nama   = mysqli_real_escape_string($koneksi, $_POST['nama_film']);
$genre  = mysqli_real_escape_string($koneksi, $_POST['genre']);
$sutradara = mysqli_real_escape_string($koneksi, $_POST['sutradara']);
$durasi = mysqli_real_escape_string($koneksi, $_POST['durasi']);
$sinopsis = mysqli_real_escape_string($koneksi, $_POST['sinopsis']);
$poster_lama = $_POST['poster_lama'];

$poster_baru = $_FILES['poster']['name'];
$poster_name = $poster_lama;

// Jika user upload poster baru
if (!empty($poster_baru)) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($poster_baru);

    // Pindahkan file
    if (move_uploaded_file($_FILES['poster']['tmp_name'], $target_file)) {
        // Hapus poster lama jika ada
        if ($poster_lama && file_exists("uploads/$poster_lama")) {
            unlink("uploads/$poster_lama");
        }
        $poster_name = $poster_baru;
    } else {
        die("Gagal mengunggah poster baru.");
    }
}

// Update data
$sql = "UPDATE film SET 
        nama_film='$nama',
        genre='$genre',
        sutradara='$sutradara',
        durasi='$durasi',
        sinopsis='$sinopsis',
        poster='$poster_name'
        WHERE id_film=$id";

if (mysqli_query($koneksi, $sql)) {
    header("Location: daftar.php");
    exit;
} else {
    echo "Gagal memperbarui data: " . mysqli_error($koneksi);
}
?>
