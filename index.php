<?php
include "koneksi.php";

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $queryUpcoming = mysqli_query($koneksi, "SELECT * FROM film WHERE status='up coming' AND nama_film LIKE '%$search%'");
    $queryNowplaying = mysqli_query($koneksi, "SELECT * FROM film WHERE status='now playing' AND nama_film LIKE '%$search%'");
} else {
    $queryUpcoming = mysqli_query($koneksi, "SELECT * FROM film WHERE status='up coming'");
    $queryNowplaying = mysqli_query($koneksi, "SELECT * FROM film WHERE status='now playing'");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bioskop</title>
    <style>
     * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #0f172a;
            color: #f8fafc;
            line-height: 1.6;
            padding: 20px;
        }
        
        h1, h3 {
            color: #e2e8f0;
            margin-bottom: 20px;
            text-align: center;
        }
        
        h1 {
            font-size: 2.5rem;
            margin: 30px 0;
            color: #fbbf24;
            text-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
        }
        
        h3 {
            font-size: 1.8rem;
            padding: 10px;
            border-bottom: 2px solid #fbbf24;
            display: inline-block;
            margin-top: 40px;
        }
        
        
        .form {
            background-color: #1e293b;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5);
        }
        
        .form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #fbbf24;
        }
        
        .form input[type="text"],
        .form input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #334155;
            border-radius: 5px;
            background-color: #0f172a;
            color: #e2e8f0;
        }
        
        .form input[type="submit"] {
            background-color: #fbbf24;
            color: #0f172a;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .form input[type="submit"]:hover {
            background-color: #f59e0b;
        }
        
        /* Search box styling */
        .search-box {
            margin: 30px 0;
            text-align: center;
        }
        
        .search-box input[type="text"] {
            padding: 12px;
            width: 300px;
            border: 1px solid #334155;
            border-radius: 5px 0 0 5px;
            background-color: #1e293b;
            color: #e2e8f0;
        }
        
        .search-box input[type="submit"] {
            padding: 12px 20px;
            background-color: #fbbf24;
            color: #0f172a;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .search-box input[type="submit"]:hover {
            background-color: #f59e0b;
        }
        
      
        .card-wrapper {
            margin: 30px 0;
        }
        
        .kartu {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        /* Individual card styling */
        .card {
            background-color: #1e293b;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.6);
        }
        
        .poster {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-bottom: 2px solid #fbbf24;
        }
        
        .card p {
            padding: 8px 15px;
            color: #cbd5e1;
        }
        
        .card p b {
            color: #fbbf24;
        }
        
        /* Button styling */
        .button {
            display: inline-block;
            padding: 10px 15px;
            margin: 10px 15px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            transition: background-color 0.3s;
        }
        
        a.button:nth-of-type(1) {
            background-color: #10b981;
            color: white;
        }
        
        a.button:nth-of-type(1):hover {
            background-color: #059669;
        }
        
        a.button:nth-of-type(2) {
            background-color: #ef4444;
            color: white;
        }
        
        a.button:nth-of-type(2):hover {
            background-color: #dc2626;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .kartu {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .search-box input[type="text"] {
                width: 70%;
            }
        }
        
        @media (max-width: 480px) {
            .form {
                padding: 15px;
            }
            
            .search-box input[type="text"] {
                width: 60%;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            h3 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <h1>Bioskop</h1>

    <div class="form">
        <form action="add.php" method="POST" enctype="multipart/form-data">
            <label>Nama Film</label>
            <input type="text" name="nama_film" required><br>

            <label>Genre</label>
            <input type="text" name="genre" required><br>

            <label>Sutradara</label>
            <input type="text" name="sutradara" required><br>

            <label>Durasi</label>
            <input type="text" name="durasi" required><br>

            <label for="poster">Poster Film</label>
            <input type="file" name="poster" id="poster" accept="image/*" required><br>

            <label>Sinopsis</label>
            <input type="text" name="sinopsis" required><br>

            <input type="submit" value="Simpan">
        </form>
    </div><br>

    <!-- Search Bar -->
    <div class="search-box">
        <form action="" method="GET">
            <input type="text" name="search" placeholder="Cari nama film..." value="<?= htmlspecialchars($search) ?>">
            <input type="submit" value="Cari">
        </form>
    </div>

    <h3>Up Coming</h3>
    <div class="card-wrapper">
        <div class="kartu">
            <?php while ($film = mysqli_fetch_assoc($queryUpcoming)) { ?>
                <div class="card">
                    <img src="uploads/<?= htmlspecialchars($film['poster']) ?>" 
                     alt="Poster <?= htmlspecialchars($film['nama_film']) ?>" 
                     class="poster">

                    <p><b>Nama film:</b> <?= $film['nama_film'] ?></p>
                    <p><b>Genre:</b> <?= $film['genre'] ?></p>
                    <p><b>Sutradara:</b> <?= $film['sutradara'] ?></p>
                    <p><b>Durasi:</b> <?= $film['durasi'] ?></p>
                    <p><b>Sinopsis:</b> <?= $film['sinopsis'] ?></p>
                    <a href="update.php?id_film=<?= $film['id_film'] ?>" class="button">Now Playing Film</a>
                    <a href="hapus.php?id_film=<?= $film['id_film'] ?>" class="button">Hapus</a>
                </div>
            <?php } ?>
        </div>
    </div>

    <h3>Now Playing Film</h3>
    <div class="card-wrapper">
        <div class="kartu">
            <?php while ($film = mysqli_fetch_assoc($queryNowplaying)) { ?>
                <div class="card">
                    <img src="uploads/<?= htmlspecialchars($film['poster']) ?>" 
                     alt="Poster <?= htmlspecialchars($film['nama_film']) ?>" 
                     class="poster">

                    <p><b>Nama film:</b> <?= $film['nama_film'] ?></p>
                    <p><b>Genre:</b> <?= $film['genre'] ?></p>
                    <p><b>Sutradara:</b> <?= $film['sutradara'] ?></p>
                    <p><b>Durasi:</b> <?= $film['durasi'] ?></p>
                    <p><b>Sinopsis:</b> <?= $film['sinopsis'] ?></p>
                    <a href="update.php?id_film=<?= $film['id_film'] ?>" class="button">Up Coming Film</a>
                    <a href="hapus.php?id_film=<?= $film['id_film'] ?>" class="button" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                </div>
            <?php } ?>
        </div>
    </div>

</body>
</html>