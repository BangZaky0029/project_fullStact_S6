# Project Fullstack S6 — Sistem Transaksi

Tugas Individu — Mata Kuliah Pemrograman Fullstack Semester 6

## 📋 Deskripsi
Aplikasi CRUD sederhana untuk menginput dan mengelola data transaksi (pemasukan & pengeluaran). Dilengkapi halaman login dan session management.

## 🛠️ Tech Stack
- **Backend**: PHP Native
- **Database**: MySQL (XAMPP)
- **Frontend**: HTML, CSS, JavaScript
- **Session**: PHP Session

## 📁 Struktur Folder
```
project_fullStact_S6/
├── config/database.php         # Koneksi database
├── includes/auth.php           # Middleware session
├── assets/css/style.css        # Styling
├── sql/init.sql                # Script SQL
├── login.php                   # Halaman login
├── logout.php                  # Proses logout
├── dashboard.php               # Dashboard + tabel transaksi
├── transaksi_tambah.php        # Form tambah transaksi
├── transaksi_edit.php          # Form edit transaksi
├── transaksi_hapus.php         # Proses hapus transaksi
├── index.php                   # Entry point
├── setup.php                   # Setup database (jalankan 1x)
└── README.md
```

## 🚀 Cara Setup

### 1. Pastikan XAMPP aktif (Apache + MySQL)

### 2. Setup Database
Jalankan via terminal:
```bash
php setup.php
```
Atau buka `http://localhost/project_fullStact_S6/setup.php` di browser.

### 3. Akses Aplikasi
Buka browser dan akses:
```
http://localhost/project_fullStact_S6/
```

### 4. Login
- **Username**: `admin`
- **Password**: `admin123`

## ✅ Fitur
- [x] Halaman Login (autentikasi)
- [x] Dashboard dengan ringkasan (pemasukan, pengeluaran, saldo)
- [x] Tambah transaksi (form input)
- [x] Edit transaksi
- [x] Hapus transaksi
- [x] Logout
- [x] Responsive design