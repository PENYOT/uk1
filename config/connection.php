<?php
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbName = "uk_galeri";

    // membuat koneksi ke database
    $connect = mysqli_connect($host, $username, $password, $dbName);

    // cek apakah koneksi berhasil 
    if (!$connect) {
        echo "Database gagal tersambung";
    }
?>
