<?php
include '../../config/connection.php';
header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['likes' => 0, 'comments' => 0, 'comment_list' => []]);
    exit;
}

// hitung like
$resLike = mysqli_query($connect, "SELECT COUNT(*) AS total FROM likefoto WHERE FotoID = $id");
$likes = intval(mysqli_fetch_assoc($resLike)['total'] ?? 0);

// ambil komentar + user
$q = "
SELECT k.IsiKomentar AS comment, k.TanggalKomentar AS tanggal, u.NamaLengkap AS nama
FROM komentarfoto k
LEFT JOIN users u ON u.UserID = k.UserID
WHERE k.FotoID = $id
ORDER BY k.TanggalKomentar DESC
";
$res = mysqli_query($connect, $q);
$comments = mysqli_num_rows($res);
$list = [];
while ($row = mysqli_fetch_assoc($res)) {
    $list[] = [
        'comment' => $row['comment'],
        'tanggal' => $row['tanggal'],
        'nama'    => $row['nama'] ?: 'Anonim'
    ];
}

echo json_encode([
    'likes' => $likes,
    'comments' => $comments,
    'comment_list' => $list
]);
