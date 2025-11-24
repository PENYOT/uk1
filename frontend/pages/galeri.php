<?php
include '../partials/header.php';
include '../partials/navbar.php';

$isLoggedIn = isset($_SESSION['UserID']);
$userID = $isLoggedIn ? $_SESSION['UserID'] : null;
?>

<main class="main" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">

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

<!-- ================== STYLE ================== -->
<style>
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .gallery-item {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    .gallery-item:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .image-wrapper {
        background: #000;
        aspect-ratio: 1/1;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.5s ease;
    }

    .gallery-item:hover .image-wrapper img {
        transform: scale(1.1);
        filter: brightness(1.1);
    }

    .info-bar {
        background: #e65af3ff;
        color: white;
        font-size: 14px;
        padding: 12px 0;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 5px;
        transition: 0.2s;
    }

    .like-btn.liked i {
        color: red !important;
    }

    /* --- Fade-in + Zoom Animation --- */
    .custom-modal .modal-dialog {
        transform: scale(0.85);
        opacity: 0;
        transition: all 0.35s ease;
    }

    .custom-modal.show .modal-dialog {
        transform: scale(1);
        opacity: 1;
    }

    /* --- Dark overlay lembut --- */
    .modal-backdrop.show {
        opacity: 0.8 !important;
        background: rgba(0, 0, 0, 0.8) !important;
    }

    /* Animasi gambar */
    .modal-photo {
        animation: fadeZoomIn 0.5s ease;
    }

    @keyframes fadeZoomIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>


<script>
    // Klik foto → buka modal detail
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".foto-click").forEach(img => {
            img.addEventListener("click", function(e) {
                e.preventDefault();
                e.stopPropagation();

                const parent = this.closest(".gallery-item");
                if (!parent) return;

                // Load detail content via AJAX
                const fotoID = this.dataset.id;
                fetch("../action/foto/detail.php?fotoID=" + fotoID)
                    .then(r => r.text())
                    .then(html => {
                        document.getElementById("detail-content").innerHTML = html;
                        new bootstrap.Modal(document.getElementById('detailModal')).show();
                    })
                    .catch(err => {
                        console.error("Error loading photo detail:", err);
                        document.getElementById("detail-content").innerHTML = "<div class='text-center text-danger'>Gagal memuat detail foto</div>";
                    });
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
</script>

<?php include '../partials/footer.php';
include '../partials/script.php'; ?>