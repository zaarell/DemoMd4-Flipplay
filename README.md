# FlipPlay — Frontend

Bagian antarmuka web (frontend) dari proyek **FlipPlay** yang dikembangkan selama satu semester Praktikum Pemrograman Web (Laboratorium Informatika Universitas Muhammadiyah Malang). Frontend ini dibangun menggunakan **HTML5, CSS, dan Vanilla JavaScript (Fetch API)** serta terintegrasi langsung dengan Backend REST API Laravel 12 (`DemoMd6Laravel`).

---

## Fitur & Cara Penggunaan

### 1. Autentikasi Pengguna (`register.html` & `login.html`)
- **Fitur:** Registrasi akun baru (otomatis mendapat role `user`), login dengan autentikasi JWT, penyimpanan token di browser, serta logout.
- **Cara Penggunaan:**
  1. Buka `register.html` untuk membuat akun baru dengan mengisi data yang diminta.
  2. Buka `login.html` lalu masukkan email dan password yang terdaftar.
  3. Token JWT akan otomatis dikirim pada header `Authorization: Bearer <token>` untuk setiap request ke endpoint terproteksi.

### 2. Katalog Media & Discovery (`index.html`)
- **Fitur:** Menampilkan daftar konten anime dan movie dari Backend REST API beserta pencarian judul dan filter katalog.
- **Cara Penggunaan:**
  1. Buka `index.html` melalui Live Server.
  2. Gunakan kolom pencarian atau filter yang tersedia untuk mencari konten tertentu.

### 3. Creator Studio & Upload Thumbnail (`creator.html`)
- **Fitur:** Manajemen konten (tambah, ubah, hapus media) khusus pengguna dengan role `creator`, dilengkapi upload poster thumbnail menggunakan `FormData` dan *route guard* di sisi klien.
- **Cara Penggunaan:**
  1. Login menggunakan akun yang memiliki role `creator`.
  2. Buka halaman `creator.html`.
  3. Isi formulir untuk menambah atau mengubah media beserta file gambar thumbnail (JPG, JPEG, PNG, WEBP, maks. 2 MB), lalu simpan.
  4. Gunakan tombol hapus untuk menghapus media beserta file thumbnail-nya dari storage.

### 4. Penanganan Error & Validasi
- Menampilkan pesan validasi input dari backend (`422`), menangani status `401`/`403`, serta mengarahkan pengguna kembali ke halaman login jika token kedaluwarsa.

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
