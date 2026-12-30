<?php
/* Buat akun admin pertama. Isi SETUP_KEY di config.local.php, lalu buka api/setup.php sekali di server backend
   LALU HAPUS FILE INI. */
require __DIR__ . '/config.php';
header('Content-Type: text/html; charset=utf-8');
$h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$pesan = '';
$ada = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
if (!$ada && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? ''); $n = trim($_POST['nama'] ?? ''); $p = (string)($_POST['password'] ?? '');
    if (SETUP_KEY === '' || !hash_equals(SETUP_KEY, (string)($_POST['setup_key'] ?? ''))) $pesan = 'Kunci setup salah atau SETUP_KEY belum diisi.';
    elseif (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $u)) $pesan = 'Username 3-50 karakter (huruf, angka, titik, garis).';
    elseif (strlen($p) < 8) $pesan = 'Kata sandi minimal 8 karakter.';
    else {
        db()->prepare('INSERT INTO users (username, password_hash, nama) VALUES (?,?,?)')
            ->execute([$u, password_hash($p, PASSWORD_DEFAULT), $n ?: $u]);
        $ada = true; $pesan = 'Akun admin dibuat. Sekarang HAPUS file api/setup.php.';
    }
}
?><!DOCTYPE html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Setup PANTAS</title>
<body style="font-family:system-ui;max-width:420px;margin:40px auto;padding:0 16px">
<h2>Setup Admin PANTAS BAGINDA</h2>
<?php if ($pesan): ?><p><b><?= $h($pesan) ?></b></p><?php endif; ?>
<?php if ($ada): ?>
  <p>Admin sudah ada. Hapus file <code>api/setup.php</code> demi keamanan, lalu buka aplikasi di alamat GitHub Pages.</p>
<?php else: ?>
  <form method="post">
    <p><input name="setup_key" type="password" placeholder="Kunci setup (SETUP_KEY)" required style="width:100%;padding:8px"></p>
    <p><input name="nama" placeholder="Nama lengkap" style="width:100%;padding:8px"></p>
    <p><input name="username" placeholder="Username" required style="width:100%;padding:8px"></p>
    <p><input name="password" type="password" placeholder="Kata sandi (min. 8 karakter)" required style="width:100%;padding:8px"></p>
    <button style="padding:8px 16px">Buat akun admin</button>
  </form>
<?php endif; ?>
</body></html>
