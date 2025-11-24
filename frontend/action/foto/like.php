<?php
session_start();
include '../../../config/connection.php';

if (!isset($_SESSION['UserID'])) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit;
}

$userID = $_SESSION['UserID'];
$fotoID = $_POST['fotoID'] ?? null;

if (!$fotoID) {
    echo json_encode(["status" => "error", "message" => "No fotoID"]);
    exit;
}

// cek apakah user sudah like
$qCheck = mysqli_query($connect, "SELECT * FROM likefoto WHERE fotoID='$fotoID' AND userID='$userID'");
if (mysqli_num_rows($qCheck) > 0) {
    // sudah like → hapus (unlike)
    mysqli_query($connect, "DELETE FROM likefoto WHERE fotoID='$fotoID' AND userID='$userID'");
    $status = 'unliked';
} else {
    // belum like → tambahkan
    mysqli_query($connect, "INSERT INTO likefoto (fotoID, userID) VALUES ('$fotoID', '$userID')");
    $status = 'liked';
}

// hitung total like terbaru
$qTotal = mysqli_query($connect, "SELECT COUNT(*) AS total_like FROM likefoto WHERE fotoID='$fotoID'");
$total = mysqli_fetch_assoc($qTotal)['total_like'];

echo json_encode(["status" => $status, "total_like" => $total]);
?>
