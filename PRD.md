# Product Requirements Document (PRD)

## CAT KPM — Computer Assisted Test

| Informasi | Detail |
|---|---|
| Nama produk | CAT KPM |
| Versi dokumen | 1.0 |
| Status | Siap menjadi acuan implementasi MVP; keputusan yang perlu konfirmasi ditandai |
| Tanggal | 3 November 2026 |
| Target penggunaan pertama | 4 November 2026 |
| Pengguna utama | Peserta ekstrakurikuler PMR tingkat Wira (SMA/SMK/sederajat) |
| Pengelola | Panitia / administrator KPM |
| Platform | Web responsif, diakses melalui browser |

---

## 1. Ringkasan Produk

CAT KPM adalah aplikasi ujian pilihan ganda berbasis web untuk peserta ekstrakurikuler Palang Merah Remaja (PMR) tingkat Wira. Aplikasi menyediakan proses login, pengerjaan 50 soal, batas waktu 30 detik per soal, penilaian otomatis, serta rekap hasil yang dapat diperiksa administrator.

Aplikasi akan dikembangkan menggunakan **Laravel (PHP), MySQL, Blade, Bootstrap 5, HTML, CSS, dan JavaScript**, lalu di-deploy ke shared hosting cPanel yang mendukung PHP dan MySQL.

Penggunaan pertama direncanakan pada 4 November 2026 dengan sekitar **3 peserta bersamaan**. Arsitektur dan desain data dibuat rapi agar dapat dikembangkan, tetapi kapasitas hingga 70 peserta bersamaan **belum dianggap terbukti sebelum load test** pada hosting produksi.

## 2. Latar Belakang dan Masalah

Klien menyediakan dua bahan awal:

1. `Materi_KPM.pdf`, berisi rangkuman materi Kepalangmerahan, Hukum Perikemanusiaan Internasional (HPI), dan Safer Access (sebelumnya diidentifikasi sebagai Server Access).
2. `Simulasi_CAT_KPM_50_Soal-4.html`, berisi prototype simulasi dengan 50 soal pilihan ganda, timer 30 detik per soal, halaman hasil, dan review jawaban.

Prototype HTML cocok sebagai referensi alur dan tampilan, tetapi belum menjadi sistem ujian multi-pengguna. Sistem produksi membutuhkan autentikasi, database, penyimpanan jawaban, validasi waktu di server, penilaian backend, pengelolaan peserta, dan rekap hasil.

## 3. Tujuan Produk

### 3.1 Tujuan utama

- Menyelenggarakan ujian CAT KPM secara online.
- Memberikan pengalaman pengerjaan yang sederhana dan mudah dipahami peserta PMR Wira.
- Membatasi waktu maksimal setiap soal menjadi 30 detik.
- Menyimpan jawaban peserta ke database agar tidak hilang ketika halaman dimuat ulang atau koneksi terputus.
- Menghitung nilai secara otomatis dan menyediakan rekap bagi panitia.
- Menyembunyikan kunci jawaban dari sisi browser peserta.

### 3.2 Indikator keberhasilan MVP

- Administrator dapat login dan mengelola peserta serta ujian.
- Tiga peserta dapat login dan mengerjakan ujian secara bersamaan.
- Ujian terdiri dari 50 soal dengan pembagian 20 Kepalangmerahan, 15 HPI, dan 15 Safer Access.
- Setiap soal memiliki batas 30 detik; waktu maksimal ujian adalah 25 menit.
- Jawaban yang tersimpan tidak berubah akibat refresh atau pengiriman request berulang.
- Sistem menilai 50 jawaban secara konsisten dan menyimpan hasil akhir.
- Administrator dapat melihat hasil setiap peserta.

## 4. Target Pengguna dan Hak Akses

### 4.1 Administrator / Panitia

Administrator bertugas mengelola pelaksanaan ujian.

Hak akses:
- Login ke dashboard admin.
- Membuat, mengubah, menonaktifkan, dan melihat data peserta.
- Mengelola kategori materi dan bank soal.
- Mengatur konfigurasi ujian.
- Melihat status dan hasil ujian peserta.
- Mengunduh rekap hasil dalam CSV jika fitur ini selesai dalam MVP.
- Melakukan reset attempt peserta secara eksplisit dengan konfirmasi dan pencatatan alasan.

