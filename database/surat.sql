ALTER TABLE pengajuan_layanan MODIFY status_pengajuan
    ENUM('Menunggu Verifikasi','Diproses','Selesai','Ditolak','Perlu Perbaikan') DEFAULT 'Menunggu Verifikasi';

CREATE TABLE IF NOT EXISTS layanan_surat (
    id_layanan INT PRIMARY KEY,
    dokumen_wajib TEXT NOT NULL,
    dokumen_opsional TEXT NOT NULL,
    FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS proses_surat (
    id_pengajuan INT PRIMARY KEY,
    versi INT UNSIGNED NOT NULL DEFAULT 0,
    nama_hasil VARCHAR(150),
    pdf_hasil MEDIUMBLOB,
    selesai_pada DATETIME,
    FOREIGN KEY (id_pengajuan) REFERENCES pengajuan_layanan(id_pengajuan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS berkas_surat (
    id_berkas INT AUTO_INCREMENT PRIMARY KEY,
    id_pengajuan INT NOT NULL,
    label VARCHAR(150) NOT NULL,
    wajib BOOLEAN NOT NULL,
    nama_file VARCHAR(150),
    mime VARCHAR(64),
    isi MEDIUMBLOB,
    alasan_perbaikan TEXT,
    dokumen_lama INT UNIQUE,
    FOREIGN KEY (id_pengajuan) REFERENCES pengajuan_layanan(id_pengajuan) ON DELETE CASCADE,
    FOREIGN KEY (dokumen_lama) REFERENCES dokumen_pengajuan(id_dokumen) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS penggantian_berkas (
    id_berkas INT PRIMARY KEY,
    diganti_pada DATETIME NOT NULL,
    FOREIGN KEY (id_berkas) REFERENCES berkas_surat(id_berkas) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

START TRANSACTION;
INSERT IGNORE INTO layanan_surat (id_layanan,dokumen_wajib,dokumen_opsional)
SELECT id_layanan, CONCAT('Identitas pemohon', CHAR(10), 'Dokumen pendukung'), ''
FROM layanan WHERE TRIM(nama_layanan) = 'Permohonan Surat Keterangan';

-- Permohonan terdahulu mempertahankan berkas dan status aslinya.
INSERT INTO berkas_surat (id_pengajuan,label,wajib,dokumen_lama)
SELECT p.id_pengajuan, COALESCE(NULLIF(d.nama_dokumen,''),'Dokumen pendukung'), FALSE, d.id_dokumen
FROM pengajuan_layanan p JOIN layanan_surat s USING (id_layanan)
LEFT JOIN dokumen_pengajuan d USING (id_pengajuan)
LEFT JOIN proses_surat t ON t.id_pengajuan=p.id_pengajuan WHERE t.id_pengajuan IS NULL;
INSERT IGNORE INTO proses_surat (id_pengajuan)
SELECT p.id_pengajuan FROM pengajuan_layanan p JOIN layanan_surat s USING (id_layanan);
COMMIT;
