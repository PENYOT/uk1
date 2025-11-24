<?php
include '../../../config/connection.php';

$judul = $_POST['judulFoto'];
$deskripsi = $_POST['deskripsiFoto'];
$tanggal = gmdate('Y-m-d H:i:s'); // otomatis menggunakan waktu dunia (GMT)
$albumID = !empty($_POST['albumID']) ? $_POST['albumID'] : 'NULL'; // handle jika kosong
session_start();
$userID = $_SESSION['UserID'] ?? 1; // fallback ke 1 kalau belum login

// Get file extension and create new filename with .png extension
$originalName = $_FILES['lokasi_file']['name'];
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$lokasi = time() . '_' . pathinfo($originalName, PATHINFO_FILENAME) . '.png';
$tmp = $_FILES['lokasi_file']['tmp_name'];

$folder = "../../../storages/foto/";
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$target = $folder . basename($lokasi);

// Convert image to PNG if it's not already PNG
if ($extension !== 'png') {
    // Load the image based on its type
    switch ($extension) {
        case 'jpg':
        case 'jpeg':
            $image = imagecreatefromjpeg($tmp);
            break;
        case 'gif':
            $image = imagecreatefromgif($tmp);
            break;
        case 'webp':
            $image = imagecreatefromwebp($tmp);
            break;
        default:
            $image = false;
            break;
    }

    if ($image !== false) {
        // Save as PNG
        imagepng($image, $target);
        imagedestroy($image);
    } else {
        // If conversion fails, move original file
        move_uploaded_file($tmp, $target);
    }
} else {
    // If already PNG, just move the file
    move_uploaded_file($tmp, $target);
}

if (file_exists($target)) {
    $q = "INSERT INTO foto (judulFoto, deskripsiFoto, tanggal_unggah, lokasi_file, albumID, userID)
          VALUES ('$judul', '$deskripsi', '$tanggal', '$lokasi', $albumID, '$userID')";
    if (mysqli_query($connect, $q)) {
        echo json_encode(["status" => "success", "message" => "Foto berhasil diunggah"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menyimpan data foto: " . mysqli_error($connect)]);
    }
    exit;
} else {
    echo json_encode(["status" => "error", "message" => "Upload gagal. Pastikan folder 'storages/foto' memiliki izin tulis (write permission)."]);
}
