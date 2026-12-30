<?php
require __DIR__ . '/config.php';
needAdmin();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $kid = (int)($_POST['kegiatan_id'] ?? 0);
    $st = db()->prepare('SELECT progres FROM kegiatan WHERE id = ?'); $st->execute([$kid]);
    $k = $st->fetch();
    if (!$k) fail('Kegiatan tidak ditemukan.', 404);

    $f = $_FILES['file'] ?? null;
    if (!$f || $f['error'] !== UPLOAD_ERR_OK) fail('Unggahan gagal. Pastikan file dipilih dan tidak melebihi batas server.');
    if ($f['size'] > MAX_UPLOAD) fail('Ukuran foto maksimal 3 MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext || !@getimagesize($f['tmp_name'])) fail('Hanya file gambar JPG, PNG, atau WebP yang diperbolehkan.');
    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true)) fail('Folder uploads tidak dapat dibuat.', 500);

    $name = bin2hex(random_bytes(12)) . '.' . $ext;          // nama acak, bukan nama asli
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $name)) fail('Gagal menyimpan file. Periksa izin folder uploads.', 500);
    db()->prepare('INSERT INTO foto (kegiatan_id, file_path, keterangan, tgl_foto, progres_saat_foto) VALUES (?,?,?,?,?)')
        ->execute([$kid, $name, mb_substr(trim((string)($_POST['keterangan'] ?? '')), 0, 200), date('Y-m-d'), (int)$k['progres']]);
    out(['ok' => true, 'id' => (int)db()->lastInsertId()], 201);
}
if ($method === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    $st = db()->prepare('SELECT file_path FROM foto WHERE id = ?'); $st->execute([$id]);
    $r = $st->fetch();
    if (!$r) fail('Foto tidak ditemukan.', 404);
    @unlink(UPLOAD_DIR . basename($r['file_path']));
    db()->prepare('DELETE FROM foto WHERE id = ?')->execute([$id]);
    out(['ok' => true]);
}
fail('Metode tidak diizinkan.', 405);
