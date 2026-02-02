# 👑 KING STORE - Real-Time Auto-Tender System
KING STORE adalah platform e-commerce interaktif berbasis web yang menggunakan logika lelang terbalik (reverse auction). Pembeli (King) cukup memberikan perintah, dan sistem akan secara otomatis mencocokkan penawaran terbaik dari berbagai penjual secara real-time.

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![PHP](https://img.shields.io/badge/PHP-8.x-purple.svg)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange.svg)

## 🚀 Fitur Unggulan
King's Quick Command: Pembeli bisa memesan lewat tombol cepat atau mengetik manual.
Smart Auto-Response: Sistem secara otomatis mencari harga termurah dari database `sellers_products` saat ada permintaan masuk.
Real-Time Interaction: Chat diperbarui otomatis setiap 2 detik tanpa perlu refresh halaman (AJAX Polling).
Dynamic Order Counter: Pembeli dapat menyesuaikan jumlah pesanan (+/-) dengan kalkulasi total harga otomatis.
Database Management: Fitur "Clear Chat" untuk membersihkan riwayat transaksi dengan satu klik.

## 🛠️ Teknologi yang Digunakan
Backend: PHP (Native)
Database: MySQLi (Prepared Statements untuk Keamanan)
Frontend: HTML5, CSS3 (Modern UI/UX), JavaScript (Vanilla)
Server Lokal: XAMPP / Laragon

## 📋 Persiapan Database
Sebelum menjalankan aplikasi, pastikan kamu telah membuat database bernama `king_store` dan menjalankan perintah SQL berikut:
```sql
CREATE TABLE sellers_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_name VARCHAR(100),
    item_name VARCHAR(100),
    price INT
);

CREATE TABLE offers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_name VARCHAR(100),
    item_name VARCHAR(150),
    price INT,
    category ENUM('request', 'offer'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Masukkan Data Contoh
INSERT INTO sellers_products (shop_name, item_name, price) VALUES 
('RM Sederhana', 'Nasi Padang', 25000),
('RM Garuda', 'Nasi Padang', 22000),
('Burger Bar', 'Burger XL', 35000);
