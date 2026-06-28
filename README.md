# SiLapor — Sistem Laporan Warga

Aplikasi web pelaporan warga berbasis Laravel dengan sistem RBAC (Role-Based Access Control).

![Laravel](https://img.shields.io/badge/Laravel-12-red?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8-orange?logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-purple?logo=bootstrap)

---

## Fitur

- 4 Role: **Warga**, **Petugas**, **Admin**, **Super Admin**
- Warga buat & pantau laporan
- Admin verifikasi, tolak, assign petugas
- Petugas update progress & status
- Super Admin kelola seluruh user
- REST API untuk aplikasi mobile (Laravel Sanctum)

## Akun Testing

| Role | Email | Password |
|---|---|---|
| Super Admin | superadmin@silapor.id | password |
| Admin | admin@silapor.id | password |
| Petugas | petugas@silapor.id | password |
| Warga | warga@silapor.id | password |

---

## Instalasi Lokal

```bash
# 1. Clone repo
git clone https://github.com/USERNAME/silapor-api.git
cd silapor-api

# 2. Install dependencies
composer install
npm install && npm run build

# 3. Copy & edit .env
cp .env.example .env
php artisan key:generate

# 4. Set database di .env, lalu:
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link

# 5. Jalankan server
php -S 127.0.0.1:8000 server.php
```

Buka `http://127.0.0.1:8000`

---

## Deploy ke Railway

Lihat panduan lengkap di bawah atau file `DEPLOY.md`

---

## API Documentation

Lihat [API_DOCUMENTATION.md](./API_DOCUMENTATION.md)

## Postman Collection

Import file [`silapor-api.postman_collection.json`](./silapor-api.postman_collection.json) ke Postman.
