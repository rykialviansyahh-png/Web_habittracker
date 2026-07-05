# Habit Tracker

Aplikasi web sederhana untuk mencatat, memantau, dan memvisualisasikan
konsistensi kebiasaan harian (habit) pengguna — lengkap dengan **streak**
dan **grid kalender** ala GitHub contribution graph.

Dibangun dengan **PHP native** (tanpa framework/MVC), **MySQL**, dan
**Tailwind CSS** (via CDN). Cocok untuk deploy ke **Vercel** (aplikasi) +
**Railway** (database).

---

## 1. Struktur Project

```
habit-tracker/
├── index.php               # Redirect ke dashboard/login
├── login.php
├── register.php
├── logout.php
├── dashboard.php            # Halaman utama: daftar habit + kalender streak
├── habit_add.php            # Create habit
├── habit_edit.php           # Update habit
├── habit_delete.php         # Delete habit
├── log_toggle.php           # Endpoint AJAX: centang/uncentang log harian
├── config/
│   └── db.php               # Koneksi PDO ke MySQL (baca dari ENV)
├── includes/
│   ├── auth.php             # Helper session & proteksi login
│   ├── functions.php        # Kalkulasi streak, success rate, kalender
│   ├── header.php
│   └── footer.php
├── assets/
│   └── js/app.js            # Interaksi AJAX toggle habit (real-time)
├── sql/
│   └── schema.sql           # Struktur tabel database
├── .env.example              # Contoh environment variable
└── vercel.json               # Konfigurasi deploy PHP ke Vercel
```

## 2. Struktur Tabel

- **users**: id, name, username, password (hashed), created_at
- **habits**: id, user_id, nama_habit, kategori, created_at
- **habit_logs**: id, habit_id, tanggal, status (1 = selesai, 0 = tidak)

Lihat detail lengkap di `sql/schema.sql`.

## 3. Fitur

- Register & Login (password di-hash dengan `password_hash`)
- CRUD Habit (tambah / edit nama & kategori / hapus)
- Toggle log harian secara **real-time** via AJAX (tanpa reload halaman)
- Kalkulasi **streak** otomatis (rentetan hari berturut-turut)
- Kalkulasi **persentase konsistensi** sejak habit dibuat
- Grid kalender visual 5 minggu terakhir (mirip GitHub contribution graph)
- Filter habit berdasarkan kategori

## 4. Setup Database (Railway)

1. Buat project baru di Railway, tambahkan plugin **MySQL**.
2. Buka tab **Variables**, catat `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`,
   `MYSQLUSER`, `MYSQLPASSWORD`.
3. Buka **Data > Query**, jalankan isi file `sql/schema.sql` untuk membuat
   tabel.

## 5. Setup Environment Variable

Salin `.env.example` menjadi acuan, lalu isi environment variable berikut
di dashboard **Vercel > Project Settings > Environment Variables**:

```
DB_HOST=... (dari Railway MYSQLHOST)
DB_PORT=... (dari Railway MYSQLPORT, biasanya 3306)
DB_NAME=... (dari Railway MYSQLDATABASE)
DB_USER=... (dari Railway MYSQLUSER)
DB_PASS=... (dari Railway MYSQLPASSWORD)
```

## 6. Menjalankan Secara Lokal

Pastikan PHP 8.x dan MySQL sudah terpasang, lalu:

```bash
# Export environment variable secara manual (contoh di Linux/Mac)
export DB_HOST=127.0.0.1
export DB_PORT=3306
export DB_NAME=habit_tracker
export DB_USER=root
export DB_PASS=

# Jalankan built-in server PHP
php -S localhost:8000
```

Buka `http://localhost:8000` di browser.

## 7. Deploy ke Vercel

1. Push project ini ke repository GitHub.
2. Buka [vercel.com](https://vercel.com) → **New Project** → import repo.
3. Vercel akan otomatis membaca `vercel.json` untuk menjalankan file PHP
   menggunakan community runtime `vercel-php`.
4. Tambahkan environment variables (lihat poin 5) sebelum deploy.
5. Klik **Deploy**. Setelah selesai, aplikasi bisa diakses lewat domain
   `*.vercel.app` yang diberikan Vercel.

> Catatan: `vercel-php` adalah runtime komunitas (bukan resmi dari Vercel).
> Jika terjadi kendala kompatibilitas versi, cek versi terbaru di halaman
> [github.com/juicyfx/vercel-php](https://github.com/juicyfx/vercel-php)
> dan sesuaikan versi di `vercel.json`.

## 8. Alur Demo Presentasi (disarankan)

1. Register akun baru → otomatis masuk ke dashboard.
2. Tambah 2–3 habit (contoh: "Olahraga", "Baca Buku", "Ngoding").
3. Klik tombol **"Tandai Selesai Hari Ini"** → tunjukkan perubahan
   real-time pada tombol, streak, persentase, dan kotak kalender —
   tanpa reload halaman (AJAX).
4. Edit salah satu habit (ubah nama/kategori).
5. Hapus salah satu habit.
6. Tunjukkan link live deployment (Vercel) langsung di browser.
7. Tunjukkan struktur folder rapi di GitHub repo.

## 9. Keamanan yang Sudah Diterapkan

- Password di-hash dengan `password_hash()` / `password_verify()`.
- Semua query menggunakan **prepared statements** (PDO) — aman dari SQL Injection.
- Setiap operasi CRUD habit divalidasi kepemilikan (`user_id`) untuk
  mencegah user mengakses/menghapus data user lain (IDOR protection).
- Output HTML di-escape dengan `htmlspecialchars()` untuk mencegah XSS.
