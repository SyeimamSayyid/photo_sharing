# 🚀 Quick Start Guide

Panduan singkat untuk menjalankan Photo Sharing Website dengan Docker.

## ⚡ Super Quick (Copy-Paste ini!)

```bash
# 1. Masuk ke folder project
cd photo_sharing/

# 2. Jalankan (pilih salah satu)
# Opsi A: Pakai script (paling mudah)
chmod +x start.sh
./start.sh

# Opsi B: Pakai Makefile
make install

# Opsi C: Pakai Docker Compose
cp .env.example .env
docker-compose build
docker-compose up -d
```

## 🌐 Akses Website

- Website: http://localhost
- phpMyAdmin: http://localhost:8080

**Login:**
- Username: `admin`
- Password: `password123`

## 🛑 Stop/Hapus

```bash
# Stop (pilih salah satu)
./stop.sh        # Pakai script interaktif
make down        # Pakai Makefile
docker-compose down  # Pakai Docker Compose

# Hapus semua termasuk data
make clean
# atau
docker-compose down -v
```

## 🆘 Masalah?

### Port bentrok?
Edit file `.env`:
```env
WEB_PORT=8000        # Ganti dari 80 ke 8000
PHPMYADMIN_PORT=8081 # Ganti dari 8080 ke 8081
```

### MySQL error?
```bash
# Tunggu 30 detik lalu restart
docker-compose restart mysql
```

### Upload error?
```bash
# Fix permission
docker exec photo_sharing_web chmod -R 777 /var/www/html/uploads
```

### Lihat logs
```bash
docker-compose logs -f
```

## 📚 Dokumentasi Lengkap

Lihat file `README.md` untuk dokumentasi lengkap.

---

**Itu saja!** Website siap digunakan di http://localhost 🎉