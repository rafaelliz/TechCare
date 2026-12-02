# TechCare — Sistem Informasi Manajemen Servis & Perbaikan Komputer

PHP Native + MySQL (PDO, prepared statements) + HTML/CSS/JS Vanilla. Siap dijalankan di Laragon.

## Instalasi (Laragon)
1. Salin folder `techcare/` ke `C:\laragon\www\`.
2. Start Laragon (Apache/Nginx + MySQL).
3. Impor `database/techcare_db.sql` (HeidiSQL / phpMyAdmin, atau `mysql -u root < database/techcare_db.sql`).
4. Buka `http://localhost/techcare`.
   - Jika memakai virtual host (`techcare.test`), ubah `BASE_URL` di `config/database.php` menjadi `''`.
   - Jika password MySQL bukan kosong, ubah `DB_PASS` di file yang sama.

## Akun contoh
Login dapat memakai **username atau email** (`admin@techcare.test`, `budi@techcare.test`, ...).

| Role    | Username | Password   |
|---------|----------|------------|
| Admin   | admin    | admin123   |
| Teknisi | budi     | teknisi123 |
| Teknisi | sari     | teknisi123 |

Segera ganti password lewat menu **Pengaturan**.

## Catatan
- Ikon (Lucide) dan font (Google Fonts) dimuat dari CDN → butuh internet saat pertama kali.
- Teknisi baru dibuat dari menu Data Teknisi (admin).
