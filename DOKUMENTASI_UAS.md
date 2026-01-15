# DOKUMENTASI UAS - SISTEM INFORMASI E-LEARNING SEDERHANA

**Nama Project:** Sistem Informasi E-Learning Sederhana  
**Framework:** Laravel 12  
**Database:** MySQL/SQLite

---

## 1. DESKRIPSI SINGKAT SISTEM

### 1.1 Tujuan Sistem

Sistem Informasi E-Learning Sederhana bertujuan untuk:

-   Menyediakan platform pembelajaran online yang memudahkan guru mengelola materi dan siswa mengakses pembelajaran
-   Memfasilitasi proses belajar mengajar secara digital dengan fitur upload materi (PDF/video)
-   Memberikan rekap aktivitas belajar siswa untuk monitoring progress pembelajaran

### 1.2 Pengguna Sistem

| Role                | Deskripsi               | Hak Akses                                              |
| ------------------- | ----------------------- | ------------------------------------------------------ |
| **Admin**           | Administrator sistem    | Mengelola semua data, melihat statistik keseluruhan    |
| **Teacher (Guru)**  | Pengajar/pembuat konten | CRUD kelas, upload materi, melihat aktivitas siswa     |
| **Student (Siswa)** | Peserta didik           | Browse kelas, enroll, akses materi, aktivitas tercatat |

### 1.3 Masalah yang Diselesaikan

| No  | Masalah                                        | Solusi dalam Sistem                                                    |
| --- | ---------------------------------------------- | ---------------------------------------------------------------------- |
| 1   | Kesulitan mendistribusikan materi pembelajaran | Fitur upload materi (PDF/video) yang dapat diakses siswa kapan saja    |
| 2   | Tidak ada sistem manajemen kelas online        | Fitur manajemen kelas dengan kode unik untuk enrollment                |
| 3   | Sulit memantau aktivitas belajar siswa         | Fitur tracking otomatis dan rekap aktivitas belajar                    |
| 4   | Materi tersebar di berbagai platform           | Sentralisasi materi dalam satu platform dengan dukungan link eksternal |
| 5   | Tidak ada kontrol akses berdasarkan peran      | Role-based access control (Admin/Teacher/Student)                      |

---

## 2. STRUKTUR FOLDER PROJECT

```
cbt-app/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php                 # Base controller
│   │       ├── DashboardController.php        # [FITUR 1] Dashboard
│   │       ├── ClassroomController.php        # [FITUR 2] Manajemen Kelas
│   │       ├── MaterialController.php         # [FITUR 3] Manajemen Materi
│   │       ├── StudentController.php          # [FITUR 4] Enrollment Siswa
│   │       ├── ActivityController.php         # [FITUR 5] Rekap Aktivitas
│   │       └── ProfileController.php          # Profile user (Breeze)
│   │
│   ├── Models/
│   │   ├── User.php                           # Model user dengan role
│   │   ├── Classroom.php                      # Model kelas
│   │   ├── Material.php                       # Model materi
│   │   └── LearningActivity.php               # Model aktivitas belajar
│   │
│   └── Providers/
│       └── AppServiceProvider.php
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_01_16_000001_create_classrooms_table.php
│   │   ├── 2026_01_16_000002_create_class_student_table.php
│   │   ├── 2026_01_16_000003_create_materials_table.php
│   │   └── 2026_01_16_000004_create_learning_activities_table.php
│   │
│   └── seeders/
│       └── DatabaseSeeder.php                 # Data sample untuk testing
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php                  # Layout utama
│       │   ├── navigation.blade.php           # Navigasi
│       │   └── guest.blade.php                # Layout guest
│       │
│       ├── dashboard/                         # [FITUR 1] Views Dashboard
│       │   ├── admin.blade.php
│       │   ├── teacher.blade.php
│       │   └── student.blade.php
│       │
│       ├── classrooms/                        # [FITUR 2] Views Kelas
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       │
│       ├── materials/                         # [FITUR 3] Views Materi
│       │   ├── create.blade.php
│       │   └── show.blade.php
│       │
│       ├── student/                           # [FITUR 4] Views Enrollment
│       │   └── browse.blade.php
│       │
│       └── activities/                        # [FITUR 5] Views Aktivitas
│           └── index.blade.php
│
├── routes/
│   ├── web.php                                # Routing utama
│   └── auth.php                               # Routing autentikasi (Breeze)
│
├── storage/
│   └── app/
│       └── public/
│           └── materials/                     # Folder upload materi
│
└── public/
    └── storage -> ../storage/app/public       # Symbolic link
```

