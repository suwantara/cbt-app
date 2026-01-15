# Sistem Informasi E-Learning Sederhana

Proyek UAS - Sistem Pembelajaran Online berbasis Laravel

---

## 📋 Deskripsi Sistem

Sistem E-Learning adalah platform pembelajaran online yang memungkinkan:

-   **Admin** mengelola keseluruhan sistem
-   **Guru** membuat kelas dan mengupload materi
-   **Siswa** mengikuti kelas dan belajar materi

---

## 📁 Struktur Folder Project

```
cbt-app/
├── app/                          # Logika utama aplikasi
│   ├── Http/
│   │   └── Controllers/          # Controller untuk handle request
│   │       ├── AuthController.php        # Login, Register, Logout
│   │       ├── DashboardController.php   # Dashboard per role
│   │       ├── ClassroomController.php   # CRUD Kelas
│   │       ├── MaterialController.php    # CRUD Materi
│   │       ├── StudentController.php     # Enrollment siswa
│   │       └── ActivityController.php    # Tracking aktivitas
│   │
│   └── Models/                   # Model database (Eloquent)
│       ├── User.php              # Model user dengan role
│       ├── Classroom.php         # Model kelas
│       ├── Material.php          # Model materi pembelajaran
│       └── LearningActivity.php  # Model tracking aktivitas
│
├── database/
│   ├── migrations/               # Struktur tabel database
│   │   ├── create_users_table.php
│   │   ├── create_classrooms_table.php
│   │   ├── create_class_student_table.php
│   │   ├── create_materials_table.php
│   │   └── create_learning_activities_table.php
│   │
│   └── seeders/                  # Data contoh untuk testing
│       └── DatabaseSeeder.php
│
├── resources/
│   ├── views/                    # Tampilan HTML (Blade)
│   │   ├── layouts/              # Template utama
│   │   │   ├── app.blade.php     # Layout untuk user login
│   │   │   └── guest.blade.php   # Layout untuk halaman auth
│   │   ├── auth/                 # Halaman login/register
│   │   ├── dashboard/            # Dashboard per role
│   │   ├── classrooms/           # CRUD kelas
│   │   ├── materials/            # CRUD materi
│   │   ├── student/              # Halaman siswa
│   │   └── activities/           # Rekap aktivitas
│   │
│   └── css/
│       └── app.css               # Styling dengan Tailwind CSS
│
├── routes/
│   └── web.php                   # Definisi URL/routing
│
└── public/                       # File publik (gambar, dll)
```

---

## � Modul Utama Sistem

### 1. Modul Autentikasi (`AuthController`)

**Fungsi:** Menangani login, register, dan logout user.

| Method               | Route          | Fungsi                  |
| -------------------- | -------------- | ----------------------- |
| `showLoginForm()`    | GET /login     | Tampilkan form login    |
| `login()`            | POST /login    | Proses validasi login   |
| `showRegisterForm()` | GET /register  | Tampilkan form register |
| `register()`         | POST /register | Proses buat akun baru   |
| `logout()`           | POST /logout   | Keluar dari sistem      |

**Penjelasan:** Controller ini menggunakan `Auth::attempt()` untuk validasi kredensial dan `Hash::make()` untuk enkripsi password.

---

### 2. Modul Dashboard (`DashboardController`)

**Fungsi:** Menampilkan dashboard sesuai role user.

| Role    | Data yang Ditampilkan                |
| ------- | ------------------------------------ |
| Admin   | Total guru, siswa, kelas, materi     |
| Teacher | Kelas yang diajar, jumlah siswa      |
| Student | Kelas yang diikuti, progress belajar |

**Penjelasan:** Menggunakan `match()` untuk routing ke view yang sesuai berdasarkan `$user->role`.

---

### 3. Modul Kelas (`ClassroomController`)

**Fungsi:** CRUD (Create, Read, Update, Delete) kelas.

| Method      | Route                     | Fungsi             |
| ----------- | ------------------------- | ------------------ |
| `index()`   | GET /classrooms           | Daftar semua kelas |
| `create()`  | GET /classrooms/create    | Form buat kelas    |
| `store()`   | POST /classrooms          | Simpan kelas baru  |
| `show()`    | GET /classrooms/{id}      | Detail kelas       |
| `edit()`    | GET /classrooms/{id}/edit | Form edit kelas    |
| `update()`  | PUT /classrooms/{id}      | Update kelas       |
| `destroy()` | DELETE /classrooms/{id}   | Hapus kelas        |

**Penjelasan:** Kelas memiliki kode unik yang digunakan siswa untuk enrolled. Hanya guru/admin yang bisa membuat kelas.

---

### 4. Modul Materi (`MaterialController`)

**Fungsi:** Upload dan kelola materi pembelajaran.

