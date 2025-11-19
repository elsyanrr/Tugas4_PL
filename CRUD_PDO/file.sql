
CREATE DATABASE db_tanaman;
USE db_tanaman;

CREATE TABLE tanaman (
    id_tanaman INT PRIMARY KEY AUTO_INCREMENT,
    nama_tanaman VARCHAR(100) NOT NULL,
    jenis VARCHAr(50) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    stok INT NOT NULL
);