### 4.2 Peserta

Peserta merupakan siswa PMR tingkat Wira yang akunnya disiapkan oleh panitia.

Hak akses:
- Login menggunakan kode/username peserta dan password.
- Melihat identitas dan informasi ujian.
- Memulai ujian yang aktif.
- Menjawab soal pilihan ganda.
- Melihat countdown dan progres soal.
- Melanjutkan attempt yang sama setelah refresh atau koneksi terputus selama sesi belum berakhir.
- Melihat ringkasan nilai setelah ujian selesai, sesuai pengaturan panitia.

Peserta tidak boleh:
- Membuat akun sendiri.
- Mengakses dashboard admin.
- Membaca kunci jawaban melalui HTML, JavaScript, API, atau query database.
- Mengubah jawaban yang sudah dikunci.
- Kembali ke soal sebelumnya pada MVP.
- Memulai attempt kedua tanpa reset oleh administrator.

## 5. Ruang Lingkup

### 5.1 In scope — MVP

1. Autentikasi admin dan peserta.
2. Role-based access: `admin` dan `participant`.
3. Pengelolaan akun peserta.
4. Tiga kategori materi: Kepalangmerahan, HPI, dan Safer Access.
5. Bank soal pilihan ganda dengan empat pilihan jawaban.
6. Kunci jawaban tersimpan di database dan hanya digunakan backend.
7. Satu konfigurasi ujian CAT KPM.
8. Komposisi 50 soal: 20 + 15 + 15.
9. Timer 30 detik per soal dan total maksimum 25 menit.
10. Navigasi satu arah; tidak dapat kembali ke soal sebelumnya.
11. Penyimpanan jawaban saat dipilih.
12. Otomatis melewati soal yang tidak dijawab ketika waktu habis.
13. Penilaian otomatis di backend.
14. Halaman hasil peserta dan rekap admin.
15. Tampilan responsif untuk desktop, laptop, tablet, dan smartphone.
16. Deployment ke shared hosting cPanel.

### 5.2 Out of scope — MVP

- Aplikasi Android/iOS native.
- Integrasi WhatsApp, SMS, atau email OTP.
- Proctoring kamera, mikrofon, screen recording, atau deteksi tab.
- Klaim anti-cheat yang menjamin peserta tidak dapat mencari jawaban dari perangkat lain.
- Live leaderboard atau peringkat real-time.
- Banyak jenis ujian dengan jadwal kompleks.
- Randomisasi tingkat lanjut dan adaptive test.
- Upload foto/dokumen oleh peserta.
- Sertifikat otomatis.
- Payment gateway.
- Realtime WebSocket, Redis, atau background worker wajib.

## 6. Ketentuan Ujian

| Ketentuan | Nilai MVP |
|---|---|
| Nama ujian | CAT KPM |
| Total soal | 50 |
| Tipe soal | Pilihan ganda, satu jawaban benar |
| Pilihan jawaban | 4 opsi (A–D) sesuai prototype |
| Kepalangmerahan | 20 soal |
| HPI | 15 soal |
| Safer Access | 15 soal |
| Waktu per soal | 30 detik |
| Waktu maksimal | 25 menit (1.500 detik) |
| Navigasi | Satu arah, tidak dapat kembali |
| Jawaban | Tersimpan langsung saat dipilih; dapat diubah selama sisa waktu 30 detik belum habis. Terkunci saat klik Lanjut atau waktu habis |
| Soal tidak dijawab | Dilewati otomatis saat deadline tercapai |
| Skor | 2 poin per jawaban benar; maksimum 100 |
| Jawaban salah/kosong | 0 poin, tanpa pengurangan nilai |
| Percobaan | Satu attempt normal per peserta; reset khusus hanya oleh admin dan membuat histori attempt baru |
| Review kunci jawaban | Tidak ditampilkan ke peserta pada MVP; admin dapat memeriksa hasil |

