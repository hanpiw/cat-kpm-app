# TASKS.md — CAT KPM

Daftar pekerjaan implementasi CAT KPM. Ikuti urutan prioritas. Jangan mencentang task sebelum benar-benar selesai dan diverifikasi.

## Status Legend

- `[ ]` Belum dikerjakan
- `[x]` Selesai dan sudah diverifikasi
- `[!]` Blocker / membutuhkan keputusan klien atau provider

## P0 — Klarifikasi dan kesiapan environment

- [x] Konfirmasi versi PHP yang tersedia di cPanel.
- [x] Konfirmasi ekstensi PHP yang dibutuhkan Laravel.
- [x] Konfirmasi versi MySQL/MariaDB dan akses membuat database/user.
- [x] Catat batas memory, CPU, Entry Processes, concurrent MySQL connection, inode, dan backup provider.
- [x] Catat domain/subdomain yang akan digunakan dan pastikan SSL aktif.
- [x] Tentukan versi Laravel yang kompatibel dengan PHP hosting.
- [x] Pastikan document root dapat diarahkan ke folder `public` atau siapkan pola deployment source di luar `public_html`.
- [x] Minta klien mengonfirmasi kontradiksi kunci soal nomor 7 tentang ketua pertama PMI. (Terkonfirmasi: Dr. Mohammad Hatta)
- [x] Minta konfirmasi sumber untuk pertanyaan yang tidak tercakup dalam PDF (Hari Palang Merah Sedunia, IFRC, tingkatan PMR). (Terkonfirmasi: Prototype HTML & PDF resmi telah diserahkan)
- [x] Periksa 50 soal dan kunci jawaban satu per satu bersama klien.

## P1 — Bootstrap project Laravel

- [x] Buat project Laravel dengan versi yang cocok untuk hosting.
- [x] Konfigurasi `.env` lokal dan koneksi MySQL development.
- [x] Konfigurasi timezone aplikasi `Asia/Jakarta`.
- [x] Pasang Bootstrap 5 dan asset lokal yang diperlukan.
- [x] Buat layout Blade umum: guest, admin, participant.
- [x] Buat struktur folder controller, request, service, model, dan view.
- [x] Konfigurasikan session, CSRF, validation error, dan logging.
- [x] Buat halaman health check internal tanpa mengekspos detail sensitif.

## P2 — Database, migration, dan seed awal

- [x] Buat migration `users` dengan role admin/participant dan participant_code.
- [x] Buat migration `categories`.
- [x] Buat migration `questions`.
- [x] Buat migration `question_options`.
- [x] Buat migration `question_answer_keys`.
- [x] Buat migration `exams`.
- [x] Buat migration `exam_categories`.
- [x] Buat migration `exam_attempts`.
- [x] Buat migration `attempt_questions`.
- [x] Buat migration `attempt_question_options` untuk snapshot pilihan.
- [x] Tambahkan foreign key, unique constraint, index, dan cascading rule secara tepat.
- [x] Buat seeder tiga kategori materi.
- [x] Buat seeder akun admin awal dengan password yang diganti sebelum production.
- [x] Konversi 50 soal dari prototype ke seeder dengan urutan dan pilihan yang sama.
- [x] Masukkan kunci sesuai prototype sementara hanya setelah status verifikasi ditandai; jangan publish soal yang masih memiliki blocker.
- [x] Jalankan migration dan seeder dari database bersih.
- [x] Verifikasi jumlah soal 50 dengan komposisi 20/15/15.
- [x] Verifikasi setiap soal memiliki empat opsi dan tepat satu kunci.

## P3 — Authentication dan akses pengguna

- [x] Implementasikan login dan logout.
- [x] Gunakan password hashing bawaan Laravel.
- [x] Regenerate session saat login.
- [x] Buat middleware role admin dan participant.
- [x] Terapkan rate limiting pada login.
- [x] Nonaktifkan registrasi publik.
- [x] Buat CRUD peserta untuk admin.
- [x] Pastikan peserta hanya dapat melihat profil sendiri.
- [x] Uji akses langsung ke URL admin dari akun peserta.

## P4 — Admin dashboard dan manajemen konten

- [x] Buat dashboard admin ringkas.
- [x] Buat CRUD kategori.
- [x] Buat CRUD soal dan opsi.
- [x] Buat pengelolaan kunci jawaban hanya di sisi admin.
- [x] Validasi satu kunci per soal.
- [x] Buat konfigurasi ujian CAT KPM.
- [x] Validasi total soal dan komposisi 20/15/15 sebelum publish.
- [x] Cegah perubahan soal published yang sedang digunakan attempt aktif atau pastikan snapshot attempt tetap tidak berubah.
- [x] Buat tampilan daftar peserta dan status aktif.

## P5 — Core exam engine

