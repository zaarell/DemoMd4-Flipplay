
---

### 2. `README.md` untuk Branch `backend`

Salin teks di bawah ini ke file `README.md` di branch **`backend`**:

```markdown
# FlipPlay — Backend REST API

Bagian backend REST API dari proyek **FlipPlay** yang dikembangkan selama satu semester Praktikum Pemrograman Web (Laboratorium Informatika Universitas Muhammadiyah Malang). Dibangun menggunakan **Laravel 12 (PHP 8.2+)**, **MySQL**, dan autentikasi **JWT (`php-open-source-saver/jwt-auth`)** untuk melayani katalog media, autentikasi, koleksi pribadi, manajemen konten (*Creator Studio*), serta upload poster thumbnail.

---

## Fitur & Cara Penggunaan

- **JWT Authentication (`AuthController`):** Registrasi pengguna (role default `user`), login untuk menerbitkan token JWT, verifikasi profil sesi (`/api/me`), dan logout dengan invalidasi token (blacklist).
- **Role-Based Authorization (`CheckRole`):** Pembatasan hak akses endpoint antara `guest`, `user`, dan `creator` menggunakan middleware.
- **CRUD Media (`MediaController`):** Mengambil katalog publik dan detail media, serta menambah, mengubah, dan menghapus media khusus akun `creator` dengan validasi kepemilikan (`creator_id`).
- **Upload Poster Thumbnail:** Penyimpanan file gambar (JPG, JPEG, PNG, WEBP, maks. 2 MB) ke Laravel `public` disk melalui symbolic link `public/storage`.
- **Collection Management (`CollectionController`):** Mengelola koleksi media pribadi pengguna yang sedang login.
- **Request Validation & API Resource:** Validasi input melalui `StoreMediaRequest` dan `UpdateMediaRequest`, serta format JSON konsisten dengan `MediaResource` dan `UserResource`.

### Persiapan Akun Demo (User & Creator)
- **Akun User:** Daftarkan melalui `POST /api/register` (otomatis mendapat role `user`).
- **Akun Creator:** Daftarkan satu akun terpisah, lalu ubah kolom `role` menjadi `creator` melalui `php artisan tinker`:
  ```bash
  php artisan tinker
