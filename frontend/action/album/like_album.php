<?php
include '../../../config/connection.php';
session_start();

if (!isset($_SESSION['UserID'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login untuk menyukai album']);
    exit;
}

$userID = $_SESSION['UserID'];
$albumID = $_POST['AlbumID'] ?? null;

if (!$albumID) {
    echo json_encode(['success' => false, 'message' => 'Album tidak ditemukan']);
    exit;
}

// Cek apakah sudah like
$check = mysqli_query($connect, "SELECT * FROM album_like WHERE UserID='$userID' AND AlbumID='$albumID'");
if (mysqli_num_rows($check) > 0) {
    // Jika sudah like → hapus
    mysqli_query($connect, "DELETE FROM album_like WHERE UserID='$userID' AND AlbumID='$albumID'");
    $liked = false;
} else {
    // Jika belum → tambahkan
    mysqli_query($connect, "INSERT INTO album_like (AlbumID, UserID, created_at) VALUES ('$albumID','$userID',NOW())");
    $liked = true;
}

// Hitung total like baru
$count = mysqli_fetch_object(mysqli_query($connect, "SELECT COUNT(*) AS total FROM album_like WHERE AlbumID='$albumID'"))->total ?? 0;

echo json_encode([
    'success' => true,
    'liked' => $liked,
    'total_like' => $count
]);
?>
