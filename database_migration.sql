-- ===================================================
-- Database Migration: Sistem Kelola Ruang Kelas
-- ===================================================

-- Tabel Master Ruang Kelas
CREATE TABLE IF NOT EXISTS `tb_ruang_kelas` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_ruang` VARCHAR(50) NOT NULL,
  `nama_ruang` VARCHAR(100) NULL,
  `gedung` ENUM('A','B','C') NOT NULL DEFAULT 'A',
  `lantai` VARCHAR(10) NULL,
  `kapasitas` INT(11) NOT NULL DEFAULT 0,
  `fasilitas` TEXT NULL COMMENT 'AC, Proyektor, Whiteboard, dll',
  `status` ENUM('aktif','tidak_aktif') NOT NULL DEFAULT 'aktif',
  `keterangan` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_ruang` (`kode_ruang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Dosen
CREATE TABLE IF NOT EXISTS `tb_dosen` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_dosen` VARCHAR(50) NOT NULL,
  `nama_dosen` VARCHAR(100) NOT NULL,
  `nip` VARCHAR(50) NULL,
  `mata_kuliah` VARCHAR(200) NOT NULL,
  `fakultas` VARCHAR(100) NULL COMMENT 'Fisipol, Teknik, dll',
  `email` VARCHAR(100) NULL,
  `telepon` VARCHAR(20) NULL,
  `status` ENUM('aktif','tidak_aktif') NOT NULL DEFAULT 'aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_dosen` (`kode_dosen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Jadwal Kelas
CREATE TABLE IF NOT EXISTS `tb_jadwal_kelas` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_ruang` INT(11) NOT NULL,
  `id_dosen` INT(11) NOT NULL,
  `hari` ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NOT NULL,
  `tanggal` DATE NULL COMMENT 'Untuk kelas dengan jadwal spesifik',
  `semester` VARCHAR(20) NULL COMMENT 'Ganjil/Genap/Tahun',
  `keterangan` TEXT NULL,
  `status` ENUM('aktif','selesai','dibatalkan') NOT NULL DEFAULT 'aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_ruang` (`id_ruang`),
  KEY `id_dosen` (`id_dosen`),
  CONSTRAINT `fk_jadwal_ruang` FOREIGN KEY (`id_ruang`) REFERENCES `tb_ruang_kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_jadwal_dosen` FOREIGN KEY (`id_dosen`) REFERENCES `tb_dosen` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===================================================
-- Sample Data untuk Testing
-- ===================================================

-- Insert Sample Ruang Kelas
INSERT INTO `tb_ruang_kelas` (`kode_ruang`, `nama_ruang`, `gedung`, `lantai`, `kapasitas`, `fasilitas`, `status`, `keterangan`) VALUES
('UGM-101', 'Ruang Kuliah 101', 'A', '1', 40, 'AC, Proyektor, Whiteboard', 'aktif', 'Ruang kuliah umum lantai 1'),
('UGM-102', 'Ruang Kuliah 102', 'A', '1', 35, 'AC, Proyektor', 'aktif', 'Ruang kuliah umum lantai 1'),
('UGM-201', 'Ruang Kuliah 201', 'A', '2', 50, 'AC, Proyektor, Sound System, Whiteboard', 'aktif', 'Ruang kuliah besar lantai 2'),
('UGM-12', 'Lab Komputer 12', 'B', '1', 30, 'AC, Proyektor, 30 PC, Whiteboard', 'aktif', 'Lab komputer dengan fasilitas lengkap'),
('UGM-B201', 'Ruang Seminar', 'B', '2', 80, 'AC, Proyektor, Sound System, Mic Wireless', 'aktif', 'Ruang seminar besar'),
('UGM-C101', 'Ruang Diskusi', 'C', '1', 20, 'AC, TV LED, Whiteboard', 'aktif', 'Ruang untuk diskusi kelompok'),
('UGM-C102', 'Ruang Tutorial', 'C', '1', 25, 'AC, Proyektor', 'tidak_aktif', 'Sedang dalam perbaikan');

-- Insert Sample Dosen
INSERT INTO `tb_dosen` (`kode_dosen`, `nama_dosen`, `nip`, `mata_kuliah`, `fakultas`, `email`, `telepon`, `status`) VALUES
('DSN001', 'Prof. Dr. Budi Santoso', '196501011990031001', 'Ilmu Politik', 'Fisipol', 'budi.santoso@ugm.ac.id', '081234567890', 'aktif'),
('DSN002', 'Dr. Siti Rahmawati, M.Si', '197203151998022001', 'Sosiologi', 'Fisipol', 'siti.rahmawati@ugm.ac.id', '081234567891', 'aktif'),
('DSN003', 'Dr. Ahmad Fauzi, M.Kom', '198005102005011002', 'Pemrograman Web', 'Teknik', 'ahmad.fauzi@ugm.ac.id', '081234567892', 'aktif'),
('DSN004', 'Dr. Rina Kusuma, M.Pd', '197812252003122001', 'Pendidikan Kewarganegaraan', 'Fisipol', 'rina.kusuma@ugm.ac.id', '081234567893', 'aktif'),
('DSN005', 'Prof. Ir. Joko Widodo, M.T', '196308172000031001', 'Sistem Informasi', 'Teknik', 'joko.widodo@ugm.ac.id', '081234567894', 'aktif');

-- Insert Sample Jadwal Kelas
INSERT INTO `tb_jadwal_kelas` (`id_ruang`, `id_dosen`, `hari`, `jam_mulai`, `jam_selesai`, `semester`, `keterangan`, `status`) VALUES
-- Senin
(1, 1, 'Senin', '08:00:00', '10:00:00', 'Ganjil 2024/2025', 'Kelas Ilmu Politik A', 'aktif'),
(2, 3, 'Senin', '10:00:00', '12:00:00', 'Ganjil 2024/2025', 'Kelas Pemrograman Web B', 'aktif'),
(4, 3, 'Senin', '13:00:00', '15:00:00', 'Ganjil 2024/2025', 'Praktikum Pemrograman Web', 'aktif'),
-- Selasa
(3, 2, 'Selasa', '08:00:00', '10:00:00', 'Ganjil 2024/2025', 'Kelas Sosiologi Besar', 'aktif'),
(1, 4, 'Selasa', '13:00:00', '15:00:00', 'Ganjil 2024/2025', 'Pendidikan Kewarganegaraan', 'aktif'),
-- Rabu
(4, 5, 'Rabu', '10:00:00', '12:00:00', 'Ganjil 2024/2025', 'Sistem Informasi Lab', 'aktif'),
(5, 1, 'Rabu', '14:00:00', '16:00:00', 'Ganjil 2024/2025', 'Seminar Politik Internasional', 'aktif'),
-- Kamis
(1, 2, 'Kamis', '08:00:00', '10:00:00', 'Ganjil 2024/2025', 'Sosiologi Perkotaan', 'aktif'),
(6, 4, 'Kamis', '13:00:00', '15:00:00', 'Ganjil 2024/2025', 'Diskusi Kelompok PKN', 'aktif'),
-- Jumat
(2, 5, 'Jumat', '08:00:00', '10:00:00', 'Ganjil 2024/2025', 'Sistem Informasi Manajemen', 'aktif'),
(4, 3, 'Jumat', '13:00:00', '15:00:00', 'Ganjil 2024/2025', 'Workshop Web Development', 'aktif');

-- ===================================================
-- Indexes untuk performa query
-- ===================================================

CREATE INDEX idx_ruang_gedung ON tb_ruang_kelas(gedung);
CREATE INDEX idx_ruang_status ON tb_ruang_kelas(status);
CREATE INDEX idx_dosen_status ON tb_dosen(status);
CREATE INDEX idx_jadwal_hari ON tb_jadwal_kelas(hari);
CREATE INDEX idx_jadwal_status ON tb_jadwal_kelas(status);