---

## 3. DAFTAR PENJELASAN CONTROLLER, MODEL, VIEW DAN ROUTING

### 3.1 CONTROLLER

| No  | Nama Controller         | File                                           | Fungsi Utama                                                                                                                                      |
| --- | ----------------------- | ---------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1   | **DashboardController** | `app/Http/Controllers/DashboardController.php` | Menampilkan dashboard sesuai role user. Admin melihat statistik keseluruhan, Teacher melihat kelas yang diajar, Student melihat progress belajar. |
| 2   | **ClassroomController** | `app/Http/Controllers/ClassroomController.php` | CRUD (Create, Read, Update, Delete) untuk manajemen kelas. Termasuk generate kode kelas unik dan authorization berdasarkan role.                  |
| 3   | **MaterialController**  | `app/Http/Controllers/MaterialController.php`  | CRUD materi pembelajaran dengan fitur upload file (PDF/video) dan support link eksternal (YouTube). Nested resource di bawah Classroom.           |
| 4   | **StudentController**   | `app/Http/Controllers/StudentController.php`   | Mengelola enrollment siswa ke kelas. Fitur browse kelas, enroll via tombol atau kode kelas, dan unenroll.                                         |
| 5   | **ActivityController**  | `app/Http/Controllers/ActivityController.php`  | Tracking dan menampilkan rekap aktivitas belajar. Mencatat waktu akses, durasi, dan status completion materi.                                     |

#### Detail Method per Controller:

**DashboardController:**
| Method | Fungsi |
|--------|--------|
| `index()` | Redirect ke dashboard sesuai role |
| `adminDashboard()` | Statistik keseluruhan sistem |
| `teacherDashboard()` | Statistik kelas yang diajar |
| `studentDashboard()` | Progress belajar per kelas |

**ClassroomController:**
| Method | Fungsi |
|--------|--------|
| `index()` | List semua kelas |
| `create()` | Form buat kelas baru |
| `store()` | Simpan kelas baru |
| `show()` | Detail kelas dengan materi |
| `edit()` | Form edit kelas |
| `update()` | Update data kelas |
| `destroy()` | Hapus kelas |

**MaterialController:**
| Method | Fungsi |
|--------|--------|
| `index()` | List materi dalam kelas |
| `create()` | Form upload materi |
| `store()` | Simpan & upload file materi |
| `show()` | View/preview materi |
| `edit()` | Form edit materi |
| `update()` | Update materi |
| `destroy()` | Hapus materi & file |
| `download()` | Download file materi |

**StudentController:**
| Method | Fungsi |
|--------|--------|
| `browseClasses()` | Browse kelas tersedia |
| `myClasses()` | Lihat kelas yang diikuti |
| `enroll()` | Enroll ke kelas |
| `enrollByCode()` | Enroll via kode kelas |
| `unenroll()` | Keluar dari kelas |

**ActivityController:**
| Method | Fungsi |
|--------|--------|
| `index()` | Rekap aktivitas (filter) |
| `myActivities()` | Aktivitas pribadi siswa |
| `track()` | Record akses materi |
| `updateDuration()` | Update durasi belajar |
| `complete()` | Tandai materi selesai |
| `classroomSummary()` | Rekap per kelas |

---

### 3.2 MODEL

| No  | Nama Model           | File                              | Tabel                 | Fungsi Utama                                                                                                                                            |
| --- | -------------------- | --------------------------------- | --------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1   | **User**             | `app/Models/User.php`             | `users`               | Model untuk user dengan atribut role (admin/teacher/student). Memiliki method helper untuk cek role dan relasi ke kelas & aktivitas.                    |
| 2   | **Classroom**        | `app/Models/Classroom.php`        | `classrooms`          | Model untuk kelas pembelajaran. Relasi ke teacher, students (many-to-many), dan materials. Include helper untuk generate kode unik.                     |
| 3   | **Material**         | `app/Models/Material.php`         | `materials`           | Model untuk materi dengan support 3 tipe (pdf/video/link). Memiliki accessor untuk URL akses dan format file size. Auto-delete file saat model dihapus. |
| 4   | **LearningActivity** | `app/Models/LearningActivity.php` | `learning_activities` | Model untuk tracking aktivitas belajar. Mencatat waktu akses, durasi, dan status completion. Static method untuk kalkulasi progress.                    |

