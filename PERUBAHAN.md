# Daftar perubahan
## Ditambahkan
- pantas-baginda/js/config.js, .nojekyll, assets/.gitkeep
- backend/api/config.local.example.php, backend/api/.htaccess, backend/README.md, PERUBAHAN.md
## Diubah
- index.html: memuat config.js; ikon kosong agar tidak ada 404 favicon
- js/store.js: URL API dari konfigurasi, token Bearer, penanganan sesi habis, URL foto
- js/app.js: login/logout berbasis token, pemberitahuan galat di halaman data, cegah galat saat kegiatan yang diedit sudah tidak ada
- js/actions.js, js/views.js: URL foto di-escape; teks petunjuk PDF (semula merujuk menu "halaman artefak" yang tidak ada di website)
- js/data.js: komentar
- README.md: ditulis ulang
- backend/api/config.php: kredensial di config.local.php, CORS, autentikasi token (sebelumnya sesi cookie)
- backend/api/auth.php: menerbitkan/mencabut token; pembatas login di database
- backend/api/setup.php: wajib SETUP_KEY
- backend/database/schema.sql: tanpa CREATE DATABASE/USE; tabel sesi dan login_gagal
- backend/database/data_contoh.sql: tanpa USE
## Dipindahkan (keluar dari frontend)
- api/, database/, uploads/ -> backend/
## Tidak berubah
- css/style.css, js/profil.js, js/utils.js, backend/api/kegiatan.php, backend/api/foto.php, backend/uploads/.htaccess
## Dihapus
- Tidak ada file yang dihapus.
