# DESIGN.md — CAT KPM

## 1. Tujuan Dokumen

Dokumen ini menjadi pedoman teknis dan UI untuk implementasi CAT KPM. Implementasi harus mengikuti PRD.md dan ERD.md. Bila ada konflik, catat dan minta keputusan pemilik project; jangan diam-diam mengubah aturan ujian atau materi.

## 2. Technology Stack

| Layer | Teknologi | Ketentuan |
|---|---|---|
| Backend | PHP + Laravel | Aplikasi monolith Laravel; tidak membutuhkan Node.js runtime di hosting |
| Database | MySQL | Gunakan InnoDB dan `utf8mb4` |
| Template | Laravel Blade | Render halaman di server |
| UI framework | Bootstrap 5 | Layout responsif dan komponen standar |
| Interaksi | Vanilla JavaScript + Fetch API | Timer, submit jawaban, navigasi soal |
| CSS | Bootstrap + CSS lokal | Hindari dependensi UI yang terlalu berat |
| Authentication | Laravel session authentication | Session cookie; password hashing Laravel |
| ORM | Eloquent | Query terstruktur dan relasi model |
| Validation | Laravel Form Request / Validator | Semua input tetap divalidasi di server |
| Deployment | cPanel shared hosting | Upload hasil Composer/build lokal sesuai ketentuan provider |

### Prinsip kompatibilitas hosting

- Versi Laravel dan PHP harus dipilih berdasarkan versi PHP dan ekstensi yang benar-benar tersedia di cPanel.
- Sebelum membuat project, cek PHP version dan ekstensi wajib dari cPanel/provider.
- Jalankan Composer dan proses build asset di komputer lokal sesuai arahan provider.
- Server produksi hanya menjalankan PHP dan menyajikan file statis; jangan mengandalkan Node.js server, Docker, Redis, atau worker yang selalu aktif.
- Jangan menjalankan `npm run dev` di server. Jika Vite dipakai, build asset di lokal dan upload hasil `public/build` beserta manifest.
- Untuk MVP, Bootstrap dapat disimpan lokal agar UI tidak bergantung pada CDN saat ujian.

## 3. Arsitektur Aplikasi

Gunakan pola Laravel monolith:

```text
Browser (Admin / Participant)
        |
        | HTTPS
        v
Laravel Routes + Middleware
        |
        v
Controllers
        |
        +---- Form Requests / Validation
        |
        +---- Services (Exam, Attempt, Grading)
        |
        v
Eloquent Models
        |
        v
MySQL (cPanel)
```

### Pembagian tanggung jawab

- **Routes:** mendefinisikan URL dan middleware.
- **Middleware:** autentikasi, role, status akun, dan akses attempt.
- **Controllers:** menerima request dan mengembalikan Blade/JSON.
- **Services:** aturan ujian, pergantian soal, validasi deadline, dan penilaian.
- **Models:** relasi tabel dan casts.
- **Form Requests:** validasi payload.
- **Blade:** halaman admin dan peserta.
- **JavaScript:** countdown visual dan request interaksi; tidak menentukan kebenaran waktu atau skor.

Jangan menaruh seluruh logika timer dan scoring di controller yang besar. Pisahkan ke service, misalnya `ExamAttemptService` dan `GradingService`.

## 4. Struktur Modul dan Halaman

### 4.1 Area umum

- `/` — redirect sesuai status login atau tampilkan halaman login.
- `/login` — form login.
- `/logout` — logout melalui POST.

### 4.2 Area admin

Semua route admin harus dilindungi middleware `auth` dan `role:admin`.

- `/admin/dashboard` — ringkasan ujian, jumlah peserta, status attempt.
- `/admin/participants` — daftar, tambah, edit, aktif/nonaktif akun peserta.
- `/admin/categories` — tiga kategori materi.
- `/admin/questions` — bank soal dan kunci.
- `/admin/exams` — konfigurasi dan status ujian.
- `/admin/results` — rekap hasil.
- `/admin/results/export` — CSV bila masuk rilis MVP.

### 4.3 Area peserta

Semua route peserta harus dilindungi middleware `auth` dan `role:participant`.

- `/participant/dashboard` — informasi ujian dan status attempt.
- `/participant/exam/{exam}` — instruksi dan tombol mulai/lanjut.
- `/participant/attempt/{attempt}` — halaman CAT.
- `/participant/result/{attempt}` — hasil milik peserta sendiri.

ID attempt tidak boleh menjadi otorisasi. Setiap controller harus memverifikasi `participant_id` sama dengan user yang sedang login.

## 5. Design System UI

### Arah visual

