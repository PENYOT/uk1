<?php
session_start();
include '../../../config/connection.php';

if (!isset($_GET['fotoID'])) {
    echo "<div class='text-center text-danger'>Foto ID tidak ditemukan</div>";
    exit;
}

$fotoID = $_GET['fotoID'];
$userID = isset($_SESSION['UserID']) ? $_SESSION['UserID'] : null;

// Query detail foto
$qFoto = "
    SELECT
        f.fotoID, f.userID, f.judulFoto, f.deskripsiFoto, f.tanggal_unggah, f.lokasi_file,
        u.username, u.image,
        COUNT(DISTINCT l.likeID) AS total_like,
        COUNT(DISTINCT k.komentarID) AS total_komentar,
        MAX(CASE WHEN l.userID = '$userID' THEN 1 ELSE 0 END) AS sudah_like
    FROM foto f
    JOIN users u ON f.userID = u.userID
    LEFT JOIN likefoto l ON f.fotoID = l.fotoID
    LEFT JOIN komentarfoto k ON f.fotoID = k.fotoID
    WHERE f.fotoID = '$fotoID'
    GROUP BY f.fotoID
";

$resFoto = mysqli_query($connect, $qFoto);
if (mysqli_num_rows($resFoto) == 0) {
    echo "<div class='text-center text-danger'>Foto tidak ditemukan</div>";
    exit;
}

$foto = $resFoto->fetch_object();
$likeClass = $foto->sudah_like ? 'btn-danger' : 'btn-outline-danger';
$iconHeart = $foto->sudah_like ? 'bi-heart-fill' : 'bi-heart';
?>
<style>/* Pastikan tombol hapus bisa diklik */
#modal-delete-btn {
  position: relative;
  z-index: 1065; /* lebih tinggi dari modal-backdrop (1050) */
  pointer-events: auto !important;
}

/* Untuk jaga-jaga: aktifkan interaksi penuh di modal-body */
.modal.show .modal-body {
  pointer-events: auto !important;
  z-index: 1060;
}

/* Jika ada lapisan lain menutupi tombol */
.modal-content {
  position: relative;
  z-index: 1060;
}
</style>
<!-- Detail Foto -->
<div class="row g-0">
    <!-- Kolom Gambar -->
    <div class="col-md-7 text-center bg-dark d-flex align-items-center justify-content-center" style="max-height: 500px;">
        <img id="modal-foto"
            src="/uk1/storages/foto/<?= htmlspecialchars($foto->lokasi_file) ?>"
            alt="<?= htmlspecialchars($foto->judulFoto) ?>"
            class="img-fluid rounded shadow-lg"
            style="max-height: 500px; object-fit: contain;">
    </div>

    <!-- Kolom Kanan -->
    <div class="col-md-5 p-4 d-flex flex-column bg-white">
        <!-- Profil Pengunggah -->
        <div class="d-flex align-items-center mb-3">
            <img id="modal-fotouser"
                src="/uk1/storages/users/<?= htmlspecialchars($foto->image) ?>"
                class="rounded-circle me-3 border"
                width="50" height="50" style="object-fit: cover;">
            <div>
                <h6 class="m-0 fw-bold text-dark"><?= htmlspecialchars($foto->username) ?></h6>
                <small class="text-muted"><?= date('d M Y', strtotime($foto->tanggal_unggah)) ?></small>
            </div>
        </div>

        <!-- Info Foto -->
        <h5 class="fw-bold mb-2 text-dark"><?= htmlspecialchars($foto->judulFoto) ?></h5>
        <p class="text-muted mb-3"><?= nl2br(htmlspecialchars($foto->deskripsiFoto)) ?></p>

        <hr>

        <!-- Tombol Interaksi -->
        <div class="d-flex align-items-center gap-2 mb-3">
            <button id="modal-like-btn"
                class="btn <?= $likeClass ?> d-flex align-items-center gap-2"
                data-id="<?= $foto->fotoID ?>">
                <i class="bi <?= $iconHeart ?>"></i>
                <span id="modal-like-count"><?= intval($foto->total_like) ?></span>
            </button>
            <button class="btn btn-outline-primary d-flex align-items-center gap-2">
                <i class="bi bi-share"></i> Share
            </button>
            <?php if ($foto->userID == $userID): ?>
                <button id="modal-delete-btn"
                    class="btn btn-outline-danger d-flex align-items-center gap-2"
                    style="pointer-events: auto !important";
                    data-id="<?= $foto->fotoID ?>">
                    <i class="bi bi-trash"></i> Hapus Foto
                </button>
            <?php endif; ?>
        </div>

        <!-- Komentar -->
        <h6 class="fw-bold text-dark">Komentar</h6>
        <div id="modal-komentar" class="overflow-auto flex-grow-1 border rounded p-2 mb-3 bg-light" style="max-height: 200px;">
            <?php
            $qKomentar = "
                SELECT k.komentarID, k.fotoID, k.userID, k.IsiKomentar, k.TanggalKomentar, k.email, u.username, u.image
                FROM komentarfoto k
                LEFT JOIN users u ON k.userID = u.userID
                WHERE k.fotoID = '$fotoID'
                ORDER BY k.TanggalKomentar DESC
            ";
            $resKomentar = mysqli_query($connect, $qKomentar);
            if (mysqli_num_rows($resKomentar) == 0) {
                echo "<p class='text-muted m-0'>Belum ada komentar.</p>";
            } else {
                while ($k = $resKomentar->fetch_object()) {
                    $displayName = $k->userID ? $k->username : $k->email;
                    $imageSrc = $k->userID ? "/uk1/storages/users/{$k->image}" : "https://via.placeholder.com/35x35?text=A";
                    $deleteBtn = ($k->userID == $userID) ? "<button class='btn btn-sm btn-outline-danger ms-2 delete-comment' data-id='{$k->komentarID}'><i class='bi bi-trash'></i></button>" : "";
                    echo "
                    <div class='d-flex align-items-start mb-2'>
                        <img src='$imageSrc'
                             class='rounded-circle me-2 border' width='35' height='35' style='object-fit: cover;'>
                        <div class='bg-white rounded px-2 py-1 border flex-grow-1'>
                            <div class='d-flex justify-content-between align-items-start'>
                                <div>
                                    <strong class='text-dark'>$displayName</strong><br>
                                    <small class='text-muted'>{$k->IsiKomentar}</small>
                                </div>
                                $deleteBtn
                            </div>
                        </div>
                    </div>";
                }
            }
            ?>
        </div>

        <!-- Form Komentar -->
        <form id="formKomentar" class="mt-auto d-flex flex-column gap-2">
            <input type="hidden" id="modal-fotoid" name="fotoID" value="<?= $foto->fotoID ?>">
            <?php if (!$userID): ?>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda..." required>
            <?php endif; ?>
            <div class="d-flex gap-2">
                <input type="text" name="isiKomentar" class="form-control" placeholder="Tulis komentar..." required>
                <button type="submit" class="btn btn-primary">Kirim</button>
            </div>
        </form>
    </div>
