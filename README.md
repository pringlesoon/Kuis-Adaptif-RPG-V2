# Kuis Adaptif RPG V4 — Laravel + SQLite

Pengembangan prototipe HTML Kuis Adaptif RPG V3 menjadi aplikasi pembelajaran berbasis Laravel 12 dan SQLite. Aplikasi menggabungkan kuis adaptif dengan gamifikasi RPG untuk membantu mahasiswa mempelajari struktur data melalui 8 topik dan 48 soal, dengan desain dasar prototipe V3 tetap dipertahankan.

Repository: [Kuis-Adaptif-RPG-V2](https://github.com/pringlesoon/Kuis-Adaptif-RPG-V2). Nama repository V2 berbeda dari versi aplikasi V4.

## Fitur (F1–F8)

| Kode | Fitur | Rute utama |
|------|-------|------------|
| F1 | Daftar, masuk, dan keluar | `/auth/register`, `/auth/login`, `/auth/logout` |
| F2 | Buat dan ubah karakter (nama, kelas, avatar, warna) | `/learning/character` |
| F3 | Beranda dan status pembelajaran | `/`, `/learning/status` |
| F4 | Pilih topik (8 topik) | `/learning/topics` |
| F5 | Latihan adaptif (5 soal/sesi), pembahasan, XP | `/learning/start`, `/learning/answer`, `/learning/next` |
| F5 | Pengulangan soal yang pernah salah (maksimal 8 soal) | `/learning/review/start`, `/learning/review/summary` |
| F6 | Ujian berwaktu (10 soal, 10 menit) | `/learning/exam/start`, `/learning/exam/submit` |
| F7 | Hasil, XP, level, dan lencana | Respons penyelesaian sesi, `/learning/progress` |
| F8 | Kemajuan, profil, mastery, dan streak | `/learning/progress`, `/auth/me` |
| F8 | Ubah nama dan kata sandi | `/account/name`, `/account/password` |
| F8 | Lupa dan reset kata sandi | `/auth/forgot-password`, `/auth/reset-password` |
| F8 | Kuesioner SUS (10 pernyataan) | `/account/sus` |

Antarmuka menggunakan satu halaman Blade (`/`); rute di atas merupakan endpoint backend, bukan halaman terpisah.

Aturan main: XP Mudah 10, Sedang 15, Susah 20. Jawaban benar setelah retry memperoleh setengah XP (dibulatkan ke atas). Level 1→2 membutuhkan 100 XP, kemudian kebutuhan XP naik 50 setiap level. Terdapat 8 lencana pencapaian, skill Nyawa, Petunjuk, dan Waktu Ekstra. Ujian dinyatakan lulus dengan nilai minimal 70 dan memberikan 10 XP per jawaban benar.

Topik: Array, String, Matriks, Pointer dan Node, Linked List, Stack dan Queue, Tree, dan Graph.

## Menjalankan di laptop (Windows + Laravel Herd)

Prasyarat: PHP 8.2 atau lebih baru (project diuji dengan PHP 8.4), Composer, Git, dan ekstensi PDO SQLite.

```powershell
cd "$HOME\Herd"
git clone https://github.com/pringlesoon/Kuis-Adaptif-RPG-V2.git
cd Kuis-Adaptif-RPG-V2
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Perintah tersebut ditujukan untuk instalasi baru. Jangan menimpa `.env` atau membuat ulang APP_KEY pada instalasi yang sudah digunakan.

Sesuaikan `.env`:

```dotenv
APP_NAME="Kuis Adaptif RPG"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://kuis-adaptif-rpg-v2.test
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
DB_CONNECTION=sqlite
SESSION_DRIVER=file
SESSION_ENCRYPT=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_SECURE_COOKIE=false
CACHE_STORE=file
QUEUE_CONNECTION=database
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

Hapus atau sesuaikan `DB_DATABASE` apabila masih menunjuk ke database lain. Buat file SQLite hanya jika belum tersedia:

```powershell
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
php artisan optimize:clear
php artisan migrate --seed
```

Buka `http://kuis-adaptif-rpg-v2.test` (nama situs mengikuti nama folder di Herd). Jika menggunakan folder lama `kuis-adaptif-rpg-v4`, gunakan `http://kuis-adaptif-rpg-v4.test` dan sesuaikan `APP_URL`. Daftar akun baru, buat karakter, lalu mulai latihan.

Alternatif tanpa Herd:

```powershell
php artisan serve
# buka http://127.0.0.1:8000
```

Sesuaikan `APP_URL` dengan alamat tersebut, terutama untuk tautan reset password.

## Konfigurasi SQLite

Gunakan session dan cache berbasis file untuk mengurangi konflik penulisan database. Pastikan direktori `storage/framework` dapat ditulis. Pada koneksi `sqlite` di `config/database.php`, periksa konfigurasi berikut untuk penggunaan lokal:

```php
'busy_timeout' => 5000,
'journal_mode' => 'wal',
```

WAL dan busy timeout mengurangi konflik, tetapi SQLite tetap memiliki batas satu penulis pada satu waktu. Lakukan backup konsisten sebelum mengubah konfigurasi database. Jangan menjalankan `migrate:fresh` pada database yang berisi data pengguna.

## Struktur penting

- `app/Services/AdaptiveLearningService.php` — pemilihan soal adaptif dan XP latihan.
- `app/Services/QuestionBankService.php` — bank soal dan validasi jawaban.
- `app/Services/QuestionProgressService.php` — mastery, due, dan riwayat percobaan soal.
- `app/Services/GamificationService.php` — XP, level, streak, dan lencana.
- `app/Http/Controllers/` — Auth, Character, LearningSession, Exam, Integration, dan Account.
- `app/Http/Middleware/` — SecureLearning, SecurityHeaders, dan SyncGamification.
- `app/Models/` — model pengguna, karakter, soal, progres, sesi, jawaban, dan lencana.
- `database/data/rpg-v3.json` — bank 48 soal dari prototipe V3.
- `database/seeders/RpgSeeder.php` — seeder topik, soal, dan lencana.
- `database/migrations/` — struktur database, termasuk tabel `sus_responses`.
- `resources/views/rpg.blade.php` — antarmuka aplikasi RPG.
- `routes/web.php` — endpoint autentikasi, pembelajaran, dan pengaturan akun.
- `tests/Feature/` — pengujian fitur dan keamanan.
- `qa/export_sus.py` — ekspor jawaban SUS ke CSV.

## Pengujian

Pastikan `phpunit.xml` menggunakan database SQLite `:memory:` serta cache dan session `array` untuk testing, bukan database pengguna.

```powershell
php artisan test --filter=AccountCompletionTest
php artisan test --testsuite=Feature
php artisan route:list --path=learning
php artisan route:list --path=account
```

Hasil pengujian lokal terakhir pada Tahap 3.9.10:

| Pengujian | Hasil |
|-----------|-------|
| AccountCompletionTest | 8 passed (24 assertions) |
| Regression testing | 104 passed (454 assertions) |
| Endpoint pembelajaran | 18 rute |
| Endpoint pengaturan akun | 3 rute |

Target 111 pengujian mencakup 7 pengujian FinalReleaseTest yang belum tercantum pada hasil terakhir. Pengujian browser dan concurrency SQLite masih perlu diverifikasi. Status: Release Candidate.

## Kuesioner SUS dan reset password

Kuesioner SUS menggunakan 10 pernyataan dengan skala 1–5, persetujuan responden, dan satu respons per akun. Skor 0–100 dihitung oleh backend. Ekspor lokal menggunakan Python:

```powershell
python qa/export_sus.py database/database.sqlite sus_export.csv
```

Data SUS masih terkait akun pada database; jangan publikasikan database atau hasil respons mentah. Terjemahan kuesioner belum divalidasi secara psikometrik.

Untuk pengujian reset password lokal, `MAIL_MAILER=log` menyimpan tautan reset di `storage/logs/laravel.log`, bukan mengirim email sungguhan. Gunakan SMTP dan HTTPS untuk produksi, serta `APP_DEBUG=false` dan `SESSION_SECURE_COOKIE=true`. Jangan membagikan log atau token reset.

## Catatan

- Repository ini terpisah dari repository Kuis Adaptif RPG sebelumnya.
- Jangan commit `.env`, database SQLite, `vendor/`, `node_modules/`, log, backup, atau ekspor SUS.
- Migration dan seeder digunakan untuk menyiapkan database baru tanpa membagikan data pengguna.
- Untuk memperbarui instalasi lama, backup terlebih dahulu dan gunakan `php artisan migrate` tanpa menghapus data.
