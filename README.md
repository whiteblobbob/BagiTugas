# BagiTugas

BagiTugas adalah aplikasi Laravel untuk mengelola proyek klien, anggaran, tenggat waktu, milestone, penugasan peran pada proyek, serta tugas beserta alur review-nya. Aplikasi menyediakan panel admin Filament dan JSON API untuk klien terpisah. Repositori ini juga menyertakan kontainer Docker dan pipeline GitHub Actions untuk menguji, membangun image, dan men-deploy aplikasi.

README ini menjelaskan perilaku implementasi saat ini. Perbedaan antara panel admin dan API, aturan otorisasi, serta celah yang diketahui dicatat secara eksplisit.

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
- [Docker dan deployment](#docker-dan-deployment)
- [Keterbatasan saat ini](#keterbatasan-saat-ini)
- [Lisensi](#lisensi)

## Fitur dan alur kerja

- Pengguna masuk ke panel Filament dengan email dan kata sandi. Tidak ada pendaftaran mandiri; akun dibuat oleh Tech Support atau Manager melalui panel atau API.
- Setiap pengguna memiliki peran sistem (`TECH_SUPPORT`, `MANAGER`, `PROJECT_LEAD`, `USER`, atau kosong) yang menentukan haknya. Peran proyek, seperti `Frontend Developer`, disimpan terpisah di tabel `roles` dan ditautkan ke pengguna, keanggotaan proyek, serta penugasan milestone.
- Proyek mencatat nama, klien, anggaran bilangan bulat, tenggat waktu, status (`PLANNING`, `IN_PROGRESS`, `FINISHED`), deskripsi opsional, dan pimpinan proyek opsional.
- Pengguna ditambahkan ke proyek melalui relasi pekerja beserta peran proyeknya. Tidak ada penanda pimpinan pada baris keanggotaan; pimpinan proyek disimpan di `projects.project_lead_id`.
- Setiap proyek dapat memiliki tautan, milestone, dan komentar milestone. Milestone dapat memiliki penugasan peran (`milestone_user`): satu peran pada satu milestone diisi satu anggota proyek dengan peran yang sama di proyek.
- Tugas melekat pada penugasan milestone dan memiliki status `TODO`, `IN_PROGRESS`, `IN_REVIEW`, atau `FINISHED`. Anggota hanya melihat tugas milik penugasannya; Manager, Tech Support, dan pimpinan proyek melihat semua peran. Tugas dan milestone memiliki utas komentar.
- Alur review tugas berjalan di dalam utas komentar panel: pemilik/editor mengajukan review (`IN_REVIEW`), lalu Manager, Tech Support, atau pimpinan proyek proyek tersebut menerima (`FINISHED`) atau menolak (`IN_PROGRESS`). Hanya pihak berwenang itu yang dapat menetapkan status `FINISHED`, baik lewat panel maupun API.
- Endpoint API memakai ID ULID, respons `{ "success": true, "data": ... }`, dan otorisasi policy. API tidak menerbitkan token; autentikasi mengandalkan sesi panel.

## Stack dan persyaratan

| Komponen | Versi atau tujuan |
| --- | --- |
| PHP | Runtime 8.5 (digunakan di Docker dan CI); `composer.json` mendeklarasikan `^8.3`, dependensi terkunci memerlukan versi yang lebih baru |
| Laravel | 13.x (`laravel/framework` `^13.17`) |
| Filament | 5.x (`filament/filament` `^5.0`) dengan `filafly/filament-lucide-icons` |
| Laravel Sanctum | 4.x; middleware stateful untuk API |
| Laravel Trend | `flowframe/laravel-trend` `^0.5.0`; grafik bulanan |
| Pest | `pestphp/pest` `^5.1`; pengujian |
| Laravel Pint | Pemformatan PHP |
| Laravel Boost / Pail / Pao / Tinker | Alat pengembangan |
| Composer | Instalasi dependensi PHP |
| Basis data | SQLite secara default; PostgreSQL dipakai di `compose.prod.yaml`; konfigurasi MySQL/MariaDB/SQL Server juga tersedia |
| Docker | Opsional, untuk deployment (`Dockerfile`, `docker/`, `compose.prod.yaml`) |

Tidak ada `package.json` atau build JavaScript dalam repositori. Aset panel disediakan paket Filament. Karena itu skrip `composer run setup` yang memanggil `npm install` dan `npm run build` tidak dapat dijalankan apa adanya.

## Penyiapan lokal

Dari root repositori:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Panel admin tersedia di `http://localhost:8000/` dengan halaman login `/login`. Seeder membuat empat pengguna: satu Tech Support, satu Manager, satu Project Lead, dan satu User, beserta satu peran, satu proyek, satu keanggotaan proyek, dan satu tautan. Lihat `database/seeders/DatabaseSeeder.php` untuk data contoh. Kata sandi akun hasil factory adalah `password`.

Untuk pengembangan, `composer run dev` menjalankan `php artisan dev` (Pao). Perintah individual seperti `php artisan migrate`, `php artisan test`, dan `php artisan dev:list` dapat dijalankan langsung.

## Konfigurasi

`.env.example` memakai SQLite, sesi/cache/antrean berbasis basis data, dan mailer log. Nilai penting:

| Variabel | Default dan fungsi |
| --- | --- |
| `APP_NAME` | Default `Laravel`; merek panel diatur terpisah menjadi `BagiTugas` di `AdminPanelProvider` |
| `APP_ENV`, `APP_DEBUG`, `APP_URL`, `APP_KEY` | Lingkungan, detail error, URL dasar, dan kunci enkripsi |
| `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `APP_FAKER_LOCALE` | Default `en`, `en`, `en_US`; zona waktu aplikasi `UTC` di `config/app.php` |
| `DB_CONNECTION` | `sqlite`; file default `database/database.sqlite` |
| `DB_DATABASE` | Path SQLite absolut opsional, atau nama basis data untuk driver lain |
| `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_URL` | Koneksi basis data eksternal |
| `FRONTEND_URL` | Origin CORS yang diizinkan; default `http://localhost:3000` di `config/cors.php`; tidak ada di `.env.example`; CORS mengizinkan kredensial |
| `SANCTUM_STATEFUL_DOMAINS` | Host frontend yang dipisahkan koma yang dianggap stateful oleh Sanctum; default `config/sanctum.php` |
| `SESSION_DRIVER`, `SESSION_LIFETIME` | `database`, 120 menit |
| `SESSION_DOMAIN`, `SESSION_SECURE_COOKIE`, `SESSION_SAME_SITE` | Pengaturan cookie sesi |
| `CACHE_STORE`, `QUEUE_CONNECTION` | Default `database`; migrasi membuat tabel pendukung |
| `MAIL_*` | Default log; notifikasi ditulis ke `storage/logs/laravel.log` |

## Peran dan izin

Ada dua konsep peran yang berbeda:

- `users.system_role`: peran sistem untuk otorisasi (`TECH_SUPPORT`, `MANAGER`, `PROJECT_LEAD`, `USER`, atau `null`).
- `roles` dan relasi `role_user` / `project_user.role_id` / `milestone_user.role_id`: nama peran bebas, misalnya `Frontend Developer`, untuk penugasan proyek dan milestone.

Ringkasan policy saat ini:

| Aksi | Tech Support | Manager | Project Lead | User / lainnya |
| --- | --- | --- | --- | --- |
| Daftar proyek API | Semua | Semua | Semua | Hanya proyek yang ditugaskan |
| Lihat proyek API | Ya | Ya | Ya (semua proyek; lihat keterbatasan) | Hanya proyek yang ditugaskan |
| Buat proyek | Ya | Ya | Tidak | Tidak |
| Ubah/hapus proyek | Ya | Ya | Hanya proyek dengan `project_lead_id` dirinya | Tidak |
| Kelola pekerja/tautan proyek | Ya | Ya | Hanya proyek dengan `project_lead_id` dirinya | Tidak |
| Kelola akun pengguna | Semua akun | Hanya akun non-Tech Support/non-Manager | Tidak | Hanya profil sendiri untuk lihat/ubah |
| Kelola milestone | Ya | Ya | Hanya proyek dengan `project_lead_id` dirinya | Hanya lihat jika anggota proyek |
| Lihat tugas | Ya | Ya | Hanya proyeknya (semua peran) | Hanya tugas milik penugasan sendiri |
| Buat/ubah tugas | Ya | Ya | Hanya proyeknya | Hanya tugas milik penugasan sendiri |
| Review tugas (`accept`/`reject`) | Ya | Ya | Hanya proyeknya | Tidak |
| Ubah status ke `FINISHED` | Ya | Ya | Hanya proyeknya | Ditolak validasi |
| Hapus tugas | Ya | Ya | Hanya proyeknya | Tidak |
| Komentar milestone | Ya | Ya | Hanya proyeknya | Hanya lihat jika anggota proyek; tidak bisa membuat |
| Komentar tugas | Ya | Ya | Hanya proyeknya | Hanya komentar pada tugas miliknya; hapus hanya oleh pihak berwenang |

Catatan:

- Manager tidak dapat melihat, mengubah, menghapus, atau memberikan peran `TECH_SUPPORT`/`MANAGER` kepada akun lain. Aturan ini diterapkan di policy dan divalidasi di `UserStoreRequest`/`UserUpdateRequest`.
- `PROJECT_LEAD` hanya berwenang atas proyek yang `project_lead_id`-nya menunjuk dirinya. Pengecualiannya ada di `ProjectPolicy::view`, yang mengizinkan semua `PROJECT_LEAD` melihat proyek mana pun lewat ID (lihat Keterbatasan).
- Resource `Roles` di panel tidak memiliki policy khusus, sehingga semua pengguna panel yang terautentikasi dapat mengelolanya.

## Panel admin dan dasbor

Panel memakai ID `admin`, path `/`, merek `BagiTugas`, font Plus Jakarta Sans, warna utama `#3B82F6`, dan ikon Lucide. Semua pengguna yang berhasil login dapat mengakses panel; pembatasan dilakukan oleh policy resource dan aksi.

Resource yang terdaftar:

- **Projects** — formulir berisi nama, klien, anggaran (numerik), pimpinan proyek (opsional), status (`PLANNING`, `IN_PROGRESS`, `FINISHED`), deskripsi, dan tenggat waktu. Tabel mencari nama, menampilkan pimpinan dan status, serta aksi lihat/edit/hapus massal. Halaman detail memiliki dua relation manager:
  - **Users** (relasi `workers`): buat/lampirkan/ubah/lepas pengguna proyek dengan kolom peran proyek, termasuk aksi massal.
  - **Responsibility Matrix** (relasi `milestones`): baris milestone dengan kolom pilih inline per peran proyek; mengisi sel membuat atau memperbarui `milestone_user`, mengosongkannya menghapus penugasan.
- **Users** — formulir nama, `system_role` (input teks dengan datalist empat peran sistem), email, kata sandi (wajib saat membuat, dikosongkan saat edit bila tidak diubah), multi-pilih proyek, dan multi-pilih `roles`. Tabel menampilkan nama, peran sistem, badge peran, dan proyek.
- **Roles** — CRUD nama peran.
- **Milestones** — formulir proyek, nama, dan toggle `is_finished`; halaman detail memiliki relation manager **Tasks** yang dikelompokkan berdasarkan peran milestone. Anggota biasa hanya melihat tugas perannya sendiri dan dapat menambah tugas untuk penugasan perannya; Manager/Tech Support/pimpinan proyek melihat dan mengelola semua peran.
- **Milestone Tasks** — formulir penugasan milestone (pada pembuatan), nama, dan status; opsi `FINISHED` disembunyikan bagi pengguna yang tidak berwenang. Halaman detail menampilkan peran, penerima tugas, status berwarna, waktu, serta utas komentar dengan tombol **Request review**, **Accept**, dan **Reject** sesuai status dan policy.

Widget dasbor:

| Widget | Perhitungan sebenarnya |
| --- | --- |
| Active Projects | `Project::count()` — semua proyek, termasuk `FINISHED` |
| Income | `Project::sum('budget')`, diformat `Rp` dengan `Number::abbreviate(..., 2)` |
| Project Monthly Chart | Grafik garis jumlah proyek per bulan `created_at` pada tahun kalender berjalan |
| Income Monthly Chart | Grafik garis jumlah anggaran proyek per bulan `created_at` pada tahun kalender berjalan |
| Upcoming Projects | Tabel semua proyek; kolom nama/klien/status dapat dicari, `deadline` dapat diurutkan; tidak ada filter proyek mendatang |

Nilai "Income" adalah total anggaran proyek, bukan pendapatan yang telah diterima; aplikasi tidak memiliki tabel faktur, pembayaran, atau pengeluaran.

## Autentikasi

- Panel Filament memakai autentikasi sesi standar Laravel (`web` guard) dengan halaman login di `/login`. `User::canAccessPanel()` selalu mengembalikan `true`.
- Tidak ada route pendaftaran, lupa/reset kata sandi, verifikasi email, atau logout API. `routes/web.php` kosong, dan `User` tidak mengimplementasikan `MustVerifyEmail` maupun `HasApiTokens`. Kolom `email_verified_at` ada di skema tetapi tidak dipakai alur aplikasi.
- Semua route `/api` berada di middleware `auth:sanctum`, dan `bootstrap/app.php` menambahkan `EnsureFrontendRequestsAreStateful` di awal middleware API. Karena tidak ada route login API atau penerbitan token, klien API harus memakai cookie sesi yang dibuat oleh login panel (`/login`). Permintaan dari origin frontend memerlukan `SANCTUM_STATEFUL_DOMAINS` yang cocok, kredensial CORS (`FRONTEND_URL`), dan penanganan CSRF Laravel.
- `GET /api/user` mengembalikan pengguna yang sedang login tanpa pembungkus `success`/`data`.
- Route kesehatan tersedia di `/up`.

## Referensi API

Semua path di bawah relatif terhadap `/api`. Kirim `Accept: application/json` dan, untuk permintaan yang mengubah data, `Content-Type: application/json` serta token CSRF sesi. Respons sukses berbentuk `{ "success": true, "data": ... }`; pembaruan mengembalikan `{ "success": true }`; penghapusan mengembalikan `204`. Pelanggaran otorisasi mengembalikan `403`, data yang tidak ditemukan `404`, dan validasi gagal `422`.

### Proyek

| Metode | Path | Keterangan |
| --- | --- | --- |
| `GET` | `/projects` | 15 item terbaru (`latest()`), hanya item (tanpa metadata halaman); pengguna biasa hanya menerima proyek yang ditugaskan |
| `POST` | `/projects` | `name`, `client_name` (wajib), `budget` (integer), `deadline` (tanggal); opsional `description`, `project_lead_id` (harus ada di `users`), `status` (`PLANNING`/`IN_PROGRESS`/`FINISHED`) |
| `GET` | `/projects/{project}` | Detail proyek |
| `PUT`/`PATCH` | `/projects/{project}` | Semua field opsional dengan aturan yang sama |
| `DELETE` | `/projects/{project}` | Menghapus proyek; keanggotaan, tautan, dan milestone ikut terhapus (cascade) |

### Pengguna

| Metode | Path | Keterangan |
| --- | --- | --- |
| `GET` | `/users` | 15 item terbaru; hanya Tech Support/Manager |
| `POST` | `/users` | `name`, `email` (huruf kecil, unik), `password` (minimal 8); `system_role` opsional salah satu `TECH_SUPPORT`, `MANAGER`, `PROJECT_LEAD`, `USER`; Manager tidak boleh membuat Tech Support/Manager |
| `GET` | `/users/{user}` | Detail; Tech Support, Manager (target non-Tech Support/Manager), atau diri sendiri |
| `PUT`/`PATCH` | `/users/{user}` | Field opsional; `system_role` hanya dapat diubah Tech Support/Manager; Manager tetap tidak boleh menetapkan Tech Support/Manager; validasi email unik tidak mengecualikan record sendiri |
| `DELETE` | `/users/{user}` | Tech Support, atau Manager untuk akun non-Tech Support/Manager |

Kata sandi tidak memerlukan konfirmasi di API, hanya minimal 8 karakter.

### Pekerja, tautan, milestone, tugas, dan komentar

| Metode | Path | Keterangan |
| --- | --- | --- |
| `GET` | `/projects/{project}/workers` | Daftar pekerja proyek |
| `POST` | `/projects/{project}/workers` | `user_id` wajib, `role_id` opsional; `project_id` diisi dari route; `syncWithoutDetaching` memperbarui peran bila sudah terdaftar |
| `DELETE` | `/projects/{project}/workers/{worker}` | `{worker}` adalah ID pengguna; melepas keanggotaan (204) |
| `GET` | `/projects/{project}/links` | Daftar tautan |
| `POST` | `/projects/{project}/links` | `link` wajib, string maksimal 2048 |
| `DELETE` | `/projects/{project}/links/{link}` | Hapus tautan (204) |
| `GET` | `/projects/{project}/milestones` | Daftar milestone proyek |
| `POST` | `/projects/{project}/milestones` | `name` wajib; `is_finished` opsional boolean |
| `GET`/`PUT`/`PATCH`/`DELETE` | `/projects/{project}/milestones/{milestone}` | CRUD; aturan field sama, semua opsional saat update |
| `GET` | `/projects/{project}/milestones/{milestone}/comments` | Daftar komentar milestone beserta `user` |
| `POST` | `/projects/{project}/milestones/{milestone}/comments` | `text` wajib; hanya Tech Support, Manager, atau pimpinan proyek |
| `DELETE` | `/projects/{project}/milestones/{milestone}/comments/{comment}` | Hapus komentar (204) |
| `GET` | `/projects/{project}/milestones/{milestone}/tasks` | Daftar tugas berdasarkan penugasan milestone |
| `POST` | `/projects/{project}/milestones/{milestone}/tasks` | `milestone_user_id` (wajib, ada di `milestone_user`), `name` (wajib, maks 255), `status` opsional (`TODO`, `IN_PROGRESS`, `IN_REVIEW`, `FINISHED`, default `TODO`); anggota hanya untuk penugasan sendiri dan tidak boleh `FINISHED` |
| `GET`/`PUT`/`PATCH`/`DELETE` | `/projects/{project}/milestones/{milestone}/tasks/{task}` | Lihat/ubah/hapus; update hanya `name`/`status` opsional; `FINISHED` hanya untuk pihak berwenang |
| `GET` | `/projects/{project}/milestones/{milestone}/tasks/{task}/comments` | Daftar komentar tugas |
| `POST` | `/projects/{project}/milestones/{milestone}/tasks/{task}/comments` | `text` wajib; pihak berwenang atau pemilik penugasan tugas |
| `DELETE` | `/projects/{project}/milestones/{milestone}/tasks/{task}/comments/{comment}` | Hapus komentar (204); hanya pihak berwenang |

Aksi review (`requestReview`, `accept`, `reject`) hanya tersedia melalui komponen Livewire panel, tidak melalui API.

## Model data

Semua model aplikasi memakai ULID sebagai primary key dan tidak memakai soft delete.

| Tabel | Kolom dan relasi |
| --- | --- |
| `users` | `id`, `name`, `system_role` nullable, `email` unik, `email_verified_at` nullable, `password`, `remember_token`, timestamp |
| `roles` | `id`, `name`; tanpa timestamp |
| `role_user` | `user_id`, `role_id`; unik per pasangan, cascade saat dihapus |
| `projects` | `id`, `project_lead_id` nullable (`nullOnDelete`), `name`, `description` nullable, `client_name`, `budget` integer, `status` default `PLANNING`, `deadline`, timestamp |
| `project_user` | `id`, `project_id`, `user_id`, `role_id` nullable (`nullOnDelete`), timestamp; unik `(project_id, user_id)`; pivot model `ProjectUser` |
| `link_projects` | `id`, `project_id` (cascade), `link`; tanpa timestamp |
| `milestones` | `id`, `project_id` (cascade), `name`, `is_finished` boolean default false; tanpa timestamp |
| `milestone_user` | `id`, `milestone_id` (cascade), `project_user_id` (cascade ke `project_user`), `role_id` (cascade); unik `(milestone_id, role_id)` |
| `milestone_tasks` | `id`, `milestone_user_id` (cascade), `name`, `status` default `TODO`, timestamp |
| `milestone_comments` | `id`, `milestone_id` (cascade), `user_id` (FK), `text`, timestamp |
| `milestone_task_comments` | `id`, `milestone_task_id` (cascade), `user_id` (FK), `text`, timestamp |
| `personal_access_tokens` | Tabel migrasi Sanctum; tidak ada alur penerbitan token |
| `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` | Infrastruktur Laravel |

Catatan: `project_user` menyertakan kolom timestamp, tetapi relasi tidak memanggil `withTimestamps()`, sehingga operasi attach/sync tidak mengisinya otomatis. `user_id` pada tabel komentar memakai FK tanpa cascade; menghapus pengguna yang memiliki komentar akan ditolak basis data. Menghapus peran proyek akan men-null-kan `project_user.role_id`, tetapi menghapus peran yang dipakai di `milestone_user` atau `role_user` akan menghapus baris penugasan/keanggotaan terkait.

## Struktur kode

| Lokasi | Tanggung jawab |
| --- | --- |
| `app/Filament/Resources/Projects` | Resource proyek, formulir/tabel/detail, `UsersRelationManager` (pekerja proyek), dan `ResponsibilityMatrixRelationManager` (penugasan milestone per peran) |
| `app/Filament/Resources/Users`, `Roles` | Resource akun pengguna dan peran proyek |
| `app/Filament/Resources/Milestones` | Resource milestone dan `MilestoneTasksRelationManager` |
| `app/Filament/Resources/MilestoneTasks` | Resource tugas, infolist dengan utas komentar, dan penyembunyian opsi `FINISHED` |
| `app/Filament/Widgets` | `ActiveProjectsOverview`, `IncomeOverview`, `ProjectMonthlyChart`, `IncomeMonthlyChart`, `UpcomingProjects` |
| `app/Livewire/CommentThread.php` | Komponen utas komentar milestone/tugas, pengajuan review, accept/reject |
| `resources/views/livewire`, `resources/views/filament/infolists` | Tampilan Blade komponen komentar |
| `app/Http/Controllers` | Controller JSON untuk proyek, pengguna, pekerja, tautan, milestone, tugas, dan komentar |
| `app/Http/Requests` | Validasi dan otorisasi FormRequest; aturan status `FINISHED` dan pembatasan peran Manager |
| `app/Models` | Model Eloquent, cast, relasi, helper peran (`isTechSupport`, `isManager`, `isProjectLead`, `isUser`, `isProjectLeadFor`) |
| `app/Policies` | Policy proyek, pengguna, milestone, tugas, komentar milestone, komentar tugas |
| `app/Services` | `ProjectService`, `UserService`, `ProjectUserService` |
| `app/Providers/Filament/AdminPanelProvider.php` | Konfigurasi panel admin dan widget |
| `bootstrap/app.php` | Routing, middleware stateful Sanctum, health check `/up`, rendering exception JSON untuk path API |
| `routes/api.php` | Seluruh route API terautentikasi |
| `routes/web.php`, `routes/console.php` | Route web kosong; perintah konsol `inspire` |
| `config` | Konfigurasi aplikasi, auth, CORS, Sanctum, sesi, cache/antrean, mail, logging |
| `database/migrations`, `factories`, `seeders` | Skema, factory seluruh model, dan seeder contoh |
| `tests/Feature`, `tests/Unit` | Pengujian Pest |
| `diagrams` | Diagram draw.io (use case beserta spesifikasi, activity, sequence, class) |
| `screenshots/README.md` | Dokumentasi deskripsi dan penjelasan gambar fitur SKPL |

API mengembalikan model Eloquent langsung, bukan API Resource, dan tidak memakai versi route. Panel Filament memakai Eloquent langsung, bukan service API.

## Pengujian dan pemeliharaan

Pengujian fitur memakai `RefreshDatabase`, SQLite in-memory, serta array driver untuk sesi/cache/mail sesuai `phpunit.xml` dan `tests/Pest.php`. Cakupannya meliputi CRUD proyek/pengguna, penugasan pekerja dan tautan, kebijakan peran, milestone, tugas, komentar, alur review tugas, responsibility matrix, resource Filament, dan seeder.

Jalankan seluruh suite:

```bash
php artisan test --compact
```

Jalankan file tertentu:

```bash
php vendor/bin/pest --compact tests/Feature/AuthorizationTest.php
```

Perintah pemeliharaan:

```bash
# Daftar route dan proses pengembangan.
php artisan route:list --no-interaction
php artisan dev:list --no-interaction

# Migrasi dan pembersihan cache.
php artisan migrate --force --no-interaction
php artisan optimize:clear --no-interaction

# Publikasi ulang aset Filament bila diperlukan.
php artisan filament:assets --no-interaction

# Format file PHP yang berubah.
php vendor/bin/pint --dirty --format agent
```

## Docker dan deployment

`Dockerfile` membangun image berbasis `php:8.5-fpm-alpine` berisi Nginx, Supervisor, ekstensi `intl`, `zip`, dan `pdo_pgsql`, serta dependensi Composer produksi (`--no-dev`). `docker/supervisord.conf` menjalankan PHP-FPM dan Nginx; `docker/nginx.conf` melayani dari `public/` pada port 80. Saat kontainer mulai, `docker/entrypoint.sh` menjalankan `storage:link`, `migrate --force`, `optimize`, dan `filament:optimize` sebelum menyalakan Supervisor.

`compose.prod.yaml` mendefinisikan dua layanan:

- `app`: image `${DOCKER_IMAGE:-whiteblobbob/bagitugas:latest}`, membaca variabel dari `.env`, memetakan `127.0.0.1:8080:80`, volume `storage` ke `/var/www/html/storage/app`, dan healthcheck ke `/up`. Layanan menunggu basis data sehat.
- `db`: `postgres:17-alpine` dengan database, pengguna, dan kata sandi dari `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, serta volume `pgdata`.

Contoh menjalankan di server:

```bash
# Siapkan .env berisi minimal APP_KEY, APP_ENV=production, APP_DEBUG=false,
# APP_URL, DB_CONNECTION=pgsql, DB_HOST=db, DB_DATABASE, DB_USERNAME, DB_PASSWORD.
docker compose -f compose.prod.yaml pull
docker compose -f compose.prod.yaml up -d --remove-orphans
```

Pipeline `.github/workflows/deploy.yml` berjalan pada setiap push ke `main`:

1. **test** — memasang PHP 8.5, Composer, dan ekstensi yang dibutuhkan, lalu menjalankan `php artisan test --compact`.
2. **build** — membangun image dan mendorongnya ke Docker Hub dengan tag `latest` dan `sha-<hash>`; image dipakai bersama antara `app` dan nilai default `DOCKER_IMAGE`.
3. **deploy** — menyalin `compose.prod.yaml` ke server lewat SCP, lalu menjalankan `docker compose pull`, `up -d --remove-orphans`, dan `docker image prune -f` lewat SSH.

Secret yang diperlukan: `DOCKERHUB_USERNAME`, `DOCKERHUB_TOKEN`, `SSH_HOST`, `SSH_USER`, `SSH_PASSWORD`, serta opsional `SSH_PORT` (default 22). Variabel repositori opsional `DEPLOY_PATH` (default `/opt/bagitugas`). File `.env` di server tidak diunggah pipeline dan harus sudah ada di direktori deploy. Jika username Docker Hub berbeda dari `whiteblobbob`, set `DOCKER_IMAGE` di `.env` server agar Compose menarik image yang benar. Pipeline memakai `DB_*` dari `.env` server; `DB_HOST` harus `db` agar sesuai nama layanan Compose.

## Keterbatasan saat ini

- Tidak ada pendaftaran publik, lupa/reset kata sandi, verifikasi email, maupun route login/logout API. Klien API harus berbagi sesi dengan panel.
- `GET /api/projects` dan `GET /api/users` mengembalikan 15 item terbaru tanpa metadata paginasi dan tanpa parameter halaman.
- `ProjectPolicy::view` mengizinkan semua pengguna `PROJECT_LEAD` melihat proyek mana pun lewat ID, sementara daftar proyek API dibatasi ke proyek yang ditugaskan. Ini inkonsistensi otorisasi yang perlu diperbaiki bila isolasi proyek dikehendaki.
- Daftar resource proyek/milestone/tugas di panel tidak dibatasi ke proyek pengguna; pembatasan baru terjadi pada aksi dan relasi tertentu.
- Resource `Roles` tidak memiliki policy, sehingga semua pengguna panel dapat mengelolanya.
- `UserUpdateRequest` memvalidasi email unik tanpa mengabaikan record yang sedang diedit, sehingga menyimpan email yang sama dapat gagal validasi.
- Anggaran berupa integer tanpa mata uang atau desimal; "Income" adalah jumlah anggaran, bukan pendapatan aktual.
- Status proyek dan tugas berupa string bebas di basis data (tanpa enum atau transisi otomatis); aturan `FINISHED` hanya diterapkan di validasi API dan form panel.
- Penghapusan pengguna yang masih memiliki komentar dapat gagal karena foreign key `user_id` tanpa cascade.
- `composer run setup` merujuk `package.json` yang tidak ada di repositori.
- Tidak ada CI untuk analisis statis atau lint; pipeline hanya menjalankan tes.

## Lisensi

Aplikasi ini memakai lisensi MIT sebagaimana dinyatakan di `composer.json`.
