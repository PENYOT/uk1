<?php
include '../../../config/connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $NamaAlbum = mysqli_real_escape_string($connect, $_POST['NamaAlbum']);
      $Deskripsi = mysqli_real_escape_string($connect, $_POST['Deskripsi']);
      $TanggalDibuat = mysqli_real_escape_string($connect, $_POST['TanggalDibuat']);
      $UserID = $_SESSION['UserID'] ?? 1; // fallback ke 1 kalau belum login

      $query = "INSERT INTO album (NamaAlbum, Deskripsi, TanggalDibuat, UserID) 
              VALUES ('$NamaAlbum', '$Deskripsi', '$TanggalDibuat', '$UserID')";

      if (mysqli_query($connect, $query)) {
            header("Location: ../../pages/akun.php#album?success=1");
            exit;
      } else {
            echo "<script>alert('Gagal menyimpan album!');window.history.back();</script>";
      }
}