#### Relasi antar Model:

```
User (Teacher) ──hasMany──► Classroom ──hasMany──► Material
                                │                      │
                           belongsToMany           hasMany
                                │                      │
                                ▼                      ▼
                         User (Student) ◄──belongsTo── LearningActivity
```

| Relasi                            | Penjelasan                                |
| --------------------------------- | ----------------------------------------- |
| `User → teachingClasses()`        | Teacher memiliki banyak kelas yang diajar |
| `User → enrolledClasses()`        | Student dapat enroll di banyak kelas      |
| `User → learningActivities()`     | Student memiliki banyak aktivitas belajar |
| `Classroom → teacher()`           | Kelas dimiliki oleh satu teacher          |
| `Classroom → students()`          | Kelas memiliki banyak students (M:N)      |
| `Classroom → materials()`         | Kelas memiliki banyak materi              |
| `Material → classroom()`          | Materi dimiliki oleh satu kelas           |
| `Material → learningActivities()` | Materi memiliki banyak aktivitas          |
| `LearningActivity → student()`    | Aktivitas dimiliki oleh satu student      |
| `LearningActivity → material()`   | Aktivitas terkait satu materi             |

---

### 3.3 VIEW

| No            | Nama View         | Path                                          | Fungsi                                                                |
| ------------- | ----------------- | --------------------------------------------- | --------------------------------------------------------------------- |
| **DASHBOARD** |
| 1             | admin.blade.php   | `resources/views/dashboard/admin.blade.php`   | Dashboard admin dengan statistik total guru, siswa, kelas, dan materi |
| 2             | teacher.blade.php | `resources/views/dashboard/teacher.blade.php` | Dashboard guru dengan list kelas yang diajar dan statistik            |
| 3             | student.blade.php | `resources/views/dashboard/student.blade.php` | Dashboard siswa dengan progress belajar per kelas                     |
| **CLASSROOM** |
| 4             | index.blade.php   | `resources/views/classrooms/index.blade.php`  | List kelas dalam format grid dengan info siswa & materi               |
| 5             | create.blade.php  | `resources/views/classrooms/create.blade.php` | Form untuk membuat kelas baru dengan generate kode                    |
| 6             | show.blade.php    | `resources/views/classrooms/show.blade.php`   | Detail kelas dengan list materi dan daftar siswa                      |
| 7             | edit.blade.php    | `resources/views/classrooms/edit.blade.php`   | Form edit kelas dengan opsi hapus                                     |
| **MATERIAL**  |
| 8             | create.blade.php  | `resources/views/materials/create.blade.php`  | Form upload materi (PDF/video/link) dengan toggle dinamis             |
| 9             | show.blade.php    | `resources/views/materials/show.blade.php`    | Viewer materi: embed PDF, video player, atau redirect link            |
| **STUDENT**   |
| 10            | browse.blade.php  | `resources/views/student/browse.blade.php`    | Browse kelas tersedia dengan enroll by code                           |
| **ACTIVITY**  |
| 11            | index.blade.php   | `resources/views/activities/index.blade.php`  | Tabel rekap aktivitas dengan filter per kelas/tanggal                 |

---

### 3.4 ROUTING