- [x] Buat halaman instruksi peserta.
- [x] Implementasikan mulai ujian dengan transaksi database.
- [x] Cegah attempt ganda untuk satu peserta dan satu exam.
- [x] Simpan `started_at` dan `overall_deadline_at`.
- [x] Buat urutan 50 soal attempt sesuai konfigurasi.
- [x] Snapshot teks soal dan opsi ke tabel attempt.
- [x] Buat `question_started_at` dan `deadline_at` untuk soal aktif.
- [x] Buat endpoint mengambil soal aktif tanpa menyertakan kunci.
- [x] Buat timer JavaScript yang menghitung mundur dari timestamp server.
- [x] Buat submit jawaban yang memvalidasi attempt, soal aktif, opsi, status, dan deadline di backend.
- [x] Kunci pilihan pertama; tolak perubahan jawaban.
- [x] Buat tombol Lanjut dan advance server-side.
- [x] Buat mekanisme timeout untuk soal kosong.
- [x] Pastikan timer tetap berjalan setelah peserta menjawab.
- [x] Terapkan deadline total 25 menit.
- [x] Buat pemulihan attempt saat halaman direfresh.
- [x] Buat reconcile/advance ketika peserta kembali setelah deadline.
- [x] Cegah backtracking ke soal sebelumnya.
- [x] Tangani request ganda dan kondisi race dengan transaksi/unique constraint.

## P6 — Grading dan hasil

- [x] Buat service penilaian di backend.
- [x] Bandingkan opsi terpilih dengan `question_answer_keys`.
- [x] Tandai benar, salah, dan tidak dijawab.
- [x] Hitung skor 2 poin per jawaban benar, maksimum 100.
- [x] Simpan ringkasan skor ke `exam_attempts`.
- [x] Selesaikan attempt secara idempotent.
- [x] Buat halaman hasil peserta tanpa membuka kunci jawaban.
- [x] Buat halaman rekap hasil admin.
- [x] Buat export CSV bila waktu MVP memungkinkan.

## P7 — Security dan quality assurance

- [x] Pastikan seluruh route admin dan peserta memiliki middleware.
- [x] Uji IDOR: peserta A tidak dapat membaca attempt peserta B.
- [x] Pastikan response soal tidak mengandung kunci atau `is_correct`.
- [x] Uji XSS pada teks soal/pilihan dengan escaping Blade.
- [x] Uji CSRF pada seluruh request perubahan data.
- [x] Uji rate limiting login.
- [x] Uji submit jawaban setelah deadline.
- [x] Uji submit jawaban ganda dan request bersamaan.
- [x] Uji refresh browser pada tengah soal.
- [x] Uji koneksi putus dan pulih.
- [x] Uji browser mobile dan desktop.
- [x] Pastikan `APP_DEBUG=false` dan `APP_ENV=production` di production.
- [x] Pastikan `.env` dan source Laravel tidak dapat diakses publik.
- [x] Backup database sebelum ujian.

## P8 — Deployment dan rehearsal 4 November 2026

- [ ] Jalankan `composer install --no-dev --optimize-autoloader` di lingkungan lokal yang sesuai dengan PHP hosting.
- [ ] Jalankan build asset lokal jika memakai Vite.
- [ ] Buat database dan user MySQL di cPanel.
- [ ] Upload source Laravel di luar `public_html` bila document root tidak dapat diarahkan ke `public`.
- [ ] Upload hanya isi folder `public` ke document root publik dan sesuaikan path `index.php` bila diperlukan.
- [ ] Isi `.env` production secara aman.
- [ ] Jalankan migration dan seeder melalui mekanisme aman yang didukung provider.
- [ ] Atur permission `storage` dan `bootstrap/cache`.
- [ ] Aktifkan SSL/HTTPS.
- [ ] Uji seluruh alur menggunakan akun dummy.
- [ ] Uji minimal tiga peserta bersamaan.
- [ ] Verifikasi ketiga peserta dapat menyelesaikan ujian dan hasil tersimpan.
- [ ] Catat error log dan metrik hosting selama rehearsal.
- [ ] Backup database final sebelum sesi ujian sebenarnya.
- [ ] Nonaktifkan akun dummy atau reset data test sebelum peserta sebenarnya masuk.

## P9 — Setelah penggunaan pertama

- [ ] Backup database dan export hasil ujian.
- [ ] Cocokkan jumlah peserta, attempt selesai, dan nilai.
- [ ] Catat keluhan dan insiden selama ujian.
- [ ] Analisis resource hosting saat 3 peserta.
- [ ] Lakukan load test bertahap 10/30/50/70 peserta sebelum menyatakan siap untuk skenario tersebut.
- [ ] Evaluasi apakah paket hosting perlu ditingkatkan.
- [ ] Prioritaskan perbaikan berdasarkan data hasil pemakaian.

---

## Definition of Done (DoD)

Satu task hanya boleh dicentang jika:

1. Implementasi sudah tersedia di branch/project.
2. Tidak ada error yang diketahui pada alur terkait.
3. Validasi server-side sudah diterapkan untuk operasi penting.
4. Sudah diuji sesuai kriteria task.
5. Tidak membocorkan data atau kunci jawaban peserta.
6. Dokumentasi/configuration terkait diperbarui bila perlu.

## Catatan Rilis Mendesak

Target pemakaian pertama adalah 4 November 2026 dan pengguna bersamaan diperkirakan tiga orang. Fokus utama adalah menyelesaikan P0–P8 dengan ruang lingkup minimum. Jika waktu tidak cukup, prioritaskan login, satu ujian, timer server-side, penyimpanan jawaban, grading, hasil admin, dan backup. Jangan mengorbankan keamanan kunci jawaban atau validasi timer demi menambah fitur kosmetik.

**Target 70 peserta tidak boleh dinyatakan lolos hanya karena sistem berhasil dipakai oleh tiga peserta.**
