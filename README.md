# BagiTugas

BagiTugas adalah aplikasi Laravel untuk mengelola proyek klien dan menugaskan orang ke proyek tersebut. Aplikasi ini menyediakan JSON API untuk frontend terpisah dan panel admin Filament untuk mengelola proyek, pengguna, serta keanggotaan proyek. Proyek mencatat klien, anggaran, tenggat waktu, dan status penyelesaian; setiap penugasan dapat menyertakan deskripsi pekerjaan dan penanda pimpinan proyek.

README ini menjelaskan implementasi dalam repositori ini, termasuk perbedaan antara API dan panel admin serta celah konfigurasi yang memengaruhi penyiapan.

## Isi

- [Fitur dan alur kerja](#fitur-dan-alur-kerja)
- [Stack dan persyaratan](#stack-dan-persyaratan)
- [Penyiapan lokal](#penyiapan-lokal)
- [Konfigurasi](#konfigurasi)
- [Peran dan izin](#peran-dan-izin)
- [Panel admin dan dasbor](#panel-admin-dan-dasbor)
- [Autentikasi](#autentikasi)
- [Referensi API](#referensi-api)
- [Model data](#model-data)
- [Struktur kode](#struktur-kode)
- [Pengujian dan pemeliharaan](#pengujian-dan-pemeliharaan)
- [Keterbatasan saat ini](#keterbatasan-saat-ini)
- [Lisensi](#lisensi)

## Fitur dan alur kerja

1. Manajer membuat akun pengguna dan proyek dengan nama, klien, anggaran bilangan bulat, serta tenggat waktu.
2. Manajer menugaskan pengguna yang sudah ada ke suatu proyek, dengan opsi menambahkan nilai `jobdesk` dan `is_project_lead` ke keanggotaan mereka.
3. Pengguna dengan peran `project_lead` dan penugasan sebagai pimpinan dapat memperbarui atau menghapus proyek tersebut serta mengelola pekerjanya. Pengguna lain yang ditugaskan dapat membaca proyek dan daftar pekerja melalui API.
4. Proyek menggunakan status API `planning`, `implementing`, dan `finished`. API tidak menerapkan urutan transisi.
5. Panel admin menyediakan formulir proyek dan pengguna, halaman detail, tabel yang dapat dicari, tindakan keanggotaan, serta statistik dan grafik dasbor.

Pendaftaran publik membuat pengguna `frontend` dan memulai sesi. Manajer selanjutnya dapat mengubah peran pengguna tersebut. Penanda pimpinan proyek saja tidak memberikan hak edit: peran pengguna juga harus `project_lead`.

## Stack dan persyaratan

| Komponen | Versi atau tujuan |
| --- | --- |
| PHP | Runtime proyek: PHP 8.5; `composer.json` mendeklarasikan `^8.3`, tetapi kumpulan dependensi yang dikunci memerlukan PHP 8.4.1 atau lebih baru |
| Laravel | 13.x; dikunci pada 13.30.1 |
| Filament | 5.x; dikunci pada 5.8.4; resource dan widget admin |
| Laravel Sanctum | 4.x; dikunci pada 4.3.3; autentikasi API berbasis sesi |
| Laravel Breeze | 2.x; scaffolding controller autentikasi |
| Laravel Trend | 0.5.0; agregat proyek dan anggaran bulanan |
| Pest | 5.x; dikunci pada 5.1.3; pengujian unit dan fitur |
| Laravel Pint | Pemformatan PHP |
| Laravel Pail / Pao | Melihat log dan mengelola proses pengembangan |
| Laravel Boost | Alat pengembangan dan panduan framework |
| Composer | Instalasi dependensi PHP |
| Basis data | SQLite secara default; konfigurasi juga tersedia untuk MySQL, MariaDB, PostgreSQL, dan SQL Server |

Gunakan PHP 8.5 dengan ekstensi yang diperlukan oleh Composer dan driver basis data yang dipilih. Konfigurasi basis data dan pengujian default memerlukan PDO SQLite. Basis data alternatif memiliki entri konfigurasi, tetapi harus diuji sebelum digunakan.

Tidak ada aplikasi frontend terpisah atau `package.json` dalam checkout ini. `package-lock.json` yang kosong tidak mendefinisikan build JavaScript. Antarmuka Filament menggunakan aset yang disediakan paket.

## Penyiapan lokal

Dari root repositori, instal dependensi yang dikunci dan buat file lingkungan:

```bash
composer install
cp .env.example .env
php artisan key:generate --no-interaction
```

Pertahankan `.env` yang sudah ada saat memperbarui instalasi. Tinjau pengaturan basis datanya sebelum menjalankan migrasi. Untuk instalasi SQLite baru:

```bash
touch database/database.sqlite
php artisan migrate --no-interaction
```

Jalankan server pengembangan:

```bash
php artisan serve --no-interaction
```

Gunakan alamat yang dicetak server dengan path berikut:

| Path | Tujuan |
| --- | --- |
| `/` | Respons JSON yang berisi versi Laravel |
| `/up` | Endpoint kesehatan framework |
| `/admin/login` | Login Filament |
| `/admin` | Dasbor terautentikasi |
| `/admin/projects` | Administrasi proyek |
| `/admin/users` | Administrasi pengguna, dibatasi oleh kebijakan pengguna |
| `/api` | Prefiks untuk endpoint API di bawah; tidak ada route indeks API |

Aplikasi saat ini memaksa URL yang dibuat menjadi HTTPS dalam `AppServiceProvider`. Gunakan host lokal yang mendukung HTTPS saat mengikuti tautan yang dibuat, atau perhitungkan perilaku ini saat menggunakan server pengembangan HTTP.

### Akun manajer pertama

Tidak ada akun manajer otomatis. Daftar melalui `/register` menggunakan alur sesi dan CSRF di bawah, lalu promosikan akun tersebut dari shell lokal tepercaya. Ganti email dengan akun yang Anda daftarkan:

```bash
php artisan tinker --no-interaction --execute 'App\Models\User::where("email", "your-email@example.com")->firstOrFail()->update(["role" => "manager"]);'
```

Perintah ini mengubah peran akun yang sudah ada; tidak membuat pengguna lain. Gunakan kata sandi yang didaftarkan di `/admin/login`. Akses panel saat ini hanya berfungsi ketika `APP_ENV=local`; lihat [keterbatasan saat ini](#keterbatasan-saat-ini) untuk akses produksi.

### Data contoh opsional

```bash
php artisan db:seed --no-interaction
```

Seeder hanya membuat `Test User` dengan email `test@example.com`, kata sandi `password`, dan peran `user`. Peran factory tersebut tidak memiliki hak manajer atau pimpinan dan berada di luar nilai peran yang diterima API. Seeder tidak membuat proyek atau keanggotaan dan ditujukan untuk basis data pengembangan yang dapat dibuang. Menjalankannya lagi dapat gagal karena batasan email unik.

### Skrip pengembangan

`composer run dev` menjalankan `php artisan dev`, yang saat ini menjalankan server, listener antrean, dan penampil log Pail. Jalankan `php artisan dev:list --no-interaction` untuk memeriksa proses yang terdaftar.

Gunakan penyiapan manual di atas untuk checkout ini. `composer run setup` menginstal dependensi, membuat key, dan menjalankan migrasi, tetapi kemudian memanggil `npm install` dan `npm run build`; langkah npm tersebut tidak dapat membangun repositori ini tanpa `package.json`.

## Konfigurasi

Mulai dengan [.env.example](.env.example). Pengaturan khusus aplikasi berada di [config](config) dan [bootstrap/app.php](bootstrap/app.php).

| Pengaturan | Default atau efek saat ini |
| --- | --- |
| `APP_NAME` | Default-nya `Laravel`; merek admin diatur terpisah menjadi `BagiTugas` |
| `APP_ENV`, `APP_DEBUG`, `APP_URL`, `APP_KEY` | Lingkungan, detail error, URL dasar aplikasi, dan kunci enkripsi |
| `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `APP_FAKER_LOCALE` | Default-nya `en`, `en`, dan `en_US`; zona waktu aplikasi ditetapkan ke `UTC` dalam `config/app.php` |
| `DB_CONNECTION` | `sqlite`; file default adalah `database/database.sqlite` |
| `DB_DATABASE` | Path SQLite absolut opsional, atau nama basis data untuk driver lain |
| `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_URL` | Pengaturan koneksi saat menggunakan basis data eksternal |
| `FRONTEND_URL` | Origin CORS yang diizinkan; default ke localhost pada port 3000; tidak termasuk dalam `.env.example` |
| `SANCTUM_STATEFUL_DOMAINS` | Host frontend yang dipisahkan koma, termasuk port bila diperlukan, yang diizinkan menggunakan autentikasi sesi |
| `SESSION_DRIVER`, `SESSION_LIFETIME` | `database`, 120 menit |
| `SESSION_DOMAIN`, `SESSION_SECURE_COOKIE`, `SESSION_SAME_SITE` | Pengaturan cookie untuk deployment frontend/backend yang dipilih |
| `CACHE_STORE`, `QUEUE_CONNECTION` | Keduanya default ke `database`; migrasi membuat tabel pendukung |
| `MAIL_MAILER` | `log`; pesan masuk ke log aplikasi dan tidak dikirim |
| `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Configure actual mail delivery for password resets and verification notifications |
| `LOG_CHANNEL`, `LOG_STACK`, `LOG_LEVEL` | Default-nya `stack`, `single`, dan `debug` |
| `FILESYSTEM_DISK` | `local`; konfigurasi disk publik dan S3 juga tersedia |

CORS mengizinkan semua path, metode, dan header untuk origin frontend yang dikonfigurasi serta mendukung kredensial. Default Sanctum mencakup host lokal umum dan memasukkan URL aplikasi serta host dari `FRONTEND_URL`. Sesuaikan pengaturan ini dengan origin browser sebenarnya.

Tautan reset kata sandi dan pengalihan verifikasi yang berhasil membaca `config('app.frontend_url')`, tetapi `config/app.php` saat ini tidak mendefinisikan key tersebut. Menetapkan `FRONTEND_URL` saja hanya mengonfigurasi tempat yang membaca variabel lingkungan secara langsung; itu tidak melengkapi URL pengalihan tersebut.

## Peran dan izin

Aturan berikut menjelaskan API dan kebijakan model:

| Peran | Daftar/baca proyek dan pekerja | Buat proyek | Perbarui/hapus proyek dan tetapkan/hapus pekerja | Kelola pengguna |
| --- | --- | --- | --- | --- |
| `manager` | Semua proyek | Ya | Semua proyek | Ya |
| `project_lead` | Proyek yang ditugaskan | Tidak | Proyek yang ditugaskan dengan `is_project_lead=true` | Tidak |
| `frontend` | Proyek yang ditugaskan | Tidak | Tidak | Tidak |
| `backend` | Proyek yang ditugaskan | Tidak | Tidak | Tidak |
| `ui_ux` | Proyek yang ditugaskan | Tidak | Tidak | Tidak |
| `null` atau peran tersimpan lainnya | Proyek yang ditugaskan | Tidak | Tidak | Tidak |

Setiap endpoint `/api` memerlukan autentikasi. CRUD pengguna hanya untuk manajer. Non-manajer hanya menerima proyek yang ditugaskan kepada mereka dari `GET /api/projects`; upaya membaca proyek yang sudah ada tetapi tidak ditugaskan mengembalikan respons terlarang. `/api/user` mengembalikan akun pengguna saat ini tanpa memperhatikan peran.

API menerima `null` atau peran yang dihilangkan ketika manajer membuat pengguna. Pendaftaran publik selalu menetapkan `frontend`, dengan mengabaikan peran yang dikirim. Formulir admin menggunakan input teks dengan saran peran, sehingga validasinya berbeda dari API.

Resource proyek admin dan widget tidak menerapkan filter penugasan API. Jangan menganggap aturan visibilitas API juga membatasi daftar admin atau total dasbor.

## Panel admin dan dasbor

Panel menggunakan nama BagiTugas, font Plus Jakarta Sans, dan warna utama amber. Loginnya menggunakan akun pengguna aplikasi.

- Halaman proyek mencantumkan, membuat, melihat, dan mengedit catatan. Formulir berisi nama, klien, anggaran, status, dan tenggat waktu. Halaman detail juga menampilkan waktu pembuatan dan pembaruan. Tabel utama mencari nama dan status serta menyediakan kolom waktu opsional, tindakan lihat/edit, dan tindakan hapus massal yang dikonfigurasi.
- Halaman pengguna mencantumkan, membuat, melihat, dan mengedit akun. Formulir mencakup nama, peran nullable, email, kata sandi, dan pemilih beberapa proyek. Kata sandi wajib saat pembuatan; kata sandi kosong saat pengeditan dihilangkan dari data yang disimpan. Tabel menampilkan nama, peran, proyek terkait, dan waktu opsional.
- Pengelola relasi pekerja setiap proyek memiliki field nama/kata sandi/email/peran serta `jobdesk` dan `is_project_lead`. Pengelola ini mengonfigurasi tindakan buat, lampirkan, lihat, edit, lepas, hapus, lepas massal, dan hapus massal, sesuai otorisasi Filament dan mode halaman. Lepas menghapus keanggotaan; hapus menghapus akun pengguna itu sendiri.

Widget dasbor yang terdaftar menghitung:

| Label widget | Perhitungan sebenarnya |
| --- | --- |
| Proyek Aktif | Jumlah semua proyek, termasuk yang selesai |
| Pendapatan | Jumlah seluruh anggaran proyek, ditampilkan dengan `Rp` dan angka yang disingkat |
| Grafik Bulanan Proyek | Proyek yang dibuat per bulan pada tahun kalender berjalan |
| Grafik Bulanan Pendapatan | Jumlah anggaran proyek yang dikelompokkan berdasarkan bulan pembuatan pada tahun kalender berjalan |
| Proyek Mendatang | Tabel proyek yang dapat dicari dengan kolom tenggat waktu yang dapat diurutkan; tidak ada filter khusus mendatang atau pengurutan tenggat waktu default |

Kedua grafik bulanan adalah grafik garis dengan label Januari hingga Desember. Widget ini mengambil semua proyek. Total anggaran mewakili anggaran yang tersimpan; aplikasi tidak memiliki catatan faktur, pembayaran, pengeluaran, atau pengakuan pendapatan.

## Autentikasi

Autentikasi menggunakan sesi dan cookie. Middleware stateful Sanctum ditambahkan di awal grup middleware API, dan semua route API menggunakan `auth:sanctum`. Aplikasi tidak menerbitkan token API, dan `User` tidak menyertakan `HasApiTokens`.

Untuk frontend browser:

1. Minta `GET /sanctum/csrf-cookie` dengan kredensial diaktifkan.
2. Kirim `POST /login` atau `POST /register` dengan kredensial diaktifkan dan cookie `XSRF-TOKEN` yang telah didekode sebagai header `X-XSRF-TOKEN`. Konfigurasikan klien HTTP untuk mempertahankan header ini pada permintaan berikutnya yang mengubah data.
3. Kirim cookie sesi pada permintaan API, dengan `Accept: application/json` dan `Origin` atau `Referer` yang sesuai untuk penanganan API stateful.
4. Kirim `POST /logout` dengan sesi dan penanganan CSRF yang sama untuk mengakhiri sesi.

| Metode | Path | Akses dan respons |
| --- | --- | --- |
| `GET` | `/sanctum/csrf-cookie` | Menginisialisasi cookie CSRF; `204` |
| `POST` | `/register` | Tamu; `name`, `email` unik huruf kecil, `password`, `password_confirmation`; login sebagai `frontend`; `204` |
| `POST` | `/login` | Tamu; `email`, `password`, `remember` opsional; membuat ulang sesi; `204` |
| `POST` | `/logout` | Terautentikasi; membatalkan sesi dan membuat ulang token CSRF; `204` |
| `POST` | `/forgot-password` | Tamu; `email`; mengirim notifikasi reset dan mengembalikan pesan `status` JSON |
| `POST` | `/reset-password` | Tamu; `token`, `email`, `password`, `password_confirmation`; mengembalikan pesan `status` JSON |
| `GET` | `/verify-email/{id}/{hash}` | Terautentikasi, tautan bertanda tangan; dibatasi 6 permintaan/menit; mengalihkan setelah verifikasi |
| `POST` | `/email/verification-notification` | Terautentikasi; dibatasi 6 permintaan/menit; status JSON, atau pengalihan dasbor jika sudah diverifikasi |
| `GET` | `/api/user` | Terautentikasi; mengembalikan pengguna saat ini secara langsung, tanpa pembungkus respons CRUD |

Pendaftaran membatasi nama dan alamat email hingga 255 karakter dan menggunakan aturan kata sandi default Laravel dengan konfirmasi. Pembatasan laju login melacak upaya gagal berdasarkan email yang dinormalisasi dan IP, lalu memblokir upaya berikutnya setelah lima kegagalan sampai pembatas kedaluwarsa.

Endpoint verifikasi tersedia, tetapi `User` tidak mengimplementasikan `MustVerifyEmail`, dan route API tidak menerapkan middleware khusus `verified`. Karena itu, verifikasi email tidak diperlukan untuk akses API, dan pendaftaran tidak otomatis mengirim email verifikasi. Middleware khusus tersebut akan mengembalikan `409` untuk pengguna yang belum diverifikasi dan mengimplementasikan kontrak tersebut. Path pengalihan pengiriman ulang untuk pengguna yang sudah diverifikasi mengarah ke `/dashboard`, yang tidak disediakan backend ini.

## Referensi API

Semua path di bawah relatif terhadap backend. Kirim body permintaan JSON dengan `Content-Type: application/json` dan minta respons JSON dengan `Accept: application/json`.

### Format respons

Pembacaan proyek, pengguna, dan pekerja menggunakan amplop ini; pembuatan proyek atau pengguna mengembalikan struktur yang sama dengan `201`:

```json
{
  "success": true,
  "data": {}
}
```

Daftar menempatkan array di dalam `data`. Kueri daftar proyek dan pengguna mengurutkan yang terbaru lebih dahulu dan melakukan pagination pada 15 catatan; `?page=2` memilih halaman lain, tetapi respons hanya menampilkan item halaman tersebut, tanpa total atau tautan pagination. Daftar pekerja tidak menggunakan pagination.

Pembaruan proyek/pengguna mengembalikan `200` dengan `{"success":true}`. Penugasan pekerja mengembalikan `201` dengan `{"success":true}`. Penghapusan mengembalikan `204` tanpa body. Klien juga harus menangani `401` untuk permintaan API tanpa autentikasi, `403` untuk akses yang ditolak, `404` untuk resource yang tidak ditemukan, `419` untuk pemeriksaan sesi/CSRF yang gagal, dan respons validasi Laravel `422` yang berisi `message` dan `errors`.

Error tidak selalu menggunakan field `success`. Misalnya, proyek yang tidak ditemukan pada endpoint show secara eksplisit mengembalikan `{"success":false,"message":"Project not found"}`. Beberapa permintaan pembaruan/penugasan proyek yang tidak ditemukan mengembalikan `403` selama otorisasi Form Request sebelum mencapai penanganan tidak ditemukan di controller.

### Proyek

| Metode | Path | Izin |
| --- | --- | --- |
| `GET` | `/api/projects` | Terautentikasi; hasil dibatasi seperti dijelaskan di atas |
| `POST` | `/api/projects` | Manajer |
| `GET` | `/api/projects/{project}` | Manajer atau pengguna yang ditugaskan |
| `PUT/PATCH` | `/api/projects/{project}` | Manajer atau pimpinan proyek yang ditugaskan |
| `DELETE` | `/api/projects/{project}` | Manajer atau pimpinan proyek yang ditugaskan |

Contoh payload pembuatan:

```json
{
  "name": "Website redesign",
  "client_name": "Example Client",
  "budget": 15000000,
  "deadline": "2026-12-31 17:00:00",
  "status": "planning"
}
```

| Field | Pembuatan | Pembaruan |
| --- | --- | --- |
| `name` | String wajib | String opsional |
| `client_name` | String wajib | String opsional |
| `budget` | Bilangan bulat wajib | Bilangan bulat opsional |
| `deadline` | Tanggal wajib | Tanggal opsional |
| `status` | Opsional: `planning`, `implementing`, atau `finished`; default ke `planning` | Opsional; nilai yang diizinkan sama |

Pembaruan bersifat parsial untuk PUT dan PATCH. API tidak menetapkan anggaran minimum dan tidak mewajibkan tenggat waktu di masa depan. Tanggal di-cast menjadi datetime, anggaran menjadi bilangan bulat. Tidak ada entitas klien terpisah atau penugasan otomatis pembuat proyek.

### Pengguna

Semua endpoint pengelolaan pengguna memerlukan manajer:

| Metode | Path | Tindakan |
| --- | --- | --- |
| `GET` | `/api/users` | Daftar pengguna |
| `POST` | `/api/users` | Buat pengguna |
| `GET` | `/api/users/{user}` | Baca pengguna |
| `PUT/PATCH` | `/api/users/{user}` | Perbarui sebagian pengguna |
| `DELETE` | `/api/users/{user}` | Hapus pengguna dan cascade keanggotaan proyeknya |

Contoh payload pembuatan:

```json
{
  "name": "Alex User",
  "role": "project_lead",
  "email": "alex@example.com",
  "password": "replace-with-a-strong-password"
}
```

| Field | Pembuatan | Pembaruan |
| --- | --- | --- |
| `name` | String wajib | String opsional |
| `role` | Opsional, nullable; `manager`, `project_lead`, `frontend`, `backend`, atau `ui_ux` | Opsional, nullable; nilai yang diizinkan sama |
| `email` | Email valid dan unik wajib | Email valid dan unik opsional |
| `password` | String wajib, minimal 8 karakter | String opsional, minimal 8 karakter |

Aturan email pembaruan tidak mengecualikan pengguna saat ini, sehingga mengirim ulang email yang tidak berubah gagal dalam validasi keunikan. Hilangkan field tersebut saat mengubah field lain. Hilangkan kata sandi untuk mempertahankannya; kata sandi yang secara eksplisit kosong gagal dalam validasi API. Kata sandi di-hash oleh model dan disembunyikan dari respons, bersama dengan token pengingat.

### Pekerja proyek

| Metode | Path | Izin dan perilaku |
| --- | --- | --- |
| `GET` | `/api/projects/{project}/workers` | Manajer atau pengguna yang ditugaskan; mengembalikan pengguna dengan data keanggotaan di bawah `pivot` |
| `POST` | `/api/projects/{project}/workers` | Manajer atau pimpinan proyek yang ditugaskan; melampirkan pengguna atau memperbarui keanggotaan yang sudah ada |
| `DELETE` | `/api/projects/{project}/workers/{worker}` | Manajer atau pimpinan proyek yang ditugaskan; melepaskan pengguna tanpa menghapus akun |

Contoh payload penugasan:

```json
{
  "user_id": 1,
  "jobdesk": "Coordinate delivery and review work",
  "is_project_lead": true
}
```

`user_id` harus berupa ID bilangan bulat pengguna yang sudah ada. ID proyek berasal dari route dan harus ada; klien tidak perlu mengirim `project_id`. `jobdesk` adalah string nullable opsional, dan `is_project_lead` adalah boolean opsional dengan default `false`.

POST menggunakan `syncWithoutDetaching`, sehingga mempertahankan pekerja lain dan memperbarui keanggotaan yang sudah ada, bukan membuat duplikat. Nilai `jobdesk` dan `is_project_lead` yang dihilangkan disimpan sebagai `null` dan `false`, termasuk saat memperbarui penugasan yang sudah ada. Sertakan kedua field saat mempertahankan nilai sebelumnya. `{worker}` adalah ID pengguna, bukan ID baris pivot; melepaskan keanggotaan yang tidak ada tetap berhasil dengan `204`.

## Model data

| Tabel | Data tersimpan dan relasi |
| --- | --- |
| `users` | ID, nama, peran nullable, email unik, timestamp verifikasi email nullable, kata sandi, token pengingat, timestamp pembuatan/pembaruan |
| `projects` | ID, nama, nama klien, anggaran bilangan bulat, status dengan default `planning`, timestamp tenggat waktu, timestamp pembuatan/pembaruan |
| `project_user` | ID, foreign key proyek/pengguna, penanda pimpinan dengan default false, deskripsi pekerjaan nullable, timestamp pembuatan/pembaruan; pasangan proyek/pengguna unik |
| `password_reset_tokens` | Token reset kata sandi berbasis email dan waktu pembuatan |
| `sessions` | Payload sesi berbasis basis data dan metadata aktivitas |
| `cache`, `cache_locks` | Penyimpanan cache dan lock berbasis basis data |
| `jobs`, `job_batches`, `failed_jobs` | Infrastruktur antrean basis data |
| `personal_access_tokens` | Migrasi penyimpanan token Sanctum; tidak ada alur penerbitan token yang diimplementasikan |

`Project::workers()` dan `User::projects()` membentuk relasi many-to-many melalui `project_user` dan mengekspos `jobdesk` serta `is_project_lead` pada pivot. Menghapus proyek atau pengguna akan melakukan cascade pada baris keanggotaannya. Kedua model tidak menggunakan soft delete, sehingga penghapusan aplikasi bersifat permanen.

Migrasi keanggotaan menyertakan timestamp, tetapi relasi tidak memanggil `withTimestamps()`, sehingga operasi attach/sync saat ini tidak memeliharanya secara otomatis. Model `ProjectUser` mandiri tidak digunakan oleh layanan penugasan dan tidak mengganti nama tabel yang diturunkan menjadi `project_user`; operasi keanggotaan menggunakan relasi tersebut.

## Struktur kode

| Lokasi | Tanggung jawab |
| --- | --- |
| `app/Http/Controllers` | Endpoint JSON proyek, pengguna, dan pekerja; controller memanggil layanan dan mengotorisasi operasi |
| `app/Http/Controllers/Auth` | Respons pendaftaran, login/logout, reset kata sandi, dan verifikasi |
| `app/Http/Requests` | Validasi API dan otorisasi permintaan; validasi login dan pembatasan laju |
| `app/Http/Middleware` | Middleware verifikasi email berorientasi JSON khusus |
| `app/Services` | Persistensi proyek/pengguna, cakupan daftar proyek, serta operasi attach/detach pekerja |
| `app/Models` | Atribut Eloquent, cast, relasi, dan helper peran |
| `app/Policies` | Aturan otorisasi proyek dan pengguna |
| `app/Filament/Resources` | Halaman proyek/pengguna, skema formulir, skema detail, tabel, dan pengelola relasi pekerja |
| `app/Filament/Widgets` | Lima widget statistik, grafik, dan tabel dasbor |
| `app/Providers` | Pembuatan URL HTTPS paksa, kustomisasi URL reset kata sandi, dan pendaftaran panel Filament |
| `bootstrap/app.php` | Pendaftaran route, route kesehatan, middleware API stateful, alias `verified`, dan rendering exception JSON untuk path API |
| `routes/api.php` | Route resource API terautentikasi |
| `routes/auth.php`, `routes/web.php` | Route autentikasi sesi dan respons versi root |
| `routes/console.php` | Perintah `inspire` default; tidak ada jadwal aplikasi yang didefinisikan |
| `config` | Pengaturan basis data, auth/session, CORS, Sanctum, mail, cache/queue, filesystem, logging, dan layanan |
| `database/migrations` | Tabel aplikasi dan infrastruktur Laravel |
| `database/factories`, `database/seeders` | Data pengujian/pengembangan; factory proyek/pengguna, factory penugasan kosong, dan seeder satu pengguna |
| `resources/views` | Direktori placeholder; tidak ada halaman frontend khusus |
| `tests/Feature`, `tests/Unit` | Pengujian Pest |

API mengembalikan JSON Eloquent melalui controller, bukan melalui class API Resource, dan tidak memiliki prefiks route berversi. Resource Filament menggunakan Eloquent secara langsung, bukan layanan API.

## Pengujian dan pemeliharaan

Pengujian fitur menggunakan `RefreshDatabase`, basis data SQLite in-memory, sesi/cache/mail berbasis array, dan antrean sinkron seperti yang dikonfigurasi dalam [phpunit.xml](phpunit.xml) dan [tests/Pest.php](tests/Pest.php). Pengujian yang ada mencakup CRUD proyek/pengguna, peran pengguna nullable, penugasan/penghapusan pekerja, kebijakan manajer/pimpinan/tim, pendaftaran, autentikasi, reset kata sandi, dan verifikasi email bertanda tangan. Beberapa file pengujian contoh hanya memeriksa route root; tidak ada pengujian interaksi Filament khusus.

Jalankan seluruh suite:

```bash
php artisan test --compact
```

Jalankan file yang terfokus secara langsung, termasuk ketika executable vendor tidak memiliki izin eksekusi:

```bash
php vendor/bin/pest --compact tests/Feature/AuthorizationTest.php
```

`composer run test` menghapus cache konfigurasi sebelum memanggil perintah pengujian Artisan. Jangan menambahkan `--no-interaction` ke `php artisan test`; perintah ini meneruskannya ke test runner, yang tidak mendukung opsi tersebut.

Perintah pemeliharaan yang berguna:

```bash
# Memeriksa route dan proses pengembangan.
php artisan route:list --no-interaction
php artisan dev:list --no-interaction

# Menerapkan migrasi atau menghapus cache framework yang dibuat.
php artisan migrate --no-interaction
php artisan optimize:clear --no-interaction

# Mempublikasikan ulang aset Filament bila diperlukan.
php artisan filament:assets --no-interaction

# Memproses job yang diantrikan saat menggunakan koneksi antrean.
php artisan queue:work --no-interaction

# Memformat file PHP yang diubah.
php vendor/bin/pint --dirty --format agent
```

Mailer log default menulis notifikasi ke log aplikasi, biasanya `storage/logs/laravel.log`. Sesi dan cache basis data memerlukan migrasi sebelum autentikasi berfungsi.

## Keterbatasan saat ini

Berikut adalah detail implementasi yang sudah ada dan perlu diperhatikan saat integrasi atau deployment:

- Akses panel produksi belum lengkap: `User` tidak mengimplementasikan kontrak `FilamentUser` Filament atau `canAccessPanel()`. Filament menolak akses panel di luar lingkungan `local` untuk model ini.
- API membatasi daftar proyek berdasarkan penugasan, sedangkan daftar proyek admin dan semua widget dasbor mengambil semua proyek. Tidak ada aturan akses panel khusus yang membatasi login hanya untuk manajer di lingkungan lokal.
- Label dasbor tidak menerapkan filter aktif/mendatang atau melacak pendapatan yang terkumpul. Perhitungan persisnya didokumentasikan di atas.
- Verifikasi pada praktiknya opsional. Konfigurasi pengalihan frontend belum lengkap, dan pengalihan notifikasi untuk pengguna yang sudah diverifikasi mengarah ke path backend yang tidak ada.
- Pembuatan URL HTTPS tidak bersyarat, termasuk dalam pengembangan lokal.
- Validasi API dan admin berbeda: field status admin berupa teks bebas dan field peran menggunakan saran, bukan aturan nilai yang diizinkan API. Anggaran API tidak memiliki batas nonnegatif, dan email yang tidak berubah gagal dalam validasi keunikan pembaruan pengguna.
- Tidak ada endpoint API untuk menerbitkan token, mengelola peran secara terpisah, mengedit keanggotaan dengan PATCH, mengunggah file, atau mengelola catatan tugas/checklist terpisah. Detail keanggotaan diperbarui melalui endpoint POST pekerja.
- Tidak ada penagihan, pengumpulan pembayaran, pengingat tenggat waktu otomatis, atau job terjadwal khusus aplikasi yang diimplementasikan. Entri konfigurasi penyimpanan dan layanan eksternal opsional tidak berarti fitur produk terkait tersedia.
- `composer run setup` references a missing JavaScript manifest. Use the manual PHP/Filament setup until a frontend build is added.

## Lisensi

`composer.json` menyatakan lisensi proyek sebagai MIT. Repositori ini saat ini tidak memiliki file lisensi mandiri.