**Aturan waktu:** server adalah sumber kebenaran waktu. Browser hanya menampilkan countdown berdasarkan `deadline_at` dari server. Jawaban yang diterima setelah deadline ditolak dan soal dianggap timeout. Setelah peserta menjawab, timer tetap berjalan sampai peserta menekan Lanjut atau deadline tercapai. Ini mencegah peserta menghentikan waktu dengan memilih jawaban lalu membiarkan halaman terbuka.

## 7. Alur Pengguna

### 7.1 Alur administrator

1. Admin membuka halaman login.
2. Admin login dengan akun yang telah disiapkan.
3. Admin masuk ke dashboard.
4. Admin memastikan ujian dan 50 soal berstatus siap/published.
5. Admin membuat atau memeriksa akun peserta.
6. Setelah ujian berlangsung, admin memantau status attempt.
7. Setelah selesai, admin membuka rekap hasil dan mengunduh CSV bila tersedia.

### 7.2 Alur peserta

1. Peserta membuka URL aplikasi.
2. Peserta login menggunakan akun dari panitia.
3. Peserta membaca identitas, instruksi, dan aturan ujian.
4. Peserta menekan Mulai Ujian.
5. Server membuat attempt, menyusun urutan 50 soal, membuat snapshot pertanyaan/pilihan, dan menetapkan deadline.
6. Peserta melihat soal, empat opsi, countdown 30 detik, dan progres.
7. Saat opsi dipilih, jawaban dikirim dan disimpan secara asinkron oleh server. Peserta dapat mengubah pilihan jawaban selama batas waktu 30 detik pada soal tersebut belum berakhir. Jawaban terkunci permanen ketika tombol Lanjut diklik atau waktu 30 detik habis.
8. Peserta menekan Lanjut atau sistem berpindah otomatis saat waktu habis.
9. Proses berulang hingga soal ke-50 atau batas total waktu tercapai.
10. Server menghitung dan menyimpan hasil.
11. Peserta melihat ringkasan nilai sesuai kebijakan ujian.

## 8. Kebutuhan Fungsional

### Authentication dan pengguna

- **FR-01:** Sistem menyediakan login admin dan peserta.
- **FR-02:** Sistem membatasi halaman berdasarkan role.
- **FR-03:** Admin dapat membuat, mengubah, mengaktifkan, dan menonaktifkan peserta.
- **FR-04:** Password disimpan menggunakan hashing bawaan Laravel; tidak pernah disimpan sebagai plaintext.
- **FR-05:** Akun peserta tidak dapat melakukan registrasi publik.

### Bank soal dan ujian

- **FR-06:** Admin dapat mengelola kategori materi.
- **FR-07:** Admin dapat membuat dan mengelola soal pilihan ganda.
- **FR-08:** Setiap soal wajib memiliki tepat satu kunci jawaban dan minimal dua opsi; konfigurasi CAT KPM menggunakan empat opsi.
- **FR-09:** Admin dapat mengatur jumlah soal per kategori dan durasi.
- **FR-10:** Sistem memvalidasi komposisi 20/15/15 dan total 50 soal sebelum ujian dapat diaktifkan.
- **FR-11:** Soal yang telah masuk attempt harus memiliki snapshot agar perubahan bank soal tidak mengubah ujian yang sedang/selesai dikerjakan.

### Pelaksanaan ujian

- **FR-12:** Peserta hanya dapat memiliki satu attempt untuk satu ujian.
- **FR-13:** Server membuat waktu mulai, deadline keseluruhan, dan deadline soal.
- **FR-14:** Peserta hanya dapat mengakses soal aktif pada attempt miliknya.
- **FR-15:** Jawaban dapat dipilih dan diubah selama batas waktu soal belum habis; server menyimpan pilihan terakhir secara aman dan konsisten.
- **FR-15a:** Saat admin mereset ujian peserta (status `reset`), dashboard peserta menampilkan pemberitahuan reset dan menyediakan tombol untuk memulai sesi ujian ulang dari awal.
- **FR-16:** Server menolak jawaban yang terlambat, tidak sesuai soal aktif, atau berasal dari attempt milik peserta lain.
- **FR-17:** Soal tanpa jawaban ditandai timeout dan dilewati ketika deadline tercapai.
- **FR-18:** Peserta tidak dapat kembali ke soal sebelumnya.
- **FR-19:** Refresh halaman memulihkan attempt dan sisa waktu dari server.
- **FR-20:** Attempt otomatis selesai saat soal terakhir selesai atau deadline keseluruhan tercapai.

