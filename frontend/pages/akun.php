<?php
include '../partials/header.php';
include '../partials/navbar.php';
include '../../config/connection.php';

if (!isset($_SESSION['UserID'])) {
  header("Location: ../auth/login.php");
  exit;
}

$userID = $_SESSION['UserID'];

if (isset($_GET['update_counts'])) {
  $totalPost = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM foto WHERE userID = '$userID'"))['c'] ?? 0;
  $totalLike = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM likefoto l JOIN foto f ON l.fotoID = f.fotoID WHERE f.userID = '$userID'"))['c'] ?? 0;
  $totalAlbum = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM album WHERE UserID = '$userID'"))['c'] ?? 0;
  $totalComment = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM komentarfoto k JOIN foto f ON k.fotoID = f.fotoID WHERE f.userID = '$userID'"))['c'] ?? 0;
  echo json_encode(['totalPost' => $totalPost, 'totalLike' => $totalLike, 'totalAlbum' => $totalAlbum, 'totalComment' => $totalComment]);
  exit;
}

$qHome = "SELECT * FROM users WHERE UserID = '$userID'";
$resHome = mysqli_query($connect, $qHome) or die(mysqli_error($connect));
$item = $resHome->fetch_object();
?>

<main class="main">

  <!-- HERO -->
  <section id="hero" class="hero d-flex align-items-center justify-content-center text-center text-white py-5"
    style="background: linear-gradient(135deg, #012a63 0%, #0268c1 50%, #4eb5ff 100%);">
    <div class="container">
      <h2 class="fw-bold mb-3">
        Selamat Datang, <span class="border-bottom border-light pb-1"><?= htmlspecialchars($item->NamaLengkap) ?></span>
      </h2>
      <p class="lead mb-4">Bagikan momen terbaikmu dan jelajahi koleksi fotomu.</p>

      <?php
      $totalPost = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM foto WHERE userID = '$userID'"))['c'] ?? 0;
      $totalLike = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM likefoto l JOIN foto f ON l.fotoID = f.fotoID WHERE f.userID = '$userID'"))['c'] ?? 0;
      $totalAlbum = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM album WHERE UserID = '$userID'"))['c'] ?? 0;
      $totalComment = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM komentarfoto k JOIN foto f ON k.fotoID = f.fotoID WHERE f.userID = '$userID'"))['c'] ?? 0;
      ?>

      <div class="d-flex flex-wrap justify-content-center gap-4 text-center">
        <div>
          <h3 class="fw-bold text-light mb-0"><?= $totalPost ?></h3><small>Postingan</small>
        </div>
        <div>
          <h3 class="fw-bold text-light mb-0"><?= $totalLike ?></h3><small>Suka</small>
        </div>
        <div>
          <h3 class="fw-bold text-light mb-0"><?= $totalAlbum ?></h3><small>Album</small>
        </div>
        <div>
          <h3 class="fw-bold text-light mb-0"><?= $totalComment ?></h3><small>Komentar</small>
        </div>
      </div>

      <div class="text-center my-5">
        <button class="btn btn-primary btn-lg rounded-pill shadow upload-btn me-3" id="openUploadModal">
          <i class="bi bi-cloud-arrow-up-fill me-2"></i> Upload Foto
        </button>
        <button class="btn btn-outline-primary btn-lg rounded-pill shadow album-btn" id="openAlbumModal">
          <i class="bi bi-folder-plus me-2"></i> Buat Album
        </button>
      </div>
    </div>
  </section>

  <!-- TABS -->
  <section class="tabs-navigation container text-center mt-5">
    <div class="d-flex justify-content-center flex-wrap gap-3">
      <button class="tab-btn active" data-tab="foto"><i class="bi bi-image"></i> Foto</button>
      <button class="tab-btn" data-tab="album"><i class="bi bi-collection"></i> Album</button>
      <button class="tab-btn" data-tab="upload"><i class="bi bi-upload"></i> Upload Foto</button>
      <button class="tab-btn" data-tab="buat-album"><i class="bi bi-folder-plus"></i> Buat Album</button>
    </div>
  </section>

  <!-- GALERI -->
  <section id="foto" class="tab-content active container py-5">
    <h4 class="fw-bold text-white text-center mb-4">📸 Koleksi Foto</h4>

    <div class="gallery-grid">
      <?php
      $qFoto = "
        SELECT f.fotoID, f.judulFoto, f.deskripsiFoto, f.tanggal_unggah, f.lokasi_file,
        COUNT(DISTINCT l.likeID) AS total_like,
        COUNT(DISTINCT k.komentarID) AS total_komentar
        FROM foto f
        LEFT JOIN likefoto l ON f.fotoID = l.fotoID
        LEFT JOIN komentarfoto k ON f.fotoID = k.fotoID
        WHERE f.userID = '$userID'
        GROUP BY f.fotoID
          ORDER BY f.tanggal_unggah DESC
      ";
      $resFoto = mysqli_query($connect, $qFoto);
      while ($foto = $resFoto->fetch_object()) { ?>
        <div class="gallery-item" data-id="<?= $foto->fotoID ?>">
          <div class="image-wrapper">
            <img src="../../storages/foto/<?= htmlspecialchars($foto->lokasi_file) ?>"
              alt="<?= htmlspecialchars($foto->judulFoto) ?>"
              class="foto-click" data-id="<?= $foto->fotoID ?>">
          </div>
          <div class="info-bar d-flex justify-content-around align-items-center py-2">
            <div class="info-item text-danger like-btn" data-id="<?= $foto->fotoID ?>">
              <i class="bi bi-heart-fill me-1"></i><span class="like-count"><?= intval($foto->total_like) ?></span>
            </div>
            <div class="info-item text-secondary comment-btn" data-id="<?= $foto->fotoID ?>">
              <i class="bi bi-chat-dots me-1"></i><span><?= intval($foto->total_komentar) ?></span>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </section>

  <section id="album" class="tab-content container py-5" style="display:none;">
    <h4 class="fw-bold text-white text-center mb-4"><i class="bi bi-collection me-2"></i>Album Foto</h4>

    <div class="album-container">
      <?php
      $qAlbum = "SELECT * FROM album WHERE UserID = '$userID' ORDER BY AlbumID DESC";
      $resAlbum = mysqli_query($connect, $qAlbum);

      while ($album = mysqli_fetch_assoc($resAlbum)) {
        $albumID = $album['AlbumID'];
        $namaAlbum = htmlspecialchars($album['NamaAlbum']);
        $deskripsiAlbum = htmlspecialchars($album['Deskripsi'] ?? '');

        // Ambil foto album (maks 4)
        $qFoto = "SELECT * FROM foto WHERE AlbumID='$albumID' ORDER BY FotoID DESC LIMIT 4";
        $resFoto = mysqli_query($connect, $qFoto);
        $fotos = mysqli_fetch_all($resFoto, MYSQLI_ASSOC);

        // Hitung total foto
        $qCount = "SELECT COUNT(*) AS total FROM foto WHERE AlbumID='$albumID'";
        $totalFoto = mysqli_fetch_assoc(mysqli_query($connect, $qCount))['total'] ?? 0;
      ?>
        <div class="album-card" data-id="<?= $albumID ?>">
          <div class="album-photos">
            <?php
            foreach ($fotos as $index => $foto) {
              $imgPath = '../../storages/foto/' . htmlspecialchars($foto['lokasi_file']);
              $judul = htmlspecialchars($foto['JudulFoto'] ?? '');

              if ($index == 0) {
                echo "<div class='photo large'><img src='$imgPath' alt='$judul'></div>";
              } else {
                echo "<div class='photo small'><img src='$imgPath' alt='$judul'></div>";
              }
            }

            if ($totalFoto > 4) {
              $lebih = $totalFoto - 4;
              echo "<div class='overlay-text'>+$lebih</div>";
            }
            ?>
          </div>
          <div class="album-info text-dark">
            <h5 class="album-title"><?= $namaAlbum ?></h5>
            <p class="album-meta"><?= $totalFoto ?> Foto</p>
            <?php if (!empty($deskripsiAlbum)): ?>
              <p class="album-desc"><?= $deskripsiAlbum ?></p>
            <?php endif; ?>
          </div>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- MODAL DETAIL ALBUM (baru, full foto & stats) -->
  <div class="modal fade" id="albumModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="albumModalTitle" class="modal-title">Judul Album</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p id="albumModalDesc" class="text-muted mb-3"></p>

          <!-- total like & komentar keseluruhan -->
          <div class="d-flex justify-content-start gap-4 mb-3 text-secondary">
            <div><i class="bi bi-heart-fill text-danger"></i> <span id="albumTotalLike">0</span> suka</div>
            <div><i class="bi bi-chat-dots text-primary"></i> <span id="albumTotalComment">0</span> komentar</div>
          </div>

          <div id="albumModalGallery" class="album-gallery-grid"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ======================================= -->
  <!-- 📸 MODAL UPLOAD FOTO -->
  <!-- ======================================= -->
  <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg">
        <div class="modal-header bg-gradient text-white py-3 px-4">
          <h5 class="modal-title fw-bold"><i class="bi bi-upload me-2"></i>Unggah Foto Baru</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <form action="../action/foto/store.php" method="POST" enctype="multipart/form-data" id="formUploadFoto">
            <div class="row g-4">
              <div class="col-md-12">
                <label class="form-label fw-semibold">Judul Foto</label>
                <input type="text" name="judulFoto" class="form-control form-control-lg" required>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsiFoto" rows="3" class="form-control form-control-lg"></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Pilih Album</label>
                <select name="albumID" class="form-select form-select-lg" >
                  <option value="">-- Pilih Album --</option>
                  <?php
                  $qAlbum = "SELECT * FROM album WHERE UserID = '$userID'";
                  $resAlbum = mysqli_query($connect, $qAlbum);
                  while ($album = $resAlbum->fetch_object()) {
                    echo "<option value='{$album->AlbumID}'>{$album->NamaAlbum}</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Pilih Foto</label>
                <input type="file" name="lokasi_file" id="fotoInput" class="form-control form-control-lg" accept="image/*" required>
              </div>
              <div class="col-12 text-center">
                <img id="previewFoto" class="img-fluid rounded-4 shadow mt-3" style="display:none; max-height:300px; border:2px solid #ddd;" alt="Preview Foto">
              </div>
            </div>

            <div class="text-end mt-4">
              <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill fw-semibold shadow">
                <i class="bi bi-send me-1"></i> Upload Sekarang
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- ======================================= -->
  <!-- 🗂️ MODAL BUAT ALBUM -->
  <!-- ======================================= -->
  <div class="modal fade" id="albumModalCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg">
        <div class="modal-header bg-gradient text-white py-3 px-4">
          <h5 class="modal-title fw-bold"><i class="bi bi-folder-plus me-2"></i>Buat Album Baru</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <form action="../action/album/store.php" method="POST" id="formAlbum">
            <div class="row g-4">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Album</label>
                <input type="text" name="NamaAlbum" class="form-control form-control-lg" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Dibuat</label>
                <input type="date" name="TanggalDibuat" id="tanggalDibuat" class="form-control form-control-lg" readonly required>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="Deskripsi" rows="3" class="form-control form-control-lg" placeholder="Ceritakan tentang album ini..."></textarea>
              </div>
            </div>

            <div class="text-end mt-4">
              <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill fw-semibold shadow">
                <i class="bi bi-send me-1"></i> Simpan Album
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>




  <!-- Modal Detail Foto -->
  <div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content bg-white text-dark rounded-4 shadow-lg">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold">Detail Foto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="detail-content">
          <div class="text-center text-muted">Memuat...</div>
        </div>
      </div>
    </div>
  </div>

</main>

<!-- STYLE -->
<style>
  body {
    background: linear-gradient(180deg, #05B1FA 0%, #05B1FA 60%, #4eb5ff 100%);
    color: #fff;
  }

  /* ====== TABS ====== */
  .tab-btn {
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    border: none;
    border-radius: 30px;
    padding: 10px 20px;
    transition: 0.3s;
  }

  .tab-btn.active,
  .tab-btn:hover {
    background: #fff;
    color: #0268c1;
  }

  /* ====== GALERI FOTO ====== */
  .gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
  }

  .gallery-item {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    color: #000;
    transition: .3s;
    cursor: pointer;
  }

  .gallery-item:hover {
    transform: translateY(-8px);
  }

  .image-wrapper {
    height: 220px;
    overflow: hidden;
  }

  .image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .5s;
  }

  .image-wrapper:hover img {
    transform: scale(1.1);
  }

  .info-bar {
    background: #fff;
    font-size: 14px;
    border-top: 1px solid #eee;
  }

  /* ====== ALBUM ====== */
  .album-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 25px;
  }

  .album-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .album-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
  }

  .album-photos {
    display: grid;
    grid-template-columns: 2fr 1fr;
    grid-template-rows: 1fr 1fr;
    gap: 2px;
    height: 220px;
    position: relative;
  }

  .album-photos .photo {
    overflow: hidden;
  }

  .album-photos img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
  }

  .album-photos img:hover {
    transform: scale(1.05);
  }

  .photo.large {
    grid-row: span 2;
  }

  .overlay-text {
    position: absolute;
    right: 10px;
    bottom: 10px;
    background: rgba(0, 0, 0, 0.6);
    color: #fff;
    padding: 5px 10px;
    border-radius: 8px;
    font-weight: bold;
    font-size: 1.2rem;
  }

  .album-info {
    padding: 15px 20px;
    border-top: 1px solid #eee;
  }

  .album-title {
    font-weight: bold;
    font-size: 1.2rem;
    color: #333;
  }

  .album-meta {
    font-size: 0.9rem;
    color: #777;
  }

  .album-desc {
    font-size: 0.9rem;
    color: #555;
  }

  /* ====== DETAIL ALBUM MODAL ====== */
  .album-gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 16px;
    padding: 10px;
  }

  .photo-card {
    display: flex;
    flex-direction: column;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease;
  }

  .photo-card:hover {
    transform: scale(1.02);
  }

  .photo-card img {
    width: 100%;
    height: 280px;
    object-fit: contain;
    background: #000;
    display: block;
    cursor: pointer;
  }

  .photo-info {
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 8px 0;
    background: #fafafa;
    font-size: 14px;
    border-top: 1px solid #eee;
  }

  .photo-info span {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #444;
  }

  /* ====== FULLSCREEN VIEWER ====== */
  .fullscreen-viewer {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.95);
    justify-content: center;
    align-items: center;
    z-index: 2000;
  }

  .fullscreen-viewer.active {
    display: flex;
  }

  .fullscreen-viewer img {
    max-width: 90%;
    max-height: 90%;
    border-radius: 12px;
  }

  .modal-content {
    border-radius: 18px;
    overflow: hidden;
  }

  .modal-header {
    background: linear-gradient(135deg, #0268c1, #05B1FA);
    color: white;
  }

  .modal-header .btn-close {
    filter: brightness(0) invert(1);
  }

  .modal-body label {
    color: #333;
    font-weight: 600;
  }

  /* Tombol utama */
  .upload-btn {
    background: linear-gradient(135deg, #0084ff, #00bfff);
    border: none;
    transition: all 0.3s ease;
  }

  .upload-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 132, 255, 0.3);
  }

  .album-btn {
    border: 2px solid #00bfff;
    color: #00bfff;
    transition: all 0.3s ease;
  }

  .album-btn:hover {
    background: #00bfff;
    color: white;
    transform: scale(1.05);
  }

  /* Modal */
  .modal-content {
    border-radius: 20px;
    overflow: hidden;
  }

  .bg-gradient {
    background: linear-gradient(135deg, #007BFF, #00B4D8);
  }

  .modal-body label {
    color: #333;
  }

  .like-btn {
    cursor: pointer;
    user-select: none;
  }

  .like-btn i {
    transition: color 0.3s ease, transform 0.2s ease;
  }

  .like-btn.liked i {
    color: red !important;
    transform: scale(1.2);
  }

  .like-btn i.text-white {
    color: white !important;
  }
</style>

<!-- SCRIPT -->
<script>
  // Tabs
  const tabs = document.querySelectorAll(".tab-btn");
  const contents = document.querySelectorAll(".tab-content");
  tabs.forEach(btn => {
    btn.addEventListener("click", () => {
      tabs.forEach(b => b.classList.remove("active"));
      contents.forEach(c => c.style.display = "none");
      btn.classList.add("active");
      document.getElementById(btn.dataset.tab).style.display = "block";
    });
  });

  // Like Foto
  document.querySelectorAll('.like-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.stopPropagation(); // agar tidak buka modal

      const fotoID = this.dataset.id;
      const icon = this.querySelector('i');
      const countEl = this.querySelector('.like-count');

      fetch('../action/foto/like.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: 'fotoID=' + encodeURIComponent(fotoID)
        })
        .then(res => res.json())
        .then(data => {
          if (data.status === 'liked') {
            // sudah like → merah
            this.classList.add('liked');
            icon.classList.add('text-danger');
            icon.classList.remove('text-white');
          } else if (data.status === 'unliked') {
            // batal like → putih lagi
            this.classList.remove('liked');
            icon.classList.remove('text-danger');
            icon.classList.add('text-white');
          }

          countEl.textContent = data.total_like;
        })
        .catch(err => console.error('Error:', err));
    });
  });

  // Modal Detail Foto
  document.querySelectorAll('.image-wrapper img, .comment-btn').forEach(img => {
    img.addEventListener('click', function() {
      const fotoID = this.closest('.gallery-item').querySelector('.like-btn').dataset.id;
      const modalBody = document.getElementById('detail-content');
      modalBody.innerHTML = "<div class='text-center text-muted'>Memuat...</div>";
      fetch('../action/foto/detail.php?fotoID=' + fotoID)
        .then(res => res.text())
        .then(html => modalBody.innerHTML = html);
      new bootstrap.Modal(document.getElementById('detailModal')).show();
    });
  });

  // Modal Detail Album
  document.querySelectorAll('.album-card').forEach(card => {
    card.addEventListener('click', function() {
      const albumID = this.dataset.id;
      const modalTitle = document.getElementById('albumModalTitle');
      const modalDesc = document.getElementById('albumModalDesc');
      const modalGallery = document.getElementById('albumModalGallery');
      const totalLikeEl = document.getElementById('albumTotalLike');
      const totalCommentEl = document.getElementById('albumTotalComment');

      modalTitle.textContent = "Memuat...";
      modalDesc.textContent = "";
      modalGallery.innerHTML = "<div class='text-center text-muted py-4'>Memuat foto...</div>";

      fetch(`../action/album/detail.php?AlbumID=${albumID}`)
        .then(res => res.json())
        .then(data => {
          modalTitle.textContent = data.NamaAlbum || "Tanpa Judul";
          modalDesc.textContent = data.Deskripsi || "(Tidak ada deskripsi)";
          totalLikeEl.textContent = data.total_like || 0;
          totalCommentEl.textContent = data.total_komentar || 0;

          modalGallery.innerHTML = data.foto.map(f => `
            <div class="photo-card">
              <img src='../../storages/foto/${f.lokasi_file}' alt='${f.judul}' loading="lazy" class="album-photo">
              <div class="photo-info">
                <span><i class="bi bi-heart-fill text-danger"></i> ${f.total_like}</span>
                <span><i class="bi bi-chat-dots text-primary"></i> ${f.total_komentar}</span>
              </div>
            </div>
          `).join('');

          // Tambahkan event klik foto → fullscreen
          setTimeout(() => {
            document.querySelectorAll('.album-photo').forEach(img => {
              img.addEventListener('click', () => openFullscreen(img.src));
            });
          }, 200);
        })
        .catch(() => {
          modalGallery.innerHTML = "<div class='text-center text-danger'>Gagal memuat foto.</div>";
        });

      new bootstrap.Modal(document.getElementById('albumModal')).show();
    });
  });

  // ===== Fullscreen Viewer =====
  const viewer = document.createElement('div');
  viewer.className = 'fullscreen-viewer';
  viewer.innerHTML = "<img src=''>";
  document.body.appendChild(viewer);

  function openFullscreen(src) {
    viewer.querySelector('img').src = src;
    viewer.classList.add('active');
  }

  viewer.addEventListener('click', () => viewer.classList.remove('active'));

  // === Tombol buka modal upload & buat album ===
  document.querySelector('[data-tab="upload"]').addEventListener('click', function() {
    const modal = new bootstrap.Modal(document.getElementById('uploadModal'));
    modal.show();
  });

  document.querySelector('[data-tab="buat-album"]').addEventListener('click', function() {
    const modal = new bootstrap.Modal(document.getElementById('albumModalCreate'));
    // Set tanggal otomatis saat modal dibuka
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggalDibuat').value = today;
    modal.show();
  });

  // === Buka Modal ===
  document.getElementById('openUploadModal').addEventListener('click', () => {
    new bootstrap.Modal(document.getElementById('uploadModal')).show();
  });

  document.getElementById('openAlbumModal').addEventListener('click', () => {
    const modal = new bootstrap.Modal(document.getElementById('albumModalCreate'));
    // Set tanggal otomatis saat modal dibuka
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggalDibuat').value = today;
    modal.show();
  });

  // === Preview Foto Otomatis ===
  document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('previewFoto');
    if (file) {
      const reader = new FileReader();
      reader.onload = ev => {
        preview.src = ev.target.result;
        preview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    }
  });

  // === Update counts after upload ===
  function updateCounts() {
    fetch('akun.php?update_counts=1')
      .then(res => res.json())
      .then(data => {
        document.querySelector('.text-center h3:nth-child(1)').textContent = data.totalPost;
        document.querySelector('.text-center h3:nth-child(2)').textContent = data.totalLike;
        document.querySelector('.text-center h3:nth-child(3)').textContent = data.totalAlbum;
        document.querySelector('.text-center h3:nth-child(4)').textContent = data.totalComment;
      });
  }

  // Update counts on page load and after actions
  updateCounts();

  // === Handle form submissions ===
  document.getElementById('formUploadFoto').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch(this.action, {
        method: 'POST',
        body: formData
      })
      .then(res => res.text())
      .then(data => {
        if (data.includes('berhasil')) {
          // Close modal and update counts
          bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
          updateCounts();
          // Optionally reload the page or update gallery
          location.reload();
        } else {
          alert('Upload gagal: ' + data);
        }
      })
      .catch(err => console.error('Error:', err));
  });

  document.getElementById('formAlbum').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch(this.action, {
        method: 'POST',
        body: formData
      })
      .then(res => {
        if (res.redirected) {
          // Close modal and update counts
          bootstrap.Modal.getInstance(document.getElementById('albumModalCreate')).hide();
          updateCounts();
          // Optionally reload the page or update album section
          location.reload();
        } else {
          return res.text();
        }
      })
      .then(data => {
        if (data && !data.includes('berhasil')) {
          alert('Gagal membuat album: ' + data);
        }
      })
      .catch(err => console.error('Error:', err));
  });
</script>




<?php
include '../partials/footer.php';
include '../partials/script.php';
?>