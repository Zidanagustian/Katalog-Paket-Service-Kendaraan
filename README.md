# REST API Katalog Paket Servis Kendaraan

REST API backend untuk mengelola **Katalog Paket Servis Kendaraan** menggunakan **Laravel 12** dan autentikasi token **Laravel Sanctum**. Project ini murni JSON API (tanpa frontend, tanpa starter kit).

- **Mahasiswa:** Zidan Agustian
- **Studi kasus:** Katalog Paket Servis Kendaraan
- **Atribut wajib paket:** `name`, `vehicle_type`, `price`

## Teknologi

| Komponen | Versi / keterangan |
|---|---|
| PHP | 8.2+ |
| Laravel | 12.x |
| Autentikasi | Laravel Sanctum 4.x (personal access token) |
| Database | SQLite (default lokal & test in-memory), dapat diganti MySQL via `.env` |
| Testing | Pest (dijalankan lewat `php artisan test`) |

---

## Cara Instalasi

Jalankan dari folder project:

```bash
# 1. Install dependency PHP
composer install

# 2. Salin konfigurasi environment (Windows: copy .env.example .env)
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Siapkan database SQLite (default .env.example)
#    Windows PowerShell: New-Item database\database.sqlite -ItemType File -Force
touch database/database.sqlite

# 5. Jalankan migration dan seeder (5 paket servis + akun demo)
php artisan migrate --seed

# 6. Jalankan server lokal
php artisan serve
```

> Jika memakai **MySQL**, ubah `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`, buat database-nya, lalu jalankan `php artisan migrate --seed`.
>
> Untuk mengulang dari database bersih: `php artisan migrate:fresh --seed`.

Base URL lokal: `http://127.0.0.1:8000/api`

---

## Akun Demo Lokal

Seeder membuat satu akun khusus development (hanya untuk lokal):

| Field | Nilai |
|---|---|
| Name | `Demo User` |
| Email | `demo@example.com` |
| Password | `password123` |

Data awal `service_packages` yang di-seed (5 record):

| Name | vehicle_type | price |
|---|---|---|
| Servis Ringan Motor | motor | 75000 |
| Ganti Oli Motor | motor | 55000 |
| Servis Berkala Mobil | mobil | 350000 |
| Tune Up Mobil | mobil | 500000 |
| Servis Rem Truk | truk | 900000 |

---

## Daftar Endpoint

Header yang dipakai klien: `Accept: application/json`. Endpoint protected juga wajib `Authorization: Bearer <token>`.

| Method | URL | Akses | Keterangan |
|---|---|---|---|
| POST | `/api/register` | Public | Registrasi user, mengembalikan user dan token |
| POST | `/api/login` | Public | Login, mengembalikan user dan token |
| GET | `/api/profile` | Protected (`auth:sanctum`) | Data user yang sedang login |
| POST | `/api/logout` | Protected (`auth:sanctum`) | Hapus token yang sedang dipakai |
| GET | `/api/service-packages` | Public | Daftar paket servis (paginasi 10 per halaman) |
| GET | `/api/service-packages/{id}` | Public | Detail paket servis |
| POST | `/api/service-packages` | Protected (`auth:sanctum`) | Tambah paket servis |
| PUT | `/api/service-packages/{id}` | Protected (`auth:sanctum`) | Update seluruh field paket |
| PATCH | `/api/service-packages/{id}` | Protected (`auth:sanctum`) | Update sebagian field paket |
| DELETE | `/api/service-packages/{id}` | Protected (`auth:sanctum`) | Hapus paket servis |

> Resource tunggal (`profile`, detail/tambah/update paket) dikembalikan oleh Laravel API Resource di dalam key `data`.

---

## Contoh Request dan Response

> Token di bawah ditulis sebagai placeholder `<token>`. Jangan pernah menyimpan token asli di dokumentasi atau repository.

### 1. POST `/api/register` — 201 Created

Request:

```json
{
  "name": "Zidan Agustian",
  "email": "zidan@example.com",
  "password": "password123"
}
```

Response `201`:

```json
{
  "message": "Registrasi berhasil.",
  "user": {
    "id": 1,
    "name": "Zidan Agustian",
    "email": "zidan@example.com",
    "created_at": "2026-12-21T01:45:00+00:00"
  },
  "token": "<token>"
}
```

### 2. POST `/api/login` — 200 OK

Request:

```json
{
  "email": "demo@example.com",
  "password": "password123"
}
```

Response `200`:

```json
{
  "message": "Login berhasil.",
  "user": {
    "id": 1,
    "name": "Demo User",
    "email": "demo@example.com",
    "created_at": "2026-12-21T01:45:00+00:00"
  },
  "token": "<token>"
}
```

Response `401` (email tidak ada atau password salah, pesan sama):

```json
{
  "message": "Email atau password salah."
}
```

### 3. GET `/api/profile` — 200 OK (Protected)

Header: `Authorization: Bearer <token>`

Response `200`:

```json
{
  "data": {
    "id": 1,
    "name": "Demo User",
    "email": "demo@example.com",
    "created_at": "2026-12-21T01:45:00+00:00"
  }
}
```

