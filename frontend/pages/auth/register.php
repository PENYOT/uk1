<?php
session_start();
if (isset($_SESSION['email'])) {
    echo "
    <script>
    alert('Anda harus logout dulu');
    window.location.href = '../index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | UK Galeri</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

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

        /* Card Glass Effect */
        .register-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            color: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 480px;
            transition: all 0.3s ease-in-out;
        }

        .register-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .register-card h2 {
            font-weight: bold;
            letter-spacing: 1px;
        }

        .input-box {
            position: relative;
            margin-bottom: 20px;
        }

        .input-box input,
        .input-box textarea,
        .input-box input[type="file"] {
            width: 100%;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 10px;
            color: #fff;
            padding: 10px 40px 10px 15px;
            outline: none;
        }

        .input-box textarea {
            resize: none;
            min-height: 80px;
        }

        .input-box label {
            position: absolute;
            top: 10px;
            left: 15px;
            color: rgba(255, 255, 255, 0.7);
            pointer-events: none;
            transition: 0.3s;
        }

        .input-box input:focus~label,
        .input-box input:valid~label,
        .input-box textarea:focus~label,
        .input-box textarea:valid~label {
            top: -10px;
            left: 10px;
            font-size: 0.8rem;
            color: #ffd43b;
            background: rgba(0, 0, 0, 0.2);
            padding: 0 5px;
            border-radius: 5px;
        }

        .input-box .icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.2rem;
        }

        .btn-register {
            background: linear-gradient(45deg, #0d6efd, #6610f2);
            border: none;
            border-radius: 10px;
            padding: 10px;
            font-weight: 600;
            color: #fff;
            transition: 0.3s;
            width: 100%;
        }

        .btn-register:hover {
            background: linear-gradient(45deg, #6610f2, #0d6efd);
            transform: scale(1.05);
        }

        .register-link {
            margin-top: 15px;
            color: rgba(255, 255, 255, 0.8);
        }

        .register-link a {
            color: #ffd43b;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="register-card">
        <h2 class="text-center mb-4">Register Akun Baru</h2>

        <form action="register_action.php" method="post" enctype="multipart/form-data">
            <div class="input-box">
                <span class="icon"><ion-icon name="person"></ion-icon></span>
                <input type="text" name="nama_lengkap" required>
                <label>Nama Lengkap</label>
            </div>

            <div class="input-box">
                <span class="icon"><ion-icon name="at-circle"></ion-icon></span>
                <input type="text" name="username" required>
                <label>Username</label>
            </div>

            <div class="input-box">
                <span class="icon"><ion-icon name="mail"></ion-icon></span>
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <div class="input-box">
                <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <div class="input-box">
                <textarea name="alamat" required></textarea>
                <label>Alamat Lengkap</label>
            </div>

            <div class="input-box">
                <label for="image">Foto Profil</label><br><br>
                <input type="file" name="image" id="image" accept="image/*" required>
            </div>

            <button type="submit" class="btn-register mt-3">Daftar Sekarang</button>

            <div class="register-link text-center">
                <p class="mt-3">Sudah punya akun? <a href="login.php">Login</a></p>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>