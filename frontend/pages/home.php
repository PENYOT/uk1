<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../../config/connection.php';

$isLoggedIn = isset($_SESSION['UserID']);
$userID = $isLoggedIn ? $_SESSION['UserID'] : null;
?>

<main class="main">

    <!-- Hero Section -->
    <section id="hero"
        class="d-flex align-items-center justify-content-center text-center text-white"
        style="
        height: calc(100vh - 80px);
        background: linear-gradient(135deg, #3a0ca3, #4361ee, #4cc9f0, #ffffff);
        background-size: 300% 300%;
        animation: gradientFlow 12s ease infinite;
        padding: 0 20px;
        position: relative;
        overflow: hidden;
    ">

        <div class="container" style="max-width: 800px;">

            <!-- ICON -->
            <div class="mb-4">
                <img src="../../storages/Cuplikan_layar_2025-10-22_085141-removebg-preview.png"
                    alt="Icon"
                    style="
                    width: 120px; 
                    height: auto;
                    filter: drop-shadow(0 0 14px rgba(255,255,255,0.8));
                ">
            </div>

            <!-- HEADING -->
            <h1 class="fw-bold mb-3" style="font-size: 3rem;">
                Selamat Datang di <span class="text-warning">Galeri Karya</span>
            </h1>

            <!-- SUBTITLE -->
            <h4 class="fw-semibold mb-4" style="color: #f1f1f1;">
                Anas Adi Pratama
            </h4>

            <!-- DESCRIPTION -->
            <p class="mx-auto mb-5" style="max-width: 600px; font-size: 1.1rem; color: #e8e8e8;">
                Platform galeri digital tempat kamu bisa berbagi karya terbaikmu
                dan menemukan inspirasi dari kreator lain.
            </p>

            <!-- BUTTON -->
            <div>
                <?php if ($isLoggedIn): ?>
                    <a href="#"
                        class="btn btn-light me-3 px-4 py-2 fw-semibold shadow"
                        data-bs-toggle="modal"
                        data-bs-target="#uploadModal">
                        <i class="bi bi-upload me-1"></i> Bagikan Karyamu
                    </a>

                    <a href="#foto"
                        class="btn btn-outline-light px-4 py-2 fw-semibold">
                        <i class="bi bi-images me-1"></i> Jelajahi Galeri
                    </a>

                <?php else: ?>
                    <a href="../auth/login.php"
                        class="btn btn-outline-light me-3 px-4 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Upload
                    </a>

                    <a href="#foto"
                        class="btn btn-light px-4 py-2 fw-semibold shadow">
                        <i class="bi bi-images me-1"></i> Jelajahi Galeri
                    </a>

                <?php endif; ?>
            </div>

        </div>
    </section>

    <style>
        @keyframes gradientFlow {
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
    </style>



    <!-- ================= GALERI ================= -->
    <section id="foto" class="tab-content active container py-5">
        <h4 class="fw-bold text-center mb-4 text-dark">📸 Koleksi Foto</h4>

        <div class="gallery-grid">
            <?php
            $qFoto = "
                SELECT
                    f.fotoID, f.judulFoto, f.deskripsiFoto, f.tanggal_unggah, f.lokasi_file,
                    u.username, u.image,
                    COUNT(DISTINCT l.likeID) AS total_like,
                    COUNT(DISTINCT k.komentarID) AS total_komentar,
                    MAX(CASE WHEN l.userID = '$userID' THEN 1 ELSE 0 END) AS sudah_like
                FROM foto f
                JOIN users u ON f.userID = u.userID
                LEFT JOIN likefoto l ON f.fotoID = l.fotoID
                LEFT JOIN komentarfoto k ON f.fotoID = k.fotoID
                GROUP BY f.fotoID
                 ORDER BY f.tanggal_unggah DESC
            ";
            $resFoto = mysqli_query($connect, $qFoto);
            while ($foto = $resFoto->fetch_object()) {
                $likeClass = $foto->sudah_like ? 'liked' : '';
                $heartColor = $foto->sudah_like ? 'text-danger' : 'text-white';
            ?>
                <div class="gallery-item"
                    data-id="<?= $foto->fotoID ?>">

                    <div class="image-wrapper">
                        <img src="../../storages/foto/<?= htmlspecialchars($foto->lokasi_file) ?>"
                            alt="<?= htmlspecialchars($foto->judulFoto) ?>"
                            class="foto-click">
                    </div>

                    <div class="info-bar d-flex justify-content-around align-items-center py-2">
                        <div class="info-item like-btn <?= $likeClass ?>" data-id="<?= $foto->fotoID ?>">
                            <i class="bi bi-heart-fill <?= $heartColor ?>"></i>
                            <span class="like-count"><?= intval($foto->total_like) ?></span>
                        </div>
                        <div class="info-item text-dark comment-btn" data-id="<?= $foto->fotoID ?>">
                            <i class="bi bi-chat-dots"></i>
                            <span><?= intval($foto->total_komentar) ?></span>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- ================= ALBUM ================= -->
    <section id="album" class="container py-5">
        <h4 class="fw-bold text-center mb-4 text-dark">📁 Koleksi Album</h4>

        <div class="album-grid">
            <?php
            $qAlbum = "
                SELECT
                    a.albumID, a.namaAlbum, a.deskripsi, a.tanggalDibuat,
                    u.username, u.image,
                    COUNT(DISTINCT f.fotoID) AS total_foto,
                    (SELECT lokasi_file FROM foto WHERE albumID = a.albumID ORDER BY fotoID LIMIT 1) AS sample_foto
                FROM album a
                JOIN users u ON a.userID = u.userID
                LEFT JOIN foto f ON a.albumID = f.albumID
                GROUP BY a.albumID
                ORDER BY a.tanggalDibuat DESC
            ";
            $resAlbum = mysqli_query($connect, $qAlbum);
            while ($album = $resAlbum->fetch_object()) {
            ?>
                <div class="album-item"
                    data-id="<?= $album->albumID ?>"
                    onclick="openAlbumModal(<?= $album->albumID ?>)">

                    <div class="album-cover">
                        <?php if ($album->sample_foto): ?>
                            <img src="../../storages/foto/<?= htmlspecialchars($album->sample_foto) ?>"
                                alt="Sample Photo" class="album-sample-photo">
                        <?php else: ?>
                            <div class="album-icon">
                                <i class="bi bi-images"></i>
                            </div>
                        <?php endif; ?>
                        <div class="album-overlay">
                            <span class="album-count"><?= intval($album->total_foto) ?> Foto</span>
                        </div>
                    </div>

                    <div class="album-info">
                        <h6 class="album-title fw-bold text-dark mb-1"><?= htmlspecialchars($album->namaAlbum) ?></h6>
                        <p class="album-desc text-muted small mb-2"><?= htmlspecialchars($album->deskripsi) ?></p>
                        <div class="album-meta d-flex align-items-center">
                            <img src="../../storages/users/<?= htmlspecialchars($album->image) ?>"
                                alt="Profile" class="album-profile rounded-circle me-2"
                                style="width: 24px; height: 24px; object-fit: cover;">
                            <small class="text-muted"><?= htmlspecialchars($album->username) ?></small>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- MODAL DETAIL FOTO -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-white rounded-4 overflow-hidden">
                <div class="modal-body p-0" id="detail-content">
                    <div class="text-center text-muted py-5">Memuat foto...</div>
                </div>
            </div>
        </div>
    </div>



    <!-- MODAL DETAIL ALBUM -->
    <div class="modal fade" id="albumModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-white rounded-4 overflow-hidden">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Detail Album</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="album-content">
                    <div class="text-center text-muted py-5">Memuat album...</div>
                </div>
            </div>
        </div>
    </div>


    <!-- STYLE -->
    <style>
        @keyframes gradientFlow {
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

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .gallery-item {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            transition: .3s;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .gallery-item:hover {
            transform: translateY(-6px);
        }

        .image-wrapper {
            background: #000;
            aspect-ratio: 1/1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .info-bar {
            background: #007bff;
            color: white;
            font-size: 14px;
        }

        .like-btn i {
            cursor: pointer;
            transition: .2s;
        }

        .like-btn.liked i {
            color: red !important;
        }

        .album-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .album-item {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            transition: .3s;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .album-item:hover {
            transform: translateY(-6px);
        }

        .album-cover {
            position: relative;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .album-icon {
            font-size: 3rem;
            color: white;
            opacity: 0.8;
        }

        .album-overlay {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
        }

        .album-info {
            padding: 16px;
        }

        .album-title {
            font-size: 1.1rem;
        }

        .album-desc {
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .album-meta img {
            border: 2px solid #e9ecef;
        }

        .album-sample-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>

    <script>
        // Klik foto → buka modal dan load detail
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".foto-click").forEach(img => {
                img.addEventListener("click", function() {
                    const fotoID = this.closest(".gallery-item").dataset.id;
                    const modalBody = document.getElementById("detail-content");
                    modalBody.innerHTML = "<div class='text-center text-muted py-5'>Memuat foto...</div>";

                    fetch("../action/foto/detail.php?fotoID=" + fotoID)
                        .then(r => r.text())
                        .then(html => {
                            modalBody.innerHTML = html;
                        })
                        .catch(() => {
                            modalBody.innerHTML = "<div class='text-center text-danger py-5'>Gagal memuat detail foto.</div>";
                        });

                    new bootstrap.Modal(document.getElementById('detailModal')).show();
                });
            });

            // Like Foto
            const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
            document.querySelectorAll('.like-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation(); // agar tidak buka modal

                    if (!isLoggedIn) {
                        alert('Silakan login untuk menyukai foto.');
                        return;
                    }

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
        });

        document.addEventListener("submit", function(e) {
            if (e.target.id === "formKomentar") {
                e.preventDefault();
                const formData = new FormData(e.target);
                fetch("../action/foto/komentar.php", {
                        method: "POST",
                        body: formData
                    })
                    .then(r => r.json())
                    .then(res => {
                        if (res.status === "success") {
                            const fotoID = document.getElementById("modal-fotoid").value;
                            fetch("../action/foto/komentar.php?fotoID=" + fotoID)
                                .then(r => r.text())
                                .then(html => document.getElementById("modal-komentar").innerHTML = html);
                            e.target.reset();
                        } else {
                            alert(res.message);
                        }
                    });
            }
        });

        // Function to open album modal
        function openAlbumModal(albumID) {
            const modalBody = document.getElementById("album-content");
            modalBody.innerHTML = "<div class='text-center text-muted py-5'>Memuat album...</div>";

            fetch("../action/album/detail1.php?AlbumID=" + albumID)
                .then(r => r.text())
                .then(html => {
                    modalBody.innerHTML = html;
                })
                .catch(() => {
                    modalBody.innerHTML = "<div class='text-center text-danger py-5'>Gagal memuat album.</div>";
                });

            new bootstrap.Modal(document.getElementById('albumModal')).show();
        }
    </script>
</main>