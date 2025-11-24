<?php
session_start();
if (isset($_SESSION['UserID'])) {
  header("Location: ../home.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login | UK Galeri</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom Style -->
  <style>
    /* Background gradient RGB berjalan */
    body {
      height: 100vh;
      background: linear-gradient(-45deg, #0d6efd, #6610f2, #6f42c1, #20c997);
      background-size: 400% 400%;
      animation: gradientMove 10s ease infinite;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
    }

    @keyframes gradientMove {
      0% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }

      100% {
        background-position: 0% 50%;
      }
    }

    /* Card Style */
    .login-card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      padding: 40px;
      color: #fff;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease-in-out;
      width: 100%;
      max-width: 400px;
    }

    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
    }

    .login-card h2 {
      font-weight: bold;
      letter-spacing: 1px;
    }

    .form-control {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      border-radius: 10px;
      color: #fff;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .btn-login {
      background: linear-gradient(45deg, #0d6efd, #6610f2);
      border: none;
      transition: 0.3s;
      border-radius: 10px;
    }

    .btn-login:hover {
      background: linear-gradient(45deg, #6610f2, #0d6efd);
      transform: scale(1.05);
    }

    .text-small {
      font-size: 0.9rem;
      color: rgba(255, 255, 255, 0.8);
    }

    a {
      color: #fff;
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="login-card text-center">
    <h2 class="mb-4">Login ke <span class="text-warning">UK Galeri</span></h2>
    <form action="login_action.php" method="POST">
      <div class="mb-3 text-start">
        <label for="email" class="form-label fw-semibold">Email</label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan email" required>
      </div>
      <div class="mb-4 text-start">
        <label for="password" class="form-label fw-semibold">Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn btn-login w-100 py-2 fw-semibold text-white">Login</button>
    </form>

    <p class="mt-3 text-small">
      Belum punya akun? <a href="register.php">Daftar Sekarang</a>
    </p>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>