</div>

<!-- Script Interaksi -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const BASE_URL = "/uk1/frontend/action/foto/";

        // ❤️ Like Foto
        const likeBtn = document.getElementById('modal-like-btn');
        if (likeBtn) {
            likeBtn.addEventListener('click', function() {
                const fotoID = this.dataset.id;
                fetch(BASE_URL + "like.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: "fotoID=" + fotoID
                    })
                    .then(r => r.json())
                    .then(res => {
                        this.querySelector("span").textContent = res.total_like;
                        const icon = this.querySelector("i");
                        if (res.status === "liked") {
                            this.classList.remove("btn-outline-danger");
                            this.classList.add("btn-danger");
                            icon.classList.replace("bi-heart", "bi-heart-fill");
                        } else {
                            this.classList.add("btn-outline-danger");
                            this.classList.remove("btn-danger");
                            icon.classList.replace("bi-heart-fill", "bi-heart");
                        }
                    })
                    .catch(err => console.error(err));
            });
        }

        // 💬 Kirim Komentar
        const formKomentar = document.getElementById('formKomentar');
        if (formKomentar) {
            formKomentar.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                fetch(BASE_URL + "komentar.php", {
                        method: "POST",
                        body: formData
                    })
                    .then(r => r.json())
                    .then(res => {
                        if (res.status === "success") {
                            const fotoID = document.getElementById("modal-fotoid").value;
                            fetch(BASE_URL + "komentar.php?fotoID=" + fotoID)
                                .then(r => r.text())
                                .then(html => document.getElementById("modal-komentar").innerHTML = html);
                            this.querySelector("input[name='isiKomentar']").value = "";
                        } else alert(res.message);
                    })
                    .catch(err => console.error(err));
            });
        }

        // 🗑️ Hapus Komentar (event delegation)
        document.addEventListener("click", e => {
            const btn = e.target.closest(".delete-comment");
            if (!btn) return;

            const komentarID = btn.dataset.id;
            if (!komentarID) return;

            if (confirm("Yakin ingin menghapus komentar ini?")) {
                fetch(BASE_URL + "delete_komentar.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: "komentarID=" + komentarID
                    })
                    .then(r => r.json())
                    .then(res => {
                        if (res.status === "success") {
                            const fotoID = document.getElementById("modal-fotoid").value;
                            fetch(BASE_URL + "komentar.php?fotoID=" + fotoID)
                                .then(r => r.text())
                                .then(html => document.getElementById("modal-komentar").innerHTML = html);
                        } else alert(res.message);
                    })
                    .catch(err => console.error(err));
            }
        });

        // 🗑️ Hapus Foto
        const deleteBtn = document.getElementById('modal-delete-btn');
        if (deleteBtn) {
            deleteBtn.addEventListener('click', function() {
                const fotoID = this.dataset.id;
                if (!fotoID) return;

                if (confirm("Apakah Anda yakin ingin menghapus foto ini? Semua komentar dan like akan ikut terhapus.")) {
                    fetch(BASE_URL + "delete_foto.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/x-www-form-urlencoded" },
                            body: "fotoID=" + fotoID
                        })
                        .then(r => r.json())
                        .then(res => {
                            if (res.status === "success") {
                                alert(res.message);
                                const modal = bootstrap.Modal.getInstance(document.getElementById('detailModal'));
                                if (modal) modal.hide();
                                location.reload();
                            } else alert(res.message);
                        })
                        .catch(err => console.error(err));
                }
            });
        }
    });

    
    const deleteBtn = document.getElementById('modal-delete-btn');
if (deleteBtn) {
    deleteBtn.addEventListener('click', function() {
        const fotoID = this.dataset.id;
        if (!fotoID) return;

        if (confirm("Apakah Anda yakin ingin menghapus foto ini? Semua komentar dan like akan ikut terhapus.")) {
            fetch("../../../frontend/action/foto/delete_foto.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "fotoID=" + fotoID
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === "success") {
                    alert(res.message);
                    const modal = bootstrap.Modal.getInstance(document.getElementById('detailModal'));
                    if (modal) modal.hide();
                    location.reload();
                } else alert(res.message);
            })
            .catch(err => console.error(err));
        }
    });
}

</script>

<!-- Tambahkan Bootstrap Icons jika belum -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
