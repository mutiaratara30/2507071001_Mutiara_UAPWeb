<?php
session_start();
define('NAMA_LAB', 'SIM-LAB Ilmu Komputer');
const KATEGORI = ['Proyektor', 'Jaringan', 'Alat Ukur', 'Audio', 'Komputer'];
const KONDISI = ['Baik', 'Perlu Kalibrasi'];
const KELENGKAPAN = ['Kabel Power', 'Tas/Case', 'Manual Book'];

$conn = mysqli_connect('localhost', 'root', '', 'db_uap_simlab');
$nomor_awal = 1;

// Variable scope global
function nomor_mulai() {
    global $nomor_awal;
    return $nomor_awal;
}
// Variable scope static: nilai bertahan antar pemanggilan
function nomor_urut() {
    static $n = null;
    $n = ($n === null) ? nomor_mulai() : $n + 1;
    return $n;
}
function e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function wajib_login() {
    if (!isset($_SESSION['user'])) { header('Location: auth.php'); exit; }
}
function kepala($judul) { ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> | <?= NAMA_LAB ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header id="atas">
  <img src="assets/logo.svg" alt="Logo SIM-LAB" width="44" height="44">
  <strong><?= NAMA_LAB ?></strong>
  <nav>
  <?php if (isset($_SESSION['user'])): ?>
    <a href="dashboard.php">Dashboard</a>
    <a href="index.php">Data Peminjaman</a>
    <a href="tambah.php">Tambah</a>
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="auth.php">Login</a>
    <a href="auth.php?mode=daftar">Registrasi</a>
  <?php endif; ?>
  </nav>
</header>
<main>
<?php }
function kaki() { ?>
</main>
<footer>&copy; <?= date('Y') ?> <?= NAMA_LAB ?>, Universitas Lampung</footer>
</body>
</html>
<?php }