- Tampilan bersih, ringan, profesional, dan mudah dipahami siswa SMA/SMK.
- Prioritaskan keterbacaan dan fokus peserta pada soal.
- Hindari animasi besar, background kompleks, efek blur berlebihan, dan elemen yang mengganggu countdown.
- Gunakan satu bahasa UI: Bahasa Indonesia.
- Seluruh halaman responsif dan nyaman digunakan pada layar smartphone.

### Warna yang disarankan

| Token | Nilai | Penggunaan |
|---|---|---|
| Primary | `#B91C1C` | Tombol utama dan aksen merah KPM |
| Primary dark | `#991B1B` | Hover/active |
| Text | `#1F2937` | Teks utama |
| Muted | `#6B7280` | Deskripsi dan metadata |
| Background | `#F8FAFC` | Latar halaman |
| Surface | `#FFFFFF` | Card dan panel |
| Border | `#E5E7EB` | Garis pemisah |
| Success | `#15803D` | Status benar/selesai |
| Warning | `#D97706` | Peringatan waktu |
| Danger | `#DC2626` | Waktu kritis/error |

Warna bukan satu-satunya indikator status; selalu sertakan label atau ikon yang jelas.

### Tipografi dan komponen

- Gunakan system font stack agar cepat dan tidak memerlukan font eksternal.
- Judul halaman jelas dan tidak terlalu besar.
- Tombol utama minimum tinggi sekitar 44px untuk perangkat sentuh.
- Kontras teks dan background harus memadai.
- Gunakan card, badge status, progress bar, form validation message, dan modal konfirmasi secara konsisten.

## 6. Spesifikasi Halaman

### 6.1 Login

- Card login berada di tengah halaman.
- Field username/kode peserta dan password.
- Pesan error generik; jangan memberi tahu apakah username tertentu terdaftar.
- Password dapat ditampilkan/disembunyikan.
- Tidak ada tautan registrasi publik.

### 6.2 Admin dashboard

- Ringkasan jumlah peserta aktif, sudah ujian, sedang ujian, dan belum mulai.
- Tabel hasil terbaru.
- Tombol aksi jelas: Kelola Peserta, Bank Soal, Pengaturan Ujian, Hasil.
- Jangan menampilkan kunci jawaban secara tidak sengaja di tabel umum.

### 6.3 Participant dashboard / instruksi

Tampilkan:
- Nama peserta dan kode peserta.
- Nama ujian CAT KPM.
- Jumlah soal: 50.
- Durasi: maksimal 25 menit.
- Waktu setiap soal: 30 detik.
- Aturan: satu arah, jawaban terkunci setelah dipilih, soal yang habis waktu dilewati otomatis, tidak dapat kembali.
- Tombol Mulai Ujian atau Lanjutkan Ujian sesuai status attempt.
- Peringatan bahwa peserta harus memastikan koneksi stabil.

Tampilkan modal konfirmasi sebelum membuat attempt pertama.

### 6.4 Halaman CAT

Layout desktop:
- Header: nama ujian, nama peserta, nomor soal, kategori.
- Timer yang selalu terlihat.
- Progress bar.
- Card soal.
- Empat pilihan jawaban sebagai radio-card/tombol lebar.
- Tombol Lanjut.

Layout mobile:
- Timer dan nomor soal tetap terlihat di bagian atas.
- Pilihan jawaban memenuhi lebar layar.
- Tombol Lanjut mudah dijangkau.
- Hindari layout dua kolom yang membuat teks soal sempit.

State UI:
- `loading`: sedang mengambil soal atau menyimpan jawaban.
- `unanswered`: belum memilih jawaban.
- `submitting`: pilihan dikirim; opsi dinonaktifkan.
- `answered`: jawaban tersimpan dan terkunci; tombol Lanjut aktif.
- `time-low`: sisa waktu 10 detik atau kurang.
- `timeout`: deadline lewat; aplikasi mengirim perintah advance dan menampilkan soal selanjutnya.
- `completed`: ujian selesai.
- `network-error`: tampilkan informasi koneksi dan lakukan recovery dengan memeriksa status attempt ke server; jangan mengarang status tersimpan.

Saat opsi dipilih:
1. Nonaktifkan semua opsi agar tidak ada pilihan kedua.
2. Kirim pilihan ke backend.
3. Tampilkan status berhasil setelah server mengonfirmasi.
4. Aktifkan tombol Lanjut.
5. Timer tetap berjalan sampai peserta lanjut atau deadline tercapai.

Jika waktu habis, aplikasi berpindah otomatis. Jawaban kosong tidak boleh berubah menjadi pilihan default.

### 6.5 Halaman hasil

Tampilkan:
- Status: selesai.
- Nilai 0–100.
- Jumlah benar, salah, dan tidak dijawab.
- Waktu mulai dan selesai.
- Informasi bahwa hasil tersimpan.

