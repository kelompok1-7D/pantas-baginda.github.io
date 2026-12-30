# PANTAS BAGINDA (versi GitHub Pages)
Pemantauan Pembangunan Transparan, Akuntabel, dan Sistematis. Desa Baginda, Kec. Sumedang Selatan, Kab. Sumedang.

Folder ini adalah **frontend statis** (HTML, CSS, JavaScript). Data kegiatan, foto, dan login admin memerlukan backend eksternal (paket `backend/`, di-hosting terpisah).

## Status fitur
| Fitur | Tanpa backend | Dengan backend |
|---|---|---|
| Profil Desa, navigasi, tampilan desktop/mobile | Berfungsi | Berfungsi |
| Informasi Publik (daftar, filter, detail, foto) | Tidak ada data | Perlu backend |
| Login dan logout admin | Tidak berfungsi | Perlu backend |
| Dashboard, Data Pembangunan, Tambah/Edit/Hapus, publikasi | Tidak dapat diakses | Perlu backend |
| Unggah, tampil, hapus foto | Tidak dapat diakses | Perlu backend |
| Laporan, salin rekap, cetak | Tidak dapat diakses | Perlu backend |

Tidak ada data tiruan. Selama backend belum dihubungkan, halaman menampilkan pemberitahuan.

## Upload ke GitHub Pages
1. Buat repository baru di GitHub (akun gratis memerlukan repository publik).
2. **Add file > Upload files**, lalu seret **isi** folder ini sehingga `index.html` berada di akar repository. Commit.
3. **Settings > Pages > Build and deployment**: Source = *Deploy from a branch*, Branch = `main`, folder `/ (root)`, lalu Save.
4. Tunggu beberapa menit, lalu buka `https://USERNAME.github.io/NAMA-REPO/`.

File `.nojekyll` diawali titik sehingga bisa tersembunyi di komputer. Jika tidak ikut terunggah, buat lewat **Add file > Create new file**.

**Jangan unggah folder `backend/` ke repository ini.**

## Menghubungkan backend
1. Siapkan backend mengikuti `backend/README.md`.
2. Ubah `js/config.js`, isi `API_BASE_URL` dengan alamat HTTPS folder `api/`.
3. Di backend, isi `ALLOWED_ORIGINS` dengan `https://USERNAME.github.io` (tanpa nama repo).
4. Commit, tunggu deploy, lalu muat ulang dengan Ctrl+F5.

## Struktur
`index.html`, `css/`, `js/` (config.js = alamat API, store.js = pemanggil API), `assets/` (kosong; proyek asli tidak memakai file gambar/ikon), `.nojekyll`.
