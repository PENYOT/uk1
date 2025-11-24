<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login dengan notifikasi
echo "
<script>
  alert('Anda telah berhasil logout!');
  window.location.href = '../index.php';
</script>
";
exit;
