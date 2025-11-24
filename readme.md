# 📸 Photo Sharing Website - Full Docker Setup

Website berbagi foto dengan PHP dan MySQL yang 100% berjalan di Docker. Tidak perlu install PHP, MySQL, atau Apache di komputer Anda!

## 🎯 Fitur

- ✅ Upload foto dengan preview
- ✅ Berbagi foto antar pengguna
- ✅ Galeri foto dengan grid layout
- ✅ Autentikasi user (Register/Login)
- ✅ Hapus foto
- ✅ UI modern dengan gradient design
- ✅ 100% berjalan di Docker

## 📋 Prerequisites

Yang Anda butuhkan hanya:
- **Docker** (versi 20.10+) - [Download](https://www.docker.com/products/docker-desktop)
- **Docker Compose** (biasanya sudah include dengan Docker Desktop)

Cek instalasi:
```bash
docker --version
docker-compose --version
```

## 🚀 Quick Start (3 Langkah!)

### 1️⃣ Clone/Download Project

```bash
# Clone atau download semua file ke folder
cd photo_sharing/
```

Pastikan struktur folder seperti ini:
```
photo_sharing/
├── docker-compose.yml
├── Dockerfile
├── .env
├── init.sql
├── config.php
├── index.php
├── login.php
├── register.php
├── upload.php
├── share.php
├── delete.php
├── logout.php
├── Makefile (opsional)
└── .dockerignore
```

### 2️⃣ Jalankan Docker

**Opsi A: Menggunakan Makefile (Termudah!)**
```bash
make install
```

**Opsi B: Menggunakan Docker Compose**
```bash
# Copy file environment
cp .env.example .env

# Build dan jalankan
docker-compose build
docker-compose up -d

# Tunggu 15 detik untuk MySQL siap
```

### 3️⃣ Akses Aplikasi

- **Website**: http://localhost
- **phpMyAdmin**: http://localhost:8080

## 👥 User Default untuk Testing

| Username | Email | Password |
|----------|-------|----------|
| admin | admin@example.com | password123 |
| user1 | user1@example.com | password123 |
| user2 | user2@example.com | password123 |

## 🛠️ Perintah Docker

### Menggunakan Makefile (Recommended)

```bash
make help              # Lihat semua perintah
make install           # Install pertama kali
make up                # Jalankan containers
make down              # Stop dan hapus containers
make restart           # Restart containers
make logs              # Lihat logs semua services
make logs-web          # Lihat logs web server
make logs-db           # Lihat logs database
make ps                # Status containers
make backup            # Backup database
make restore FILE=xxx  # Restore database
make shell-web         # Masuk ke container web
make shell-db          # Masuk ke MySQL CLI
make test              # Test koneksi database
make clean             # Hapus semua (termasuk data!)
```

### Menggunakan Docker Compose

```bash
# Jalankan
docker-compose up -d

# Stop
docker-compose down

# Restart
docker-compose restart

# Lihat logs
docker-compose logs -f

# Status
docker-compose ps

# Build ulang
docker-compose build --no-cache
docker-compose up -d
```

## 🔧 Konfigurasi

### Port Configuration

Default ports (edit di `.env` jika port bentrok):
```env
WEB_PORT=80              # Website
MYSQL_PORT=3306          # MySQL
PHPMYADMIN_PORT=8080     # phpMyAdmin
```

Contoh jika port 80 sudah dipakai:
```env
WEB_PORT=8000            # Akses di http://localhost:8000
```

### Database Configuration

```env
MYSQL_ROOT_PASSWORD=root123
MYSQL_DATABASE=photo_sharing
MYSQL_USER=photo_user
MYSQL_PASSWORD=photo_pass123
```

## 📦 Services yang Berjalan

Docker akan menjalankan 3 container:

1. **photo_sharing_web** - PHP 8.2 + Apache
   - Port: 80 (atau sesuai WEB_PORT)
   - Auto-restart jika crash
   - Includes: mysqli, pdo, gd extensions

2. **photo_sharing_mysql** - MySQL 8.0
   - Port: 3306 (atau sesuai MYSQL_PORT)
   - Data persistent di Docker volume
   - Auto-initialize dengan init.sql

3. **photo_sharing_phpmyadmin** - phpMyAdmin
   - Port: 8080 (atau sesuai PHPMYADMIN_PORT)
   - GUI untuk manage database

## 💾 Data Persistence

Data disimpan di Docker volumes:
- **mysql_data**: Database MySQL
- **uploads_data**: Foto yang diupload

Data tidak akan hilang walaupun container di-restart atau di-remove (kecuali pakai `docker-compose down -v`).

## 🐛 Troubleshooting

### Container tidak bisa start
```bash
# Lihat error di logs
make logs
# atau
docker-compose logs

# Rebuild dari awal
make build
```

### Port sudah digunakan
```bash
# Cek port yang dipakai
sudo lsof -i :80
sudo lsof -i :3306

# Solusi: Ubah port di file .env
WEB_PORT=8000
MYSQL_PORT=3307
```

### MySQL connection error
```bash
# Tunggu MySQL selesai initialize (15-30 detik pertama kali)
make logs-db

# Atau restart MySQL
docker-compose restart mysql

# Test koneksi
make test
```

### Permission error saat upload
```bash
# Fix permissions
make fix-permissions
# atau
docker exec photo_sharing_web chmod -R 777 /var/www/html/uploads
```

### Website blank/error
```bash
# Cek PHP errors
make logs-web

# Rebuild container
make build
```

## 🔄 Workflow Development

### Edit Code
File di host (laptop Anda) akan otomatis sync ke container karena volume mounting.

```bash
# Edit file PHP di host
nano index.php

# Refresh browser - langsung keliatan!
# Tidak perlu restart container
```

### Lihat Logs Real-time
```bash
make logs
# atau
docker-compose logs -f web
```

### Backup Database Sebelum Modifikasi
```bash
make backup
# File akan tersimpan di folder backups/
```

### Restore jika ada masalah
```bash
make restore FILE=backups/backup_20241116_100000.sql
```

## 📊 Database Management

### Cara 1: Menggunakan phpMyAdmin (Mudah)
1. Buka http://localhost:8080
2. Server: `mysql`
3. Username: `photo_user`
4. Password: `photo_pass123`

### Cara 2: MySQL CLI
```bash
# Masuk ke MySQL
make shell-db

# Jalankan query
mysql> SELECT * FROM users;
mysql> SHOW TABLES;
mysql> EXIT;
```

### Backup & Restore
```bash
# Backup
make backup

# Restore
make restore FILE=backups/backup_YYYYMMDD_HHMMSS.sql

# Manual backup
docker exec photo_sharing_mysql mysqldump -uphoto_user -pphoto_pass123 photo_sharing > my_backup.sql

# Manual restore
docker exec -i photo_sharing_mysql mysql -uphoto_user -pphoto_pass123 photo_sharing < my_backup.sql
```

## 🧪 Testing

```bash
# Test koneksi database
make test

# Test upload
# 1. Login ke website
# 2. Upload foto
# 3. Cek di folder uploads/ atau di Docker volume

# Lihat resource usage
make stats
```

## 🗑️ Uninstall

### Hapus containers saja (data tetap ada)
```bash
make down
```

### Hapus semua termasuk data
```bash
make clean
# atau
docker-compose down -v
rm -rf uploads/*
```

## 🔒 Security Notes

⚠️ **Setup ini untuk DEVELOPMENT!**

Untuk production, ubah:

1. **Password yang kuat**
```env
MYSQL_ROOT_PASSWORD=<random-strong-password>
MYSQL_PASSWORD=<random-strong-password>
```

2. **Disable phpMyAdmin**
```yaml
# Comment di docker-compose.yml
# phpmyadmin:
#   ...
```

3. **Environment variables**
Gunakan Docker secrets atau vault untuk credentials

4. **HTTPS**
Tambahkan reverse proxy (Nginx/Traefik) dengan SSL

## 📝 Tips

- Gunakan `make help` untuk melihat semua perintah
- Data ada di Docker volume, aman walaupun container dihapus
- Untuk production, ganti credentials di `.env`
- Backup database secara berkala dengan `make backup`
- Lihat logs jika ada error dengan `make logs`

## 🆘 Butuh Bantuan?

```bash
# Lihat status semua container
make ps

# Lihat logs detail
make logs

# Test koneksi database
make test

# Lihat resource usage
make stats

# Masuk ke container untuk debug
make shell-web
```

## 🎉 Selesai!

Website siap digunakan di **http://localhost**

Selamat mencoba! 🚀