# 🩸 CAT KPM — Computer Assisted Test

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="280" alt="Laravel Logo">
</p>

<p align="center">
  <strong>Sistem Ujian Pilihan Ganda Online Berbasis Waktu untuk Korps Palang Merah / PMR Wira</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5.3">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL 8.0">
  <img src="https://img.shields.io/badge/Container-Podman%20%7C%20Docker-892CA0?style=for-the-badge&logo=podman&logoColor=white" alt="Container Podman">
  <img src="https://img.shields.io/badge/Tests-24%20Passed-success?style=for-the-badge&logo=githubactions&logoColor=white" alt="Tests 24 Passed">
  <img src="https://img.shields.io/badge/License-MIT-blue?style=for-the-badge" alt="License MIT">
</p>

---

## 📌 Tentang CAT KPM

**CAT KPM** (*Computer Assisted Test - Korps Palang Merah*) adalah aplikasi evaluasi dan ujian pilihan ganda berbasis web yang dirancang khusus untuk peserta ekstrakurikuler **Palang Merah Remaja (PMR) tingkat Wira** (SMA/SMK/sederajat).

Aplikasi ini mengedepankan **integritas waktu, transparansi penilaian, keamanan data, dan kenyamanan pengguna** baik melalui perangkat desktop maupun mobile smartphone.

### 📚 Cakupan Materi Ujian
Ujian mencakup 3 pilar kompetensi utama kepalangmerahan:
1. **Kepalangmerahan**: Sejarah Gerakan Palang Merah & Bulan Sabit Merah Internasional, 7 Prinsip Dasar, Perhimpunan Nasional (PMI), dan Aturan Lambang.
2. **Hukum Perikemanusiaan Internasional (HPI / IHL)**: Konvensi Jenewa, Protokol Tambahan, perlindungan korban perang, kombatan, dan non-kombatan.
3. **Safer Access Framework**: Pedoman akses aman, penerimaan, identifikasi, dan keselamatan relawan dalam situasi konflik dan kedaruratan.

---

## ✨ Fitur Utama

### 🎓 Sisi Peserta (Participant)
- ⏱️ **Server-Side Time Authority (30 Detik / Soal)**: Batas waktu 30 detik per soal dikendalikan dan diverifikasi secara mutlak oleh backend server. Peserta tidak dapat memanipulasi waktu lokal perangkat.
- ➡️ **Linear Navigation (Satu Arah)**: Navigasi bergerak maju ke soal berikutnya tanpa opsi kembali ke soal sebelumnya, mencegah kebocoran soal dan spekulasi jawaban.
- 💾 **Real-time Autosave**: Pilihan jawaban langsung tersimpan di server secara asinkron saat opsi diklik. Peserta dapat berganti opsi selama sisa waktu 30 detik pada soal tersebut belum habis.
- 🔄 **Crash & Disconnect Resumption**: Jika koneksi internet terputus, browser reload, atau daya mati, peserta dapat langsung menyambung sesi ujian aktif (*attempt*) tanpa kehilangan riwayat soal sebelumnya.
- 🔒 **Zero-Leak Answer Keys**: Kunci jawaban tidak pernah dikirimkan ke client (tidak ada di DOM, JavaScript, atribut HTML, maupun payload response JSON).
- 📱 **Desain Responsif & Bersih**: Tampilan UI modern berbasis Bootstrap 5 yang ringan dan optimal untuk layar HP maupun laptop.

### 🛠️ Sisi Administrator & Panitia
- 📊 **Dashboard Monitoring**: Ringkasan jumlah peserta aktif, status ujian, rata-rata skor, dan progress pengerjaan.
- 📑 **Bank Soal & Kategori**: Manajemen kategori materi, pembuatan soal pilihan ganda (4 opsi A–D), dan penentuan kunci jawaban.
- ⚙️ **Konfigurasi Ujian**: Pengaturan kuota soal, durasi total, aktivasi/deaktivasi status ujian.
- 👥 **Manajemen Peserta**: Input dan monitoring akun peserta, kode peserta unik (misal `PMR-001`), dan aktivasi akun.
- 📈 **Rekap Hasil & Audit Trail**:
  - Rekap nilai instan setelah ujian selesai.
  - Review detail lembar jawaban peserta per nomor.
  - **Reset Attempt**: Otoritas admin untuk mereset attempt peserta yang terkendala teknis dengan audit logging alasan reset.
  - **Regrade Attempt**: Fitur kalkulasi ulang nilai otomatis jika terdapat perbaikan kunci jawaban setelah ujian berjalan.
  - **Ekspor CSV**: Pengunduhan data rekapitulasi nilai untuk kebutuhan arsip dan pelaporan.

---

## 🏛️ Arsitektur Keamanan & Data

1. **Snapshotting Soal & Pilihan**:
   Saat peserta menekan *Mulai Ujian*, sistem membuat snapshot data soal dan opsi jawaban ke tabel `attempt_questions` dan `attempt_question_options`. Modifikasi bank soal di kemudian hari tidak akan merusak konsistensi ujian yang sudah atau sedang dikerjakan.
