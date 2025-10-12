<?php
include "koneksi.php";

// Ambil data film
$queryFilm = mysqli_query($koneksi, "SELECT * FROM film ORDER BY status DESC, nama_film ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Film</title>
  <style>
    * {
      margin:0; padding:0; box-sizing:border-box;
      font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body {
      background-color:#0f172a;
      color:#f8fafc;
      line-height:1.6;
      padding:100px 20px 20px;
    }
    /* Header */
    .header-2 {
      width:100%;
      background-color:#3a4a6eff;
      box-shadow:0 2px 10px rgba(0,0,0,0.1);
      padding:12px 24px;
      position:fixed; top:0; left:0; z-index:999;
    }
    .header-2 .flex {
      display:flex; justify-content:space-between; align-items:center;
      max-width:1000px; margin:auto;
    }
    .judul {
      font-size:18px; font-weight:600; color:#fbbf24;
      pointer-events:none; text-decoration:none;
    }
    .navbar {
      display:flex; gap:18px;
    }
    .navbar a {
      text-decoration:none; color:#fff;
      font-weight:500; padding:6px 12px; border-radius:6px;
      transition:all 0.3s ease;
    }
    .navbar a:hover {
      background-color:#ffffd7ff; color:#fbbf24;
    }

    h1 {
      color:#fbbf24; text-align:center;
      margin-bottom:30px; text-shadow:0 0 10px rgba(251,191,36,0.5);
      font-size:2.2rem;
    }

    /* Grid film */
    .kartu {
      display:grid;
      grid-template-columns:repeat(auto-fill, minmax(280px,1fr));
      gap:25px;
      margin-top:20px;
    }
    .card {
      background-color:#1e293b;
      border-radius:10px;
      overflow:hidden;
      box-shadow:0 4px 8px rgba(0,0,0,0.4);
      transition:transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform:translateY(-5px);
      box-shadow:0 8px 16px rgba(0,0,0,0.6);
    }
    .poster {
      width:100%; height:400px; object-fit:cover;
      border-bottom:2px solid #fbbf24;
    }
    .card p {
      padding:8px 15px; color:#cbd5e1;
    }
    .card p b { color:#fbbf24; }

    .button {
      display:inline-block; padding:8px 12px;
      margin:10px 8px; border-radius:5px;
      font-weight:bold; text-decoration:none;
      transition:background-color 0.3s;
    }
    .btn-edit { background-color:#10b981; color:white; }
    .btn-edit:hover { background-color:#059669; }
    .btn-hapus { background-color:#ef4444; color:white; }
    .btn-hapus:hover { background-color:#dc2626; }

    @media (max-width:768px){
      .poster{height:300px;}
    }
  </style>
</head>
<body>

  <!-- Header -->
  <div class="header-2">
    <div class="flex">
      <a href="#" class="judul">Manajemen Bioskop</a>
      <nav class="navbar">
        <a href="index.php">Home</a>
        <a href="tambah_data.php">Tambah Data</a>
        <a href="daftar.php">Daftar Film</a>
      </nav>
    </div>
  </div>

  <h1>Daftar Film</h1>

  <div class="kartu">
    <?php if (mysqli_num_rows($queryFilm) > 0): ?>
      <?php while ($film = mysqli_fetch_assoc($queryFilm)) { ?>
        <div class="card">
          <img src="uploads/<?= $film['poster'] ? htmlspecialchars($film['poster']) : 'default-poster.jpg' ?>" 
               alt="Poster <?= htmlspecialchars($film['nama_film']) ?>" 
               class="poster">
          <p><b>Nama:</b> <?= htmlspecialchars($film['nama_film']) ?></p>
          <p><b>Genre:</b> <?= htmlspecialchars($film['genre']) ?></p>
          <p><b>Sutradara:</b> <?= htmlspecialchars($film['sutradara']) ?></p>
          <p><b>Durasi:</b> <?= htmlspecialchars($film['durasi']) ?></p>
          <p><b>Sinopsis:</b> <?= htmlspecialchars($film['sinopsis']) ?></p>
          <p><b>Status:</b> <?= htmlspecialchars($film['status']) ?></p>
          <div>
            <a href="edit_film.php?id_film=<?= $film['id_film'] ?>" class="button btn-edit">Edit</a>
            <a href="hapus.php?id_film=<?= $film['id_film'] ?>" 
               class="button btn-hapus" 
               onclick="return confirm('Yakin mau hapus?')">Hapus</a>
          </div>
        </div>
      <?php } ?>
    <?php else: ?>
      <p style="grid-column:1/-1; text-align:center; color:#94a3b8;">Tidak ada film tersedia.</p>
    <?php endif; ?>
  </div>

</body>
</html>