Tidak menampilkan opsi benar, kunci, atau pembahasan kepada peserta pada MVP. Admin dapat melihat detail sesuai kebijakan panitia.

## 7. Desain Timer dan State Ujian

### Prinsip wajib

1. Server adalah sumber kebenaran waktu.
2. Browser hanya melakukan countdown visual dari `deadline_at` yang dikirim server.
3. Jangan mengirim request setiap detik untuk sinkronisasi timer.
4. Jangan mengandalkan `setInterval()` untuk memvalidasi deadline.
5. Waktu tidak boleh berhenti setelah peserta memilih jawaban.
6. Satu soal memiliki maksimal 30 detik; keseluruhan attempt memiliki `overall_deadline_at` maksimum 25 menit dari `started_at`.
7. Ketika peserta menekan Lanjut, server menetapkan `question_started_at` dan `deadline_at` baru.
8. Jika deadline keseluruhan lebih dekat daripada deadline soal, gunakan deadline keseluruhan.

### Perhitungan

```text
question_deadline = question_started_at + 30 seconds
overall_deadline  = attempt.started_at + 25 minutes
effective_deadline = min(question_deadline, overall_deadline)
```

Contoh countdown browser:

```js
const remainingMs = Math.max(0, Date.parse(deadlineAt) - Date.now());
const remainingSeconds = Math.ceil(remainingMs / 1000);
```

Perhitungan di atas hanya untuk tampilan. Backend tetap membandingkan waktu server dengan `deadline_at`.

### Alur backend jawaban

- Pastikan user memiliki attempt tersebut.
- Pastikan attempt berstatus `in_progress`.
- Pastikan soal yang dikirim merupakan soal aktif.
- Pastikan belum ada jawaban tersimpan.
- Pastikan waktu server belum melewati deadline.
- Pastikan opsi yang dipilih adalah bagian dari snapshot opsi soal tersebut.
- Simpan jawaban dalam transaksi.
- Request berulang tidak boleh mengganti pilihan pertama.

### Refresh / koneksi terputus

Ketika peserta membuka ulang halaman:
- Ambil status attempt dari server.
- Jika masih berjalan, tampilkan soal aktif dan `deadline_at` yang sama.
- Jangan membuat deadline 30 detik baru hanya karena halaman reload.
- Jika deadline telah lewat, panggil endpoint advance/reconcile; server menandai timeout dan menentukan soal berikutnya.
- Jika attempt selesai, arahkan ke hasil.

## 8. Database dan Integritas

- Gunakan schema pada `ERD.md`.
- Semua tabel menggunakan InnoDB dan `utf8mb4`.
- Foreign key dan unique constraint wajib diterapkan melalui migration.
- Gunakan transaksi saat membuat attempt, menyimpan jawaban, melakukan advance, dan menyelesaikan penilaian.
- Simpan snapshot teks soal dan opsi untuk menjaga histori attempt tetap konsisten jika admin mengedit bank soal setelahnya.
- Jika reset attempt diaktifkan, tandai attempt lama `reset` dan buat attempt baru dengan `attempt_number` berikutnya; jangan menghapus histori.
- Jangan mengirim tabel `question_answer_keys` atau kolom `is_correct` ke peserta.
- Jangan menaruh service role atau kredensial database di JavaScript.

## 9. Endpoint / Route Konseptual

Nama dan bentuk route dapat mengikuti konvensi Laravel, tetapi kewajiban keamanan tetap sama.

| Method | Endpoint | Fungsi | Akses |
|---|---|---|---|
| GET | `/login` | Form login | Guest |
| POST | `/login` | Autentikasi | Guest |
| POST | `/logout` | Logout | Auth |
| GET | `/admin/dashboard` | Dashboard admin | Admin |
| Resource | `/admin/participants` | CRUD peserta | Admin |
| Resource | `/admin/categories` | CRUD kategori | Admin |
| Resource | `/admin/questions` | CRUD bank soal | Admin |
| Resource | `/admin/exams` | CRUD konfigurasi ujian | Admin |
| GET | `/admin/results` | Rekap nilai | Admin |
| GET | `/participant/dashboard` | Dashboard peserta | Participant |
| POST | `/participant/exams/{exam}/start` | Mulai / ambil attempt yang ada | Participant |
| GET | `/participant/attempts/{attempt}/current` | Ambil soal aktif dan deadline | Pemilik attempt |
| POST | `/participant/attempts/{attempt}/answer` | Simpan jawaban | Pemilik attempt |
| POST | `/participant/attempts/{attempt}/advance` | Lanjut / timeout reconcile | Pemilik attempt |
| GET | `/participant/attempts/{attempt}/result` | Hasil sendiri | Pemilik attempt |

