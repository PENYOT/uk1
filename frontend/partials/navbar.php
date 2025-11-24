<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>

<body class="index-page">

  <!-- Header Navbar -->
  <header id="header" class="header d-flex align-items-center shadow-sm sticky-top"
    style="background: linear-gradient(90deg, #1b263b, #0d1b2a);">
    <div class="container-fluid d-flex align-items-center justify-content-between py-2">

      <!-- Logo -->
      <a href="../pages/index.php" class="logo d-flex align-items-center text-decoration-none">
        <i class="bi bi-camera fs-2 text-info me-2"></i>
        <h1 class="sitename mb-0 fw-bold text-light"
          style="letter-spacing: 1px; font-size: 1.6rem;">
          UK 1 — Public Gallery
        </h1>
      </a>

      <!-- Navigation -->
      <nav id="navmenu" class="navmenu">
        <ul class="d-flex align-items-center list-unstyled mb-0 gap-3">

          <li>
            <a href="../pages/index.php"
              class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
              Home
            </a>
          </li>

          <li>
            <a href="../pages/galeri.php"
              class="<?php echo (basename($_SERVER['PHP_SELF']) == 'galeri.php') ? 'active' : ''; ?>">
              Galeri
            </a>
          </li>

          <li>
            <a href="../pages/album.php"
              class="<?php echo (basename($_SERVER['PHP_SELF']) == 'album.php') ? 'active' : ''; ?>">
              Album
            </a>
          </li>

          <?php if (isset($_SESSION['UserID'])): ?>
            <!-- Jika Sudah Login -->
            <li class="dropdown">
              <a href="#" class="dropdown-toggle d-flex align-items-center gap-1 text-light"
                data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i>
                <?= htmlspecialchars($_SESSION['NamaLengkap']); ?>
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="../pages/akun.php">Profil Saya</a></li>
                <li><a class="dropdown-item text-danger" href="../pages/auth/logout.php">Logout</a></li>
              </ul>
            </li>

          <?php else: ?>
            <!-- Jika Belum Login -->
            <li>
              <a href="../pages/auth/login.php"
                class="<?php echo (basename($_SERVER['PHP_SELF']) == 'login.php') ? 'active' : ''; ?>">
                Login
              </a>
            </li>

            <li>
              <a href="../pages/auth/register.php"
                class="<?php echo (basename($_SERVER['PHP_SELF']) == 'register.php') ? 'active' : ''; ?>">
                Register
              </a>
            </li>
          <?php endif; ?>

        </ul>

        <!-- Mobile Toggle -->
        <i class="mobile-nav-toggle d-xl-none bi bi-list text-light"></i>
      </nav>
    </div>
  </header>

  <style>
    /* --- Navigation Styling --- */

    .navmenu a {
      color: #dce3f0;
      font-weight: 500;
      padding: 6px 12px;
      border-radius: 6px;
      transition: 0.3s;
    }

    .navmenu a:hover,
    .navmenu .active {
      background: #415a77;
      color: #ffffff !important;
    }

    .dropdown-menu {
      background: #1b263b;
      border-radius: 10px;
    }

    .dropdown-menu .dropdown-item {
      color: #dce3f0;
    }

    .dropdown-menu .dropdown-item:hover {
      background: #415a77;
      color: #fff;
    }

    /* Supaya navbar benar-benar menempel di atas saat discroll */
    #header {
      position: fixed !important;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 9999;
      /* supaya tidak tertutup elemen lain */
    }

    body {
      padding-top: 80px;
      /* sesuaikan tinggi navbar agar konten tidak tertutup */
    }

    /* Hilangkan margin bawaan body */
    body {
      margin: 0 !important;
      padding: 0 !important;
    }

    /* Pastikan navbar menempel */
    #header {
      margin: 0 !important;
      padding-top: 10px;
      padding-bottom: 10px;
    }

    /* Pastikan hero section langsung setelah navbar */
    #hero {
      margin-top: 0 !important;
      padding-top: 30px;
      /* optional, biar tidak terlalu rapat */
    }
  </style>