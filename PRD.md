# PRD — Resensia: Website Review Buku

**Versi:** 2.0 · **Status:** siap dibangun
**Menggantikan v1.0** (asumsi Breeze + Render Postgres). PRD ini disesuaikan dengan template yang sudah ada: repo `laravel/livewire-starter-kit` (Laravel 13, Livewire 4, Flux, Fortify, Pest) di `/home/owner/dev/projects/resensia`.
**Posisi:** projek #1 dari 5 projek portofolio Laravel. Level: paling mudah.
**Skill yang didemonstrasikan:** auth, CRUD, relasi tabel, validasi, upload file, testing, deployment.

---

## 1. Ringkasan

Resensia adalah aplikasi web katalog buku dengan ulasan pembaca. Guest menjelajah katalog dan membaca ulasan; member terdaftar memberi rating bintang (1–5) dan menulis ulasan; admin mengelola data buku lengkap dengan upload cover.

Target penikmat: recruiter untuk posisi junior full-stack/backend Laravel. Aplikasi harus live di Render dengan database Neon, punya akun demo, dan README yang rapi.

## 2. Instruksi untuk AI Agent

- Repo **sudah ada** di `/home/owner/dev/projects/resensia` — starter kit resmi Livewire. Jangan menjalankan `create-project`, jangan memasang Breeze, jangan memasang dependency baru tanpa persetujuan pemilik.
- **Ikuti `AGENTS.md` repo ini**: aktifkan skill domain yang relevan sebelum bekerja di domain itu; gunakan Boost tools (`database-schema` sebelum menulis migrasi/model, `search-docs` sebelum bergantung pada API spesifik versi); jalankan `vendor/bin/pint --dirty --format agent` setelah mengedit file PHP; jalankan test via `composer test`.
- Auth **sudah berfungsi** (Fortify + halaman Livewire: register/login/reset). Tugasmu hanya menambah `role` dan menerjemahkan teksnya ke Bahasa Indonesia.
- Semua UI dalam **Bahasa Indonesia**. Set `APP_NAME=Resensia`, `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID` di `.env`.
- **Jangan menambah fitur di luar scope.** Daftar "di luar scope" (bagian 17) sengaja eksplisit.
- Keputusan besar yang ambigu → tanya pemilik; hal kecil → putuskan sendiri, catat di commit message.

## 3. Stack Teknologi (terkunci, semuanya sudah terpasang)

| Komponen | Keputusan |
|---|---|
| Backend | Laravel 13 (PHP 8.3+) — sesuai repo |
| Auth | Fortify (bawaan starter kit) — register/login/reset sudah jadi |
| UI interaktif | Livewire 4 + **Flux** (komponen UI resmi Livewire) — tanpa framework JS lain |
| CSS | Tailwind CSS 4 (bawaan) + vite-plus |
| DB development | **SQLite** (default repo saat ini) |
| DB produksi | **Neon PostgreSQL** (free tier) |
| Session/cache/queue | Default repo: `database` driver untuk semuanya — pertahankan |
| Deployment | Render Web Service (free, runtime Docker) |
| Layanan eksternal | HANYA Render + Neon. Tanpa Redis, S3, mail, API pihak ketiga |

## 4. Keputusan Arsitektur & Rasional

1. **Dev SQLite, produksi Neon PostgreSQL.** Kapasitas SQLite sebenarnya cukup untuk data sekecil ini, tetapi disk Render free tier ephemeral (file terhapus tiap deploy/restart) sehingga SQLite tidak layak untuk produksi; Neon free tier menutup celah itu tanpa biaya. Konsekuensi: query harus portabel dua DB — lihat aturan search di bagian 9.
2. **Cover buku disimpan sebagai binary di database** (kolom blob), bukan di filesystem. Tanpa ini, cover hilang tiap deploy (disk ephemeral) atau butuh storage pihak ketiga.
3. **Aplikasi stateless**: session, cache, queue, dan cover semuanya di DB — tidak ada state yang bergantung pada disk.
4. **Email verification dinonaktifkan** (fitur Fortify `emailVerification` dimatikan, middleware `verified` yang tersisa dihapus). Alasan: tidak ada layanan mail di produksi — register harus langsung bisa login untuk demo.
5. **Deployment via Docker satu container** (NGINX + PHP-FPM) mengikuti pola resmi Render: `github.com/render-examples/php-laravel-docker`.
6. **Test wajib** (aturan repo `AGENTS.md`): Pest feature test untuk perilaku inti — cakupan bermakna saja, daftar di bagian 13.

