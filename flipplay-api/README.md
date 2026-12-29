# FlipPlay: REST API (Laravel 12) & Frontend Integration

Aplikasi **FlipPlay** yang terdiri dari Backend REST API Laravel 12 (JWT Auth, Role-Based Access Control, Creator Studio, File Upload, dan CORS) serta Frontend terpisah berbasis HTML, Tailwind CSS, dan JavaScript Fetch API.

---

## Struktur Direktori

- `flipplay-api/` : Backend REST API Laravel 12
- `frontend/` : Aplikasi Frontend terpisah (HTML, CSS, JS)

---

## Persyaratan Sistem

- PHP >= 8.2 (ekstensi `pdo_mysql`, `zip`, `mbstring`, `fileinfo`)
- MySQL / MariaDB (Laragon)
- Composer

---

## Cara Menjalankan Backend (`flipplay-api`)

1. **Masuk ke folder backend**:
   ```bash
   cd flipplay-api
   ```

2. **Install dependensi**:
   ```bash
   composer install
   ```

3. **Salin dan sesuaikan konfigurasi environment**:
   ```bash
   cp .env.example .env
   ```
   Pastikan koneksi MySQL di `.env` sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=flipplay_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key, JWT Secret, dan Storage Symlink**:
   ```bash
   php artisan key:generate
   php artisan jwt:secret
   php artisan storage:link
   ```

5. **Jalankan Migrasi dan Seeder**:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Jalankan server backend**:
   ```bash
   php artisan serve
   ```
   Backend API berjalan di `http://127.0.0.1:8000/api`.

---

## Cara Menjalankan Frontend (`frontend`)

1. Buka terminal baru dan masuk ke folder `frontend`:
   ```bash
   cd frontend
   ```

2. Konfigurasi Base URL API tersimpan secara terpusat di `frontend/js/config.js` (referensi di `frontend/.env.example`):
   ```js
   window.FLIPPLAY_CONFIG = {
       apiBaseUrl: 'http://127.0.0.1:8000/api'
   };
   ```

3. Jalankan server statis lokal (atau gunakan ekstensi Live Server VS Code):
   ```bash
   php -S 127.0.0.1:3000
   ```

4. Akses halaman di browser:
   - **Halaman Utama (Katalog & Koleksi)**: `http://127.0.0.1:3000/index.html`
   - **Halaman Login**: `http://127.0.0.1:3000/login.html`
   - **Halaman Register**: `http://127.0.0.1:3000/register.html`
   - **Creator Studio (Role Creator)**: `http://127.0.0.1:3000/creator-studio.html`

---

## Akun Demo (Hasil Seeder)

| Role | Nama | Email | Password |
|---|---|---|---|
| `creator` | Budi Santoso | `budi@flipplay.local` | `password123` |
| `user` | Siti Rahma | `siti@flipplay.local` | `password123` |
| `user` | Demo User | `demo@flipplay.local` | `password123` |

---

## Dokumentasi Endpoint API

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| `POST` | `/api/auth/register` | Public | - | Registrasi pengguna baru (`user` atau `creator`) |
| `POST` | `/api/auth/login` | Public | - | Login dan menghasilkan token JWT |
| `GET` | `/api/auth/me` | Bearer JWT | Any | Mengambil profil pengguna yang sedang login |
| `POST` | `/api/auth/logout` | Bearer JWT | Any | Logout dan membatalkan token JWT aktif |
| `GET` | `/api/media` | Public | - | Daftar media (dukung `?search=...`, `?type=...`, `?sort_by=...`) |
| `GET` | `/api/media/{id}` | Public | - | Detail 1 media beserta daftar pengguna yang mengoleksinya |
| `GET` | `/api/creator/media` | Bearer JWT | `creator` | Daftar konten media pada Creator Studio |
| `POST` | `/api/creator/media` | Bearer JWT | `creator` | Menambah media baru dan upload cover via `FormData` |
| `PUT/PATCH` | `/api/creator/media/{id}` | Bearer JWT | `creator` | Memperbarui data media dan mengganti cover |
| `DELETE` | `/api/creator/media/{id}` | Bearer JWT | `creator` | Menghapus media beserta file cover di storage |
| `GET` | `/api/users/{userId}/collection` | Bearer JWT | `user` | Menampilkan koleksi media milik pengguna |
| `POST` | `/api/users/{userId}/collection` | Bearer JWT | `user` | Menambahkan atau memperbarui media di koleksi pengguna |
| `DELETE` | `/api/users/{userId}/collection/{mediaId}` | Bearer JWT | `user` | Menghapus media dari koleksi pengguna |
| `GET` | `/api/users` | Bearer JWT | Any | Menampilkan daftar seluruh pengguna |
| `POST` | `/api/users` | Bearer JWT | Any | Menambahkan pengguna baru |
| `GET` | `/api/users/{id}` | Bearer JWT | Any | Menampilkan detail 1 pengguna |
| `DELETE` | `/api/users/{id}` | Bearer JWT | Any | Menghapus pengguna |

---

## Pengujian API dengan Postman

Import file koleksi berikut ke aplikasi Postman:
- `flipplay-api/FlipPlay_API.postman_collection.json`

Koleksi ini mencakup skenario **Auth JWT** (otomatis menyimpan `jwt_token` saat login), **Public Media**, **Creator Studio + File Upload (`form-data`)**, **Collection**, serta **Users**.
