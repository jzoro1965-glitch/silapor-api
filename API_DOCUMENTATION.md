# SiLapor API Documentation

> **Sistem Laporan Warga** — REST API untuk aplikasi mobile  
> Base URL: `http://127.0.0.1:8000`  
> Format: `application/json`  
> Autentikasi: Bearer Token (Laravel Sanctum)

---

## Daftar Isi

- [Autentikasi](#autentikasi)
- [Laporan](#laporan)
- [Status Laporan](#status-laporan)
- [Error Responses](#error-responses)
- [Cara Import Postman](#cara-import-postman)

---

## Autentikasi

Semua endpoint selain `register` dan `login` membutuhkan **Bearer Token** di header:

```
Authorization: Bearer {token}
Accept: application/json
```

Token didapat dari response `POST /api/login` atau `POST /api/register`.

---

## Endpoints

### 🔐 Auth

---

#### `POST /api/register`

Mendaftarkan user baru. Role default: `warga`.

**Request Body:**

```json
{
    "name": "Budi Santoso",
    "email": "budi@example.com",
    "password": "password123"
}
```

| Field | Tipe | Wajib | Keterangan |
|---|---|---|---|
| `name` | string | ✅ | Nama lengkap |
| `email` | string | ✅ | Harus unik, format email valid |
| `password` | string | ✅ | Minimal 6 karakter |

**Response `201 Created`:**

```json
{
    "message": "Registrasi berhasil",
    "token": "1|abc123xyz...",
    "user": {
        "id": 5,
        "name": "Budi Santoso",
        "email": "budi@example.com",
        "role": "warga",
        "created_at": "2026-06-27T10:00:00.000000Z"
    }
}
```

**Response `422 Unprocessable Content`:**

```json
{
    "message": "The email has already been taken.",
    "errors": {
        "email": ["The email has already been taken."]
    }
}
```

---

#### `POST /api/login`

Login dan mendapatkan Bearer Token.

**Request Body:**

```json
{
    "email": "warga@silapor.id",
    "password": "password"
}
```

| Field | Tipe | Wajib | Keterangan |
|---|---|---|---|
| `email` | string | ✅ | Email terdaftar |
| `password` | string | ✅ | Password akun |

**Response `200 OK`:**

```json
{
    "message": "Login berhasil",
    "token": "2|xYzAbC123...",
    "user": {
        "id": 4,
        "name": "Budi Santoso",
        "email": "warga@silapor.id",
        "role": "warga"
    }
}
```

**Response `401 Unauthorized`:**

```json
{
    "message": "Email atau password salah"
}
```

> 💡 **Akun testing tersedia:**
> | Role | Email | Password |
> |---|---|---|
> | Warga | warga@silapor.id | password |
> | Petugas | petugas@silapor.id | password |
> | Admin | admin@silapor.id | password |
> | Super Admin | superadmin@silapor.id | password |

---

#### `GET /api/me`

Mengambil data profil user yang sedang login.

**Headers:**
```
Authorization: Bearer {token}
```

**Response `200 OK`:**

```json
{
    "id": 4,
    "name": "Budi Santoso",
    "email": "warga@silapor.id",
    "role": "warga",
    "email_verified_at": null,
    "created_at": "2026-06-27T10:00:00.000000Z",
    "updated_at": "2026-06-27T10:00:00.000000Z"
}
```

---

#### `POST /api/logout`

Logout dan menghapus token aktif.

**Headers:**
```
Authorization: Bearer {token}
```

**Response `200 OK`:**

```json
{
    "message": "Logout berhasil"
}
```

---

### 📋 Laporan

> Semua endpoint laporan membutuhkan autentikasi.  
> User hanya bisa mengakses laporan **milik sendiri**.

---

#### `GET /api/laporan`

Mengambil semua laporan milik user yang sedang login, diurutkan terbaru.

**Headers:**
```
Authorization: Bearer {token}
```

**Response `200 OK`:**

```json
{
    "data": [
        {
            "id": 1,
            "user_id": 4,
            "petugas_id": 3,
            "judul": "Jalan Berlubang di RT 03",
            "deskripsi": "Terdapat lubang besar di Jalan Mawar RT 03 yang sudah cukup berbahaya.",
            "kategori": "Jalan",
            "status": "diproses",
            "foto": "laporan/foto123.jpg",
            "catatan_admin": "Sudah dikonfirmasi, segera ditangani.",
            "catatan_petugas": "Sedang dalam proses perbaikan.",
            "created_at": "2026-06-27T10:00:00.000000Z",
            "updated_at": "2026-06-27T11:30:00.000000Z"
        }
    ]
}
```

---

#### `POST /api/laporan`

Membuat laporan baru.

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body (JSON — tanpa foto):**

```json
{
    "judul": "Lampu Jalan Mati di Gang Melati",
    "deskripsi": "Lampu PJU di depan Gang Melati No. 5 sudah mati sejak seminggu lalu, sangat berbahaya saat malam hari.",
    "kategori": "Lampu"
}
```

**Request Body (form-data — dengan foto):**

| Key | Tipe | Keterangan |
|---|---|---|
| `judul` | text | Judul laporan |
| `deskripsi` | text | Deskripsi lengkap |
| `kategori` | text | Jalan / Sampah / Lampu / Air / Lainnya |
| `foto` | file | Gambar JPG/PNG, maks 2MB (opsional) |

| Field | Tipe | Wajib | Keterangan |
|---|---|---|---|
| `judul` | string | ✅ | Maks 255 karakter |
| `deskripsi` | string | ✅ | Deskripsi detail permasalahan |
| `kategori` | string | ✅ | Jalan / Sampah / Lampu / Air / Lainnya |
| `foto` | file | ❌ | Image only, maks 2MB |

**Response `201 Created`:**

```json
{
    "message": "Laporan berhasil dibuat",
    "data": {
        "id": 5,
        "user_id": 4,
        "petugas_id": null,
        "judul": "Lampu Jalan Mati di Gang Melati",
        "deskripsi": "Lampu PJU di depan Gang Melati No. 5 sudah mati sejak seminggu lalu.",
        "kategori": "Lampu",
        "status": "pending",
        "foto": null,
        "catatan_admin": null,
        "catatan_petugas": null,
        "created_at": "2026-06-27T12:00:00.000000Z",
        "updated_at": "2026-06-27T12:00:00.000000Z"
    }
}
```

**Response `422 Unprocessable Content`:**

```json
{
    "message": "The judul field is required.",
    "errors": {
        "judul": ["The judul field is required."],
        "deskripsi": ["The deskripsi field is required."],
        "kategori": ["The kategori field is required."]
    }
}
```

---

#### `GET /api/laporan/{id}`

Mengambil detail satu laporan berdasarkan ID.

**Headers:**
```
Authorization: Bearer {token}
```

**Parameter URL:**

| Parameter | Tipe | Keterangan |
|---|---|---|
| `id` | integer | ID laporan |

**Response `200 OK`:**

```json
{
    "data": {
        "id": 1,
        "user_id": 4,
        "petugas_id": 3,
        "judul": "Jalan Berlubang di RT 03",
        "deskripsi": "Terdapat lubang besar di Jalan Mawar RT 03.",
        "kategori": "Jalan",
        "status": "diproses",
        "foto": null,
        "catatan_admin": "Sudah dikonfirmasi.",
        "catatan_petugas": "Sedang dalam proses perbaikan.",
        "created_at": "2026-06-27T10:00:00.000000Z",
        "updated_at": "2026-06-27T11:30:00.000000Z"
    }
}
```

**Response `404 Not Found`:**

```json
{
    "message": "No query results for model [App\\Models\\Laporan] 999"
}
```

---

#### `PUT /api/laporan/{id}`

Memperbarui laporan berdasarkan ID.

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Parameter URL:**

| Parameter | Tipe | Keterangan |
|---|---|---|
| `id` | integer | ID laporan yang akan diupdate |

**Request Body:**

```json
{
    "judul": "Jalan Berlubang di RT 03 - Update",
    "deskripsi": "Lubang semakin besar dan berbahaya, mohon segera ditangani.",
    "kategori": "Jalan"
}
```

**Response `200 OK`:**

```json
{
    "message": "Laporan berhasil diupdate",
    "data": {
        "id": 1,
        "judul": "Jalan Berlubang di RT 03 - Update",
        "deskripsi": "Lubang semakin besar dan berbahaya, mohon segera ditangani.",
        "kategori": "Jalan",
        "status": "pending",
        "updated_at": "2026-06-27T13:00:00.000000Z"
    }
}
```

---

#### `DELETE /api/laporan/{id}`

Menghapus laporan berdasarkan ID. Foto juga ikut dihapus dari storage.

**Headers:**
```
Authorization: Bearer {token}
```

**Parameter URL:**

| Parameter | Tipe | Keterangan |
|---|---|---|
| `id` | integer | ID laporan yang akan dihapus |

**Response `200 OK`:**

```json
{
    "message": "Laporan berhasil dihapus"
}
```

---

## Status Laporan

Laporan memiliki 5 status yang berubah sesuai alur penanganan:

| Status | Keterangan | Diubah oleh |
|---|---|---|
| `pending` | Baru dibuat, menunggu verifikasi | Sistem (otomatis) |
| `diverifikasi` | Sudah diverifikasi admin, menunggu ditangani | Admin |
| `ditolak` | Laporan ditolak oleh admin | Admin |
| `diproses` | Sedang ditangani petugas di lapangan | Petugas |
| `selesai` | Permasalahan sudah selesai ditangani | Petugas |

**Alur normal:**

```
pending → diverifikasi → diproses → selesai
```

**Alur ditolak:**

```
pending → ditolak
```

---

## Error Responses

| HTTP Code | Keterangan |
|---|---|
| `401 Unauthorized` | Token tidak ada, salah, atau sudah expired |
| `403 Forbidden` | Token valid tapi tidak punya akses ke resource ini |
| `404 Not Found` | Data tidak ditemukan atau bukan milik user |
| `422 Unprocessable Content` | Validasi request gagal |
| `500 Internal Server Error` | Error server |

**Contoh 401 — tidak ada token:**

```json
{
    "message": "Unauthenticated."
}
```

**Contoh 403 — akses ditolak:**

```json
{
    "message": "This action is unauthorized."
}
```

---

## Route List Lengkap

```
POST    /api/register           → Registrasi user baru
POST    /api/login              → Login & dapat token
POST    /api/logout             → Logout (butuh token)
GET     /api/me                 → Profil user (butuh token)
GET     /api/laporan            → List laporan sendiri (butuh token)
POST    /api/laporan            → Buat laporan baru (butuh token)
GET     /api/laporan/{id}       → Detail laporan (butuh token)
PUT     /api/laporan/{id}       → Update laporan (butuh token)
DELETE  /api/laporan/{id}       → Hapus laporan (butuh token)
```

---

## Cara Import Postman

1. Buka **Postman**
2. Klik tombol **Import** (pojok kiri atas)
3. Pilih file `silapor-api.postman_collection.json`
4. Klik **Import**
5. Jalankan request **Login** terlebih dahulu
6. Token otomatis tersimpan ke variable `{{token}}`
7. Semua request lain siap digunakan

> File collection tersedia di: `silapor-api.postman_collection.json`

---

## Tech Stack

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 12 |
| Database | MySQL |
| Autentikasi API | Laravel Sanctum |
| Frontend | Blade + Bootstrap 5 |
| PHP | 8.2+ |

---

*SiLapor — Sistem Laporan Warga © 2026*
