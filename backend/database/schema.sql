-- PANTAS BAGINDA - skema database MySQL/MariaDB
-- Buat/pilih database di panel hosting, lalu impor file ini ke database tersebut.
-- Aman dijalankan pada database lama: tabel yang sudah ada tidak diubah.

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nama VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kegiatan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(200) NOT NULL,
  kategori ENUM('Infrastruktur','Pendidikan','Kesehatan','Ekonomi','Lingkungan','Sosial Budaya') NOT NULL,
  lokasi VARCHAR(200),
  anggaran DECIMAL(15,2) NOT NULL DEFAULT 0,
  sumber_dana VARCHAR(150),
  tgl_mulai DATE NOT NULL,
  tgl_selesai DATE NOT NULL,
  progres TINYINT UNSIGNED NOT NULL DEFAULT 0,
  status ENUM('belum','jalan','selesai') NOT NULL DEFAULT 'belum',
  publik TINYINT(1) NOT NULL DEFAULT 0,
  deskripsi TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_publik (publik),
  CONSTRAINT chk_progres CHECK (progres BETWEEN 0 AND 100)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS foto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kegiatan_id INT NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  keterangan VARCHAR(200),
  tgl_foto DATE,
  progres_saat_foto TINYINT UNSIGNED,
  FOREIGN KEY (kegiatan_id) REFERENCES kegiatan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sesi admin (token) dan pembatas percobaan login
CREATE TABLE IF NOT EXISTS sesi (
  token_hash CHAR(64) PRIMARY KEY,
  user_id INT NOT NULL,
  kedaluwarsa DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS login_gagal (
  ip VARCHAR(45) NOT NULL,
  waktu DATETIME NOT NULL,
  INDEX idx_ip_waktu (ip, waktu)
) ENGINE=InnoDB;
