<<<<<<< HEAD
# ebudget
=======
# E-Budget Management System

Sistem manajemen anggaran elektronik untuk organisasi dengan multiple majelis dan program kerja.

## 🚀 Fitur Utama

### 1. **Manajemen User & Role**
- 5 Level Role: Super Admin, Pimpinan, Admin Majelis, Ketua Bidang, Anggota
- Multi-role support (user dapat memiliki lebih dari 1 role)
- Role-based access control (RBAC)

### 2. **Manajemen Majelis**
- Struktur organisasi dengan multiple majelis
- Sistem keanggotaan majelis dengan role spesifik
- Setiap majelis dapat memiliki multiple members dengan role berbeda

### 3. **Program Kerja (Workprogram)**
- Manajemen program kerja per majelis
- Tracking periode program kerja
- Status monitoring program kerja

### 4. **Pengajuan Dana (Submission)**
- Pengajuan dana per program kerja
- Workflow approval: Diajukan → Diproses → Diterima/Ditolak
- Detail item pengajuan dengan bukti pendukung
- Upload dokumen pendukung

### 5. **Pelaporan (Report)**
- Laporan realisasi program kerja
- Detail pengeluaran dengan bukti
- Workflow approval: Diajukan → Disetujui/Ditolak
- Upload bukti pengeluaran

### 6. **Dashboard Role-Based**
- Super Admin: Overview seluruh sistem
- Pimpinan: Dashboard approval dan monitoring
- Admin Majelis: Dashboard per majelis
- Ketua Bidang: Dashboard per majelis
- Anggota: Dashboard read-only

## 📋 Prerequisites

Pastikan sistem Anda telah menginstall:

- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.x & **npm** >= 9.x
- **MySQL** >= 8.0 atau **MariaDB** >= 10.3
- **Git**

## 🛠️ Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd ebudget
```

### 2. Install Dependencies

#### Install PHP Dependencies
```bash
composer install
```

#### Install Node Dependencies
```bash
npm install
```

### 3. Konfigurasi Environment

#### Copy file .env
```bash
# Windows (PowerShell)
Copy-Item .env.example .env

# Linux/Mac
cp .env.example .env
```

#### Generate Application Key
```bash
php artisan key:generate
```

#### Konfigurasi Database

Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ebudget
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Setup Database

#### Buat Database
Buat database baru dengan nama `ebudget` (atau sesuai konfigurasi di `.env`)

#### Jalankan Migrasi
```bash
php artisan migrate
```

#### Jalankan Seeder (Optional - Data Sample)
```bash
php artisan db:seed
```

**Seeder akan membuat:**
- 5 Role default (Super Admin, Pimpinan, Admin Majelis, Ketua Bidang, Anggota)
- 15 User sample dengan berbagai role
- 5 Majelis dengan member
- 10 Program Kerja
- 15 Pengajuan Dana
- 10 Laporan

**Default Users:**
| Username | Email | Password | Role |
|----------|-------|----------|------|
| superadmin | superadmin@example.com | password | Super Admin |
| pimpinan1 | pimpinan1@example.com | password | Pimpinan |
| adminmajelis1 | adminmajelis1@example.com | password | Admin Majelis |
| ketuabidang1 | ketuabidang1@example.com | password | Ketua Bidang |
| anggota1 | anggota1@example.com | password | Anggota |

### 5. Build Assets

#### Development
```bash
npm run dev
```

#### Production
```bash
npm run build
```

### 6. Storage Link

Buat symbolic link untuk storage:

```bash
php artisan storage:link
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

## 🔐 Login

### Default Credentials

```
Email: superadmin@example.com
Password: password
```

Atau gunakan salah satu dari user sample yang dibuat oleh seeder.

## 📁 Struktur Direktori

