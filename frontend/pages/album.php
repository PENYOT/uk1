<?php
include '../partials/header.php';
include '../partials/navbar.php';
?>


<section id="album" class="tab-content container py-5" style="display:block;">
    <h4 class="fw-bold text-white text-center mb-4">
        <i class="bi bi-collection me-2"></i>Album Foto
    </h4>

    <div class="album-container">
        <?php
        $qAlbum = "SELECT * FROM album ORDER BY AlbumID DESC";
        $resAlbum = mysqli_query($connect, $qAlbum);

        while ($album = mysqli_fetch_object($resAlbum)):
            $albumID = $album->AlbumID;
            $qFoto = "SELECT * FROM foto WHERE AlbumID = '$albumID' ORDER BY FotoID DESC LIMIT 4";
            $resFoto = mysqli_query($connect, $qFoto);

            $totalFoto = mysqli_fetch_object(mysqli_query($connect, "SELECT COUNT(*) AS total FROM foto WHERE AlbumID='$albumID'"))->total ?? 0;
        ?>
            <div class="album-card" data-id="<?= $albumID ?>">
                <div class="album-photos">
                    <?php
                    $i = 0;
                    while ($foto = mysqli_fetch_object($resFoto)):
                        $imgPath = "../../storages/foto/" . htmlspecialchars($foto->lokasi_file);
                    ?>
                        <div class="photo <?= $i == 0 ? 'large' : 'small' ?>">
                            <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($foto->JudulFoto) ?>">
                        </div>
                    <?php $i++;
                    endwhile; ?>

                    <?php if ($totalFoto > 4): ?>
                        <div class="overlay-text">+<?= $totalFoto - 4 ?></div>
                    <?php endif; ?>
                </div>

                <div class="album-info text-dark">
                    <h5 class="album-title"><?= htmlspecialchars($album->NamaAlbum) ?></h5>
                    <p class="album-meta"><?= $totalFoto ?> Foto</p>
                    <?php if (!empty($album->Deskripsi)): ?>
                        <p class="album-desc"><?= htmlspecialchars($album->Deskripsi) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- MODAL DETAIL ALBUM -->
<div class="modal fade" id="albumModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white">
                <h5 id="albumModalTitle" class="modal-title fw-bold"></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p id="albumModalDesc" class="text-muted mb-3"></p>
                <div class="d-flex justify-content-start gap-4 mb-3 text-secondary">
                    <div><i class="bi bi-heart-fill text-danger"></i> <span id="albumTotalLike">0</span> suka</div>
                    <div><i class="bi bi-chat-dots text-primary"></i> <span id="albumTotalComment">0</span> komentar</div>
                </div>
                <div id="albumModalGallery" class="album-gallery-grid"></div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        ;
        color: #fff;
    }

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

    .photo.large {
        grid-row: span 2;
    }

    .album-photos img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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

    .album-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 16px;
    }

    .photo-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
    }

    .photo-card img {
        width: 100%;
        height: 280px;
        object-fit: contain;
        background: #000;
    }

    .photo-info {
        display: flex;
        justify-content: space-around;
        padding: 8px 0;
        font-size: 14px;
        background: #fafafa;
        border-top: 1px solid #eee;
    }

    .like-btn {
        cursor: pointer;
    }

    .like-btn.liked i {
        color: red;
    }
</style>

<script>
    // Klik album → load foto by AlbumID
    document.querySelectorAll('.album-card').forEach(card => {
        card.addEventListener('click', () => {
            const albumID = card.getAttribute('data-id');
            const title = card.querySelector('.album-title').innerText;
            const desc = card.querySelector('.album-desc')?.innerText || '';

            document.getElementById('albumModalTitle').innerText = title;
            document.getElementById('albumModalDesc').innerText = desc;
            document.getElementById('albumModalGallery').innerHTML = '<p class="text-center">Memuat foto...</p>';

            // Ambil detail album via AJAX
            fetch(`../action/album/detail1.php?AlbumID=${albumID}`)
                .then(res => res.text())
                .then(html => {
                    document.getElementById('albumModalGallery').innerHTML = html;
                });

            new bootstrap.Modal(document.getElementById('albumModal')).show();
        });
    });
</script>

<?php
include '../partials/footer.php';
include '../partials/script.php';
?>