-- Script untuk mengupdate nama user sesuai jabatan Dinas Pariwisata
-- Jalankan script ini setelah import database gdss_project.sql

USE gdss_project;

-- Update nama DM1 menjadi Kepala Dinas Pariwisata
UPDATE users SET name = 'Kepala Dinas Pariwisata' WHERE user_id = 1;

-- Update nama DM2 menjadi Manager Dinas Pariwisata
UPDATE users SET name = 'Manager Dinas Pariwisata' WHERE user_id = 2;

-- Update nama DM3 menjadi Petugas Dinas Pariwisata
UPDATE users SET name = 'Petugas Dinas Pariwisata' WHERE user_id = 3;

-- Tampilkan hasil update
SELECT user_id, name, username, role FROM users WHERE role IN ('dm1', 'dm2', 'dm3');
