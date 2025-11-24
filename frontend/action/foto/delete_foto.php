<?php
session_start();
include '../../../config/connection.php';

header('Content-Type: application/json');

$userID = $_SESSION['UserID'] ?? null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid method"]);
    exit;
}

$fotoID = $_POST['fotoID'] ?? null;

if (!$fotoID || !$userID) {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

// Cek apakah foto milik user
$qCheck = "SELECT userID, lokasi_file FROM foto WHERE fotoID = '$fotoID'";
$res = mysqli_query($connect, $qCheck);
if (mysqli_num_rows($res) == 0) {
    echo json_encode(["status" => "error", "message" => "Foto tidak ditemukan"]);
    exit;
}
$data = mysqli_fetch_object($res);

if ($data->userID != $userID) {
    echo json_encode(["status" => "error", "message" => "Anda hanya dapat menghapus foto Anda sendiri"]);
    exit;
}

// Hapus komentar dan like
mysqli_query($connect, "DELETE FROM komentarfoto WHERE fotoID = '$fotoID'");
mysqli_query($connect, "DELETE FROM likefoto WHERE fotoID = '$fotoID'");

// Hapus record foto
if (mysqli_query($connect, "DELETE FROM foto WHERE fotoID = '$fotoID'")) {
    $filePath = "../../../storages/foto/" . $data->lokasi_file;
    if (file_exists($filePath)) unlink($filePath);

    echo json_encode(["status" => "success", "message" => "Foto berhasil dihapus"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menghapus foto"]);
}
