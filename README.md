# SCHOOL GUESTBOOK — Digital School Visitor Management System

Sistem manajemen kunjungan tamu sekolah digital yang mengganti buku tamu manual dengan pendaftaran terotomatisasi, QR Code, kartu kunjungan digital, check-in/check-out, dan notifikasi otomatis ke guru/staf.

Dibuat dengan **Laravel 13**, **PHP 8.3+**, **MySQL** (SQLite untuk development), **Tailwind CSS**, **Alpine.js**, **Lucide Icons**, dan **Pest** untuk testing.

## Akses Arsitektur

### Area Publik (tanpa autentikasi)
| Halaman | Route | Deskripsi |
|---------|-------|-----------|
| Beranda | `/` | Informasi sekolah & panduan |
| Registrasi Tamu | `/registrasi` | Form self-service dengan kamera & tanda tangan digital |
| Konfirmasi | `/registrasi/konfirmasi/{visit}` | Detail kunjungan setelah daftar |
| Kartu Kunjungan | `/pas/{visit}` | Tampilan & unduh PDF kartu kunjungan |
| Check-Out | `/checkout` | Check-out via nomor kunjungan atau QR Code |

### Area Internal (login + RBAC)
| Halaman | Route | Role |
|---------|-------|------|
| Dashboard | `/internal/dashboard` | Admin, Receptionist |
| Data Kunjungan | `/internal/kunjungan` | Admin, Receptionist |
| Registrasi Manual | `/internal/kunjungan/create` | Admin, Receptionist |
| QR Scanner | `/internal/qr-scanner` | Admin, Receptionist |
| Laporan | `/internal/laporan` | Admin, Receptionist |
| Guru & Staf | `/internal/staff` | Admin |
| Kategori Kunjungan | `/internal/kategori` | Admin |
| Manajemen Pengguna | `/internal/users` | Administrator |
| Notifikasi | `/internal/notifikasi` | Admin, Receptionist |
| Activity Logs | `/internal/activity-logs` | Admin |
| Pengaturan | `/internal/pengaturan` | Admin |

## Peran dan Izin (RBAC)

- **Administrator**: akses penuh, termasuk manajemen pengguna, role, dan pengaturan.
- **Receptionist / Security Officer**: akses operasional (kunjungan, check-in/out, QR scanner, laporan). Tidak bisa mengelola pengguna/pengaturan sistem.
- **Visitor**: tidak perlu akun, hanya pendaftaran dan check-out.

## Teknologi & Paket Utama

- Laravel 13, PHP 8.4
- spatie/laravel-permission (RBAC)
- simplesoftwareio/simple-qrcode (QR Code)
- barryvdh/laravel-dompdf (PDF)
- maatwebsite/excel (CSV/Excel export)
- Pest (testing)
- Tailwind CSS (via CDN), Lucide Icons

## Instalasi

### Prasyarat
- PHP 8.3+
- Composer
- MySQL (production) atau SQLite (development)
- Node.js & npm (opsional, untuk Vite assets)

### Langkah
```bash
# 1. Clone / buka project
cd buku-tamu

# 2. Install dependensi PHP
composer install

# 3. Salin contoh environment
cp .env.example .env
# Edit .env sesuai kebutuhan (DB, mail, WhatsApp, dll.)

# 4. Generate application key
php artisan key:generate

# 5. Jalankan migrasi dan seeder
php artisan migrate:fresh --seed

# 6. Link storage (untuk akses file upload)
php artisan storage:link

# 7. Jalankan server development
php artisan serve
```

### Akun Default (setelah seeder)
| Role | Email | Kata Sandi |
|------|-------|------------|
| Administrator | admin@sekolah.sch.id | password |
| Receptionist | receptionist@sekolah.sch.id | password |

## Konfigurasi Environment (`.env.example`)

File `.env.example` sudah menyertakan variabel untuk:
- Koneksi database (MySQL default)
- Identitas sekolah (nama, alamat, telepon, email, logo)
- Konfigurasi WhatsApp (API URL, Key, dari nomor)
- Konfigurasi Email (SMTP)
- Mode simulasi notifikasi (`NOTIFICATION_SIMULATION=true` jika tidak ada kredensial API)

> **Penting:** Jika kredensial WhatsApp/Email tidak tersedia, sistem berjalan dalam mode simulasi. Notifikasi dicatat ke database namun **tidak benar-benar terkirim** ke luar. Ini secara sengaja untuk tidak menipu pengguna.

## Struktur Arsitektur

```
app/
  Http/Controllers/Public      -> Area publik (registrasi, pas, check-out)
  Http/Controllers/Internal    -> Area internal (dashboard, manajemen, laporan)
  Http/Controllers/Internal/Auth -> Login/Logout
  Http/Requests                -> Form Request validasi
  Http/Services                -> Logika bisnis (VisitorRegistrationService, NotificationService)
  Jobs                         -> SendVisitorNotificationJob (queue)
  Mail                         -> VisitorArrivalMail
  Models                       -> User, Staff, VisitCategory, Visitor, Visit, VisitDocument, Notification, ActivityLog
  View/Components              -> AppLayout (layout admin)
database/
  migrations                   -> Tabel relational dengan FK & index
  seeders                      -> Role, permission, admin, staf, kategori
  factories                    -> Factory untuk semua model
routes/web.php                 -> Semua route (publik & internal)
```

## Alur Bisnis Utama

1. **Pendaftaran Publik**: Visitor mengisi form, mengambil foto via kamera, membuat tanda tangan digital, menyetujui privasi. Sistem membuat visitor + visit, generate nomor kunjungan & QR token, simpan foto/ttd, dan dispatch notifikasi ke staf yang diunjungi (tidak memblokir meskipun notifikasi gagal).
2. **Kartu Kunjungan**: Tampilan HTML + PDF download dengan QR Code yang berisi qr_token (tidak ada internal ID database).
3. **Check-Out**: Via nomor kunjungan atau QR token. Mencegah double check-out. Mencatat waktu dan durasi.
4. **Notifikasi**: WhatsApp + Email ke staf yang diunjungi. Dicatat ke tabel `notifications` dengan status delivery. Queue job untuk non-blocking.
5. **Dashboard**: Statistik real-time, chart harian & bulanan, pemantau tamu aktif dengan polling 30 detik.
6. **Laporan**: Filter tanggal, staf, kategori, status. Export CSV dan PDF.

## Testing

```bash
php artisan test
```

Semua berinteraksi dengan database aktual (SQLite in-memory via `RefreshDatabase`).

## Catatan Keamanan

- CSRF protection pada semua form POST
- Server-side validation via Form Request
- File upload divalidasi (tipe & ukuran)
- QR token acak (40 karakter), tidak mengekspos internal ID
- File upload disimpan di `storage/app` (tidak langsung diakses via URL publik)
- Role-based authorization via Spatie policies/middleware
- Rate limiting pada registrasi dan check-out publik
- Audit log untuk aksi penting (login, create, update, delete)

## Perkembangan & Keterbatasan

- WhatsApp dan Email memerlukan kredensial API nyata untuk pengiriman luar. Tanpa kredensial, sistem berjalan dalam mode simulasi yang tercatat secara transparan.
- MySQL direkomendasikan untuk production. SQLite digunakan untuk development/testing karena kemudahan setup.

## Lisensi

MIT
