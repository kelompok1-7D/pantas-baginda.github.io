<?php
require __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Metode tidak diizinkan.', 405);
$aksi = $_GET['aksi'] ?? '';

if ($aksi === 'login') {
    // pembatasan 5 percobaan / 5 menit per alamat IP, dicatat di database
    $ip = substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
    db()->exec('DELETE FROM login_gagal WHERE waktu < NOW() - INTERVAL 5 MINUTE');
    db()->prepare('INSERT INTO login_gagal (ip, waktu) VALUES (?, NOW())')->execute([$ip]);
    $st = db()->prepare('SELECT COUNT(*) FROM login_gagal WHERE ip = ?'); $st->execute([$ip]);
    if ((int)$st->fetchColumn() > 5) fail('Terlalu banyak percobaan. Coba lagi beberapa menit.', 429);

    $b = body();
    $u = trim((string)($b['username'] ?? ''));
    $p = (string)($b['password'] ?? '');
    $st = db()->prepare('SELECT id, password_hash, nama FROM users WHERE username = ?');
    $st->execute([$u]);
    $r = $st->fetch();
    if (!$r || !password_verify($p, $r['password_hash'])) fail('Username atau kata sandi salah.', 401);

    db()->prepare('DELETE FROM login_gagal WHERE ip = ?')->execute([$ip]);
    db()->exec('DELETE FROM sesi WHERE kedaluwarsa <= NOW()');
    $token = bin2hex(random_bytes(32));                       // hanya hash-nya yang disimpan
    db()->prepare('INSERT INTO sesi (token_hash, user_id, kedaluwarsa) VALUES (?, ?, NOW() + INTERVAL ' . SESI_JAM . ' HOUR)')
        ->execute([hash('sha256', $token), (int)$r['id']]);
    out(['ok' => true, 'nama' => $r['nama'], 'token' => $token]);
}
if ($aksi === 'logout') {
    $t = bearer();
    if ($t !== '') db()->prepare('DELETE FROM sesi WHERE token_hash = ?')->execute([hash('sha256', $t)]);
    out(['ok' => true]);
}
fail('Aksi tidak dikenal.', 404);
