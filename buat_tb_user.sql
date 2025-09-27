-- SQL untuk membuat tabel user
CREATE TABLE tb_user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('User','Admin') NOT NULL DEFAULT 'User',
    nisn VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pastikan nisn mengacu pada tb_informasi_siswa (opsional foreign key)
-- ALTER TABLE tb_user ADD CONSTRAINT fk_nisn FOREIGN KEY (nisn) REFERENCES tb_informasi_siswa(nisn);