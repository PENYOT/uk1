<?php
include '../../../config/connection.php';

$albumID = intval($_GET['AlbumID'] ?? 0);

// Ambil data album
$qAlbum = mysqli_query($connect, "SELECT * FROM album WHERE AlbumID = $albumID");
$album = mysqli_fetch_assoc($qAlbum);

if (!$album) {
    echo json_encode(["error" => "Album tidak ditemukan"]);
    exit;
}

// Ambil daftar foto beserta total like & komentar per foto
$qFoto = mysqli_query($connect, "
  SELECT 
    f.FotoID,
    f.JudulFoto AS judul,
    f.lokasi_file,
    (SELECT COUNT(*) FROM likefoto WHERE FotoID = f.FotoID) AS total_like,
    (SELECT COUNT(*) FROM komentarfoto WHERE FotoID = f.FotoID) AS total_komentar
  FROM foto f
  WHERE f.AlbumID = $albumID
  ORDER BY f.FotoID DESC
");

// Kumpulkan semua foto
$fotos = [];
$totalLike = 0;
$totalKomen = 0;

while ($f = mysqli_fetch_assoc($qFoto)) {
    $fotos[] = $f;
    $totalLike += intval($f['total_like']);
    $totalKomen += intval($f['total_komentar']);
}

// Kirim JSON
echo json_encode([
    "NamaAlbum" => $album['NamaAlbum'],
    "Deskripsi" => $album['Deskripsi'],
    "total_like" => $totalLike,
    "total_komentar" => $totalKomen,
    "foto" => $fotos
]);
