<?php
include '../../../config/connection.php';

if (!isset($_GET['AlbumID'])) {
    echo "<p class='text-center text-danger'>Album tidak ditemukan.</p>";
    exit;
}

$albumID = intval($_GET['AlbumID']);

// Get album info
$qAlbum = "SELECT a.*, u.username, u.image FROM album a JOIN users u ON a.userID = u.userID WHERE a.albumID = '$albumID'";
$album = mysqli_fetch_object(mysqli_query($connect, $qAlbum));

if (!$album) {
    echo "<p class='text-center text-danger'>Album tidak ditemukan.</p>";
    exit;
}

$qFoto = "SELECT * FROM foto WHERE AlbumID = '$albumID' ORDER BY FotoID DESC";
$resFoto = mysqli_query($connect, $qFoto);

$totalFoto = mysqli_num_rows($resFoto);
?>

<!-- Album Header -->
<div class="album-header mb-4">
    <div class="d-flex align-items-center mb-3">
        <img src="../../storages/users/<?= htmlspecialchars($album->image) ?>" alt="Profile" class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
        <div>
            <h5 class="mb-0 fw-bold"><?= htmlspecialchars($album->NamaAlbum) ?></h5>
            <small class="text-muted">oleh <?= htmlspecialchars($album->username) ?> • <?= date('d M Y', strtotime($album->TanggalDibuat)) ?></small>
        </div>
    </div>
    <?php if (!empty($album->Deskripsi)): ?>
        <p class="text-muted mb-3"><?= htmlspecialchars($album->Deskripsi) ?></p>
    <?php endif; ?>
    <div class="album-stats d-flex gap-3 text-muted">
        <span><i class="bi bi-images me-1"></i><?= $totalFoto ?> Foto</span>
    </div>
</div>

<?php if ($totalFoto == 0): ?>
    <div class="text-center text-muted py-5">
        <i class="bi bi-images display-4 mb-3"></i>
        <p>Belum ada foto di album ini.</p>
    </div>
<?php else: ?>
    <!-- Photo Grid -->
    <div class="album-photo-grid">
        <?php while ($foto = mysqli_fetch_object($resFoto)): ?>
            <?php
            $img = "../../storages/foto/" . htmlspecialchars($foto->lokasi_file);
            $like = mysqli_fetch_object(mysqli_query($connect, "SELECT COUNT(*) AS total FROM likefoto WHERE FotoID='$foto->FotoID'"))->total ?? 0;
            $komen = mysqli_fetch_object(mysqli_query($connect, "SELECT COUNT(*) AS total FROM komentarfoto WHERE FotoID='$foto->FotoID'"))->total ?? 0;
            ?>
            <div class="photo-card" data-id="<?= $foto->FotoID ?>">
                <div class="photo-image-wrapper">
                    <img src="<?= $img ?>" alt="<?= htmlspecialchars($foto->judulFoto) ?>" class="album-photo-img" onclick="openFullscreen('<?= $img ?>')">
                    <div class="photo-overlay">
                        <div class="photo-stats">
                            <span class="me-3"><i class="bi bi-heart-fill text-danger"></i> <?= $like ?></span>
                            <span><i class="bi bi-chat-dots text-white"></i> <?= $komen ?></span>
                        </div>
                    </div>
                </div>
                <div class="photo-details p-2">
                    <h6 class="photo-title mb-1 fw-semibold text-truncate" title="<?= htmlspecialchars($foto->judulFoto) ?>">
                        <?= htmlspecialchars($foto->judulFoto) ?>
                    </h6>
                    <?php if (!empty($foto->deskripsiFoto)): ?>
                        <p class="photo-desc text-muted small mb-0 text-truncate" title="<?= htmlspecialchars($foto->deskripsiFoto) ?>">
                            <?= htmlspecialchars($foto->deskripsiFoto) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<style>
    .album-header {
        border-bottom: 1px solid #eee;
        padding-bottom: 1rem;
    }

    .album-photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }

    .photo-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
    }

    .photo-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    }

    .photo-image-wrapper {
        position: relative;
        aspect-ratio: 1/1;
        overflow: hidden;
    }

    .album-photo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .photo-card:hover .album-photo-img {
        transform: scale(1.05);
    }

    .photo-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, transparent 50%);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: flex-end;
        padding: 12px;
    }

    .photo-card:hover .photo-overlay {
        opacity: 1;
    }

    .photo-stats {
        color: white;
        font-size: 14px;
        font-weight: 500;
    }

    .photo-details {
        background: #f8f9fa;
    }

    .photo-title {
        font-size: 0.9rem;
        color: #333;
    }

    .photo-desc {
        font-size: 0.8rem;
    }
</style>

<script>
    // Fullscreen viewer for album photos
    function openFullscreen(src) {
        // Create or get fullscreen viewer
        let viewer = document.getElementById('album-fullscreen-viewer');
        if (!viewer) {
            viewer = document.createElement('div');
            viewer.id = 'album-fullscreen-viewer';
            viewer.innerHTML = `
            <div class="fullscreen-overlay">
                <img src="" class="fullscreen-img">
                <button class="close-btn">&times;</button>
            </div>
        `;
            document.body.appendChild(viewer);

            // Close on click
            viewer.addEventListener('click', () => viewer.style.display = 'none');
            viewer.querySelector('.close-btn').addEventListener('click', () => viewer.style.display = 'none');
        }

        viewer.querySelector('.fullscreen-img').src = src;
        viewer.style.display = 'flex';
    }
</script>

<style>
    #album-fullscreen-viewer {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.95);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .fullscreen-overlay {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
    }

    .fullscreen-img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 8px;
    }

    .close-btn {
        position: absolute;
        top: -40px;
        right: 0;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>