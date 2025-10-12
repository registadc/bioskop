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
            margin-top: 50px;
        }

        
          .header-2 {
        width: 100%;
        background-color: #3a4a6eff;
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
        
    </style>
</head>
<body>

<div class="header-2">
      <div class="flex">
        <a href="kartu.php" class="judul">Manajemen Bioskop</a>
          <nav class="navbar">
              <a href="index.php">Home</a>
              <a href="tambah_data.php">Tambah Data</a>
              <a href="daftar.php">Daftar Film</a>
          </nav>
      </div>
  </div>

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
</body>
</html>