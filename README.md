🌸 SakuraNote

Web Manajemen Nota Berbasis PHP & MySQL

SakuraNote adalah aplikasi web sederhana untuk mengelola nota/invoice yang dibangun menggunakan PHP Native dan MySQL (phpMyAdmin) dengan tampilan tema sakura.
Project ini cocok untuk tugas kuliah, latihan CRUD, dan pengembangan web dasar–menengah.

 Fitur Utama

 Login, Register, Logout

 CRUD Nota (Tambah, Edit, Hapus)

Dashboard Ringkasan Data

Print Nota

Export Laporan ke Word (.doc)

Export Laporan ke Excel (.xls)

🌸 Tema Sakura (warna pink + UI sederhana)

Terhubung ke phpMyAdmin

Halaman yang Tersedia (10 Halaman)

Landing Page (index.php)

Login

Register

Dashboard

Data Nota

Tambah Nota

Edit Nota

Detail / Print Nota

Laporan (Word & Excel)

About Creator

 Struktur Folder
sakura-note/
│
├── assets/
│   ├── css/
│   └── js/
│
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── config/
│   └── database.php
│
├── nota/
│   ├── index.php
│   ├── tambah.php
│   ├── edit.php
│   └── hapus.php
│
├── laporan/
│   ├── word.php
│   └── excel.php
│
├── dashboard.php
├── about.php
├── index.php
└── database.sql

Database

Nama Database: sakura_note

Tabel users
Field	Type
id	INT (PK)
nama	VARCHAR
email	VARCHAR
password	VARCHAR
Tabel nota
Field	Type
id	INT (PK)
tanggal	DATE
pelanggan	VARCHAR
keterangan	TEXT
total	DECIMAL
Cara Instalasi & Menjalankan

Install XAMPP

Aktifkan Apache & MySQL

Copy folder sakura-note ke:

C:\xampp\htdocs\


Import file database.sql ke phpMyAdmin

Akses melalui browser:

http://localhost/sakura-note

Akun

Buat akun melalui halaman Register

Login menggunakan akun yang sudah didaftarkan

 Export Laporan

Excel:
laporan/excel.php

Word:
laporan/word.php

File akan otomatis terunduh.

Tujuan Project

Memahami konsep CRUD PHP

Menghubungkan PHP dengan MySQL

Menggunakan session & authentication

Membuat laporan berbentuk dokumen

About Creator

Dibuat oleh:
Karina Nur Fadilla

Project ini dibuat sebagai media pembelajaran dan tugas pengembangan web.

Pengembangan Selanjutnya

Role Admin & User

Keamanan password (hashing)

UI Bootstrap

Grafik laporan

Cetak nota per pelanggan

✨ Terima kasih telah menggunakan SakuraNote ✨
