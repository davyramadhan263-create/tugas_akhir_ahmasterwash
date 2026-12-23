========================================
AH MASTER WASH CAFE - PHP OOP & PDO CRUD
========================================

Struktur folder disesuaikan dengan project inventory:
ah_cafe/
├── assets/
│   └── style.css
├── classes/
│   ├── ItemCafe.php
│   ├── Menu.php
│   ├── MenuRepository.php
│   └── TransaksiPesanan.php
├── config/
│   └── Database.php
├── database.sql
├── index.php
├── form.php
├── simpan.php
├── hapus.php
├── pesanan.php
├── detail_pesanan.php
├── uji_pbo.php
└── README.txt

Cara Menjalankan di Laragon / XAMPP:
1. Ekstrak folder `ah_cafe` ke `C:\laragon\www\` (Laragon) atau `C:\xampp\htdocs\` (XAMPP).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin -> buat/import file `database.sql` (akan membuat database `db_ah_cafe` beserta tabel & data awal).
4. Buka browser dan akses `http://localhost/ah_cafe/`.
