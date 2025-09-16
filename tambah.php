<?php
require 'koneksi.php';

$nama_film = $_POST['nama_film'];
$genre     = $_POST['genre'];
$sutradara = $_POST['sutradara'];
$durasi    = $_POST['durasi'];
$sinopsis  = $_POST['sinopsis'];
$status    = 'up coming';

$posterName = $_FILES['poster']['name'];
$posterTmp  = $_FILES['poster']['tmp_name'];
$posterDir  = "uploads/";
$posterPath = $posterDir . basename($posterName);

if (move_uploaded_file($posterTmp, $posterPath)) {
    $sql = "INSERT INTO film (nama_film, genre, sutradara, durasi, poster, sinopsis, status) VALUES ('$nama_film','$genre','$sutradara','$durasi','$posterName','$sinopsis','$status')";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        header("Location: index.php?tambah=sukses");
        exit;
    } else {
        unlink($posterPath);
        header("Location: index.php?tambah=gagal");
        exit;
    }
} else {
    header("Location: index.php?tambah=gagal_upload");
    exit;
}
?>