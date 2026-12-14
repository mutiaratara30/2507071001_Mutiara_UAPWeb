<?php
// Dipakai bersama oleh tambah.php dan edit.php
function ambil_input() {
    return [
        'kode_alat' => trim($_POST['kode_alat'] ?? ''),
        'nama_alat' => trim($_POST['nama_alat'] ?? ''),
        'kategori' => $_POST['kategori'] ?? '',
        'jumlah' => (int) ($_POST['jumlah'] ?? 0),
        'kondisi' => $_POST['kondisi'] ?? '',
        'perlengkapan' => implode(", ", $_POST['perlengkapan'] ?? []),
        'tanggal_pinjam' => $_POST['tanggal_pinjam'] ?? '',
        'jam_pinjam' => $_POST['jam_pinjam'] ?? '',
    ];
}
function valid($d) {
    foreach (['kode_alat', 'nama_alat', 'kategori', 'kondisi', 'tanggal_pinjam', 'jam_pinjam'] as $k) {
        if ($d[$k] === '') return false;
    }
    return $d['jumlah'] > 0;
}
function form_alat($d, $judul, $pesan) {
    $dipilih = explode(", ", $d['perlengkapan'] ?? ''); ?>
<section class="card sedang">
  <?php if ($pesan): ?><p class="pesan"><?= e($pesan) ?></p><?php endif; ?>
  <form method="POST">
    <fieldset class="grid">
      <legend><?= e($judul) ?></legend>
      <input type="hidden" name="petugas" value="<?= e($_SESSION['user']['nama']) ?>">
      <label>Kode Alat <input type="text" name="kode_alat" list="kode" maxlength="20" required value="<?= e($d['kode_alat'] ?? '') ?>"></label>
      <datalist id="kode"><option value="LAB-PRJ-01"><option value="LAB-RTR-02"><option value="LAB-LAN-03"><option value="LAB-MLT-04"></datalist>
      <label>Nama Alat <input type="text" name="nama_alat" maxlength="100" required value="<?= e($d['nama_alat'] ?? '') ?>"></label>
      <label>Kategori
        <select name="kategori" required>
          <option value="">Pilih kategori</option>
          <?php foreach (KATEGORI as $k): ?>
          <option <?= ($d['kategori'] ?? '') === $k ? 'selected' : '' ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Jumlah Unit <input type="number" name="jumlah" min="1" required value="<?= e($d['jumlah'] ?? '') ?>"></label>
      <label>Tanggal Pinjam <input type="date" name="tanggal_pinjam" required value="<?= e($d['tanggal_pinjam'] ?? '') ?>"></label>
      <label>Jam Pinjam <input type="time" name="jam_pinjam" required value="<?= e(substr($d['jam_pinjam'] ?? '', 0, 5)) ?>"></label>
      <div>Kondisi Alat
        <?php foreach (KONDISI as $k): ?>
        <label class="pilih"><input type="radio" name="kondisi" value="<?= $k ?>" required <?= ($d['kondisi'] ?? '') === $k ? 'checked' : '' ?>> <?= $k ?></label>
        <?php endforeach; ?>
      </div>
      <div>Kelengkapan Tambahan
        <?php foreach (KELENGKAPAN as $k): ?>
        <label class="pilih"><input type="checkbox" name="perlengkapan[]" value="<?= $k ?>" <?= in_array($k, $dipilih) ? 'checked' : '' ?>> <?= $k ?></label>
        <?php endforeach; ?>
      </div>
      <button type="submit">Simpan</button>
    </fieldset>
  </form>
</section>
<?php }
