# Backend PANTAS BAGINDA (PHP + MySQL)
Di-hosting **terpisah** dari GitHub Pages.

## Kebutuhan
- PHP 7.4+ dengan `pdo_mysql`, `mbstring`, `fileinfo`
- MySQL 8 atau MariaDB 10.3+
- HTTPS dengan sertifikat valid (wajib; halaman HTTPS tidak boleh memanggil HTTP)
- Folder `uploads/` dapat ditulis PHP; batas unggah minimal 3 MB
- Metode GET, POST, PUT, PATCH, DELETE, OPTIONS tidak diblokir
- Hosting tidak menyisipkan halaman verifikasi anti-bot pada respons (sering terjadi di hosting gratis dan memutus panggilan API)

## Pemasangan
1. Buat database dan user database di panel hosting.
2. phpMyAdmin > pilih database > Import `database/schema.sql`. (Uji coba saja: `data_contoh.sql`.)
3. Unggah `api/` dan `uploads/` berdampingan, misalnya `public_html/pantas/api` dan `public_html/pantas/uploads`. Sertakan file `.htaccess`. Folder `database/` tidak perlu diunggah.
4. Salin `api/config.local.example.php` menjadi `api/config.local.php` dan isi semua nilainya.
5. Buka `https://domain-anda/pantas/api/setup.php`, masukkan SETUP_KEY, buat admin, lalu **hapus `setup.php`**.
6. Uji `https://domain-anda/pantas/api/kegiatan.php`: hasilnya harus JSON `{"admin":false,"data":[...]}`.
7. Isi alamat `.../pantas/api` ke `js/config.js` di frontend.

## Memindahkan data lama (XAMPP)
Ekspor database `simondes_baginda` dari phpMyAdmin lokal, impor ke database hosting, **lalu** impor `schema.sql` (menambah tabel `sesi` dan `login_gagal`). Salin isi folder `uploads/` lama ke `uploads/` di server. Akun admin lama tetap berlaku.

## API
| Endpoint | Metode | Akses | Fungsi |
|---|---|---|---|
| kegiatan.php | GET | publik / admin | Daftar (publik: hanya yang dipublikasikan, tanpa anggaran) |
| kegiatan.php | POST | admin | Tambah |
| kegiatan.php?id= | PUT / PATCH / DELETE | admin | Ubah / publikasi / hapus |
| foto.php | POST (multipart: kegiatan_id, keterangan, file) | admin | Unggah |
| foto.php?id= | DELETE | admin | Hapus |
| auth.php?aksi=login | POST {username,password} | - | Mengembalikan `token` |
| auth.php?aksi=logout | POST | admin | Mencabut token |

Akses admin memakai header `Authorization: Bearer <token>`, berlaku 8 jam. Galat berbentuk `{"error":"..."}`.

Jika backend diganti (Node, layanan lain), pertahankan kontrak di atas agar frontend tidak perlu diubah. Foto dengan path relatif dianggap berada di induk folder `api/`; URL lengkap juga diterima.

## Keamanan
Cadangkan database dan `uploads/` berkala. Jangan commit `config.local.php`. CORS bukan pengganti autentikasi; semua operasi tulis memeriksa token. Pembatas login berbasis IP, sehingga di belakang proxy/CDN beberapa pengguna bisa berbagi batas.