| Tipe Materi | Deskripsi                         |
| ----------- | --------------------------------- |
| PDF         | File dokumen yang bisa didownload |
| Video       | File video yang bisa diputar      |
| Link        | URL eksternal (YouTube, dll)      |

**Penjelasan:** File diupload ke `storage/app/public/materials` dan diakses melalui symbolic link.

---

### 5. Modul Enrollment (`StudentController`)

**Fungsi:** Mengelola pendaftaran siswa ke kelas.

| Method            | Fungsi                   |
| ----------------- | ------------------------ |
| `browseClasses()` | Cari kelas yang tersedia |
| `enrollByCode()`  | Daftar pakai kode kelas  |
| `enroll()`        | Daftar langsung ke kelas |
| `unenroll()`      | Keluar dari kelas        |

**Penjelasan:** Relasi many-to-many antara `users` dan `classrooms` melalui tabel pivot `class_student`.

---

### 6. Modul Aktivitas (`ActivityController`)

**Fungsi:** Tracking progress belajar siswa.

| Data yang Ditrack  | Deskripsi          |
| ------------------ | ------------------ |
| `accessed_at`      | Waktu akses materi |
| `duration_seconds` | Durasi belajar     |
| `is_completed`     | Status selesai     |

**Penjelasan:** Setiap kali siswa membuka materi, sistem mencatat aktivitasnya.

---

## 🔗 Relasi Antar Fitur

### Entity Relationship Diagram (ERD)

```
┌──────────────┐       ┌──────────────┐       ┌──────────────┐
│    USERS     │       │  CLASSROOMS  │       │  MATERIALS   │
├──────────────┤       ├──────────────┤       ├──────────────┤
│ id           │       │ id           │       │ id           │
│ name         │       │ name         │       │ title        │
│ email        │       │ code         │       │ type         │
│ password     │       │ description  │       │ file_path    │
│ role         │◄──────│ teacher_id   │◄──────│ classroom_id │
└──────────────┘       └──────────────┘       └──────────────┘
       │                      │                      │
       │                      │                      │
       ▼                      ▼                      ▼
┌──────────────┐       ┌──────────────┐       ┌──────────────┐
│ CLASS_STUDENT│       │   (pivot)    │       │  LEARNING    │
│   (pivot)    │       │              │       │  ACTIVITIES  │
├──────────────┤       │              │       ├──────────────┤
│ classroom_id │       │              │       │ student_id   │
│ student_id   │       │              │       │ material_id  │
│ enrolled_at  │       │              │       │ accessed_at  │
└──────────────┘       │              │       │ duration     │
                       │              │       │ is_completed │
                       └──────────────┘       └──────────────┘
```

### Penjelasan Relasi

| Relasi                      | Tipe         | Penjelasan                                       |
| --------------------------- | ------------ | ------------------------------------------------ |
| User → Classroom            | One-to-Many  | Satu guru mengajar banyak kelas                  |
| Classroom → User            | Many-to-Many | Satu kelas banyak siswa, satu siswa banyak kelas |
| Classroom → Material        | One-to-Many  | Satu kelas banyak materi                         |
| User → LearningActivity     | One-to-Many  | Satu siswa banyak aktivitas                      |
| Material → LearningActivity | One-to-Many  | Satu materi banyak aktivitas                     |

---

## 🎨 Teknologi yang Digunakan

| Teknologi           | Fungsi                       |
| ------------------- | ---------------------------- |
| **Laravel 12**      | Framework PHP untuk backend  |
| **MySQL**           | Database relasional          |
| **Tailwind CSS v4** | Styling modern dan responsif |
| **Vite**            | Build tool untuk assets      |
| **Blade**           | Template engine Laravel      |

---

## 🚀 Cara Menjalankan

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Setup database
php artisan migrate
php artisan db:seed

# 4. Link storage
php artisan storage:link

# 5. Jalankan server
npm run dev
php artisan serve
```

---

## 👤 Akun Testing

| Role  | Email                   | Password |
| ----- | ----------------------- | -------- |
| Admin | admin@elearning.test    | password |
| Guru  | budi@elearning.test     | password |
| Guru  | siti@elearning.test     | password |
| Siswa | student1@elearning.test | password |

---

## 📝 Catatan Pengembangan

Proyek ini sudah mencakup:

-   ✅ Struktur folder yang terorganisir
-   ✅ Modul utama sistem (Auth, CRUD, Tracking)
-   ✅ Relasi antar fitur yang jelas
-   ✅ Dokumentasi kode yang lengkap
-   ✅ Siap untuk dikembangkan lebih lanjut

**Fitur yang bisa ditambahkan:**

-   Kuis/ujian online
-   Forum diskusi
-   Notifikasi real-time
-   Sertifikat kelulusan
-   Laporan statistik lengkap
