# FlipPlay

FlipPlay adalah aplikasi web katalog hiburan digital (anime dan movie) yang dikembangkan selama satu semester Praktikum Pemrograman Web (Laboratorium Informatika Universitas Muhammadiyah Malang). Aplikasi ini dibangun dengan arsitektur terpisah antara backend REST API (**Laravel 12**) dan frontend (**HTML5, CSS, Vanilla JavaScript**) dengan fitur autentikasi berbasis **JWT**, pembatasan hak akses berbasis role (*Role-Based Access Control*), serta manajemen konten media beserta upload poster thumbnail melalui **Creator Studio**.

---

## Features

- **JWT Authentication:** Registrasi pengguna, login, verifikasi sesi (`/api/me`), dan logout dengan invalidasi token (JWT blacklist).
- **Role-Based Authorization:** Pemisahan hak akses antara `guest`, `user`, dan `creator` pada level API middleware (`CheckRole`, JWT auth) maupun navigasi dan Route Guard di frontend.
- **CRUD Media (Creator Studio):** Pembuatan, pembaruan, dan penghapusan data anime/movie oleh akun `creator`, lengkap dengan validasi kepemilikan (`creator_id`).
- **Poster Thumbnail Upload:** Upload gambar thumbnail (JPG, JPEG, PNG, WEBP, maks. 2 MB) ke disk `public` Laravel dengan preview poster di frontend.
- **Collection Management:** Pengelolaan koleksi media pribadi pengguna melalui REST API (`CollectionController`).
- **Search & Filtering:** Pencarian judul secara real-time dan filter katalog media.
- **Request Validation & Error Handling:** Validasi input di backend (`StoreMediaRequest`, `UpdateMediaRequest`) yang ditampilkan di frontend serta penanganan status HTTP `401`/`403`/`422`.

---

## Tech Stack

| Layer | Teknologi |
| :--- | :--- |
| **Frontend** | HTML5, CSS, Vanilla JavaScript (Fetch API) |
| **Backend** | Laravel 12, PHP 8.2+ |
| **Database** | MySQL |
| **Authentication** | JSON Web Token (`php-open-source-saver/jwt-auth`) |
| **File Storage** | Laravel Filesystem (`public` disk & symbolic link `public/storage`) |

---

## User Roles

| Fitur / Akses | Guest | User | Creator |
| :--- | :---: | :---: | :---: |
| Melihat katalog dan detail media | Ya | Ya | Ya |
| Pencarian dan filter media | Ya | Ya | Ya |
| Registrasi dan login | Ya | Ya | Ya |
| Melihat profil sesi (`/api/me`) & logout | Tidak | Ya | Ya |
| Mengelola koleksi media pribadi (via API) | Tidak | Ya | Ya |
| Melihat menu & mengakses halaman Creator Studio | Tidak | Tidak (403) | Ya |
| Menambah, mengubah, dan menghapus media miliknya | Tidak | Tidak (403) | Ya |
| Upload dan mengganti poster thumbnail media | Tidak | Tidak (403) | Ya |

> Setiap akun yang mendaftar melalui halaman registrasi secara otomatis ditetapkan memiliki role `user`.

---

## Project Structure

```text
MODUL 6/
├── DemoMd6Laravel/                  # Backend REST API (Laravel 12)
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── CollectionController.php
│   │   │   │   ├── Controller.php
│   │   │   │   └── MediaController.php
│   │   │   ├── Middleware/
│   │   │   │   └── CheckRole.php
│   │   │   ├── Requests/
│   │   │   │   ├── StoreMediaRequest.php
│   │   │   │   └── UpdateMediaRequest.php
│   │   │   └── Resources/
│   │   │       ├── MediaResource.php
│   │   │       └── UserResource.php
│   │   ├── Models/
│   │   │   ├── Media.php
│   │   │   └── User.php
│   │   └── Providers/
│   │       └── AppServiceProvider.php
│   ├── bootstrap/
│   ├── config/                      # auth, database, filesystems, jwt, dll.
│   ├── database/
│   ├── public/
│   ├── resources/
│   ├── routes/
│   │   ├── api.php                  # Definisi seluruh endpoint REST API
│   │   ├── console.php
│   │   └── web.php
│   ├── storage/                     # Penyimpanan file upload thumbnail
│   └── .env.example
├── Frontend/                        # Frontend (HTML, CSS, Vanilla JS)
│   ├── css/
│   ├── js/
│   ├── creator.html                 # Halaman Creator Studio
│   ├── index.html                   # Homepage & katalog media
│   ├── login.html                   # Halaman login
│   └── register.html                # Halaman registrasi
└── README.md
