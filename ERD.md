# ERD — CAT KPM

## 1. Ringkasan

ERD ini dirancang untuk aplikasi CAT KPM menggunakan MySQL. Struktur mendukung dua role pengguna, tiga kategori materi, bank soal, konfigurasi ujian, attempt peserta, snapshot soal/pilihan, dan penyimpanan hasil.

Prinsip desain:

- Kunci jawaban dipisahkan dari opsi yang ditampilkan kepada peserta.
- Setiap peserta hanya memiliki satu attempt pada satu ujian pada MVP.
- Snapshot soal dan opsi disimpan ketika attempt dimulai agar perubahan bank soal tidak mengubah histori pengerjaan.
- Deadline soal dan deadline total disimpan di database dan divalidasi oleh backend.
- Data hasil disimpan pada record attempt agar rekap cepat.

## 2. Entity Relationship Diagram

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

    USERS {
        bigint id PK
        varchar name
        varchar username UK
        varchar participant_code UK
        varchar email
        varchar password
        enum role
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        varchar name
        varchar slug UK
        text description
        unsigned_smallint sort_order
        timestamp created_at
        timestamp updated_at
    }

    QUESTIONS {
        bigint id PK
        bigint category_id FK
        bigint created_by FK
        text question_text
        text explanation
        enum status
        timestamp created_at
        timestamp updated_at
    }

    QUESTION_OPTIONS {
        bigint id PK
        bigint question_id FK
        char option_label
        text option_text
        unsigned_smallint sort_order
    }

    QUESTION_ANSWER_KEYS {
        bigint question_id PK_FK
        bigint correct_option_id FK
        timestamp created_at
        timestamp updated_at
    }

    EXAMS {
        bigint id PK
        bigint created_by FK
        varchar title
        varchar code UK
        text instructions
        unsigned_smallint total_questions
        unsigned_smallint seconds_per_question
        unsigned_smallint duration_minutes
        enum status
        datetime opens_at
        datetime closes_at
        timestamp created_at
        timestamp updated_at
    }

    EXAM_CATEGORIES {
        bigint id PK
        bigint exam_id FK
        bigint category_id FK
        unsigned_smallint question_count
        unsigned_smallint sort_order
    }

    EXAM_ATTEMPTS {
        bigint id PK
        bigint exam_id FK
        bigint participant_id FK
        unsigned_smallint attempt_number
        enum status
        datetime started_at
        datetime overall_deadline_at
        datetime finished_at
        unsigned_smallint total_correct
        unsigned_smallint total_wrong
        unsigned_smallint total_unanswered
        decimal score
        timestamp created_at
        timestamp updated_at
    }

    ATTEMPT_QUESTIONS {
        bigint id PK
        bigint attempt_id FK
        bigint question_id FK
        unsigned_smallint sequence_no
        text question_text_snapshot
        enum status
        datetime question_started_at
        datetime deadline_at
        datetime answered_at
        bigint selected_attempt_option_id FK
        boolean is_correct
        timestamp created_at
        timestamp updated_at
    }

    ATTEMPT_QUESTION_OPTIONS {
        bigint id PK
        bigint attempt_question_id FK
        bigint source_option_id FK
        char option_label_snapshot
        text option_text_snapshot
        unsigned_smallint sort_order
    }
