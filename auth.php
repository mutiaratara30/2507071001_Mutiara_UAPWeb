<?php
require 'koneksi.php';
$daftar = ($_GET['mode'] ?? '') === 'daftar';
$pesan = isset($_GET['sukses']) ? 'Registrasi berhasil, silakan login.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($nama === '' || $pass === '' || ($daftar && $email === '')) {
        $pesan = 'Semua input wajib diisi.';
    } elseif (strlen($pass) < 6) {
        $pesan = 'Password minimal 6 karakter.';
    } else {
        $cek = $conn->prepare('SELECT id, nama, password FROM users WHERE nama = ?');
        $cek->bind_param('s', $nama);
        $cek->execute();
        $user = $cek->get_result()->fetch_assoc();

        if ($daftar && $user) {
            $pesan = 'Nama sudah dipakai, gunakan nama lain.';
        } elseif ($daftar) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $q = $conn->prepare('INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
            $q->bind_param('sss', $nama, $email, $hash);
            $q->execute();
            header('Location: auth.php?sukses=1'); exit;
        } elseif ($user && password_verify($pass, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $user['id'], 'nama' => $user['nama']];
            header('Location: dashboard.php'); exit;
        } else {
            $pesan = 'Nama atau password salah.';
        }
    }
}
kepala($daftar ? 'Registrasi' : 'Login'); ?>
<section class="card sempit">
  <?php if ($pesan): ?><p class="pesan"><?= e($pesan) ?></p><?php endif; ?>
  <form method="POST">
    <fieldset>
      <legend><?= $daftar ? 'Registrasi Asisten' : 'Login Asisten' ?></legend>
      <label>Nama <input type="text" name="nama" maxlength="50" required></label>
      <?php if ($daftar): ?>
      <label>Email <input type="email" name="email" maxlength="100" required></label>
      <?php endif; ?>
      <label>Password <input type="password" name="password" minlength="6" required></label>
      <button type="submit"><?= $daftar ? 'Daftar' : 'Masuk' ?></button>
    </fieldset>
  </form>
  <p><?php if ($daftar): ?><a href="auth.php">Sudah punya akun? Login</a>
  <?php else: ?><a href="auth.php?mode=daftar">Belum punya akun? Registrasi</a><?php endif; ?></p>
</section>
<?php kaki();
