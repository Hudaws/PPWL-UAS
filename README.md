# SIPAD — Sistem Informasi Pengelolaan Tim & Katalog Proyek PAD

**UAS Praktikum Pemrograman Web Lanjut (SVPL214305)**
- **Nama:** Misbahul Huda
- **NIM:** 25/568209/SV/27391
- **Program Studi:** D4 Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi, Universitas Gadjah Mada
- **Framework:** Laravel 12 (`^12.0`), PHP `^8.2`, Tailwind CSS v4, Vite 6

## Video UAS

- Link Video UAS: (https://drive.google.com/drive/folders/1d5XQ3vdZoYUWy6bYHsKfS7Gp3fPWS8EP?usp=sharing)

---

## Link Deployment
https://ppwl-uas-production-83ea8f31.up.railway.app/


## Deskripsi Domain

**SIPAD** adalah aplikasi web untuk mengelola proses pembentukan, evaluasi, dan pemantauan tim mahasiswa peserta mata kuliah **Proyek Aplikasi Dasar (PAD)** di TRPL SV UGM. Pada pengembangan UAS PPWL ini, aplikasi diperluas dengan modul **Katalog Proyek & Showcase PAD** agar hasil karya tim mahasiswa bersama mitra industri/kampus dapat dijelajahi publik, dikelola oleh admin/dosen, dan diakses melalui REST API.

- **Entitas utama katalog:** `items` (proyek showcase PAD)
- **Field khusus domain:** `partner_name` — nama mitra atau instansi pemilik studi kasus proyek (contoh: `TRPL SV UGM`, `UMKM Kopi Merapi`, `PT. Digital Solusindo`, `GEMASTIK XIX`).
- **Fitur tambahan utama:**
  - Katalog publik (`/items`) dengan **pagination**, **search** (judul, deskripsi, mitra), **filter kategori**, **filter tag**, **sorting**, dan **`withQueryString()`**.
  - Detail proyek (`/items/{slug}`) lengkap dengan **galeri gambar dokumentasi**.
  - Form kontak publik (`/contact`) dilindungi **rate limit `throttle:3,1`** dan diproses secara asynchronous oleh **Queue Job** (`SendContactNotificationJob`, `QUEUE_CONNECTION=database`).
  - Panel admin (`/post/*`) dilindungi middleware **`auth`** dengan login session di `/admin/login`.
  - Dashboard admin (`/post/dashboard`) menampilkan 5 ringkasan: **Total Item**, **Total Kategori**, **Total Tag**, **Item Terbaru**, dan **Pesan Belum Dibaca**.
  - CRUD Proyek + validasi FormRequest + upload thumbnail (menghapus file lama saat diganti/dihapus) + upload/hapus galeri gambar.
  - CRUD Kategori dengan **Cache** (`Cache::remember('catalog_categories', ...)` dan invalidasi `Cache::forget('catalog_categories')` saat kategori diubah).
  - CRUD Tag (relasi many-to-many lewat tabel pivot `item_tag`) dan Kotak Pesan Masuk (`/post/messages`).
  - **REST API publik** dengan API Resource & rate limit `throttle:60,1`.

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    CATEGORIES ||--o{ ITEMS : "memiliki"
    ITEMS ||--o{ ITEM_IMAGES : "punya galeri"
    ITEMS ||--o{ ITEM_TAG : "memiliki"
    TAGS ||--o{ ITEM_TAG : "dipakai"
    USERS ||--o| STUDENT_PROFILES : "profil"
    USERS ||--o| STUDENT_ROLE_EVALUATIONS : "evaluasi"
    ROLES ||--o{ SKILLS : "daftar skill"
    TEAMS ||--o| PROJECTS : "proyek tim"
    TEAMS ||--o{ STUDENT_PROFILES : "anggota"
    TEAMS ||--o{ COMPLAINTS : "aduan"

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        text description
        timestamp created_at
    }

    ITEMS {
        bigint id PK
        bigint category_id FK
        string title
        string slug UK
        string summary
        text description
        string partner_name "Field khusus domain"
        string academic_year
        string team_name
        string repository_url
        string thumbnail
        boolean is_published
        timestamp created_at
    }

    TAGS {
        bigint id PK
        string name
        string slug UK
    }

    ITEM_TAG {
        bigint item_id PK,FK
        bigint tag_id PK,FK
    }

    ITEM_IMAGES {
        bigint id PK
        bigint item_id FK
        string image_path
        string caption
    }

    CONTACT_MESSAGES {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
        timestamp read_at
        timestamp created_at
    }

    USERS {
        bigint id PK
        string email UK
        string name
        string password
        enum user_role
        enum status
    }
```

---

## Akun Admin Contoh (Seeder)

Jalankan `php artisan migrate:fresh --seed` untuk membuat data awal (5 kategori, 8 tag, 24 proyek PAD, gambar thumbnail & galeri, 3 pesan kontak, serta akun admin berikut):

| Role | Email | Password | URL Login |
| :--- | :--- | :--- | :--- |
| **Admin Katalog** | `admin.sipad@mail.ugm.ac.id` | `password123` | `/admin/login` |

> Untuk portal SPA SIPAD (mode `APP_ENV=local`), tersedia panel **Dev Quick Login** di `/login` dan helper `/dev/*`.

---

## Instalasi Lokal

1. **Clone repositori & masuk ke folder proyek:**
   ```bash
   git clone https://github.com/Hudaws/PPWL-UAS.git
   cd PPWL-UAS
   ```

2. **Install dependensi PHP & frontend:**
   ```bash
   composer install
   npm install
   ```

3. **Salin konfigurasi environment & buat key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database lokal (SQLite cepat atau MySQL) & queue/cache:**
   - Untuk SQLite: buat file `database/database.sqlite`, set `DB_CONNECTION=sqlite` dan hapus/comment `DB_HOST/PORT/DATABASE/USERNAME/PASSWORD`.
   - Untuk MySQL: sesuaikan `DB_CONNECTION=mysql` dan kredensial database lokal Anda.
   - Pastikan:
     ```env
     QUEUE_CONNECTION=database
     CACHE_STORE=database
     SESSION_DRIVER=database
     ```

5. **Migrasi, seeder (24 item), symlink storage, dan build aset:**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm run build
   ```

6. **Jalankan server, queue worker, dan pengujian:**
   ```bash
   # Terminal 1
   php artisan serve --host=127.0.0.1 --port=8000

   # Terminal 2 (untuk memproses SendContactNotificationJob)
   php artisan queue:work --tries=1

   # Terminal 3 (pengujian otomatis)
   php artisan test
   ```

---

## Daftar Endpoint

### Halaman Web Publik & Admin

| Method | URL | Middleware | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `web` | Beranda Portal SPA SIPAD |
| `GET` | `/items` | `web` | Katalog publik (pagination, search, filter kategori/tag, sort, cache kategori) |
| `GET` | `/items/{slug}` | `web` | Detail proyek beserta galeri gambar |
| `GET` | `/contact` | `web` | Form kontak publik |
| `POST` | `/contact` | `web`, `throttle:3,1` | Kirim pesan kontak & dispatch queue job |
| `GET` | `/admin/login` | `web` | Form login session admin katalog |
| `POST` | `/admin/login` | `web` | Proses autentikasi admin/dosen |
| `POST` | `/admin/logout` | `web` | Logout session admin |
| `GET` | `/post/dashboard` | `web`, `auth` | Dashboard ringkasan (5 card) |
| `RESOURCE` | `/post/items` | `web`, `auth` | CRUD proyek + upload thumbnail & hapus file lama |
| `POST` | `/post/items/{item}/images` | `web`, `auth` | Upload gambar galeri proyek |
| `DELETE` | `/post/items/{item}/images/{image}` | `web`, `auth` | Hapus gambar galeri proyek |
| `RESOURCE` | `/post/categories` | `web`, `auth` | CRUD kategori + `Cache::forget('catalog_categories')` |
| `RESOURCE` | `/post/tags` | `web`, `auth` | CRUD tag teknologi |
| `GET/DELETE` | `/post/messages` | `web`, `auth` | Daftar, baca (tandai sudah dibaca), dan hapus pesan masuk |

### REST API Publik Katalog (Rate Limit: `throttle:60,1`)

| Method | Endpoint | Response |
| :--- | :--- | :--- |
| `GET` | `/api/items` | Koleksi terpaginasi `ItemResource` (support `?search=&category=&tag=&sort=&per_page=`) |
| `GET` | `/api/items/{slug}` | Detail satu proyek `ItemResource` termasuk galeri `images` |
| `GET` | `/api/categories` | Daftar kategori `CategoryResource` (di-cache dengan key `catalog_categories`) |
| `GET` | `/api/tags` | Daftar tag `TagResource` beserta jumlah proyek |

> Seluruh endpoint di atas juga tersedia di bawah prefix `/api/v1/*`. Endpoint manajemen tim SIPAD existing (`/api/v1/auth/*`, `/api/v1/evaluations/*`, `/api/v1/teams/*`, `/api/v1/complaints/*`, `/api/v1/audit-logs/*`) tetap dipertahankan dengan autentikasi `auth:sanctum` dan RBAC.

---

## Catatan Deployment (Docker Compose & Production)

Konfigurasi container tersedia di [`Dockerfile`](Dockerfile) dan [`docker-compose.yml`](docker-compose.yml) dengan 3 service:
- **`app`**: container aplikasi Laravel (menjalankan `storage:link`, `migrate --force`, dan HTTP server pada port `8000`).
- **`queue`**: worker antrean (`php artisan queue:work --sleep=3 --tries=1 --timeout=60`) agar notifikasi form kontak diproses di latar belakang.
- **`db`**: database `mysql:8.4` dengan healthcheck dan persistent volume `sipad_db`.

Menjalankan dengan Docker Compose di server Linux/lokal yang memiliki Docker:
```bash
cp .env.example .env
# Edit .env produksi: APP_ENV=production, APP_DEBUG=false, APP_URL, kredensial DB
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan db:seed --class=CatalogSeeder --force
docker compose ps
```

> **Catatan keamanan:** Pastikan file `.env` tidak pernah di-commit ke repository dan `APP_DEBUG=false` pada server produksi.
