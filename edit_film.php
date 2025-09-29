<?php
include "koneksi.php";

$id_film = $_GET['id_film'];
$sql = "SELECT * FROM film WHERE id_film = $id_film";
$query = mysqli_query($koneksi, $sql);

while($film=mysqli_fetch_assoc($query)){
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        
          .header-2 {
        width: 100%;
        background-color: #0f172a;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        padding: 12px 24px;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 999;
    }

    .header-2 .flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1000px;
        margin: auto;
    }

    .navbar {
        display: flex;
        gap: 18px;
    }

    .navbar a {
        text-decoration: none;
        color: #fffefeff;
        font-weight: 500;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .navbar a:hover {
        background-color: #ffffd7ff;
        color: #fbbf24;
    }

    .judul {
        font-size: 18px;
        font-weight: 600;
        color: #fbbf24;
        pointer-events: none;
        cursor: default;
        text-decoration: none;
    }

         .form {
            margin-top: 30px;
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
        
        .poster-preview {
            display: block;
            margin-bottom: 15px;
            max-width: 200px;   /* batasi lebar maksimal */
            height: auto;       /* tinggi menyesuaikan rasio */
            border: 2px solid #fbbf24;
            border-radius: 8px;
            object-fit: cover;  /* jika poster bukan rasio ideal */
        }
    </style>
</head>
<body>
    <h1>Edit Data Film</h1>
    <div class="form">
    <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($film['id_film']) ?>">
        <input type="hidden" name="poster_lama" value="<?= htmlspecialchars($film['poster']) ?>">

        <label>Nama Film</label>
        <input type="text" name="nama_film" required value="<?= htmlspecialchars($film['nama_film']) ?>">

        <label>Genre</label>
        <input type="text" name="genre" required value="<?= htmlspecialchars($film['genre']) ?>">

        <label>Sutradara</label>
        <input type="text" name="sutradara" required value="<?= htmlspecialchars($film['sutradara']) ?>">

        <label>Durasi</label>
        <input type="text" name="durasi" required value="<?= htmlspecialchars($film['durasi']) ?>">

        <label>Poster Saat Ini</label>
        <img src="uploads/<?= htmlspecialchars($film['poster']) ?>" alt="Poster" class="poster-preview">

        <label>Ganti Poster (opsional)</label>
        <input type="file" name="poster" accept="image/*">

        <label>Sinopsis</label>
        <input type="text" name="sinopsis" required value="<?= htmlspecialchars($film['sinopsis']) ?>">

        <input type="submit" value="Simpan Perubahan">
    </form>
</div>
</body>
</html>

<?php 
}
?>