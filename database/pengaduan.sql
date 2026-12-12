CREATE TABLE IF NOT EXISTS riwayat_pengaduan (
    id_riwayat BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pengaduan INT NOT NULL,
    status_baru VARCHAR(32) NULL,
    tanggapan_baru TEXT NULL,
    waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (id_pengaduan, id_riwayat),
    FOREIGN KEY (id_pengaduan) REFERENCES pengaduan (id_pengaduan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS katalog_pengaduan (
    id_layanan INT PRIMARY KEY,
    FOREIGN KEY (id_layanan) REFERENCES layanan (id_layanan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO katalog_pengaduan (id_layanan)
SELECT id_layanan FROM layanan WHERE TRIM(nama_layanan) = 'Pengaduan Masyarakat';
