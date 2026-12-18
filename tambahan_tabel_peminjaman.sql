-- Jalankan di phpMyAdmin pada database karesbook_db.
-- Tabel users yang sudah ada tidak dihapus atau diubah.
USE karesbook_db;

CREATE TABLE IF NOT EXISTS peminjaman_buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul_buku VARCHAR(200) NOT NULL,
    penulis VARCHAR(150) DEFAULT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    catatan TEXT DEFAULT NULL,
    status ENUM('Menunggu', 'Disetujui', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_peminjaman_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_peminjaman_status (status),
    INDEX idx_peminjaman_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Role administrator pada database Karesbook menggunakan nama 'pustakawan'.
-- Akun admin@karesbook.id sudah disediakan pada database.sql yang kamu kirim.