### 4. POST `/api/logout` — 200 OK (Protected)

Header: `Authorization: Bearer <token>`

Response `200`:

```json
{
  "message": "Logout berhasil."
}
```

Token yang dipakai request tersebut langsung dihapus dari database.

### 5. GET `/api/service-packages` — 200 OK

Response `200` (format paginasi Laravel):

```json
{
  "data": [
    {
      "id": 1,
      "name": "Servis Ringan Motor",
      "vehicle_type": "motor",
      "price": 75000,
      "created_at": "2026-12-21T01:45:00+00:00",
      "updated_at": "2026-12-21T01:45:00+00:00"
    }
  ],
  "links": {
    "first": "http://127.0.0.1:8000/api/service-packages?page=1",
    "last": "http://127.0.0.1:8000/api/service-packages?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "links": [],
    "path": "http://127.0.0.1:8000/api/service-packages",
    "per_page": 10,
    "to": 5,
    "total": 5
  }
}
```

### 6. GET `/api/service-packages/{id}` — 200 OK

Response `200`:

```json
{
  "data": {
    "id": 1,
    "name": "Servis Ringan Motor",
    "vehicle_type": "motor",
    "price": 75000,
    "created_at": "2026-12-21T01:45:00+00:00",
    "updated_at": "2026-12-21T01:45:00+00:00"
  }
}
```

### 7. POST `/api/service-packages` — 201 Created (Protected)

Header: `Authorization: Bearer <token>`

Request:

```json
{
  "name": "Servis Baru",
  "vehicle_type": "bus",
  "price": 250000
}
```

Response `201`:

```json
{
  "data": {
    "id": 6,
    "name": "Servis Baru",
    "vehicle_type": "bus",
    "price": 250000,
    "created_at": "2026-12-21T01:50:00+00:00",
    "updated_at": "2026-12-21T01:50:00+00:00"
  }
}
```

### 8. PUT `/api/service-packages/{id}` — 200 OK (Protected)

Wajib mengirim **semua field**.

Request:

```json
{
  "name": "Servis Lengkap",
  "vehicle_type": "truk",
  "price": 450000
}
```

Response `200`:

```json
{
  "data": {
    "id": 6,
    "name": "Servis Lengkap",
    "vehicle_type": "truk",
    "price": 450000,
    "created_at": "2026-12-21T01:50:00+00:00",
    "updated_at": "2026-12-21T01:55:00+00:00"
  }
}
```

### 9. PATCH `/api/service-packages/{id}` — 200 OK (Protected)

Boleh mengirim sebagian field saja.

Request:

```json
{
  "price": 99000
}
```

Response `200`:

```json
{
  "data": {
    "id": 6,
    "name": "Servis Lengkap",
    "vehicle_type": "truk",
    "price": 99000,
    "created_at": "2026-12-21T01:50:00+00:00",
    "updated_at": "2026-12-21T01:56:00+00:00"
  }
}
```

### 10. DELETE `/api/service-packages/{id}` — 204 No Content (Protected)

Header: `Authorization: Bearer <token>`

Response `204`: tanpa body.

---

## Aturan Validasi

### Register (`POST /api/register`)

| Field | Aturan |
|---|---|
| `name` | required, string, max 100 |
| `email` | required, email, max 255, unique di tabel `users` |
| `password` | required, string, min 8 |

### Login (`POST /api/login`)

| Field | Aturan |
|---|---|
| `email` | required, email |
| `password` | required, string |

### Tambah Paket (`POST /api/service-packages`)

| Field | Aturan |
|---|---|
| `name` | required, string, max 100 |
| `vehicle_type` | required, salah satu dari: `motor`, `mobil`, `truk`, `bus` |
| `price` | required, integer, min 0 |

### Update Paket (`PUT` / `PATCH /api/service-packages/{id}`)

| Field | PUT | PATCH |
|---|---|---|
| `name` | required, string, max 100 | sometimes, string, max 100 |
| `vehicle_type` | required, in `motor`, `mobil`, `truk`, `bus` | sometimes, in `motor`, `mobil`, `truk`, `bus` |
| `price` | required, integer, min 0 | sometimes, integer, min 0 |

- **PUT** wajib mengirim semua field (jika ada yang kurang → `422`).
- **PATCH** boleh mengirim sebagian field; field yang dikirim tetap divalidasi tipenya.
- Database menyimpan `price` sebagai `unsignedInteger` (>= 0).

---

## Format Response Error

Semua error di bawah `/api/*` selalu JSON (bukan redirect ke halaman login).

### 401 Unauthorized

Terjadi jika token tidak dikirim, token salah, atau token sudah dihapus (logout).

```json
{
  "message": "Unauthenticated."
}
```

### 404 Not Found

Terjadi jika ID paket tidak ditemukan (termasuk data yang sudah dihapus).

```json
{
  "message": "Data tidak ditemukan."
}
```

### 422 Unprocessable Entity

Format bawaan Laravel saat validasi gagal:

```json
{
  "message": "The vehicle type field is invalid.",
  "errors": {
    "vehicle_type": [
      "The selected vehicle type is invalid."
    ],
    "price": [
      "The price field must be at least 0."
    ]
  }
}
```

