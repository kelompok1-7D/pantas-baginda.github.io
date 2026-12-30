<?php
/* Salin menjadi config.local.php dan isi. Jangan pernah diunggah ke GitHub. */
return [
    'DB_HOST' => 'localhost',
    'DB_NAME' => 'nama_database',
    'DB_USER' => 'user_database',
    'DB_PASS' => 'kata_sandi_database',
    'SETUP_KEY' => '',   // isi teks acak panjang, dipakai sekali saat membuat admin
    // Asal frontend saja: tanpa path dan tanpa garis miring di akhir
    'ALLOWED_ORIGINS' => ['https://USERNAME.github.io'],
];
