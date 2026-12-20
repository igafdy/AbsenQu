CREATE DATABASE IF NOT EXISTS absensi_bakesbangpol CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE absensi_bakesbangpol;

DROP TABLE IF EXISTS absensi;
DROP TABLE IF EXISTS karyawan;
DROP TABLE IF EXISTS jabatan;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE jabatan (
  id_jabatan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_jabatan VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE karyawan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nik VARCHAR(30) NOT NULL UNIQUE,
  nama_lengkap VARCHAR(100) NOT NULL,
  jenis_kelamin ENUM('L','P') NOT NULL,
  jabatan_id INT UNSIGNED NOT NULL,
  no_hp VARCHAR(20) NULL,
  alamat TEXT NULL,
  status_aktif TINYINT(1) NOT NULL DEFAULT 1,
  password VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_karyawan_jabatan FOREIGN KEY (jabatan_id) REFERENCES jabatan(id_jabatan) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE absensi (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  karyawan_id INT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  status ENUM('HADIR','IZIN','SAKIT','WFH') NOT NULL,
  jam_masuk TIME NULL,
  jam_pulang TIME NULL,
  keterangan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_karyawan_tanggal (karyawan_id, tanggal),
  CONSTRAINT fk_absensi_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO jabatan (nama_jabatan) VALUES ('Kepala Badan'),('Kepala Bidang'),('Kepala Sub Bagian'),('Staf Pelaksana'),('Tenaga Ahli');

INSERT INTO karyawan (nik,nama_lengkap,jenis_kelamin,jabatan_id,no_hp,alamat,status_aktif) VALUES
('3171000000000001','Budi Santoso','L',2,'081234567801','Jakarta Pusat',1),
('3171000000000002','Andi Pratama','L',4,'081234567802','Jakarta Selatan',1),
('3171000000000003','Siti Rahmawati','P',3,'081234567803','Jakarta Timur',1),
('3171000000000004','Dewi Lestari','P',4,'081234567804','Jakarta Barat',1),
('3171000000000005','Rudi Hartono','L',5,'081234567805','Jakarta Utara',1);

INSERT INTO absensi (karyawan_id,tanggal,status,jam_masuk,jam_pulang,keterangan) VALUES
(1,CURDATE(),'HADIR','07:45:00','16:30:00',NULL),
(2,CURDATE(),'WFH','08:00:00','16:00:00','Bekerja dari rumah'),
(3,CURDATE(),'SAKIT',NULL,NULL,'Demam, surat dokter menyusul'),
(4,CURDATE(),'IZIN',NULL,NULL,'Keperluan keluarga'),
(1,DATE_SUB(CURDATE(),INTERVAL 1 DAY),'HADIR','07:50:00','16:35:00',NULL),
(2,DATE_SUB(CURDATE(),INTERVAL 1 DAY),'HADIR','07:55:00','16:30:00',NULL);
-- Admin dibuat lewat http://localhost/sistem-absensi-karyawan/setup.php (password di-hash dengan password_hash)
