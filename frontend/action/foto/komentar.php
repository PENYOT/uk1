<?php
session_start();
include '../../../config/connection.php';

$userID = isset($_SESSION['UserID']) ? $_SESSION['UserID'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fotoID = $_POST['fotoID'] ?? null;
    $isiKomentar = trim($_POST['isiKomentar'] ?? '');
    $email = $_POST['email'] ?? null;

    if (!$fotoID || !$isiKomentar) {
        echo json_encode(["status" => "error", "message" => "Missing data"]);
        exit;
    }

    // Allow comments from different emails or logged-in users
    if (!$userID && !$email) {
        echo json_encode(["status" => "error", "message" => "Email required for anonymous comments"]);
        exit;
    }

    // Insert komentar
    $userIDValue = $userID ? "'$userID'" : "NULL";
    $emailValue = $email ? "'$email'" : "NULL";
    $q = "INSERT INTO komentarfoto (fotoID, userID, IsiKomentar, TanggalKomentar, email) VALUES ('$fotoID', $userIDValue, '$isiKomentar', NOW(), $emailValue)";
    if (mysqli_query($connect, $q)) {
        echo json_encode(["status" => "success", "message" => "Komentar berhasil ditambahkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menambahkan komentar"]);
    }
    exit;
}

// Jika GET, tampilkan komentar
$fotoID = $_GET['fotoID'] ?? null;
if (!$fotoID) {
    echo "<p class='text-muted'>Tidak ada komentar.</p>";
    exit;
}

$q = "
SELECT k.komentarID, k.fotoID, k.userID, k.IsiKomentar, k.TanggalKomentar, k.email, u.username, u.image
FROM komentarfoto k
LEFT JOIN users u ON k.userID = u.userID
WHERE k.fotoID = '$fotoID'
ORDER BY k.TanggalKomentar DESC
";
$res = mysqli_query($connect, $q);
if (mysqli_num_rows($res) == 0) {
    echo "<p class='text-muted'>Belum ada komentar.</p>";
} else {
    while ($k = $res->fetch_object()) {
        $displayName = $k->userID ? $k->username : $k->email;
        $imageSrc = $k->userID ? "../../../storages/users/{$k->image}" : "https://via.placeholder.com/35x35?text=A"; // Placeholder for anonymous
        echo "<div class='d-flex align-items-start mb-2'>
                <img src='$imageSrc' class='rounded-circle me-2' width='35' height='35' style='object-fit: cover;'>
                <div>
                    <strong>$displayName</strong><br>
                    <small class='text-muted'>{$k->IsiKomentar}</small>
                </div>
              </div>";
    }
}