2. **Validasi State Server-Side**:
   - Pilihan jawaban yang dikirim setelah `deadline_at` langsung ditolak dan dicatat sebagai *timeout*.
   - Proteksi IDOR (*Insecure Direct Object Reference*): Peserta hanya dapat berinteraksi dengan attempt dan soal aktif miliknya.
   - Opsi jawaban dari soal lain divalidasi dan ditolak otomatis.
3. **Escaped Content (XSS Protection)**:
   Seluruh input soal dan teks pilihan dirender aman dengan Blade sanitization.

---

## 🗄️ Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ QUESTIONS : creates
    USERS ||--o{ EXAMS : creates
    USERS ||--o{ EXAM_ATTEMPTS : takes

    CATEGORIES ||--o{ QUESTIONS : contains
    CATEGORIES ||--o{ EXAM_CATEGORIES : configured_in
    EXAMS ||--o{ EXAM_CATEGORIES : has
    EXAMS ||--o{ EXAM_ATTEMPTS : receives

    QUESTIONS ||--o{ QUESTION_OPTIONS : has
    QUESTIONS ||--|| QUESTION_ANSWER_KEYS : has_key

    EXAM_ATTEMPTS ||--|{ ATTEMPT_QUESTIONS : contains
    QUESTIONS ||--o{ ATTEMPT_QUESTIONS : source_question
    ATTEMPT_QUESTIONS ||--|{ ATTEMPT_QUESTION_OPTIONS : snapshots
    QUESTION_OPTIONS ||--o{ ATTEMPT_QUESTION_OPTIONS : source_option
    ATTEMPT_QUESTION_OPTIONS ||--o| ATTEMPT_QUESTIONS : selected_option
```

---

## 💻 Tech Stack

| Komponen | Teknologi | Keterangan |
|---|---|---|
| **Backend Framework** | Laravel 11.x | PHP 8.2+ MVC Framework |
| **Frontend Engine** | Blade Templates + Bootstrap 5.3 | Responsive & Mobile-friendly |
| **Build Tool & Bundler** | Vite 6.x | Modern frontend tooling |
| **Database** | MySQL 8.0 / MariaDB / SQLite | Relational database (SQLite untuk test suite) |
| **Development Env** | Podman / Docker | Rootless container development environment |
| **CI / CD Pipeline** | GitHub Actions | Automated build & FTPS deploy ke cPanel |
| **Testing Suite** | PHPUnit 11 | Feature tests, unit tests, security & concurrency |

---

## 🚀 Panduan Instalasi Lokal

### Prasyarat
- PHP >= 8.2 & Composer >= 2.x **ATAU** Podman / Docker (jika memakai wrapper `bin/`)
- Node.js >= 20.x & npm
- MySQL / MariaDB (atau SQLite bawaan)

---

### Cara 1: Menggunakan Local PHP & Composer

1. **Clone repositori**:
   ```bash
   git clone https://github.com/hanpiw/cat-kpm-app.git
   cd cat-kpm-app
   ```

2. **Salin file konfigurasi environment**:
   ```bash
   cp .env.example .env
   ```

3. **Install dependensi PHP & Node.js**:
   ```bash
   composer install
   npm install
   ```

4. **Generate application key**:
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi Database di `.env`**:
   Sesuaikan koneksi database MySQL Anda di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cat_kpm
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan migrasi dan seeder**:
   ```bash
   php artisan migrate --seed
   ```
   *(Seeder otomatis memuat 100 bank soal resmi, 3 kategori, akun admin, dan 3 akun peserta).*

7. **Compile frontend assets**:
   ```bash
   npm run build
   # atau untuk mode development (hot-reload):
   npm run dev
   ```

8. **Jalankan local server**:
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses di: `http://localhost:8000`

---

### Cara 2: Menggunakan Podman / Docker Container (Script `bin/`)

Repositori ini menyediakan script wrapper di direktori `bin/` yang menjalankan perintah PHP, Composer, dan Artisan di dalam container terisolasi:

```bash
# Menjalankan artisan
bash bin/artisan migrate --seed

# Menjalankan composer
bash bin/composer install

# Menjalankan test suite
bash bin/artisan test
```

---

## 🔑 Kredensial Bawaan (Default Seeders)

Setelah menjalankan `php artisan migrate --seed`, akun berikut siap digunakan:

### 1. Akun Administrator
- **URL**: `http://localhost:8000/login`
- **Username / Email**: `admin` atau `admin@catkpm.local`
- **Password**: `admin123`
- **Role**: `admin`

### 2. Akun Peserta Ujian (Sample)
- **URL**: `http://localhost:8000/login`
- **Username / Kode**: `peserta01` (Kode: `PMR-001`)
- **Password**: `password123`
- **Peserta Lainnya**: `peserta02` (`PMR-002`), `peserta03` (`PMR-003`) dengan password `password123`.

---

## 🧪 Pengujian Otomatis (Testing Suite)

Project ini dilengkapi dengan test coverage lengkap mencakup autentikasi, alur pengerjaan soal, validasi batas waktu, penilaian otomatis, proteksi IDOR, regrade, hingga pengujian konkurensi multi-peserta.

Untuk menjalankan seluruh test:
```bash
# Melalui native PHP:
php artisan test

# Atau melalui wrapper container:
bash bin/artisan test
```

### Hasil Test Suite (100% Passed)
```text
   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\AuthTest
  ✓ login screen can be rendered
  ✓ admin can login
  ✓ participant can login with username and code
  ✓ participant can view dashboard successfully
  ✓ participant dashboard handles no exam gracefully
  ✓ participant dashboard handles completed attempt
  ✓ participant dashboard handles expired attempt
  ✓ inactive user cannot login
  ✓ participant cannot access admin dashboard
  ✓ guest cannot access dashboard

   PASS  Tests\Feature\ExamFlowTest
  ✓ participant can start exam with 100 questions
  ✓ participant cannot create duplicate attempt
  ✓ current question endpoint does not leak answer keys
  ✓ participant can change answer within remaining time
  ✓ participant can start new attempt after admin reset
  ✓ idor protection participant cannot access other attempt

   PASS  Tests\Feature\ExampleTest
  ✓ the application returns a successful response

   PASS  Tests\Feature\GradingAndConcurrentTest
  ✓ three participants can take exam concurrently

   PASS  Tests\Feature\Question100GradingTest
  ✓ question 100 answered b is graded as correct even with type differences
  ✓ admin can regrade attempt and fix score

   PASS  Tests\Feature\SecurityAndEdgeCasesTest
  ✓ submit answer after deadline is rejected as timeout
  ✓ option from another question is rejected
  ✓ xss payload in question is escaped in blade

  Tests:    24 passed (104 assertions)
```

---

## 🌐 Panduan Deployment (cPanel Shared Hosting)

Aplikasi ini dirancang siap deploy ke cPanel dengan arsitektur aman (pemisahan core Laravel dan public root):

```
cPanel Home Directory (~/)
├── cat-kpm-app/             <-- Core Laravel diletakkan di luar web root (aman)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── storage/
│   └── ...
└── public_html/             <-- Hanya file publik yang dapat diakses publik
    ├── build/               <-- Hasil kompilasi Vite
    ├── index.php            <-- Memuat bootstrap dari ../cat-kpm-app
    ├── .htaccess            <-- Proteksi & URL rewrites
    └── robots.txt
```

### Otomatisasi CI/CD dengan GitHub Actions
File workflow telah tersedia di `.github/workflows/deploy.yml`. Untuk mengaktifkan deployment otomatis via FTPS saat `push` ke branch `master`/`main`, tambahkan **Repository Secrets** di GitHub:
- `FTP_SERVER`: Host FTP cPanel (contoh: `ftp.domainku.com`)
- `FTP_USERNAME`: Username akun FTP
- `FTP_PASSWORD`: Password akun FTP

---

## 📁 Struktur Direktori Proyek

```text
cat-kpm/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Controller manajemen admin (Exam, Question, Result, Category)
│   │   │   ├── Participant/    # Controller pengerjaan peserta (ExamAttempt, Dashboard)
│   │   │   └── AuthController.php
│   │   └── Middleware/         # RoleMiddleware (admin & participant)
│   ├── Models/                 # Eloquent models (AttemptQuestion, ExamAttempt, Question, dll)
│   └── Services/               # ExamAttemptService, GradingService
├── bin/                        # Wrapper script Podman/Docker (artisan, composer, php)
├── database/
│   ├── migrations/             # Migrasi database MySQL
│   ├── seeders/                # Seeder kategori, 100 soal, ujian, dan user
│   └── cpanel_full_setup.sql   # SQL dump siap import untuk cPanel
├── materi/                     # Dokumen referensi materi ujian PMR (PDF)
├── public/                     # Public web root (index.php, .htaccess)
├── resources/
│   ├── views/
│   │   ├── admin/              # Tampilan Blade panel admin
│   │   ├── participant/        # Tampilan Blade pengerjaan ujian & hasil peserta
│   │   └── layouts/            # Layout utama aplikasi
├── routes/
│   └── web.php                 # Rute web aplikasi
└── tests/
    └── Feature/                # Automated feature tests suite
```

---

## 📄 Dokumen Spesifikasi Terkait

- [PRD.md](file:///mnt/DATA/Projects/cat-kpm/PRD.md) — Product Requirements Document lengkap
- [DESIGN.md](file:///mnt/DATA/Projects/cat-kpm/DESIGN.md) — Dokumen Arsitektur & Desain Sistem
- [ERD.md](file:///mnt/DATA/Projects/cat-kpm/ERD.md) — Spesifikasi Skema Database & Relasi
- [DEPLOYMENT.md](file:///mnt/DATA/Projects/cat-kpm/DEPLOYMENT.md) — Panduan Detail Deployment cPanel
- [TASKS.md](file:///mnt/DATA/Projects/cat-kpm/TASKS.md) — Pelacakan Tugas & Milestone Pengembangan

---

## 📜 Lisensi

Proyek ini dirilis di bawah lisensi [MIT License](LICENSE).  
Hak cipta & pengembangan untuk kegiatan Korps Palang Merah (KPM) / Palang Merah Remaja (PMR) Wira.
