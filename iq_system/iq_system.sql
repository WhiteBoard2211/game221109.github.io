CREATE DATABASE IF NOT EXISTS iq_system;
USE iq_system;

CREATE TABLE provinsi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100)
);

CREATE TABLE kabupaten (
  id INT AUTO_INCREMENT PRIMARY KEY,
  provinsi_id INT,
  nama VARCHAR(100),
  FOREIGN KEY (provinsi_id) REFERENCES provinsi(id)
);

CREATE TABLE kecamatan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kabupaten_id INT,
  nama VARCHAR(100),
  FOREIGN KEY (kabupaten_id) REFERENCES kabupaten(id)
);

CREATE TABLE sekolah (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kecamatan_id INT,
  nama VARCHAR(150),
  FOREIGN KEY (kecamatan_id) REFERENCES kecamatan(id)
);

CREATE TABLE kelas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sekolah_id INT,
  nama VARCHAR(50),
  FOREIGN KEY (sekolah_id) REFERENCES sekolah(id)
);

CREATE TABLE siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kelas_id INT,
  nama VARCHAR(150),
  iq_score INT,
  FOREIGN KEY (kelas_id) REFERENCES kelas(id)
);

-- Contoh data awal wilayah (opsional)
INSERT INTO provinsi (nama) VALUES ('Jawa Barat'), ('DKI Jakarta');
INSERT INTO kabupaten (provinsi_id, nama) VALUES 
(1, 'Bandung'), (1, 'Bekasi'), (2, 'Jakarta Timur');
INSERT INTO kecamatan (kabupaten_id, nama) VALUES 
(1, 'Antapani'), (2, 'Tambun Selatan'), (3, 'Cakung');
INSERT INTO sekolah (kecamatan_id, nama) VALUES
(1, 'SMPN 1 Antapani'), (2, 'SMPN 2 Bekasi'), (3, 'SMPN 3 Jakarta');
INSERT INTO kelas (sekolah_id, nama) VALUES
(1, '7A'), (1, '7B'), (2, '8A'), (3, '9A');


-- === Performance indexes for 100k+ records ===
ALTER TABLE kabupaten  ADD INDEX idx_provinsi_id (provinsi_id);
ALTER TABLE kecamatan  ADD INDEX idx_kabupaten_id (kabupaten_id);
ALTER TABLE sekolah    ADD INDEX idx_kecamatan_id (kecamatan_id);
ALTER TABLE kelas      ADD INDEX idx_sekolah_id (sekolah_id);
ALTER TABLE siswa      ADD INDEX idx_kelas_id (kelas_id), ADD INDEX idx_nama (nama);
ALTER TABLE siswa
ADD COLUMN gaya_belajar_1 VARCHAR(100) AFTER iq_score,
ADD COLUMN gaya_belajar_2 VARCHAR(100) AFTER gaya_belajar_1;

-- ================================================
-- TABEL GAYA BELAJAR (Relasi ke tabel siswa)
-- ================================================
CREATE TABLE gaya_belajar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  siswa_id INT NOT NULL,
  gaya_belajar_1 VARCHAR(100),
  gaya_belajar_2 VARCHAR(100),
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
);

ALTER TABLE gaya_belajar ADD INDEX idx_siswa_id (siswa_id);