<?php
session_start();
include '../../../config/connection.php';

$email = $_POST['email'];
$password = $_POST['password'];

$q = "SELECT * FROM users WHERE email = '$email'";
$res = mysqli_query($connect, $q);

if (mysqli_num_rows($res) > 0) {
    $user = mysqli_fetch_assoc($res);

    // Jika password tidak di-hash, ubah perbandingan berikut:
    if ($password === $user['password'] || password_verify($password, $user['password'])) {
        $_SESSION['UserID'] = $user['UserID'];
        $_SESSION['NamaLengkap'] = $user['NamaLengkap'];
        $_SESSION['Email'] = $user['email'];
        $_SESSION['Username'] = $user['Username'];

        echo "<script>
            alert('Login berhasil! Selamat datang, {$user['NamaLengkap']}');
            window.location.href = '../index.php';
        </script>";
    } else {
        echo "<script>
            alert('Password salah!');
            window.location.href = 'login.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Email tidak ditemukan!');
        window.location.href = 'login.php';
    </script>";
}