## 5. Peran Pengguna

| Peran | Kemampuan |
|---|---|
| Guest | Lihat semua halaman publik. Mencoba review → diarahkan ke login |
| Member | Semua guest + tulis **satu** review per buku (rating + teks) |
| Admin | Semua member + CRUD buku di `/admin` (termasuk upload cover) |

Role di kolom `users.role`: `'member'` (default) atau `'admin'`, ditambahkan lewat migrasi baru. Non-admin membuka area admin → **403**. Route `dashboard` bawaan starter kit dan view `welcome` **dihapus** (tidak dipakai).

## 6. Skema Database

### users
Default starter kit **plus** (migrasi baru):

| Kolom | Tipe | Catatan |
|---|---|---|
| role | varchar(20), NOT NULL, default `'member'` | nilai: `member`, `admin` |

### books

| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK auto increment | |
| title | varchar(255) NOT NULL | |
| slug | varchar(255) NOT NULL **UNIQUE** | untuk URL detail |
| author | varchar(255) NOT NULL | |
| synopsis | text NOT NULL | |
| published_year | integer NULL | |
| cover_blob | blob NULL | bytea di Postgres, BLOB di SQLite |
| cover_mime | varchar(100) NULL | mis. `image/jpeg` |
| created_at, updated_at | timestamp | |

### reviews

| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK auto increment | |
| book_id | bigint FK → books, **ON DELETE CASCADE** | |
| user_id | bigint FK → users, **ON DELETE CASCADE** | |
| rating | smallint NOT NULL | rentang 1–5 (divalidasi di aplikasi) |
| body | text NOT NULL | |
| created_at, updated_at | timestamp | |
| — | **UNIQUE (book_id, user_id)** | satu review per user per buku, penjaga terakhir dari double submit |

### Relasi Eloquent

- `Book hasMany Review` · `Review belongsTo Book` · `Review belongsTo User` · `User hasMany Review`
- `Book::getRouteKeyName()` = `slug` (route model binding via slug)
- Semua model memakai `$fillable`; buat factory (`BookFactory`, `ReviewFactory`) untuk kebutuhan test.

## 7. Route

| Method | URI | Aksi | Middleware |
|---|---|---|---|
| GET | `/` | Beranda: grid buku, search, pagination (Livewire) | — |
| GET | `/books/{book}` | Detail buku + review (Livewire) | — |
| GET | `/books/{book}/cover` | Response image cover (blob) dari controller | — |
| GET | `/admin` | Panel CRUD buku (Livewire + Flux) | `auth`, `role:admin` |
| — | `/register`, `/login`, `/logout`, `/settings/*` | Bawaan starter kit (Fortify + Livewire) | sesuai bawaan |

Interaksi (search, submit review, CRUD admin, konfirmasi hapus) terjadi **via komponen Livewire, bukan route POST terpisah**. Route `/books/{book}/cover` tetap controller biasa karena menyajikan binary image.

## 8. Halaman & UI (Livewire + Flux)

**Beranda (`/`)**
- Navbar: logo "Resensia", search box, link login/register (atau nama user + logout; link "Admin" hanya untuk admin)
- Tagline satu baris di bawah navbar
- Grid kartu buku: cover, judul, penulis, rating rata-rata (1 desimal) + jumlah ulasan
- Search & pagination via Livewire (real-time, tanpa reload); 12 kartu/halaman
- Tanpa hasil search → pesan "Tidak ada buku yang cocok"

**Detail buku (`/books/{slug}`)**
- Cover besar, judul, penulis, tahun, sinopsis, rating ringkas
- Daftar review: nama user, tanggal, bintang, isi — 5/halaman
- Member yang belum mereview: form review Livewire (rating bintang + textarea, validasi real-time)
- Member yang sudah mereview: review-nya ditandai "Ulasanmu"
- Guest: tombol login untuk ikut mereview

**Admin (`/admin`)**
- Satu halaman Livewire: tabel buku (cover mini, judul, penulis, tahun, jumlah review) + search + pagination
- Create/edit via Flux modal dengan form lengkap + preview upload cover; hapus dengan modal konfirmasi
- Cover opsional saat edit (kosong = pertahankan yang lama)

