# FlipPlay — Frontend

Bagian antarmuka web (frontend) dari proyek **FlipPlay**, dibangun menggunakan **HTML5, CSS, dan Vanilla JavaScript (Fetch API)** yang terhubung dengan Backend REST API Laravel 12 (`DemoMd6Laravel`).

---

## Fitur Frontend

- **Katalog Media & Discovery (`index.html`):** Menampilkan daftar konten anime/movie dari API lengkap dengan pencarian dan filter.
- **Autentikasi Klien (`login.html` & `register.html`):** Form registrasi akun baru (role default `user`) dan login menggunakan JWT token yang disimpan di browser.
- **Creator Studio (`creator.html`):** Halaman manajemen konten (tambah, ubah, hapus media) khusus role `creator`, dilengkapi upload poster thumbnail via `FormData` dan *route guard* di sisi klien.
- **Penanganan State & Error:** Mengelola header `Authorization: Bearer <token>`, menampilkan pesan validasi dari API, serta menangani status `401`/`403`/`422`.

---

## Struktur Folder

```text
Frontend/
├── css/             # File styling CSS
├── js/              # Logika Fetch API, autentikasi, CRUD, & DOM
├── index.html       # Halaman utama & katalog media
├── login.html       # Halaman login pengguna
├── register.html    # Halaman registrasi akun
└── creator.html     # Halaman Creator Studio (khusus role creator)
