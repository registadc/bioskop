<?php
include "koneksi.php";

if (isset($_GET['id_film'])) {
    $id = intval($_GET['id_film']);

    
    $cek = mysqli_query($koneksi, "SELECT status FROM film WHERE id_film = '$id'");
    if ($cek && mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);

        $statusBaru = ($row['status'] === "up coming") ? "now playing" : "up coming";

        $update = mysqli_query($koneksi, "UPDATE film SET status = '$statusBaru' WHERE id_film = '$id'");

        if (!$update) {
            die("Gagal mengupdate status: " . mysqli_error($koneksi));
        }
    } else {
        die("film dengan ID $id tidak ditemukan.");
    }
} else {
    die("ID film tidak diberikan.");
}

header("Location: index.php");
exit;
?>
