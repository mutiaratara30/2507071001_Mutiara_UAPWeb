<?php
require 'koneksi.php';
require 'form_alat.php';
wajib_login();
$d = []; $pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = ambil_input();
    if (valid($d)) {
        $q = $conn->prepare('INSERT INTO peminjaman (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam) VALUES (?,?,?,?,?,?,?,?)');
        $v = array_values($d);
        $q->bind_param('sssissss', ...$v);
        $q->execute();
        header('Location: index.php'); exit;
    }
    $pesan = 'Lengkapi semua input wajib.';
}
kepala('Tambah Peminjaman');
form_alat($d, 'Tambah Peminjaman', $pesan);
kaki();