**Umum**
- Input rating 1–5 bintang: pakai komponen Flux jika tersedia, kalau tidak radio button styled Tailwind — harus bisa dioperasikan keyboard
- Cover buku tanpa blob → tampilkan `public/images/cover-placeholder.svg` (file statis ikut repo)
- Route `/books/{book}/cover` mengembalikan blob dengan `Content-Type: cover_mime` + `Cache-Control: public, max-age=86400`
- Responsive: grid 2 kolom mobile, 4 kolom ≥ `md`
- Urutan daftar buku (beranda & admin): terbaru dulu (`created_at desc`)
- Upload cover via Livewire `WithFileUploads`; temporary upload hanya transit — hasil akhirnya blob di DB

## 9. Aturan Bisnis

1. **Search** (judul ATAU penulis, case-insensitive): **wajib portabel SQLite & PostgreSQL** — pakai pola `whereRaw('lower(title) like ? or lower(author) like ?', [...])` dengan `%q%` lowercase. **Dilarang `ILIKE`** (tidak jalan di SQLite dev).
2. **Rating rata-rata**: `reviews()->avg('rating')` dibulatkan 1 desimal + jumlah review. Tanpa review → "Belum ada ulasan" (bukan 0).
3. **Satu review per user per buku**: constraint UNIQUE DB + validasi Livewire dengan pesan ramah ("Kamu sudah mengulas buku ini").
4. **Slug**: otomatis dari judul saat create via `Str::slug`, unik (suffix `-2`, `-3`, dst. bila bentrok). Slug **tidak berubah** saat judul diedit.
5. **Hapus buku** → review-nya ikut terhapus (cascade).
6. Livewire action yang mengubah data **wajib cek authorization** di server (bukan hanya menyembunyikan tombol di UI).

## 10. Validasi

**Buku (create & update):**
- `title`: required, string, max 255
- `author`: required, string, max 255
- `synopsis`: required, string, min 20, max 2000
- `published_year`: nullable, integer, antara 1000 dan tahun berjalan
- `cover`: image, mimes jpg/jpeg/png/webp, max 2048 KB (opsional saat update)

**Review (store):**
- `rating`: required, integer, antara 1–5
- `body`: required, string, min 10, max 1000
- Belum pernah review buku ini (pesan error ramah)

Implement via validasi Livewire — aturan setara dengan daftar di atas.

## 11. Keamanan

- Mass assignment: `$fillable` di semua model
- CSRF & escaping: bawaan Laravel/Livewire
- Upload: validasi mime + ukuran (bagian 10); nama file tidak dipercaya
- Role: middleware `role:admin` dengan `abort(403)`
- Produksi memaksa HTTPS: di `AppServiceProvider::boot()` — `if (env('APP_ENV') === 'production') $url->forceScheme('https');`
- `APP_DEBUG=false` di produksi
- Format & mutu kode: lulus `composer test` (Pint + Larastan + Pest) sebelum dinyatakan selesai

## 12. Seed Data & Akun Demo

**Akun demo (tercantum di README):**
- `admin@resensia.test` / `password` — admin, `email_verified_at` terisi
- `member@resensia.test` / `password` — member, `email_verified_at` terisi

**Data seed:**
- 10 buku nyata yang dikenal (campuran Indonesia & internasional): judul, penulis, tahun, sinopsis 2–3 kalimat
- Cover: 10 file placeholder jpg kecil (±30–60 KB) di-commit di `database/seeders/covers/`, seeder membacanya sebagai blob
- 3 member tambahan dengan nama Indonesia (Faker `id_ID`) + ±8 review tersebar, rating bervariasi 2–5
- **Seeder idempoten** (`db:seed --force` aman berulang): cek `Book::count() > 0` → skip

## 13. Test Wajib (Pest)

Feature test untuk perilaku inti saja — pakai factory, tanpa test di luar daftar ini:

1. Guest tidak bisa mengirim review (dialihkan/tolak)
2. Satu review per user per buku — submit kedua → error
3. Rating rata-rata + jumlah ulasan terhitung benar
4. Search case-insensitive menemukan buku via judul/penulis
5. Non-admin akses `/admin` → 403; admin bisa create/update/delete buku
6. Cover tidak valid (non-gambar / >2 MB) → error validasi

## 14. Deployment ke Render + Neon

