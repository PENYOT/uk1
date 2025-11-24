<?php
include '../../../config/connection.php'; // sesuaikan path ke file koneksi kamu

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = mysqli_real_escape_string($connect, $_POST['nama_lengkap']);
  $username = mysqli_real_escape_string($connect, $_POST['username']);
  $email = mysqli_real_escape_string($connect, $_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $alamat = mysqli_real_escape_string($connect, $_POST['alamat']);

  // upload foto
  $target_dir = "../../../storages/users/";
  $image_name = basename($_FILES["image"]["name"]);
  $target_file = $target_dir . $image_name;
  move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $query = "INSERT INTO users (NamaLengkap, Username, Email, Password, Alamat, Image) VALUES ('$nama', '$username', '$email', '$password', '$alamat', '$image_name')";

  if (mysqli_query($connect, $query)) {
    echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location.href='login.php';
              </script>";
  } else {
    echo "<script>
                alert('Terjadi kesalahan saat registrasi.');
                window.history.back();
              </script>";
  }
}