### Penilaian dan laporan

- **FR-21:** Backend menghitung jawaban benar berdasarkan tabel kunci jawaban privat.
- **FR-22:** Skor akhir = jumlah jawaban benar × 2, maksimum 100.
- **FR-23:** Sistem menyimpan jumlah benar, salah, kosong, skor, waktu mulai, dan waktu selesai.
- **FR-24:** Peserta hanya dapat melihat hasil miliknya.
- **FR-25:** Admin dapat melihat seluruh hasil ujian.
- **FR-26:** Admin dapat mengekspor hasil ke CSV bila fitur masuk rilis MVP.

## 9. Kebutuhan Non-Fungsional

- **NFR-01 — Security:** Gunakan CSRF protection, validasi server-side, middleware auth/role, rate limit login, dan prepared query/Eloquent.
- **NFR-02 — Confidentiality:** Kunci jawaban tidak dikirim ke browser peserta dan tidak disertakan dalam endpoint soal.
- **NFR-03 — Integrity:** Penilaian dan status attempt hanya diubah melalui backend.
- **NFR-04 — Reliability:** Jawaban disimpan segera setelah dipilih; proses simpan menggunakan transaksi database.
- **NFR-05 — Time accuracy:** Semua deadline memakai waktu server/database dan timezone aplikasi `Asia/Jakarta`.
- **NFR-06 — Compatibility:** Tampilan berjalan pada browser modern di desktop dan smartphone.
- **NFR-07 — Performance:** Untuk penggunaan pertama, target uji adalah 3 peserta serentak. Kapasitas 70 peserta menjadi target pengembangan dan harus melewati load test terpisah.
- **NFR-08 — Maintainability:** Gunakan migration, seeder, controller/service terpisah, validasi request, dan penamaan konsisten.
- **NFR-09 — Deployment:** Hosting produksi hanya memerlukan PHP, ekstensi yang dibutuhkan Laravel, MySQL, dan web server; Node.js tidak dijalankan di server.
- **NFR-10 — Backup:** Database di-backup sebelum pelaksanaan ujian dan setelah hasil dinyatakan final.

## 10. Sumber dan Validasi Materi

Bahan utama pengisian bank soal:
- `Materi_KPM.pdf` — sumber materi Kepalangmerahan, HPI, dan Safer Access.
- `Simulasi_CAT_KPM_50_Soal-4.html` — sumber awal 50 soal, urutan, pilihan, dan kunci jawaban prototype.

Komposisi soal dalam HTML adalah 20 soal Kepalangmerahan (nomor 1–20), 15 soal HPI (21–35), dan 15 soal Safer Access (36–50).

### Isu validasi yang harus dikonfirmasi klien sebelum ujian dipublikasikan

1. **Kontradiksi ketua pertama PMI:** PDF menyebut Dr. Mohammad Hatta sebagai ketua pertama PMI (halaman 2), sedangkan soal nomor 7 pada HTML mengunci opsi “Dr. Buntaran Martoatmodjo”. Jangan mengubah kunci secara sepihak; minta keputusan/rujukan resmi dari klien.
2. **Materi yang tidak ditemukan dalam PDF:** HTML memuat pertanyaan tentang tanggal Hari Palang Merah dan Bulan Sabit Merah Sedunia, kepanjangan IFRC, serta tingkatan PMR. PDF yang diberikan tidak menjelaskan hal-hal tersebut. Minta referensi tambahan atau persetujuan klien.
3. **Ketepatan seluruh 50 kunci:** lakukan pemeriksaan nomor demi nomor dengan klien. Dokumen ini tidak mengesahkan semua kunci pada prototype.
4. **Istilah Safer Access:** revisi penamaan kategori soal yang semula Server Access diganti menjadi Safer Access.

