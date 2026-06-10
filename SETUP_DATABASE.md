# Setup Database XAMPP

## Konfigurasi Database untuk XAMPP

Konfigurasi database sudah diatur untuk menggunakan MySQL dari XAMPP dengan setting berikut:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=skripsi_web
DB_USERNAME=root
DB_PASSWORD=
```

## Langkah-langkah Setup:

### 1. Pastikan XAMPP MySQL Running
- Buka XAMPP Control Panel
- Pastikan Apache dan MySQL sudah **Started** (hijau)

### 2. Buat Database di phpMyAdmin
1. Buka browser dan akses: `http://localhost/phpmyadmin`
2. Klik tab **"Databases"** di menu atas
3. Di bagian **"Create database"**, masukkan nama database: `skripsi_web`
4. Pilih **Collation**: `utf8mb4_unicode_ci`
5. Klik tombol **"Create"**

### 3. Jalankan Migrations
Buka terminal/command prompt di folder project dan jalankan:

```bash
php artisan migrate
```

### 4. Seed Data (Opsional - untuk data dummy)
Jika ingin mengisi data produk dummy:

```bash
php artisan db:seed
```

Atau jika ingin fresh database (hapus semua tabel dan buat ulang):

```bash
php artisan migrate:fresh --seed
```

## Troubleshooting

### Error: "Access denied for user 'root'@'localhost'"
- Pastikan MySQL di XAMPP sudah running
- Pastikan username `root` tidak memiliki password (default XAMPP)
- Jika ada password, update di file `.env` pada `DB_PASSWORD=`

### Error: "Unknown database 'skripsi_web'"
- Pastikan database sudah dibuat di phpMyAdmin dengan nama `skripsi_web`
- Atau ubah nama database di file `.env` sesuai database yang sudah ada

### Error: "SQLSTATE[HY000] [2002] No connection could be made"
- Pastikan MySQL di XAMPP sudah **Started**
- Cek port MySQL (default: 3306) tidak digunakan aplikasi lain
- Coba ubah `DB_HOST` di `.env` dari `127.0.0.1` ke `localhost`

## Verifikasi Koneksi

Untuk test koneksi database, jalankan:

```bash
php artisan tinker
```

Kemudian di tinker, ketik:
```php
DB::connection()->getPdo();
```

Jika berhasil, akan menampilkan informasi PDO connection.