```
ebudget/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controllers
│   │   └── Middleware/      # Custom Middleware
│   ├── Livewire/           # Livewire Components
│   │   └── Actions/        # Livewire Action Classes
│   └── Models/             # Eloquent Models
│       ├── User.php
│       ├── Role.php
│       ├── Majelis.php
│       ├── MajelisMember.php
│       ├── Workprogram.php
│       ├── Submission.php
│       └── Report.php
├── database/
│   ├── migrations/         # Database Migrations
│   ├── seeders/           # Database Seeders
│   └── factories/         # Model Factories
├── resources/
│   ├── views/
│   │   └── livewire/      # Livewire Views
│   │       └── dashboard/ # Role-based Dashboards
│   ├── css/               # Stylesheets
│   └── js/                # JavaScript
├── routes/
│   └── web.php            # Web Routes
└── storage/
    └── app/
        └── public/        # Public Storage (uploads)
```

## 🗂️ Database Schema

### Core Tables

#### users
- Menyimpan data user
- Relasi many-to-many dengan roles
- Relasi many-to-many dengan majelis (via majelis_member)

#### roles
- 5 Role: super_admin, pimpinan, admin_majelis, ketua_bidang, anggota
- Relasi many-to-many dengan users

#### majelis
- Struktur organisasi
- Memiliki multiple members dan workprograms

#### majelis_member
- Pivot table untuk user-majelis relationship
- Menyimpan role_id untuk role spesifik dalam majelis

#### workprogram
- Program kerja per majelis
- Parent untuk submissions dan reports

#### submission
- Pengajuan dana per workprogram
- Status: Diajukan, Diproses, Diterima, Ditolak
- Memiliki multiple submission_detail

#### submission_detail
- Detail item pengajuan
- Support upload bukti pendukung

#### report
- Laporan realisasi per workprogram
- Status: Diajukan, Disetujui, Ditolak
- Memiliki multiple report_detail

#### report_detail
- Detail pengeluaran dalam laporan
- Support upload bukti pengeluaran

## 🎯 Role & Permissions

### Super Admin
- Full access ke semua fitur
- Manajemen user dan role
- Manajemen semua majelis
- Override semua permissions

### Pimpinan
- View semua data
- Approve/reject submissions dan reports
- Dashboard monitoring

### Admin Majelis
- Manajemen data majelis yang diikuti
- CRUD workprogram, submissions, reports
- View statistics per majelis

### Ketua Bidang
- Same as Admin Majelis
- Manajemen data majelis yang diikuti

### Anggota
- Read-only access
- View data majelis yang diikuti
- View submissions dan reports

## 🚦 Testing

### Run Tests
```bash
php artisan test
```

### Run Specific Test
```bash
php artisan test --filter=TestName
```

## 🔧 Troubleshooting

### Error: "SQLSTATE[42S02]: Base table or view not found"
**Solusi:**
```bash
php artisan migrate:fresh --seed
```

### Error: "Class 'Laravel\Fortify\...' not found"
**Solusi:**
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Error: Storage link tidak berfungsi
**Solusi:**
```bash
# Hapus link lama (jika ada)
# Windows
rmdir public\storage

# Linux/Mac
rm public/storage

# Buat ulang
php artisan storage:link
```

### Assets tidak ter-compile
**Solusi:**
```bash
npm run build
php artisan optimize:clear
```

### Error Permission Denied (Linux/Mac)
**Solusi:**
```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R $USER:www-data storage bootstrap/cache
```

## 📝 Development

### Reset Database
```bash
php artisan migrate:fresh --seed
```

### Clear Cache
```bash
php artisan optimize:clear
```

### Run Development Server
```bash
# Terminal 1: PHP Server
php artisan serve

# Terminal 2: Asset Watcher
npm run dev
```

## 🔒 Security

- Laravel Fortify untuk authentication
- CSRF Protection
- XSS Protection
- SQL Injection Protection via Eloquent ORM
- Password Hashing dengan Bcrypt
- Role-based Access Control

## 📦 Tech Stack

- **Framework:** Laravel 11
- **Frontend:** Livewire 3 + Volt
- **CSS:** Tailwind CSS
- **Icons:** Heroicons
- **Authentication:** Laravel Fortify
- **Database:** MySQL/MariaDB
- **Build Tool:** Vite

## 📞 Support

Untuk pertanyaan atau issue, silakan hubungi tim development.

## 📄 License

This project is licensed under the MIT License.

---

**Happy Coding! 🚀**
>>>>>>> 655ff4a (initial commit)