Bank soal tidak boleh berstatus published sampai poin yang memengaruhi kunci jawaban dikonfirmasi.

## 11. Asumsi dan Keputusan Sementara

- Penggunaan pertama adalah 4 November 2026 dengan tiga peserta bersamaan.
- Shared hosting LIFE STARTER Rp5.000/bulan telah dibeli oleh pemilik project.
- Detail CPU, RAM, Entry Processes, batas koneksi database, dan backup provider belum diverifikasi.
- Tidak ada registrasi mandiri; admin menyiapkan akun peserta.
- Satu peserta hanya memiliki satu attempt untuk ujian CAT KPM.
- Urutan awal soal mengikuti urutan prototype; randomisasi tidak wajib pada MVP.
- Admin dapat melakukan reset attempt jika terjadi masalah, tetapi harus melalui tindakan eksplisit.
- Waktu server memakai `Asia/Jakarta`.
- Nilai ditampilkan setelah selesai; kunci dan pembahasan tidak otomatis ditampilkan kepada peserta.

## 12. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Resource shared hosting terbatas | Request lambat/error saat ujian | Uji 3 peserta sebelum pelaksanaan; optimalkan query; hindari request polling tiap detik |
| Koneksi peserta terputus | Peserta mengira jawaban hilang | Simpan jawaban di server; pulihkan attempt dari database |
| Jam browser dimanipulasi | Waktu ujian tidak valid | Validasi deadline di server |
| Request jawaban ganda | Jawaban atau skor tidak konsisten | Unique constraint, transaksi, dan idempotency |
| Kunci jawaban salah | Nilai tidak adil | Audit bank soal bersama klien sebelum publish |
| File `.env` terekspos | Kebocoran kredensial | Simpan di luar web root dan jangan upload ke `public_html` |
| Kapasitas 70 belum teruji | Gangguan saat skala bertambah | Lakukan load test sebelum mengklaim siap 70 peserta |

## 13. Kriteria Penerimaan (Acceptance Criteria)

- [ ] Admin dapat login dan peserta tidak dapat mengakses URL admin.
- [ ] Peserta dapat login menggunakan akun yang disiapkan admin.
- [ ] Peserta tidak dapat membuat akun sendiri.
- [ ] Konfigurasi ujian memvalidasi tepat 50 soal dengan komposisi 20/15/15.
- [ ] Setiap soal menampilkan countdown berdasarkan deadline server.
- [ ] Jawaban yang valid tersimpan dan tidak dapat diganti.
- [ ] Jawaban terlambat ditolak.
- [ ] Soal kosong otomatis dianggap tidak dijawab saat deadline.
- [ ] Refresh tidak mereset attempt atau timer.
- [ ] Peserta tidak dapat mengakses attempt peserta lain.
- [ ] Kunci jawaban tidak muncul pada HTML/response peserta.
- [ ] Skor 2 poin per jawaban benar dihitung benar, maksimum 100.
- [ ] Hasil peserta tersimpan dan dapat dilihat admin.
- [ ] Backup database tersedia sebelum ujian.
- [ ] Tiga peserta berhasil menyelesaikan simulasi end-to-end.

## 14. Rencana Rilis

### Rilis operasional pertama — 4 November 2026

Fokus pada fitur minimum untuk tiga peserta: login, satu ujian aktif, 50 soal yang telah divalidasi, timer, simpan jawaban, penilaian, dan rekap sederhana. Jangan menambahkan fitur yang tidak wajib jika dapat mengganggu stabilitas.

### Pengembangan setelah ujian pertama

- Pengujian beban bertahap 10, 30, 50, hingga 70 peserta.
- Import/export CSV yang lebih lengkap.
- Randomisasi soal dan opsi jika diminta klien.
- Audit log admin dan laporan analitik.
- Peningkatan hosting bila hasil load test menunjukkan keterbatasan.

---

**Dokumen ini adalah spesifikasi produk dan bukan bukti bahwa aplikasi sudah selesai dibangun atau hosting telah lolos uji beban.**
