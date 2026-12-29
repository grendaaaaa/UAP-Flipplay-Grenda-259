# FlipPlay: Platform Katalog Media & Creator Studio

**FlipPlay** adalah aplikasi web manajemen katalog media digital (Game, Film, Buku, dan Musik) yang dibangun dengan arsitektur **Backend REST API (Laravel 12)** dan **Frontend terpisah (HTML, Tailwind CSS, dan JavaScript Fetch API)**. Aplikasi ini dilengkapi dengan autentikasi **JWT (JSON Web Token)**, **Role-Based Access Control** (`user` dan `creator`), **Creator Studio** dengan fitur upload cover gambar, serta **Koleksi Pribadi** untuk pengguna.

---

## Struktur Direktori

```text
.
├── flipplay-api/   # Backend REST API Laravel 12 (JWT Auth, RBAC, File Upload, CORS)
├── frontend/       # Aplikasi Frontend terpisah (HTML, Tailwind CSS, JavaScript Fetch API)
└── README.md       # Dokumentasi utama proyek
```

---

## Persyaratan Sistem

- **PHP** >= 8.2 (dengan ekstensi `pdo_mysql`, `zip`, `mbstring`, `fileinfo`)
- **MySQL / MariaDB** (misalnya melalui Laragon atau XAMPP)
- **Composer**

---

## Langkah Instalasi, Konfigurasi, dan Cara Menjalankan Proyek

### 1. Menjalankan Backend (`flipplay-api`)

1. **Masuk ke folder backend**:
   ```bash
   cd flipplay-api
   ```

2. **Install dependensi PHP**:
   ```bash
   composer install
   ```

3. **Salin dan sesuaikan konfigurasi environment**:
   ```bash
   cp .env.example .env
   ```
   Pastikan konfigurasi database MySQL pada file `.env` sudah sesuai (dan buat database `flipplay_db` di MySQL):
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
   Backend API akan berjalan di `http://127.0.0.1:8000/api`.

---

### 2. Menjalankan Frontend (`frontend`)

1. **Buka terminal baru dan masuk ke folder `frontend`**:
   ```bash
   cd frontend
   ```

2. **Pastikan konfigurasi Base URL API** pada `frontend/js/config.js` mengarah ke server backend:
   ```js
   window.FLIPPLAY_CONFIG = {
       apiBaseUrl: 'http://127.0.0.1:8000/api'
   };
   ```

3. **Jalankan server statis lokal** (atau gunakan ekstensi *Live Server* di VS Code):
   ```bash
   php -S 127.0.0.1:3000
   ```

4. **Akses aplikasi di browser**:
   - **Halaman Utama (Katalog & Koleksi)**: `http://127.0.0.1:3000/index.html`
   - **Halaman Login**: `http://127.0.0.1:3000/login.html`
   - **Halaman Register**: `http://127.0.0.1:3000/register.html`
   - **Creator Studio (Khusus Role `creator`)**: `http://127.0.0.1:3000/creator-studio.html`

---

## Akun Demo (Hasil Seeder)

| Role | Nama | Email | Password |
|---|---|---|---|
| `creator` | Budi Santoso | `budi@flipplay.local` | `password123` |
| `user` | Siti Rahma | `siti@flipplay.local` | `password123` |
| `user` | Demo User | `demo@flipplay.local` | `password123` |

---

## Daftar Fitur yang Diimplementasikan & Cara Penggunaan

### 1. Autentikasi & Role-Based Access Control (JWT)
- **Deskripsi**: Pengguna dapat mendaftar akun baru sebagai `user` atau `creator`, login untuk mendapatkan token JWT, melihat profil aktif, dan logout.
- **Cara Penggunaan**:
  1. Buka `register.html` untuk membuat akun baru (pilih role `user` atau `creator`), atau buka `login.html` untuk masuk menggunakan akun demo.
  2. Setelah login berhasil, token JWT disimpan secara otomatis di browser (`localStorage`) dan digunakan pada setiap request terproteksi.
  3. Klik tombol **Logout** pada navbar untuk mengakhiri sesi dan membatalkan token JWT.

### 2. Katalog Media Publik (Pencarian, Filter, & Pengurutan)
- **Deskripsi**: Menampilkan seluruh daftar media yang tersedia di platform secara publik beserta detail masing-masing media.
- **Cara Penggunaan**:
  1. Buka `index.html`.
  2. Gunakan kolom **Pencarian** untuk mencari media berdasarkan judul (`?search=...`).
  3. Gunakan filter **Kategori/Tipe** (`?type=...`) dan opsi **Urutkan** (`?sort_by=...`) untuk menyaring dan mengurutkan katalog.
  4. Klik salah satu kartu media untuk melihat informasi detailnya.

### 3. Koleksi Media Pribadi (Khusus Role `user`)
- **Deskripsi**: Pengguna dengan role `user` dapat menyimpan media favorit ke dalam koleksi pribadi, memperbarui status/catatan koleksi, maupun menghapusnya.
- **Cara Penggunaan**:
  1. Login menggunakan akun dengan role `user` (misal `siti@flipplay.local`).
  2. Pada halaman `index.html`, pilih media dari katalog lalu klik tombol untuk menambahkannya ke **Koleksi Saya**.
  3. Buka bagian/tab **Koleksi Saya** untuk melihat daftar media yang tersimpan, mengubah statusnya, atau menghapus media dari koleksi.

### 4. Creator Studio & Upload Cover Media (Khusus Role `creator`)
- **Deskripsi**: Halaman khusus bagi `creator` untuk mengelola konten media (Tambah, Edit, Hapus) lengkap dengan fitur upload gambar cover menggunakan `FormData`.
- **Cara Penggunaan**:
  1. Login menggunakan akun dengan role `creator` (misal `budi@flipplay.local`).
  2. Buka menu **Creator Studio** (`creator-studio.html`).
  3. **Tambah Media**: Isi form judul, tipe, deskripsi, dan pilih file gambar cover, lalu simpan.
  4. **Edit Media**: Klik tombol edit pada media yang ada untuk memperbarui data atau mengganti gambar cover.
  5. **Hapus Media**: Klik tombol hapus untuk menghapus media beserta file cover-nya dari storage server.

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
