<?php
require 'koneksi.php';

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
        /* Variabel CSS untuk konsistensi tema */
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --gray-light: #e9ecef;
            --gray: #6c757d;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        /* Reset dan gaya dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7fa;
            padding: 20px;
            margin: 0;
        }

        h1, h2 {
            color: var(--dark-color);
            margin-bottom: 1.5rem;
            text-align: center;
            padding: 1rem 0;
        }

        h1 {
            color: var(--primary-color); /* Warna biru untuk tulisan BIOSKOP */
            padding: 1rem;
            margin-top: 0;
            font-size: 2.3rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        h2 {
            border-bottom: 2px solid var(--primary-color);
            margin-top: 2rem;
            padding-bottom: 0.5rem;
            color: var(--dark-color);
        }

        /* Form styling */
        .form {
            max-width: 800px;
            margin: 1rem auto 2rem auto; /* Margin atas dikurangi menjadi 1rem */
            padding: 2rem;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        
        .form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark-color);
        }

        .form input[type="text"],
        .form input[type="file"] {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form input[type="text"]:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        .form input[type="submit"] {
            background-color: var(--success-color);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
        }

        .form input[type="submit"]:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
        }

        /* Search box styling */
        .search-box {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .search-box form {
            display: flex;
            gap: 1rem;
        }

        .search-box input[type="text"] {
            flex: 1;
            padding: 0.75rem;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-size: 1rem;
        }

        .search-box input[type="submit"] {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
        }

        .search-box input[type="submit"]:hover {
            background-color: var(--secondary-color);
        }

        /* Card wrapper styling */
        .card-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .kartu {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .poster {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-bottom: 3px solid var(--primary-color);
        }

        .card p {
            padding: 0.5rem 1rem;
            margin: 0;
        }

        .card p b {
            color: var(--dark-color);
        }

        .card .button {
            display: inline-block;
            padding: 0.5rem 1rem;
            margin: 0.5rem;
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .card a:first-of-type.button {
            background-color: var(--primary-color);
            color: white;
        }

        .card a:first-of-type.button:hover {
            background-color: var(--secondary-color);
        }

        .card a:last-of-type.button {
            background-color: var(--accent-color);
            color: white;
        }

        .card a:last-of-type.button:hover {
            background-color: #c0392b;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .kartu {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1.5rem;
            }
            
            .form {
                padding: 1.5rem;
                margin: 1.5rem;
            }
            
            .search-box {
                padding: 0 1.5rem;
            }
            
            .search-box form {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .kartu {
                grid-template-columns: 1fr;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <h1>Bioskop</h1>

    <div class="form">
        <form action="tambah.php" method="POST" enctype="multipart/form-data">
            <label>Nama Film</label>
            <input type="text" name="nama_film" required><br>

            <label>Genre</label>
            <input type="text" name="genre" required><br>

            <label>Sutradara</label>
            <input type="text" name="sutradara" required><br>

            <label>Durasi</label>
            <input type="text" name="durasi" required><br>

            <label>Poster Film</label>
            <input type="file" name="poster" accept="image/*" required><br>

            <label>Sinopsis</label>
            <input type="text" name="sinopsis" required><br>

            <input type="submit" value="Simpan">
        </form>
    </div>


    <div class="search-box">
        <form action="" method="GET">
            <input type="text" name="search" placeholder="Cari film..." value="<?= htmlspecialchars($search) ?>">
            <input type="submit" value="Cari">
        </form>
    </div>

    <h2>Up Coming Film</h2>
    <div class="card-wrapper">
        <div class="kartu">
            <?php while ($film = mysqli_fetch_assoc($queryUpcoming)) { ?>
                <div class="card">
                    <img src="uploads/<?= htmlspecialchars($film['poster']) ?>" 
                    alt="Poster <?= htmlspecialchars($film['nama_film']) ?>"
                    class="poster">

                    <p><b>Nama Film:</b> <?= htmlspecialchars($film['nama_film']) ?></p>
                    <p><b>Genre:</b> <?= htmlspecialchars($film['genre']) ?></p>
                    <p><b>Sutradara:</b> <?= htmlspecialchars($film['sutradara']) ?></p>
                    <p><b>Durasi:</b> <?= htmlspecialchars($film['durasi']) ?></p>
                    <p><b>Sinopsis:</b> <?= htmlspecialchars($film['sinopsis']) ?></p>
                    <a href="update.php?id_film=<?= $film['id_film'] ?>" class="button">Now Playing Film</a>
                    <a href="hapus.php?id_film=<?= $film['id_film'] ?>" class="button" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                </div>
            <?php } ?>
        </div>
    </div>

    <h2>Now Playing Film</h2>
    <div class="card-wrapper">
        <div class="kartu">
            <?php while ($film = mysqli_fetch_assoc($queryNowplaying)) { ?>
                <div class="card">
                    <img src="uploads/<?= htmlspecialchars($film['poster']) ?>" 
                    alt="Poster <?= htmlspecialchars($film['nama_film']) ?>"
                    class="poster">

                    <p><b>Nama Film:</b> <?= htmlspecialchars($film['nama_film']) ?></p>
                    <p><b>Genre:</b> <?= htmlspecialchars($film['genre']) ?></p>
                    <p><b>Sutradara:</b> <?= htmlspecialchars($film['sutradara']) ?></p>
                    <p><b>Durasi:</b> <?= htmlspecialchars($film['durasi']) ?></p>
                    <p><b>Sinopsis:</b> <?= htmlspecialchars($film['sinopsis']) ?></p>
                    <a href="update.php?id_film=<?= $film['id_film'] ?>" class="button">Up Coming Film</a>
                    <a href="hapus.php?id_film=<?= $film['id_film'] ?>" class="button" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