Endpoint JSON hanya mengirim data yang diperlukan. Jangan pernah menyertakan kunci jawaban.

## 10. Keamanan

- Aktifkan HTTPS dan `APP_ENV=production`, `APP_DEBUG=false`.
- Gunakan Laravel CSRF protection untuk request state-changing.
- Gunakan middleware auth dan role.
- Rate limit login dan endpoint sensitif.
- Validasi semua payload di server.
- Escape teks soal/pilihan saat dirender Blade.
- Gunakan Eloquent atau query binding, bukan raw SQL yang menggabungkan input user.
- Regenerate session ID setelah login.
- Logout dengan POST.
- Batasi percobaan login.
- Kunci jawaban hanya dibaca service penilaian dan halaman admin berizin.
- Jangan menaruh file `.env`, `storage`, atau source Laravel di dalam direktori publik yang dapat diakses web.
- Jangan gunakan `APP_DEBUG=true` di production.
- Siapkan backup database sebelum dan setelah ujian.

## 11. Deployment ke cPanel

### Pra-deployment

1. Periksa PHP version, ekstensi PHP, versi MySQL, memory limit, upload limit, CPU limit, Entry Processes, dan concurrent database connections dari provider.
2. Pastikan versi PHP lokal cocok dengan hosting.
3. Jalankan dependency install di lokal sesuai PHP platform target, misalnya `composer install --no-dev --optimize-autoloader`.
4. Jika menggunakan Vite, jalankan build di lokal; upload hasil `public/build`.
5. Jangan upload `.env` development atau rahasia ke folder publik.
6. Siapkan database dan user MySQL melalui cPanel.

### Struktur deployment yang disarankan

Pilihan terbaik adalah mengarahkan document root domain ke folder `public` milik Laravel.

Jika cPanel tidak mengizinkan perubahan document root:

```text
/home/CPANEL_USER/
  cat-kpm-app/          # seluruh source Laravel, vendor, storage, .env
  public_html/          # hanya isi folder public Laravel
    index.php
    .htaccess
    build/              # jika menggunakan Vite
```

Dalam skenario kedua, sesuaikan path pada `public_html/index.php` menuju `cat-kpm-app/vendor/autoload.php` dan `cat-kpm-app/bootstrap/app.php`. Pastikan folder source dan `.env` berada di luar `public_html`.

### Pasca-deployment

- Atur `.env` production di server dengan kredensial database hosting.
- Set `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_TIMEZONE=Asia/Jakarta`.
- Jalankan migration melalui terminal cPanel jika tersedia. Jika tidak, gunakan prosedur deployment aman yang disetujui provider; jangan membuat endpoint web publik untuk menjalankan artisan.
- Pastikan permission `storage` dan `bootstrap/cache` sesuai kebutuhan Laravel.
- Uji login, sesi, soal, timer, submit, scoring, dan halaman admin melalui HTTPS.
- Backup database sebelum ujian.

Jangan menjalankan `php artisan config:cache` atau cache konfigurasi pada komputer lokal dengan `.env` lokal lalu mengupload cache tersebut ke production. Cache production harus dibangun dengan konfigurasi production.

## 12. Pengujian Minimum

### Functional
- Login admin dan peserta.
- Role access dan IDOR check.
- Validasi 50 soal dan 20/15/15.
- Submit satu jawaban, submit ganda, opsi tidak valid.
- Timer habis tanpa jawaban.
- Timer habis setelah jawaban disimpan namun sebelum klik Lanjut.
- Refresh saat timer berjalan.
- Refresh setelah deadline.
- Koneksi putus dan pulih.
- Attempt selesai dan skor benar.
- Peserta mencoba membuka hasil/attempt milik orang lain.

### Performance

- Uji 3 peserta bersamaan sebagai syarat operasional pertama.
- Catat response time, error HTTP, CPU, RAM, Entry Processes, dan database connection bila panel menyediakan metrik.
- Jangan menyatakan siap 70 peserta hanya berdasarkan asumsi. Lakukan pengujian bertahap 10/30/50/70 menggunakan lingkungan dan batas penggunaan yang diizinkan provider.

## 13. Batasan MVP

- Tidak membuat proctoring atau anti-cheat perangkat.
- Tidak menggunakan polling setiap detik.
- Tidak membutuhkan Redis, queue worker, WebSocket, atau Node.js runtime.
- Hanya satu ujian CAT KPM aktif untuk rilis pertama.
- Soal mengikuti urutan prototype sampai kebutuhan randomisasi disetujui.
- Kunci jawaban peserta tidak ditampilkan pada hasil.
