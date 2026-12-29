<div align="center">

# 🎮 FlipPlay — Katalog Media & Creator Studio

Platform manajemen katalog media digital (**Game, Film, Buku, dan Musik**) dengan arsitektur **REST API (Laravel 12)** dan **Frontend terpisah (HTML, Tailwind CSS, JavaScript Fetch API)**.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-%3E%3D8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JWT](https://img.shields.io/badge/Auth-JWT-000000?style=for-the-badge&logo=jsonwebtokens&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-Frontend-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)

</div>

---

## 📖 Tentang Proyek

**FlipPlay** adalah proyek Praktikum Pemrograman Web yang mengintegrasikan backend REST API modern dengan antarmuka frontend yang terpisah. Aplikasi ini menerapkan **autentikasi JWT (JSON Web Token)**, **Role-Based Access Control (`user` & `creator`)**, manajemen **Koleksi Media Pribadi**, serta **Creator Studio** dengan fitur **upload gambar cover** dan **CORS**.

### 📁 Struktur Direktori

```text
.
├── flipplay-api/   # Backend REST API Laravel 12 (JWT Auth, RBAC, File Upload, CORS)
├── frontend/       # Aplikasi Frontend terpisah (HTML, Tailwind CSS, JavaScript Fetch API)
└── README.md       # Dokumentasi utama proyek
```

---

## ⚙️ Persyaratan Sistem

- **PHP** >= `8.2` (ekstensi `pdo_mysql`, `zip`, `mbstring`, `fileinfo`)
- **MySQL / MariaDB** (misalnya melalui Laragon atau XAMPP)
- **Composer**

---

## 🚀 Instalasi, Konfigurasi & Cara Menjalankan

### 1. Backend (`flipplay-api`)

1. **Masuk ke folder backend & install dependensi**:
   ```bash
   cd flipplay-api
   composer install
   ```

2. **Salin dan sesuaikan konfigurasi environment**:
   ```bash
   cp .env.example .env
   ```
   Pastikan database `flipplay_db` sudah dibuat di MySQL, lalu sesuaikan `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=flipplay_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Generate key, JWT secret, dan storage symlink**:
   ```bash
   php artisan key:generate
   php artisan jwt:secret
   php artisan storage:link
   ```

4. **Jalankan migrasi & seeder**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Jalankan server backend**:
   ```bash
   php artisan serve
   ```
   > Backend API berjalan di `http://127.0.0.1:8000/api`

---

### 2. Frontend (`frontend`)

1. **Buka terminal baru dan masuk ke folder `frontend`**:
   ```bash
   cd frontend
   ```

2. **Pastikan Base URL API** pada `frontend/js/config.js` mengarah ke backend:
   ```js
   window.FLIPPLAY_CONFIG = {
       apiBaseUrl: 'http://127.0.0.1:8000/api'
   };
   ```

3. **Jalankan server statis lokal** (atau gunakan *Live Server* di VS Code):
   ```bash
   php -S 127.0.0.1:3000
   ```

4. **Akses halaman di browser**:
   | Halaman | URL |
   |---|---|
   | **Katalog & Koleksi (Utama)** | `http://127.0.0.1:3000/index.html` |
   | **Login** | `http://127.0.0.1:3000/login.html` |
   | **Register** | `http://127.0.0.1:3000/register.html` |
   | **Creator Studio** *(Role `creator`)* | `http://127.0.0.1:3000/creator-studio.html` |

---

## 👤 Akun Demo (Hasil Seeder)

| Role | Nama | Email | Password |
|---|---|---|---|
| `creator` | Budi Santoso | `budi@flipplay.local` | `password123` |
| `user` | Siti Rahma | `siti@flipplay.local` | `password123` |
| `user` | Demo User | `demo@flipplay.local` | `password123` |

---

## ✨ Daftar Fitur & Cara Penggunaan

### 1. 🔐 Autentikasi & Role-Based Access Control (JWT)
Pengguna dapat mendaftar sebagai `user` atau `creator`, login untuk mendapatkan token JWT, melihat profil aktif, dan logout.
- **Cara penggunaan**:
  1. Buka `register.html` untuk membuat akun baru (pilih role `user` atau `creator`), atau buka `login.html` untuk masuk dengan akun demo.
  2. Setelah login, token JWT tersimpan otomatis di `localStorage` dan dikirim pada setiap request terproteksi.
  3. Klik **Logout** di navbar untuk mengakhiri sesi dan membatalkan token JWT.

### 2. 🔍 Katalog Media Publik (Pencarian, Filter & Pengurutan)
Menampilkan seluruh media yang tersedia secara publik beserta detail masing-masing media.
- **Cara penggunaan**:
  1. Buka `index.html`.
  2. Gunakan kolom **Pencarian** untuk mencari judul media (`?search=...`).
  3. Gunakan filter **Tipe/Kategori** (`?type=...`) dan **Urutkan** (`?sort_by=...`) untuk menyaring daftar media.
  4. Klik kartu media untuk melihat detail lengkapnya.

### 3. ❤️ Koleksi Media Pribadi (Role `user`)
Pengguna dengan role `user` dapat menyimpan media favorit ke koleksi pribadi, memperbarui statusnya, atau menghapusnya.
- **Cara penggunaan**:
  1. Login menggunakan akun role `user` (misal `siti@flipplay.local`).
  2. Pada `index.html`, pilih media dari katalog lalu klik tombol tambah ke **Koleksi Saya**.
  3. Buka bagian **Koleksi Saya** untuk melihat, memperbarui, atau menghapus media dari koleksi.

### 4. 🎨 Creator Studio & Upload Cover (Role `creator`)
Halaman khusus bagi `creator` untuk mengelola konten media (Tambah, Edit, Hapus) lengkap dengan upload gambar cover via `FormData`.
- **Cara penggunaan**:
  1. Login menggunakan akun role `creator` (misal `budi@flipplay.local`).
  2. Buka menu **Creator Studio** (`creator-studio.html`).
  3. **Tambah Media**: Isi judul, tipe, deskripsi, dan pilih file gambar cover, lalu simpan.
  4. **Edit Media**: Klik tombol edit pada media untuk memperbarui data atau mengganti cover.
  5. **Hapus Media**: Klik tombol hapus untuk menghapus media beserta file cover dari storage.

---

## 📡 Dokumentasi Endpoint API

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| `POST` | `/api/auth/register` | Public | - | Registrasi pengguna baru (`user` / `creator`) |
| `POST` | `/api/auth/login` | Public | - | Login dan menghasilkan token JWT |
| `GET` | `/api/auth/me` | Bearer JWT | Any | Mengambil profil pengguna yang sedang login |
| `POST` | `/api/auth/logout` | Bearer JWT | Any | Logout dan membatalkan token JWT aktif |
| `GET` | `/api/media` | Public | - | Daftar media (`?search=...`, `?type=...`, `?sort_by=...`) |
| `GET` | `/api/media/{id}` | Public | - | Detail 1 media beserta daftar kolektornya |
| `GET` | `/api/creator/media` | Bearer JWT | `creator` | Daftar konten media pada Creator Studio |
| `POST` | `/api/creator/media` | Bearer JWT | `creator` | Tambah media baru + upload cover (`FormData`) |
| `PUT/PATCH` | `/api/creator/media/{id}` | Bearer JWT | `creator` | Perbarui data media dan ganti cover |
| `DELETE` | `/api/creator/media/{id}` | Bearer JWT | `creator` | Hapus media beserta file cover di storage |
| `GET` | `/api/users/{userId}/collection` | Bearer JWT | `user` | Menampilkan koleksi media milik pengguna |
| `POST` | `/api/users/{userId}/collection` | Bearer JWT | `user` | Menambah/memperbarui media di koleksi pengguna |
| `DELETE` | `/api/users/{userId}/collection/{mediaId}` | Bearer JWT | `user` | Menghapus media dari koleksi pengguna |
| `GET` | `/api/users` | Bearer JWT | Any | Menampilkan daftar seluruh pengguna |
| `POST` | `/api/users` | Bearer JWT | Any | Menambahkan pengguna baru |
| `GET` | `/api/users/{id}` | Bearer JWT | Any | Menampilkan detail 1 pengguna |
| `DELETE` | `/api/users/{id}` | Bearer JWT | Any | Menghapus pengguna |

---

## 🧪 Pengujian API dengan Postman

Import file koleksi berikut ke aplikasi **Postman**:
- `flipplay-api/FlipPlay_API.postman_collection.json`

Koleksi ini sudah mencakup skenario **Auth JWT** (otomatis menyimpan `jwt_token` saat login), **Public Media**, **Creator Studio + File Upload (`form-data`)**, **Collection**, serta **Users**.