```

> Catatan: relasi `ATTEMPT_QUESTIONS.selected_attempt_option_id` mengarah ke `ATTEMPT_QUESTION_OPTIONS.id`. Mermaid tidak selalu menggambarkan self-related FK secara intuitif; implementasi migration harus membuat foreign key tersebut secara eksplisit.

## 3. Detail Tabel

### 3.1 `users`

Menyimpan akun admin dan peserta.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK, auto increment |
| `name` | VARCHAR(120) | NOT NULL |
| `username` | VARCHAR(60) | NOT NULL, UNIQUE |
| `participant_code` | VARCHAR(40) | NULL, UNIQUE; wajib untuk peserta jika dipakai sebagai kode login |
| `email` | VARCHAR(190) | NULL, UNIQUE bila digunakan |
| `password` | VARCHAR(255) | NOT NULL, hash Laravel |
| `role` | ENUM('admin','participant') | NOT NULL |
| `is_active` | BOOLEAN | NOT NULL DEFAULT TRUE |
| `last_login_at` | DATETIME | NULL |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

Index: unique `username`, unique `participant_code`, index `(role, is_active)`.

### 3.2 `categories`

Menyimpan tiga kategori materi.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK |
| `name` | VARCHAR(100) | NOT NULL |
| `slug` | VARCHAR(100) | NOT NULL, UNIQUE |
| `description` | TEXT | NULL |
| `sort_order` | SMALLINT UNSIGNED | NOT NULL DEFAULT 0 |

Seed awal:

| slug | name | sort_order |
|---|---|---:|
| `kepalangmerahan` | Kepalangmerahan | 1 |
| `hpi` | HPI | 2 |
| `server-access` | Server Access | 3 |

### 3.3 `questions`

Menyimpan teks soal dan status publikasi.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK |
| `category_id` | BIGINT UNSIGNED | FK → categories.id |
| `created_by` | BIGINT UNSIGNED | FK → users.id, NULL bila seed/system |
| `question_text` | TEXT | NOT NULL |
| `explanation` | TEXT | NULL; admin only untuk MVP |
| `status` | ENUM('draft','published','archived') | NOT NULL DEFAULT 'draft' |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

Index: `(category_id, status)`.

### 3.4 `question_options`

Menyimpan opsi jawaban sumber.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK |
| `question_id` | BIGINT UNSIGNED | FK → questions.id, ON DELETE CASCADE |
| `option_label` | CHAR(1) | NOT NULL, mis. A/B/C/D |
| `option_text` | TEXT | NOT NULL |
| `sort_order` | SMALLINT UNSIGNED | NOT NULL |

Constraint: UNIQUE `(question_id, option_label)` dan UNIQUE `(question_id, sort_order)`. Untuk CAT KPM, validasi aplikasi memastikan empat opsi A–D.

### 3.5 `question_answer_keys`

Memisahkan kunci jawaban dari opsi yang ditampilkan.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `question_id` | BIGINT UNSIGNED | PK sekaligus FK → questions.id |
| `correct_option_id` | BIGINT UNSIGNED | FK → question_options.id, NOT NULL |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

Validasi service wajib memastikan `correct_option_id` berasal dari `question_options` dengan `question_id` yang sama. Endpoint peserta tidak boleh membaca tabel ini.

### 3.6 `exams`

Konfigurasi pelaksanaan ujian.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK |
| `created_by` | BIGINT UNSIGNED | FK → users.id |
| `title` | VARCHAR(150) | NOT NULL |
| `code` | VARCHAR(60) | NOT NULL, UNIQUE |
| `instructions` | TEXT | NULL |
| `total_questions` | SMALLINT UNSIGNED | NOT NULL DEFAULT 50 |
| `seconds_per_question` | SMALLINT UNSIGNED | NOT NULL DEFAULT 30 |
| `duration_minutes` | SMALLINT UNSIGNED | NOT NULL DEFAULT 25 |
| `status` | ENUM('draft','published','active','closed') | NOT NULL DEFAULT 'draft' |
| `opens_at`, `closes_at` | DATETIME | NULL |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

Untuk MVP, buat satu record ujian CAT KPM dengan 50 soal, 30 detik per soal, dan 25 menit total.

### 3.7 `exam_categories`

Pivot yang menyimpan kuota soal per kategori dalam satu ujian.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK |
| `exam_id` | BIGINT UNSIGNED | FK → exams.id, ON DELETE CASCADE |
| `category_id` | BIGINT UNSIGNED | FK → categories.id |
| `question_count` | SMALLINT UNSIGNED | NOT NULL |
| `sort_order` | SMALLINT UNSIGNED | NOT NULL |

Constraint: UNIQUE `(exam_id, category_id)`. Total `question_count` harus sama dengan `exams.total_questions`.

Seed konfigurasi CAT KPM:

| Kategori | Jumlah |
|---|---:|
| Kepalangmerahan | 20 |
| HPI | 15 |
| Server Access | 15 |
| **Total** | **50** |

### 3.8 `exam_attempts`

Satu record untuk satu peserta yang mengikuti satu ujian.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK |
| `exam_id` | BIGINT UNSIGNED | FK → exams.id |
| `participant_id` | BIGINT UNSIGNED | FK → users.id |
| `attempt_number` | SMALLINT UNSIGNED | NOT NULL DEFAULT 1; bertambah saat admin mengizinkan reset |
| `status` | ENUM('in_progress','completed','expired','reset') | NOT NULL |
| `started_at` | DATETIME | NULL sebelum mulai |
| `overall_deadline_at` | DATETIME | NULL sebelum mulai; saat mulai = started_at + 25 menit |
| `finished_at` | DATETIME | NULL sampai selesai |
| `total_correct` | SMALLINT UNSIGNED | NOT NULL DEFAULT 0 |
| `total_wrong` | SMALLINT UNSIGNED | NOT NULL DEFAULT 0 |
| `total_unanswered` | SMALLINT UNSIGNED | NOT NULL DEFAULT 0 |
| `score` | DECIMAL(5,2) | NOT NULL DEFAULT 0 |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

Constraint: UNIQUE `(exam_id, participant_id, attempt_number)` untuk mempertahankan histori attempt. Aplikasi memastikan hanya ada satu attempt aktif untuk pasangan peserta-ujian. Pada kondisi normal peserta hanya mendapat `attempt_number = 1`. Jika admin mengizinkan reset, attempt lama diubah menjadi `reset`, lalu dibuat record baru dengan `attempt_number` berikutnya. Index tambahan: `(exam_id, status)` dan `(participant_id, status)`.

### 3.9 `attempt_questions`

Snapshot soal yang digunakan pada satu attempt.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK |
| `attempt_id` | BIGINT UNSIGNED | FK → exam_attempts.id, ON DELETE CASCADE |
| `question_id` | BIGINT UNSIGNED | FK → questions.id |
| `sequence_no` | SMALLINT UNSIGNED | Urutan soal 1–50 |
| `question_text_snapshot` | TEXT | NOT NULL |
| `status` | ENUM('pending','answered','timed_out') | NOT NULL DEFAULT 'pending' |
| `question_started_at` | DATETIME | NULL sebelum soal aktif |
| `deadline_at` | DATETIME | NOT NULL setelah soal aktif |
| `answered_at` | DATETIME | NULL jika tidak dijawab |
| `selected_attempt_option_id` | BIGINT UNSIGNED | NULL; FK → attempt_question_options.id |
| `is_correct` | BOOLEAN | NULL sampai dinilai |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

Constraint: UNIQUE `(attempt_id, sequence_no)` dan UNIQUE `(attempt_id, question_id)`. Index `(attempt_id, status, sequence_no)`.

`question_text_snapshot` menjaga teks soal tetap sama meskipun bank soal diedit setelah attempt dibuat.

### 3.10 `attempt_question_options`

Snapshot opsi untuk setiap soal pada setiap attempt. Snapshot ini mencegah perubahan teks opsi di bank soal mengubah soal yang sedang/selesai dikerjakan.

| Kolom | Tipe MySQL | Aturan |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK |
| `attempt_question_id` | BIGINT UNSIGNED | FK → attempt_questions.id, ON DELETE CASCADE |
| `source_option_id` | BIGINT UNSIGNED | FK → question_options.id |
| `option_label_snapshot` | CHAR(1) | NOT NULL |
| `option_text_snapshot` | TEXT | NOT NULL |
| `sort_order` | SMALLINT UNSIGNED | NOT NULL |

Constraint: UNIQUE `(attempt_question_id, source_option_id)` dan UNIQUE `(attempt_question_id, sort_order)`.

Frontend peserta hanya menerima `id`, `option_label_snapshot`, dan `option_text_snapshot`. Backend penilaian menggunakan `source_option_id` untuk mencocokkan kunci jawaban. Jangan mengirim `source_option_id` bila tidak diperlukan oleh client.

## 4. Aturan Foreign Key dan Penghapusan

- `categories → questions`: jangan hard-delete kategori yang sudah digunakan; gunakan status/validasi.
- `questions → question_options`: cascade hanya aman jika soal belum pernah digunakan. Untuk soal yang sudah dipakai, gunakan archive dan jangan hapus.
- `questions → question_answer_keys`: key harus ada sebelum soal dipublish.
- `exams → exam_attempts`: jangan hard-delete ujian yang memiliki attempt.
- `exam_attempts → attempt_questions`: cascade boleh digunakan hanya untuk data attempt yang memang dihapus sesuai kebijakan retensi; default lebih baik mempertahankan hasil.
- `attempt_questions → attempt_question_options`: cascade saat attempt dihapus secara administratif sesuai kebijakan.
- `users`: akun peserta yang sudah memiliki hasil sebaiknya dinonaktifkan, bukan dihapus.

## 5. Index yang Direkomendasikan

| Tabel | Index |
|---|---|
| users | UNIQUE(username), UNIQUE(participant_code), (role, is_active) |
| questions | (category_id, status) |
| question_options | UNIQUE(question_id, option_label), UNIQUE(question_id, sort_order) |
| exams | UNIQUE(code), (status, opens_at) |
| exam_categories | UNIQUE(exam_id, category_id) |
| exam_attempts | UNIQUE(exam_id, participant_id), (exam_id, status), (participant_id, status) |
| attempt_questions | UNIQUE(attempt_id, sequence_no), UNIQUE(attempt_id, question_id), (attempt_id, status, sequence_no) |
| attempt_question_options | UNIQUE(attempt_question_id, source_option_id), UNIQUE(attempt_question_id, sort_order) |

## 6. Logika Transaksi Penting

### 6.1 Membuat attempt

Dalam satu transaksi:
1. Kunci atau periksa konfigurasi ujian aktif.
2. Pastikan peserta belum memiliki attempt.
3. Ambil 20 soal Kepalangmerahan, 15 HPI, 15 Server Access yang published dan memiliki empat opsi serta satu answer key.
4. Buat `exam_attempts` berstatus `in_progress`, isi `started_at` dan `overall_deadline_at`.
5. Buat 50 `attempt_questions` mengikuti urutan yang ditentukan.
6. Salin teks soal dan opsi ke snapshot.
7. Aktifkan deadline untuk soal pertama.
8. Commit.

Jika data soal tidak lengkap, gagalkan pembuatan attempt dan tampilkan pesan kepada admin; jangan membuat ujian parsial.

### 6.2 Menyimpan jawaban

Dalam satu transaksi:
1. Verifikasi pemilik attempt dan status `in_progress`.
2. Ambil soal aktif dan validasi deadline menggunakan waktu server.
3. Verifikasi opsi berasal dari `attempt_question_options` soal aktif.
4. Jika belum ada jawaban dan masih tepat waktu, simpan `selected_attempt_option_id`, `answered_at`, dan status `answered`.
5. Jika jawaban telah tersimpan, jangan menggantinya; request ulang harus mengembalikan status tersimpan.
6. Jika deadline terlewati, jangan menerima jawaban; ubah status menjadi `timed_out` bila belum dijawab.

### 6.3 Advance ke soal selanjutnya

Dalam satu transaksi:
1. Verifikasi attempt dan soal aktif.
2. Jika belum dijawab dan deadline telah lewat, tandai `timed_out`.
3. Jika belum dijawab dan deadline belum lewat, jangan mengizinkan advance manual kecuali kebijakan ujian mengizinkan skip. Untuk MVP, peserta hanya dapat lanjut setelah menjawab atau setelah timeout.
4. Jika sudah dijawab, tentukan sequence berikutnya.
5. Jika total deadline tercapai atau tidak ada soal berikutnya, jalankan grading dan tandai attempt selesai.
6. Jika masih ada soal, set `question_started_at` dan `deadline_at = min(now + 30 detik, overall_deadline_at)`.

### 6.4 Penilaian

Untuk setiap `attempt_question`:
- Bila `selected_attempt_option_id` null atau status timeout, hitung sebagai tidak dijawab.
- Bila `attempt_question_options.source_option_id` sama dengan `question_answer_keys.correct_option_id` dari pertanyaan sumber, hitung benar.
- Selain itu hitung salah.
- Skor = `total_correct * 2`.
- Simpan ringkasan ke `exam_attempts` dan tandai status `completed`.
- Jalankan proses ini secara idempotent agar request akhir berulang tidak menggandakan penilaian.

## 7. Data Seed Awal

### Categories

1. Kepalangmerahan
2. HPI
3. Server Access

### Exam

- Title: CAT KPM
- Code: CAT-KPM-2026
- Total questions: 50
- Seconds per question: 30
- Duration minutes: 25
- Composition: 20 / 15 / 15

### Question source

- Gunakan 50 soal dari `Simulasi_CAT_KPM_50_Soal-4.html` sebagai draft bank soal.
- Gunakan `Materi_KPM.pdf` sebagai materi rujukan utama.
- Pertahankan teks dan pilihan awal saat proses import; jangan melakukan koreksi diam-diam.
- Tandai sebagai perlu konfirmasi: soal nomor 7 (perbedaan kunci dengan PDF), pertanyaan tentang 8 Mei, IFRC, dan tingkatan PMR (tidak dijelaskan di PDF yang diberikan).
- Admin/klien harus menyetujui soal dan kunci sebelum status `published`.

## 8. Pertanyaan Implementasi yang Perlu Dipastikan

- Versi MySQL/MariaDB pada hosting; sesuaikan tipe/constraint yang didukung.
- Apakah cPanel menyediakan terminal untuk menjalankan migration.
- Apakah PHP hosting memiliki seluruh ekstensi Laravel yang diperlukan.
- Apakah akun peserta login dengan `username` atau `participant_code`; pilih satu format dan dokumentasikan ke panitia.
- Apakah panitia mengizinkan reset attempt. Untuk rilis pertama, default-nya tidak ada reset mandiri.
