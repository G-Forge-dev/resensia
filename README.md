# Resensia

Resensia adalah katalog buku daring dengan ulasan pembaca. Guest dapat menjelajah katalog, mencari buku berdasarkan judul atau penulis, dan membaca ulasan; member terdaftar dapat memberi rating bintang dan menulis satu ulasan per buku; admin mengelola data buku lengkap dengan unggah sampul. Dibangun dengan Laravel 13, Livewire 4, Flux, dan Tailwind CSS 4.

**Live:** https://resensia.onrender.com

## Tangkapan layar

### Beranda

![Beranda Resensia](docs/screenshots/home.png)

### Detail buku

![Detail buku di Resensia](docs/screenshots/book.png)

### Panel admin

![Panel admin Resensia](docs/screenshots/admin.png)

## Fitur

- Katalog buku dengan pencarian judul/penulis yang case-insensitive dan pagination.
- Halaman detail buku: sampul, sinopsis, rating rata-rata, jumlah ulasan, dan daftar ulasan.
- Review dari member: rating 1–5 bintang dan teks ulasan, satu ulasan per buku.
- Panel admin: tambah, edit, dan hapus buku, termasuk unggah sampul (JPG/PNG/WebP, maksimal 2 MB).
- Role `member`/`admin` dengan middleware `role:admin` dan pengecekan otorisasi di server.
- Sampul disimpan sebagai binary di database sehingga tetap ada meskipun filesystem container bersifat sementara.
- Register/login/reset kata sandi (Fortify), tanpa verifikasi email agar akun demo langsung bisa dipakai.
- UI responsif dengan grid 2 kolom di mobile dan 4 kolom di desktop.

## Stack

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13 (PHP 8.3+) |
| Auth | Fortify |
| UI | Livewire 4 + Flux 2 |
| CSS | Tailwind CSS 4 |
| Database (dev) | SQLite |
| Database (produksi) | Neon PostgreSQL |
| Deployment | Render Web Service (Docker) |

## Akun demo

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@resensia.test` | `password` |
| Member | `member@resensia.test` | `password` |

## Menjalankan secara lokal

Prasyarat: PHP 8.3+, Composer, Node.js 22+, dan SQLite.

```bash
git clone <url-repo> resensia
cd resensia
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
composer run dev
```

Aplikasi berjalan di `http://localhost:8000`.

Seeder bersifat idempoten: `php artisan db:seed --force` aman dijalankan berulang dan tidak menduplikasi data. Seeder hanya berjalan saat tabel `books` masih kosong.

Sampul buku di `database/seeders/covers/` adalah gambar placeholder yang dibuat untuk demo, bukan sampul resmi penerbit.

## Testing

```bash
composer test
```

Perintah ini menjalankan Pint, Larastan, dan Pest. Tes mencakup alur review (guest, duplikasi, rata-rata), pencarian, akses admin, CRUD buku, dan validasi sampul.

## Deploy ke Render + Neon

1. Push repo ke GitHub.
2. Buat project di [Neon](https://neon.tech), salin connection string PostgreSQL, dan tambahkan `?sslmode=require` bila belum ada.
3. Di Render, buat **Web Service** baru dari repo ini dengan runtime **Docker**, region Singapore, dan free plan.
4. Isi environment variables:

| Key | Value |
|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://<nama-service>.onrender.com` |
| `APP_LOCALE` | `id` |
| `APP_FAKER_LOCALE` | `id_ID` (sudah di-set di image) |
| `DB_CONNECTION` | `pgsql` |
| `DATABASE_URL` | connection string Neon |

Container akan menjalankan `composer install`, cache konfigurasi/route/view, migrasi, dan seeder yang idempoten sebelum NGINX menerima request. NGINX mendengarkan variabel `PORT` dari Render (default `10000`), dan `pdo_pgsql` sudah terpasang di image.

Catatan:

- Neon free tier melakukan autosuspend; request pertama setelah idle bisa terasa lebih lambat.
- Filesystem Render bersifat sementara, karena itu session, cache, queue, dan sampul semuanya berada di database.
- HTTPS dipaksa otomatis saat `APP_ENV=production`.
