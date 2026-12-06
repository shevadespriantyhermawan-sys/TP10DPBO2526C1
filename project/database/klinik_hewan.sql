-- ============================================================
--  Database : klinik_hewan  (PawCare - Klinik Hewan)
--  Import file ini lewat phpMyAdmin / mysql CLI
-- ============================================================
CREATE DATABASE IF NOT EXISTS klinik_hewan CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE klinik_hewan;

DROP TABLE IF EXISTS kunjungan;
DROP TABLE IF EXISTS hewan;
DROP TABLE IF EXISTS dokter;
DROP TABLE IF EXISTS pemilik;

-- Tabel 1: pemilik hewan
CREATE TABLE pemilik (
    id            INT(11) NOT NULL AUTO_INCREMENT,
    nama_pemilik  VARCHAR(100) NOT NULL,
    telepon       VARCHAR(20)  NOT NULL,
    alamat        VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

-- Tabel 2: dokter hewan
CREATE TABLE dokter (
    id            INT(11) NOT NULL AUTO_INCREMENT,
    nama_dokter   VARCHAR(100) NOT NULL,
    spesialisasi  VARCHAR(100) NOT NULL,
    telepon       VARCHAR(20)  NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

-- Tabel 3: hewan (relasi ke pemilik)  -> FK #1
CREATE TABLE hewan (
    id          INT(11) NOT NULL AUTO_INCREMENT,
    nama_hewan  VARCHAR(100) NOT NULL,
    jenis       VARCHAR(30)  NOT NULL,
    umur        INT(11)      NOT NULL DEFAULT 0,
    id_pemilik  INT(11)      NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_hewan_pemilik FOREIGN KEY (id_pemilik)
        REFERENCES pemilik (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabel 4: kunjungan (relasi ke hewan & dokter) -> FK #2 dan FK #3
CREATE TABLE kunjungan (
    id          INT(11) NOT NULL AUTO_INCREMENT,
    id_hewan    INT(11) NOT NULL,
    id_dokter   INT(11) NOT NULL,
    tanggal     DATE    NOT NULL,
    keluhan     VARCHAR(255) NOT NULL,
    diagnosa    VARCHAR(255) NULL,
    biaya       INT(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    CONSTRAINT fk_kunjungan_hewan  FOREIGN KEY (id_hewan)  REFERENCES hewan (id)  ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_kunjungan_dokter FOREIGN KEY (id_dokter) REFERENCES dokter (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------- DATA AWAL ----------------------
INSERT INTO pemilik (nama_pemilik, telepon, alamat) VALUES
('Rina Maharani',  '081234567801', 'Jl. Setiabudi No. 12, Bandung'),
('Dimas Prakoso',  '081234567802', 'Jl. Dago Atas No. 5, Bandung'),
('Salsabila Putri','081234567803', 'Jl. Cihampelas No. 88, Bandung');

INSERT INTO dokter (nama_dokter, spesialisasi, telepon) VALUES
('drh. Anindya Kusuma', 'Hewan Kecil (Kucing & Anjing)', '085711110001'),
('drh. Bagas Wirawan',  'Satwa Eksotis',                 '085711110002');

INSERT INTO hewan (nama_hewan, jenis, umur, id_pemilik) VALUES
('Mochi',  'Kucing',  2, 1),
('Bruno',  'Anjing',  4, 2),
('Cokelat','Kelinci', 1, 3),
('Luna',   'Kucing',  3, 3);

INSERT INTO kunjungan (id_hewan, id_dokter, tanggal, keluhan, diagnosa, biaya) VALUES
(1, 1, '2026-12-01', 'Bersin-bersin dan mata berair', 'Flu kucing ringan', 150000),
(2, 1, '2026-12-03', 'Vaksinasi tahunan',             'Sehat',             250000),
(3, 2, '2026-12-04', 'Nafsu makan menurun',           'Gangguan pencernaan', 175000);
