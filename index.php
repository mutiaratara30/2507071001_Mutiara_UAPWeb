<?php
require 'koneksi.php';
wajib_login();
$cari = trim($_GET['cari'] ?? '');
$kat = $_GET['kategori'] ?? '';
$kon = $_GET['kondisi'] ?? '';
$like = "%$cari%";

$q = $conn->prepare("SELECT * FROM peminjaman
  WHERE (kode_alat LIKE ? OR nama_alat LIKE ?)
  AND (? = '' OR kategori = ?) AND (? = '' OR kondisi = ?)
  ORDER BY id DESC");
$q->bind_param('ssssss', $like, $like, $kat, $kat, $kon, $kon);
$q->execute();
$hasil = $q->get_result();
kepala('Data Peminjaman'); ?>
<h1>Data Peminjaman</h1>
<form method="GET" class="card filter">
  <input type="search" name="cari" placeholder="Cari kode atau nama alat" value="<?= e($cari) ?>">
  <?php foreach (['kategori' => KATEGORI, 'kondisi' => KONDISI] as $nama => $opsi): ?>
  <select name="<?= $nama ?>">
    <option value="">Semua <?= $nama ?></option>
    <?php foreach ($opsi as $o): ?>
    <option <?= ($_GET[$nama] ?? '') === $o ? 'selected' : '' ?>><?= e($o) ?></option>
    <?php endforeach; ?>
  </select>
  <?php endforeach; ?>
  <button type="submit">Cari</button>
  <a href="index.php">Reset</a>
</form>
<section class="card gulir">
  <table class="data">
    <tr><th>No</th><th>Kode</th><th>Nama Alat</th><th>Kategori</th><th>Jumlah</th><th>Kondisi</th><th>Kelengkapan</th><th>Waktu Pinjam</th><th>Aksi</th></tr>
    <?php while ($r = mysqli_fetch_assoc($hasil)): ?>
    <tr>
      <td><?= nomor_urut() ?></td>
      <td><?= e($r['kode_alat']) ?></td>
      <td><?= e($r['nama_alat']) ?></td>
      <td><?= e($r['kategori']) ?></td>
      <td><?= e($r['jumlah']) ?></td>
      <td><?= e($r['kondisi']) ?></td>
      <td><?= e($r['perlengkapan'] ?: '-') ?></td>
      <td><?= e($r['tanggal_pinjam'] . ' ' . substr($r['jam_pinjam'], 0, 5)) ?></td>
      <td><a href="edit.php?id=<?= $r['id'] ?>">Edit</a> <a class="hapus" href="hapus.php?id=<?= $r['id'] ?>">Hapus</a></td>
    </tr>
    <?php endwhile; ?>
    <?php if ($hasil->num_rows === 0): ?><tr><td colspan="9">Data tidak ditemukan.</td></tr><?php endif; ?>
  </table>
</section>
<?php kaki();
