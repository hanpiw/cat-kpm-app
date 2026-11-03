# Panduan Deployment cPanel — CAT KPM

Dokumen ini memandu proses rilis aplikasi CAT KPM ke shared hosting cPanel (LIFE STARTER).

---

## 1. Persiapan Kredensial & Database di cPanel

1. **Buat Database MySQL:**
   - Masuk ke cPanel > **MySQL Databases**.
   - Buat database baru, misal: `cpaneluser_catkpm`.
2. **Buat User Database:**
   - Buat user baru, misal: `cpaneluser_kpmuser`, dengan password kuat.
   - Hubungkan user ke database dengan mencentang **ALL PRIVILEGES**.
3. **Pastikan Versi PHP:**
   - Buka cPanel > **Select PHP Version** atau **MultiPHP Manager**.
   - Pilih **PHP 8.2** (atau 8.3).
   - Pastikan ekstensi berikut aktif: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `bcmath`, `curl`, `intl`.

---

## 2. Struktur Direktori di Server cPanel

Terdapat 2 skenario deployment:

### Skenario A: Document Root dapat diarahkan ke folder `public` (Rekomendasi Utama)
Jika domain/subdomain Anda memungkinkan pengaturan Document Root:
- Arahkan Document Root ke `/home/cpaneluser/cat-kpm/public`.
- Upload seluruh project ke `/home/cpaneluser/cat-kpm/`.

### Skenario B: Document Root terkunci di `public_html` (Skenario Standar Shared Hosting)
Struktur di `/home/cpaneluser/`:
```text
/home/cpaneluser/
├── cat-kpm-app/                 # Seluruh file Laravel (app, bootstrap, config, vendor, storage, .env)
└── public_html/                 # Hanya isi folder public
    ├── .htaccess
    ├── index.php                # Path disesuaikan ke ../cat-kpm-app/
    ├── css/
    │   └── app.css
    └── vendor/
        └── bootstrap/
```

Untuk Skenario B, ubah path di `public_html/index.php` menjadi:
```php
if (file_exists($maintenance = __DIR__.'/../cat-kpm-app/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../cat-kpm-app/vendor/autoload.php';

(require_once __DIR__.'/../cat-kpm-app/bootstrap/app.php')
    ->handleRequest(Request::capture());
```

---

## 3. Konfigurasi File `.env` Produksi

Di folder `cat-kpm-app/.env` (di luar `public_html`), sesuaikan:
```env
APP_NAME="CAT KPM"
APP_ENV=production
APP_KEY=base64:G0zFVU4r3uP/a6aaxGRQigVfc+8EE3Oem2A/THlv9/0=
APP_DEBUG=false
APP_URL=https://domainanda.com
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cpaneluser_catkpm
DB_USERNAME=cpaneluser_kpmuser
DB_PASSWORD=PasswordKuatAnda

SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
```

---

## 4. Eksekusi Migration & Seeder

### Jika cPanel memiliki akses Terminal / SSH:
Masuk ke direktori `cat-kpm-app/` lalu jalankan:
```bash
php artisan migrate --force --seed
```

### Jika cPanel TIDAK memiliki akses Terminal:
Import file SQL skema + seed awal melalui cPanel **phpMyAdmin**. File SQL dump bersih dapat dihasilkan dengan perintah export lokal:
```bash
mysqldump -u root cat_kpm > database/cat_kpm_seed.sql
```

---

## 5. Permission Folder Storage & Cache

Pastikan folder berikut memiliki izin tulis (writable - chmod 775 atau 755 sesuai aturan hosting):
- `cat-kpm-app/storage/`
- `cat-kpm-app/storage/framework/`
- `cat-kpm-app/storage/logs/`
- `cat-kpm-app/bootstrap/cache/`

---

## 6. Verifikasi Health & Uji 3 Peserta (Rehearsal)

1. Buka URL: `https://domainanda.com/health`
   - Pastikan respon JSON: `{"status":"ok","database":"connected",...}`
2. Login Admin di `https://domainanda.com/login`:
   - Akun default: `admin` / `admin123`.
   - **PENTING:** Segera ubah password admin melalui menu edit peserta/admin atau database sebelum ujian sesungguhnya.
3. Login 3 Peserta Uji Coba:
   - Peserta 1: `peserta01` / `password123`
   - Peserta 2: `peserta02` / `password123`
   - Peserta 3: `peserta03` / `password123`
4. Jalankan simulasi simultan untuk memastikan kestabilan dan validitas countdown 30 detik.
5. Unduh rekap CSV di menu Admin > Hasil Ujian untuk memastikan integritas penilaian otomatis.
