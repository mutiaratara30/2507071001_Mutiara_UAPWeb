<?php
require 'koneksi.php';
wajib_login();
$id = (int) ($_GET['id'] ?? 0);
$q = $conn->prepare('SELECT nama_alat FROM peminjaman WHERE id = ?');
$q->bind_param('i', $id);
$q->execute();
$d = $q->get_result()->fetch_assoc();
if (!$d) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $h = $conn->prepare('DELETE FROM peminjaman WHERE id = ?');
    $h->bind_param('i', $id);
    $h->execute();
    header('Location: index.php'); exit;
}
kepala('Konfirmasi Hapus'); ?>
<section class="card sempit">
  <h2>Hapus data ini?</h2>
  <p>Peminjaman <b><?= e($d['nama_alat']) ?></b> akan dihapus permanen.</p>
  <form method="POST"><button type="submit" class="bahaya">Ya, hapus</button> <a href="index.php">Batal</a></form>
</section>
<?php kaki();
