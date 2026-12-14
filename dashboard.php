<?php
require 'koneksi.php';
wajib_login();
$s = $conn->query("SELECT COUNT(*) total, COALESCE(SUM(jumlah),0) unit,
  COALESCE(SUM(kondisi='Perlu Kalibrasi'),0) kalibrasi FROM peminjaman")->fetch_assoc();
kepala('Dashboard'); ?>
<h1>Halo, <?= e($_SESSION['user']['nama']) ?></h1>
<p><a href="#tata-tertib">Lihat tata tertib</a> |
  <a href="https://www.unila.ac.id" target="_blank" rel="noopener">Website Unila</a></p>

<section class="statistik">
  <article class="card stat"><span class="badge">Data</span><b><?= $s['total'] ?></b> transaksi</article>
  <article class="card stat"><span class="badge">Unit</span><b><?= $s['unit'] ?></b> alat dipinjam</article>
  <article class="card stat"><span class="badge awas">Cek</span><b><?= $s['kalibrasi'] ?></b> perlu kalibrasi</article>
</section>

<section class="card gulir">
  <h2>Jadwal Piket Asisten</h2>
  <table>
    <tr><th rowspan="2">Hari</th><th colspan="2">Sesi</th><th rowspan="2">Penanggung Jawab</th></tr>
    <tr><th>Pagi</th><th>Siang</th></tr>
    <tr><td>Senin - Rabu</td><td>08:00 - 11:30 WIB</td><td>13:00 - 16:00 WIB</td><td>Asisten Divisi Jaringan</td></tr>
    <tr><td>Kamis - Jumat</td><td>08:00 - 11:00 WIB</td><td>13:30 - 16:00 WIB</td><td>Asisten Divisi Pemrograman</td></tr>
    <tr><td colspan="4">Catatan: Peminjaman di luar jam operasional wajib izin Kepala Lab</td></tr>
  </table>
</section>

<div class="dua">
  <article class="card" id="tata-tertib">
    <h2>Tata Tertib Peminjaman</h2>
    <div class="kotak-info">Penting</div>
    <ol>
      <li>Catat peminjaman sebelum membawa alat.</li>
      <li>Periksa kondisi dan kelengkapan alat.</li>
      <li>Kembalikan alat tepat waktu.</li>
      <li>Laporkan kerusakan kepada asisten.</li>
    </ol>
    <p class="bersih"><a href="#atas">Kembali ke atas</a></p>
  </article>
  <aside class="card">
    <h2>Kategori Alat</h2>
    <ul><?php foreach (KATEGORI as $k): ?><li><?= e($k) ?></li><?php endforeach; ?></ul>
  </aside>
</div>
<?php kaki();