---

## Skenario Pengujian dan Screenshot

Folder `screenshots/` sudah disediakan (berisi `.gitkeep`). Isi screenshot Postman secara manual dengan nama file berikut, lalu centang kolom status setelah diverifikasi.

| No | Skenario | Expected | Status | Screenshot |
|---|---|---|---|---|
| 1 | Registrasi berhasil | 201 | [ ] Lulus | `screenshots/01-register-berhasil.png` |
| 2 | Registrasi email duplikat | 422 | [ ] Lulus | `screenshots/02-register-email-duplikat.png` |
| 3 | Login berhasil | 200 | [ ] Lulus | `screenshots/03-login-berhasil.png` |
| 4 | Login password salah | 401 | [ ] Lulus | `screenshots/04-login-password-salah.png` |
| 5 | Menampilkan seluruh data | 200 | [ ] Lulus | `screenshots/05-list-service-packages.png` |
| 6 | Menampilkan detail data | 200 | [ ] Lulus | `screenshots/06-detail-service-package.png` |
| 7 | Menambahkan data tanpa token | 401 | [ ] Lulus | `screenshots/07-tambah-paket-tanpa-token.png` |
| 8 | Menambahkan data dengan token | 201 | [ ] Lulus | `screenshots/08-tambah-paket-dengan-token.png` |
| 9 | Menambahkan data tidak valid dengan token | 422 | [ ] Lulus | `screenshots/09-tambah-paket-tidak-valid.png` |
| 10 | Update seluruh data (PUT) dengan token | 200 | [ ] Lulus | `screenshots/10-update-put-berhasil.png` |
| 11 | Update sebagian data (PATCH) dengan token | 200 | [ ] Lulus | `screenshots/11-update-patch-berhasil.png` |
| 12 | Mengakses ID yang tidak tersedia | 404 | [ ] Lulus | `screenshots/12-data-tidak-ditemukan.png` |
| 13 | Menghapus data dengan token | 204 | [ ] Lulus | `screenshots/13-hapus-paket-berhasil.png` |
| 14 | Mengakses data yang telah dihapus | 404 | [ ] Lulus | `screenshots/14-akses-data-terhapus.png` |
| 15 | Profile dengan token valid | 200 | [ ] Lulus | `screenshots/15-profile-dengan-token.png` |
| 16 | Profile dengan token palsu | 401 | [ ] Lulus | `screenshots/16-profile-token-palsu.png` |
| 17 | Logout | 200 | [ ] Lulus | `screenshots/17-logout-berhasil.png` |
| 18 | Profile memakai token setelah logout | 401 | [ ] Lulus | `screenshots/18-profile-setelah-logout.png` |

---

## Menjalankan Test Otomatis

Test menggunakan SQLite in-memory (diatur di `phpunit.xml`), sehingga tidak menyentuh database lokal.

```bash
php artisan test
```

atau mode ringkas:

```bash
php artisan test --compact
```

Cakupan test:
- `tests/Feature/AuthTest.php` — registrasi, login, profile, logout, token setelah logout.
- `tests/Feature/ServicePackageTest.php` — list, detail, tambah, update PUT/PATCH, hapus, 401/404/422, paginasi.
- Total: 26 test (18 skenario wajib + test tambahan seperti PUT field kurang, `vehicle_type` di luar daftar, paginasi 10, akses data terhapus).

---

## Memakai Postman Collection

File collection: `postman/Servis-Kendaraan-API.postman_collection.json` (format v2.1).

Langkah:

1. Jalankan server: `php artisan serve`.
2. (Disarankan) reset database agar data bersih: `php artisan migrate:fresh --seed`.
3. Buka Postman → **Import** → pilih file `postman/Servis-Kendaraan-API.postman_collection.json`.
4. Pastikan collection variable `base_url` bernilai `http://127.0.0.1:8000/api`.
5. Jalankan request berurutan **01 sampai 18** (bisa lewat Collection Runner).
6. Ambil screenshot setiap request untuk folder `screenshots/`.

Cara kerja variabel di collection:

- `token` diisi otomatis oleh script Tests pada request **01 (Register)** dan **03 (Login)**.
- `package_id` diisi otomatis oleh request **05 (List)** dan **08 (Tambah paket)**.
- Request **16** memakai token palsu statis `abc123` untuk menguji `401`.
- Request **17 (Logout)** menyimpan token aktif ke `old_token` sebelum logout, lalu request **18** memakai `{{old_token}}` untuk membuktikan token lama sudah tidak berlaku (`401`).

> Catatan: request 01 mendaftarkan `zidan@example.com`. Jika menjalankan collection ulang, lakukan `php artisan migrate:fresh --seed` terlebih dahulu atau ubah email pada request 01 dan 02.

---

## Keamanan Repository

- `.env` sudah tercantum di `.gitignore` dan tidak boleh di-commit.
- Tidak ada password asli atau access token asli di README, Postman Collection, seeder, maupun screenshot. Password akun demo (`password123`) hanya untuk development lokal.
- `.env.example` tidak berisi kredensial asli.