**Langkah:**
1. Push repo ke GitHub.
2. **Neon**: buat project → salin connection string (tambah `?sslmode=require` bila belum ada).
3. **Render** → New → Web Service → pilih repo → runtime **Docker** → region Singapore → free plan.
4. Set environment variables:

| Key | Value |
|---|---|
| `APP_KEY` | output `php artisan key:generate --show` dijalankan lokal |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://<nama-service>.onrender.com` |
| `APP_LOCALE` | `id` |
| `DB_CONNECTION` | `pgsql` |
| `DATABASE_URL` | connection string Neon dari langkah 2 |

(Konfigurasi pgsql bawaan Laravel sudah membaca `DATABASE_URL` via key `url` — tidak perlu parsing manual.)

**Kebutuhan Docker (mengikat):**
- Satu container NGINX + PHP-FPM dengan ekstensi **`pdo_pgsql`**; pola resmi: `github.com/render-examples/php-laravel-docker` (alternatif: image `richarvey/nginx-php-fpm` dengan `WEBROOT` menunjuk `public/`)
- Document root: folder `public/`
- Container listen di port yang Render tetapkan (env `PORT`, default 10000) — konfigurasi NGINX harus menghormatinya
- Build asset frontend saat build image: stage terpisah Node (`npm install && npm run build`), hasil `public/build` dicopy ke image final. Asset ter-build **tidak** di-commit ke repo
- Startup script sebelum NGINX melayani request: `composer install --no-dev --optimize-autoloader` → `config:cache` → `route:cache` → `view:cache` → `migrate --force` → `db:seed --force`
- `.dockerignore`: `vendor/`, `node_modules/`, `.env`, `database/database.sqlite`, `.git/`

**Catatan operasional:**
- Neon free tier melakukan autosuspend — request pertama setelah idle kena cold start beberapa ratus ms. Normal untuk portofolio, tidak perlu dibereskan.
- Data persisten di Neon; free tier-nya tidak dihapus otomatis (beda dengan Render Postgres free yang mati dalam 90 hari).
- Filesystem Render ephemeral — aman karena by design semua state di database (bagian 4).

**Verifikasi pasca-deploy:** beranda menampilkan 10 buku + cover, login akun demo berhasil, tulis review sebagai member, tambah buku sebagai admin dengan upload cover.

## 15. README Requirements

Wajib ada di repo:
1. Nama + satu paragraf deskripsi + link live Render
2. Screenshot: beranda, detail buku, panel admin
3. Daftar fitur
4. Stack: Laravel 13, Livewire 4 + Flux, Tailwind 4, SQLite (dev) / Neon PostgreSQL (prod)
5. Akun demo (bagian 12)
6. Cara install lokal: clone → `composer install` → `cp .env.example .env` → `php artisan key:generate` → `php artisan migrate --seed` → `npm install` → `npm run build` → `composer run dev`
7. Catatan deploy singkat (Render + Neon)

## 16. Kriteria Penerimaan (QA Checklist)

Semua harus lolos sebelum projek dinyatakan selesai:

- [ ] `composer test` hijau (Pint + Larastan + Pest)
- [ ] Register user baru → langsung login sebagai member (tanpa verifikasi email)
- [ ] Member review buku (rating + teks) → review muncul, rata-rata & jumlah update
- [ ] Member mereview buku yang sudah diulasnya → error ramah, tidak tersimpan dua kali
- [ ] Guest submit review → diarahkan ke login
- [ ] Search huruf besar/kecil campur → hasil benar
- [ ] Admin: tambah buku + upload cover → muncul di beranda; edit & hapus berfungsi; hapus buku menghapus review-nya
- [ ] Non-admin membuka `/admin` → 403
- [ ] Upload cover non-gambar atau >2 MB → error validasi
- [ ] Responsive pada lebar 360px, 768px, 1280px
- [ ] **Di Render + Neon:** beranda + cover tampil, login akun demo berhasil, review & CRUD admin berfungsi via HTTPS
- [ ] README lengkap sesuai bagian 15
- [ ] Seeder idempoten (deploy dua kali tidak menduplikasi data)

## 17. Di Luar Scope (jangan dibangun)

Edit/hapus review milik sendiri · halaman "ulasan saya" · filter genre · cover via URL/API eksternal (Google Books dsb.) · soft delete · REST API · dark mode · multi-bahasa · rekomendasi · fitur sosial (follow, feed) · notifikasi email.
