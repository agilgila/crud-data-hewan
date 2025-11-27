
# Padalarang Pet House – CRUD Hewan

## Nama Siswa
**Agil Lucky Wijaya**

**Kelas XII RPL 1**

**SMKN 4 Padalarang**

---

## Teknologi yang Digunakan
**Bahasa = PHP Native**

**Database = MySQL**

**PDO (PHP Data Object)**

**HTML + CSS (tanpa framework)**

---

## Cara Menjalankan Aplikasi
1. Pastikan sudah menginstal:
   - XAMPP / Laragon 
   - Aktifkan **Apache** dan **MySQL**

2. Letakkan folder project di:
   - XAMPP:  
     ```
     C:\xampp\htdocs\padalarang_pethouse
     ```
   - Laragon:  
     ```
     C:\laragon\www\padalarang_pethouse
     ```

3. Jalankan di browser:
   http://localhost/padalarang_pethouse/

---

## Cara Mengimpor Database
1. Buka phpMyAdmin:
http://localhost/phpmyadmin/

2. Klik **Database Baru** → buat database: hewan_data
(sesuai `config.php`)

3. Klik **Import**  
→ pilih file SQL, misalnya:
hewan_data.sql

4. Klik **Go**  
Database siap dipakai.

---

## Penjelasan
Di project ini tidak ada file .env, karena saya tidak menggunakan framework seperti laravel dan Codeigniter untuk mengerjakan project ini.
Untuk konfigurasi ke databasenya, saya menggunakan file config.php yang ada didalam folder config
sehingga tidak menggunakan file .env untuk konfigurasi database