| No                     | Method | URI                                                     | Controller@Action               | Nama Route                    | Fungsi                            |
| ---------------------- | ------ | ------------------------------------------------------- | ------------------------------- | ----------------------------- | --------------------------------- |
| **DASHBOARD**          |
| 1                      | GET    | `/dashboard`                                            | DashboardController@index       | dashboard                     | Menampilkan dashboard sesuai role |
| **CLASSROOM**          |
| 2                      | GET    | `/classrooms`                                           | ClassroomController@index       | classrooms.index              | List semua kelas                  |
| 3                      | GET    | `/classrooms/create`                                    | ClassroomController@create      | classrooms.create             | Form buat kelas                   |
| 4                      | POST   | `/classrooms`                                           | ClassroomController@store       | classrooms.store              | Simpan kelas baru                 |
| 5                      | GET    | `/classrooms/{classroom}`                               | ClassroomController@show        | classrooms.show               | Detail kelas                      |
| 6                      | GET    | `/classrooms/{classroom}/edit`                          | ClassroomController@edit        | classrooms.edit               | Form edit kelas                   |
| 7                      | PUT    | `/classrooms/{classroom}`                               | ClassroomController@update      | classrooms.update             | Update kelas                      |
| 8                      | DELETE | `/classrooms/{classroom}`                               | ClassroomController@destroy     | classrooms.destroy            | Hapus kelas                       |
| **MATERIAL**           |
| 9                      | GET    | `/classrooms/{classroom}/materials`                     | MaterialController@index        | classrooms.materials.index    | List materi                       |
| 10                     | GET    | `/classrooms/{classroom}/materials/create`              | MaterialController@create       | classrooms.materials.create   | Form upload                       |
| 11                     | POST   | `/classrooms/{classroom}/materials`                     | MaterialController@store        | classrooms.materials.store    | Upload materi                     |
| 12                     | GET    | `/classrooms/{classroom}/materials/{material}`          | MaterialController@show         | classrooms.materials.show     | View materi                       |
| 13                     | GET    | `/classrooms/{classroom}/materials/{material}/download` | MaterialController@download     | classrooms.materials.download | Download file                     |
| **STUDENT ENROLLMENT** |
| 14                     | GET    | `/student/browse`                                       | StudentController@browseClasses | student.browse                | Browse kelas                      |
| 15                     | GET    | `/student/my-classes`                                   | StudentController@myClasses     | student.my-classes            | Kelas saya                        |
| 16                     | POST   | `/classrooms/{classroom}/enroll`                        | StudentController@enroll        | classrooms.enroll             | Enroll kelas                      |
| 17                     | POST   | `/student/enroll-by-code`                               | StudentController@enrollByCode  | student.enroll-by-code        | Enroll via kode                   |
| 18                     | DELETE | `/classrooms/{classroom}/unenroll`                      | StudentController@unenroll      | classrooms.unenroll           | Unenroll                          |
| **ACTIVITY**           |
| 19                     | GET    | `/activities`                                           | ActivityController@index        | activities.index              | Rekap aktivitas                   |
| 20                     | GET    | `/activities/my`                                        | ActivityController@myActivities | activities.my                 | Aktivitas saya                    |
| 21                     | POST   | `/materials/{material}/track`                           | ActivityController@track        | materials.track               | Record akses                      |

---

## 4. DIAGRAM ALUR SISTEM

### 4.1 Flow Guru (Teacher)

```
Login → Dashboard Guru → Buat Kelas → Upload Materi → Share Kode Kelas
                              ↓
                    Lihat Rekap Aktivitas Siswa
```

### 4.2 Flow Siswa (Student)

```
Login → Dashboard Siswa → Browse/Input Kode → Enroll Kelas → Akses Materi
                                                      ↓
                              ← Progress Tercatat ← Aktivitas Tercatat
```

### 4.3 Flow Admin

```
Login → Dashboard Admin → Lihat Statistik → Kelola Semua Data
```

---

## 5. SCREENSHOT KONSEP UI

### Dashboard Admin

-   Cards: Total Guru, Total Siswa, Total Kelas, Total Materi
-   Quick Actions: Link ke manajemen

### Dashboard Teacher

-   Cards: Statistik kelas sendiri
-   List: Kelas yang diajar dengan jumlah siswa

### Dashboard Student

-   Progress bar per kelas yang diikuti
-   Quick access ke materi terbaru

---

## 6. TEKNOLOGI YANG DIGUNAKAN

| Komponen       | Teknologi               |
| -------------- | ----------------------- |
| Framework      | Laravel 12              |
| Authentication | Laravel Breeze          |
| Database       | MySQL / SQLite          |
| Frontend       | Blade + TailwindCSS     |
| File Storage   | Laravel Storage (local) |
| Build Tool     | Vite                    |

---

**Dibuat untuk UAS Sistem Informasi E-Learning Sederhana**
