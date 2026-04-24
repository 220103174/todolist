# TodoList App

Aplikasi manajemen tugas dan catatan pribadi berbasis web yang dibangun menggunakan framework Laravel 11.

## Identitas Mahasiswa

| Field | Keterangan |
|-------|------------|
| Nama | Andita Titi Sulanjari |
| NIM | 220103174 |
| Framework | Laravel 11 |
| Bahasa | PHP, HTML, CSS, JavaScript |

---

## Deskripsi Proyek

TodoList App adalah aplikasi web produktivitas pribadi yang membantu pengguna mengorganisasi aktivitas harian melalui dua fitur utama: manajemen tugas (Tasks) dan catatan (Notes). Antarmuka menggunakan desain pastel minimalis dengan warna berbeda per kategori agar pengguna mudah membedakan jenis aktivitas secara visual. Sistem autentikasi menggunakan Laravel Breeze sehingga data setiap pengguna aman dan terisolasi.

---

## Fitur Utama

### Dashboard
- Menampilkan ringkasan total tugas, tugas selesai, dan tugas belum selesai
- Preview 5 tugas terbaru dan 4 catatan terbaru
- Navigasi cepat ke semua fitur

### Manajemen Tugas (Tasks)
- CRUD lengkap: tambah, lihat, edit, dan hapus tugas
- 4 kategori tugas: Kerja, Sekolah, Pribadi, Ide — masing-masing dengan warna berbeda
- 3 status tugas: Menunggu (`pending`), Proses (`in_progress`), Selesai (`completed`)
- Toggle checkbox untuk mengubah status selesai/belum dengan satu klik
- Filter berdasarkan kategori dan status
- Tenggat waktu (`due_date`) untuk batas waktu penyelesaian
- Progress bar visualisasi persentase tugas selesai
- Kalender mini dengan highlight hari ini

### Manajemen Catatan (Notes)
- CRUD lengkap: tambah, lihat, edit, dan hapus catatan
- Catatan terikat per pengguna, hanya bisa diakses oleh pemiliknya
- 4 kategori dengan warna kartu otomatis
- Filter berdasarkan kategori
- Tampilan grid kartu berwarna pastel


### Autentikasi
- Register dan login menggunakan Laravel Breeze
- Proteksi halaman dengan middleware `auth`
- Manajemen profil pengguna

---

## Struktur Database

### Tabel `tasks`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| title | varchar | Judul tugas |
| description | text (nullable) | Deskripsi tugas |
| category | varchar | work, school, personal, idea |
| due_date | date (nullable) | Tenggat waktu |
| status | varchar | pending, in_progress, completed |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### Tabel `notes`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| user_id | bigint (FK) | Relasi ke tabel users |
| title | varchar | Judul catatan |
| content | text | Isi catatan |
| category | varchar (nullable) | work, school, personal, idea |
| color | varchar | Warna kartu |
| is_pinned | boolean | Status pin |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### Tabel `users`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| name | varchar | Nama pengguna |
| email | varchar | Email (unique) |
| password | varchar | Password (hashed) |
| created_at | timestamp | Waktu registrasi |

---

## Struktur Proyek

```
todolist/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php          # Base controller
│   │       ├── TaskController.php      # CRUD + toggle + filter tugas
│   │       ├── NoteController.php      # CRUD + filter catatan (per user)
│   │       ├── ProfileController.php   # Manajemen profil
│   │       └── Auth/                   # Autentikasi (Breeze)
│   └── Models/
│       ├── Task.php                    # Model tugas
│       ├── Note.php                    # Model catatan
│       └── User.php                    # Model pengguna
│
├── database/
│   └── migrations/
│       ├── ..._create_users_table.php
│       ├── ..._create_tasks_table.php
│       ├── ..._create_notes_table.php
│       ├── ..._add_due_date_to_tasks_table.php
│       └── ..._add_category_to_tasks_table.php
│
├── resources/
│   └── views/
│       ├── dashboard.blade.php
│       ├── tasks/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       ├── notes/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       ├── auth/
│       ├── layouts/
│       └── components/
│
└── routes/
    └── web.php
```

---

## Daftar Route

| Method | URI | Controller | Fungsi |
|--------|-----|------------|--------|
| GET | /dashboard | Closure | Halaman dashboard |
| GET | /tasks | TaskController@index | Daftar tugas |
| GET | /tasks/create | TaskController@create | Form tambah tugas |
| POST | /tasks | TaskController@store | Simpan tugas baru |
| GET | /tasks/{id}/edit | TaskController@edit | Form edit tugas |
| PUT | /tasks/{id} | TaskController@update | Update tugas |
| DELETE | /tasks/{id} | TaskController@destroy | Hapus tugas |
| PATCH | /tasks/{id}/toggle | TaskController@toggle | Toggle status selesai |
| GET | /notes | NoteController@index | Daftar catatan |
| GET | /notes/create | NoteController@create | Form tambah catatan |
| POST | /notes | NoteController@store | Simpan catatan baru |
| GET | /notes/{id}/edit | NoteController@edit | Form edit catatan |
| PUT | /notes/{id} | NoteController@update | Update catatan |
| DELETE | /notes/{id} | NoteController@destroy | Hapus catatan |

---

## Cara Instalasi

### Persyaratan
- PHP >= 8.2
- Composer
- MySQL
- Node.js dan NPM

### Langkah-langkah

**1. Masuk ke folder project**
```bash
cd todolist
```

**2. Install dependensi PHP**
```bash
composer install
```

**3. Salin file environment**
```bash
cp .env.example .env
```

**4. Generate application key**
```bash
php artisan key:generate
```

**5. Konfigurasi database di file `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todolist
DB_USERNAME=root
DB_PASSWORD=
```

**6. Jalankan migrasi database**
```bash
php artisan migrate
```

**7. Install dependensi frontend**
```bash
npm install && npm run build
```

**8. Jalankan server**
```bash
php artisan serve
```

**9. Buka di browser**
```
http://127.0.0.1:8000
```

---

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|-----------|----------|
| Laravel 11 | Framework backend utama |
| Laravel Breeze | Sistem autentikasi |
| MySQL | Database |
| Tailwind CSS | Styling antarmuka |
| Alpine.js | Interaktivitas frontend |
| Blade Templating | Template engine Laravel |
| Plus Jakarta Sans | Font antarmuka |
