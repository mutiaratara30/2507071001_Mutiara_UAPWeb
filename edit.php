<?php
require 'koneksi.php';
require 'form_alat.php';
wajib_login();
$id = (int) ($_GET['id'] ?? 0);
$q = $conn->prepare('SELECT * FROM peminjaman WHERE id = ?');
$q->bind_param('i', $id);
$q->execute();
$d = $q->get_result()->fetch_assoc();
if (!$d) { header('Location: index.php'); exit; }
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = ambil_input();
    if (valid($d)) {
        $u = $conn->prepare('UPDATE peminjaman SET kode_alat=?, nama_alat=?, kategori=?, jumlah=?, kondisi=?, perlengkapan=?, tanggal_pinjam=?, jam_pinjam=? WHERE id=?');
        $v = array_values($d);
        $v[] = $id;
        $u->bind_param('sssissssi', ...$v);
        $u->execute();
        header('Location: index.php'); exit;
    }
    $pesan = 'Lengkapi semua input wajib.';
}
kepala('Edit Peminjaman');
form_alat($d, 'Edit Peminjaman', $pesan);
kaki();
