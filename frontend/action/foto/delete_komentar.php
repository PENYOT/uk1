<?php
session_start();
include '../../../config/connection.php';

header('Content-Type: application/json');

$userID = $_SESSION['UserID'] ?? null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid method"]);
    exit;
}

$komentarID = $_POST['komentarID'] ?? null;

if (!$komentarID || !$userID) {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

// Cek kepemilikan komentar
$qCheck = "SELECT userID FROM komentarfoto WHERE komentarID = '$komentarID'";
$res = mysqli_query($connect, $qCheck);

if (mysqli_num_rows($res) == 0) {
    echo json_encode(["status" => "error", "message" => "Komentar tidak ditemukan"]);
    exit;
}

$data = mysqli_fetch_object($res);
if ($data->userID != $userID) {
    echo json_encode(["status" => "error", "message" => "Anda hanya dapat menghapus komentar Anda sendiri"]);
    exit;
}

// Hapus komentar
if (mysqli_query($connect, "DELETE FROM komentarfoto WHERE komentarID = '$komentarID'")) {
    echo json_encode(["status" => "success", "message" => "Komentar berhasil dihapus"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menghapus komentar"]);
}
