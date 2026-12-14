-- ============================================
-- STRUKTUR DATABASE PROJECT
-- Jalankan file ini di SSMS (New Query -> tempel -> Execute)
-- Kalau ada yang menambah/mengubah tabel, UPDATE file ini juga.
-- ============================================

IF DB_ID('belajar_php') IS NULL
    CREATE DATABASE belajar_php;
GO

USE belajar_php;
GO

IF OBJECT_ID('mahasiswa', 'U') IS NULL
BEGIN
    CREATE TABLE mahasiswa (
        id      INT IDENTITY(1,1) PRIMARY KEY,
        nama    NVARCHAR(100) NOT NULL,
        jurusan NVARCHAR(100) NOT NULL
    );

    INSERT INTO mahasiswa (nama, jurusan) VALUES
    (N'Budi', N'Informatika'),
    (N'Siti', N'Sistem Informasi');
END
GO
