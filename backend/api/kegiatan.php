<?php
require __DIR__ . '/config.php';
$method = $_SERVER['REQUEST_METHOD'];
$id = (int)($_GET['id'] ?? 0);
$KATEGORI = ['Infrastruktur', 'Pendidikan', 'Kesehatan', 'Ekonomi', 'Lingkungan', 'Sosial Budaya'];

function rowOut($r, $fotos, $adm) {
    return [
        'id' => (int)$r['id'], 'nama' => $r['nama'], 'kat' => $r['kategori'],
        'lokasi' => $r['lokasi'] ?? '',
        'anggaran' => $adm ? (float)$r['anggaran'] : 0,          // data internal disembunyikan dari publik
        'sumber' => $adm ? ($r['sumber_dana'] ?? '') : '',
        'mulai' => $r['tgl_mulai'], 'selesai' => $r['tgl_selesai'],
        'progres' => (int)$r['progres'], 'status' => $r['status'],
        'publik' => (bool)$r['publik'], 'desk' => $r['deskripsi'] ?? '',
        'foto' => $fotos[$r['id']] ?? [],
    ];
}
function clean($b) {
    global $KATEGORI;
    $nama = trim((string)($b['nama'] ?? ''));
    if ($nama === '' || mb_strlen($nama) > 200) fail('Nama kegiatan wajib diisi (maksimal 200 karakter).');
    $kat = (string)($b['kat'] ?? '');
    if (!in_array($kat, $KATEGORI, true)) fail('Kategori tidak valid.');
    $m = (string)($b['mulai'] ?? ''); $s = (string)($b['selesai'] ?? '');
    foreach ([$m, $s] as $d) {
        $x = DateTime::createFromFormat('Y-m-d', $d);
        if (!$x || $x->format('Y-m-d') !== $d) fail('Format tanggal tidak valid.');
    }
    if ($s < $m) fail('Target selesai tidak boleh sebelum tanggal mulai.');
    $pr = (int)($b['progres'] ?? 0);
    if ($pr < 0 || $pr > 100) fail('Progres harus antara 0 dan 100.');
    $status = $pr === 0 ? 'belum' : ($pr === 100 ? 'selesai' : 'jalan');   // status mengikuti progres
    return [
        $nama, $kat, mb_substr(trim((string)($b['lokasi'] ?? '')), 0, 200),
        max(0, (float)($b['anggaran'] ?? 0)), mb_substr(trim((string)($b['sumber'] ?? '')), 0, 150),
        $m, $s, $pr, $status, !empty($b['publik']) ? 1 : 0, trim((string)($b['desk'] ?? '')),
    ];
}
function exists($id) {
    $st = db()->prepare('SELECT 1 FROM kegiatan WHERE id = ?'); $st->execute([$id]);
    return (bool)$st->fetchColumn();
}

if ($method === 'GET') {
    $adm = isAdmin();
    $rows = db()->query('SELECT * FROM kegiatan' . ($adm ? '' : ' WHERE publik = 1') . ' ORDER BY tgl_mulai DESC, id DESC')->fetchAll();
    $fq = 'SELECT f.* FROM foto f JOIN kegiatan k ON k.id = f.kegiatan_id' . ($adm ? '' : ' WHERE k.publik = 1') . ' ORDER BY f.tgl_foto, f.id';
    $fotos = [];
    foreach (db()->query($fq)->fetchAll() as $f) {
        $fotos[$f['kegiatan_id']][] = ['id' => (int)$f['id'], 'src' => UPLOAD_URL . $f['file_path'],
            'cap' => $f['keterangan'] ?? '', 'tgl' => $f['tgl_foto'], 'pr' => (int)$f['progres_saat_foto']];
    }
    out(['admin' => $adm, 'data' => array_map(function ($r) use ($fotos, $adm) { return rowOut($r, $fotos, $adm); }, $rows)]);
}

needAdmin();
$cols = 'nama=?, kategori=?, lokasi=?, anggaran=?, sumber_dana=?, tgl_mulai=?, tgl_selesai=?, progres=?, status=?, publik=?, deskripsi=?';

if ($method === 'POST') {
    $d = clean(body());
    $st = db()->prepare('INSERT INTO kegiatan SET ' . $cols);
    $st->execute($d);
    out(['ok' => true, 'id' => (int)db()->lastInsertId()], 201);
}
if (!$id || !exists($id)) fail('Kegiatan tidak ditemukan.', 404);

if ($method === 'PUT') {
    $d = clean(body());
    $d[] = $id;
    db()->prepare('UPDATE kegiatan SET ' . $cols . ' WHERE id = ?')->execute($d);
    out(['ok' => true]);
}
if ($method === 'PATCH') {                       // ubah status publikasi saja
    $b = body();
    db()->prepare('UPDATE kegiatan SET publik = ? WHERE id = ?')->execute([!empty($b['publik']) ? 1 : 0, $id]);
    out(['ok' => true]);
}
if ($method === 'DELETE') {
    $st = db()->prepare('SELECT file_path FROM foto WHERE kegiatan_id = ?'); $st->execute([$id]);
    foreach ($st->fetchAll() as $f) { @unlink(UPLOAD_DIR . basename($f['file_path'])); }
    db()->prepare('DELETE FROM kegiatan WHERE id = ?')->execute([$id]);   // foto ikut terhapus (CASCADE)
    out(['ok' => true]);
}
fail('Metode tidak diizinkan.', 405);
