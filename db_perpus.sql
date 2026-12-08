CREATE DATABASE IF NOT EXISTS db_perpustakaan_simpel;
USE db_perpustakaan_simpel;

DROP TABLE IF EXISTS detail_peminjaman;
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS anggota;
DROP TABLE IF EXISTS kategori;

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

CREATE TABLE buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul_buku VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    id_kategori INT NOT NULL,
    CONSTRAINT fk_buku_kategori FOREIGN KEY (id_kategori)
        REFERENCES kategori(id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE anggota (
    id_anggota INT AUTO_INCREMENT PRIMARY KEY,
    nama_anggota VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL
);

CREATE TABLE peminjaman (
    id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NULL,
    denda INT NOT NULL DEFAULT 0,
    status ENUM('Dipinjam', 'Kembali') NOT NULL DEFAULT 'Dipinjam',
    CONSTRAINT fk_peminjaman_anggota FOREIGN KEY (id_anggota)
        REFERENCES anggota(id_anggota) ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE detail_peminjaman (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_peminjaman INT NOT NULL,
    id_buku INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_detail_peminjaman FOREIGN KEY (id_peminjaman)
        REFERENCES peminjaman(id_peminjaman) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detail_buku FOREIGN KEY (id_buku)
        REFERENCES buku(id_buku) ON UPDATE CASCADE ON DELETE RESTRICT
);

ALTER TABLE anggota ADD COLUMN alamat VARCHAR(150) NULL AFTER no_hp;

INSERT INTO kategori (nama_kategori) VALUES
('Teknologi'),
('Pendidikan'),
('Sastra'),
('Sains'),
('Sejarah'),
('Ekonomi'),
('Psikologi'),
('Bahasa'),
('Seni'),
('Umum');

INSERT INTO buku (judul_buku, penulis, stok, id_kategori) VALUES
('Dasar Basis Data', 'Budi Raharjo', 8, 1),
('Pemrograman PHP & MySQL', 'Abdul Kadir', 10, 1),
('Media Pembelajaran', 'Azhar Arsyad', 7, 2),
('Laskar Pelangi', 'Andrea Hirata', 5, 3),
('Kalkulus Dasar', 'Purcell', 6, 4),
('Sejarah Nusantara', 'Sartono K.', 4, 5),
('Manajemen Bisnis', 'Rhenald Kasali', 9, 6),
('Psikologi Belajar', 'Muhibbin Syah', 8, 7),
('Tata Bahasa Indonesia', 'Badan Bahasa', 12, 8),
('Desain Grafis Dasar', 'Don Norman', 6, 9);

INSERT INTO anggota (nama_anggota, no_hp, alamat) VALUES
('Melani Puspa Indira', '083192450001', 'Rajabasa, Bandar Lampung'),
('Fara Ananta', '083192450002', 'Kedaton, Bandar Lampung'),
('Nada Arunika', '083192450003', 'Kedaton, Bandar Lampung'),
('Rizka Putri', '083192450004', 'Kemiling, Bandar Lampung'),
('Safa Naura', '083192450005', 'Way Halim, Bandar Lampung'),
('Dirga Syaputra', '083192450006', 'Sukabumi, Bandar Lampung'),
('Anita Ramania', '083192450007', 'Tanjung Karang, Bandar Lampung'),
('Fajri Alfajar', '083192450008', 'Langkapura, Bandar Lampung'),
('Intania kurnia', '083192450009', 'Sukarame, Bandar Lampung'),
('Bagus Ramadhan', '083192450010', 'Enggal, Bandar Lampung');

INSERT INTO peminjaman (id_anggota, tanggal_pinjam, tanggal_kembali, denda, status) VALUES
(1, '2026-10-01', '2026-10-06', 0, 'Kembali'),
(2, '2026-10-02', '2026-10-11', 4000, 'Kembali'),
(3, '2026-10-05', '2026-10-10', 0, 'Kembali'),
(4, '2026-10-08', '2026-10-18', 6000, 'Kembali'),
(5, '2026-10-12', '2026-10-17', 0, 'Kembali'),
(6, '2026-11-01', '2026-11-06', 0, 'Kembali'),
(7, '2026-11-10', '2026-11-19', 4000, 'Kembali'),
(8, '2026-11-28', NULL, 0, 'Dipinjam'),
(9, '2026-12-01', NULL, 0, 'Dipinjam'),
(10, '2026-12-03', NULL, 0, 'Dipinjam');

INSERT INTO detail_peminjaman (id_peminjaman, id_buku, jumlah) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(4, 4, 1),
(5, 5, 1),
(6, 1, 1),
(7, 6, 1),
(8, 2, 1),
(9, 3, 1),
(10, 7, 1);


SELECT judul_buku, penulis, stok FROM buku WHERE stok > 5 ORDER BY stok DESC;

SELECT k.nama_kategori,
       COUNT(b.id_buku) AS jumlah_judul,
       COALESCE(SUM(b.stok), 0) AS total_stok,
       COALESCE(ROUND(AVG(b.stok), 1), 0) AS rata_stok,
       COALESCE(MIN(b.stok), 0) AS min_stok,
       COALESCE(MAX(b.stok), 0) AS max_stok
FROM kategori k
LEFT JOIN buku b ON k.id_kategori = b.id_kategori
GROUP BY k.id_kategori, k.nama_kategori
ORDER BY total_stok DESC;
