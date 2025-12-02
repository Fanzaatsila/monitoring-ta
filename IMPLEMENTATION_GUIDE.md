# Panduan Implementasi Fitur Manajemen Akun Dosen dan Mahasiswa

## 📋 Ringkasan
Fitur ini mengadaptasi sistem manajemen akun dosen dan mahasiswa dari aplikasi SIPTA ke aplikasi Monitoring-TA-D3 dengan penyesuaian struktur database dan UI.

## 🎯 Fitur yang Diimplementasikan

### 1. Manajemen Akun Dosen
- ✅ CRUD (Create, Read, Update, Delete) data dosen
- ✅ Import data dosen via Excel
- ✅ Bulk update role dosen
- ✅ Aktivasi/Non-aktivasi akun dosen
- ✅ Manajemen role (Dosen, Koordinator TA, Ketua Jurusan)
- ✅ Integrasi dengan KBK (Kelompok Bidang Keahlian)

### 2. Manajemen Akun Mahasiswa
- ✅ CRUD data mahasiswa
- ✅ Import data mahasiswa via Excel
- ✅ Filter berdasarkan prodi dan tahun masuk
- ✅ Aktivasi/Non-aktivasi akun mahasiswa
- ✅ Auto-calculate tahun TA berdasarkan jenjang (D3/D4)

## 📁 File yang Telah Dibuat/Dimodifikasi

### Migrations (6 files)
1. `2024_11_14_000001_add_columns_to_users_table.php`
2. `2024_11_14_000002_add_columns_to_tbl_dosen_table.php`
3. `2024_11_14_000003_add_columns_to_tbl_mahasiswa_table.php`
4. `2024_11_14_000004_create_tbl_prodi_table.php`
5. `2024_11_14_000005_create_tbl_kbk_table.php`
6. `2024_11_14_000006_add_id_kbk_to_tbl_dosen_table.php`

### Models (5 files)
1. `app/Models/ProdiModel.php` - Model Program Studi
2. `app/Models/KbkModel.php` - Model KBK
3. `app/Models/DosenModel.php` - Updated dengan relations
4. `app/Models/MahasiswaModel.php` - Updated dengan relations
5. `app/Models/User.php` - Updated dengan fields baru

### Controllers (3 files)
1. `app/Http/Controllers/ManageDosenController.php` - CRUD Dosen
2. `app/Http/Controllers/ManageMahasiswaController.php` - CRUD Mahasiswa
3. `app/Http/Controllers/UserManagementController.php` - View management

### Views (2 files)
1. `resources/views/user_management/manage_dosen.blade.php`
2. `resources/views/user_management/manage_mhs.blade.php`

### Seeders (1 file)
1. `database/seeders/RolePermissionSeeder.php`

### Routes
Updated `routes/web.php` dengan semua route untuk user management

## 🚀 Langkah Instalasi

### 1. Jalankan Migration
```bash
cd /Applications/MAMP/htdocs/Monitoring-TA-D3
php artisan migrate
```

### 2. Jalankan Seeder
```bash
php artisan db:seed --class=RolePermissionSeeder
```

Atau jalankan semua seeder:
```bash
php artisan db:seed
```

### 3. Buat Template Excel
Anda perlu membuat file Excel template di:
- `public/UserManagement/template-registrasi-dosen.xlsx`
- `public/UserManagement/template-registrasi-mahasiswa.xlsx`

Format template sudah dijelaskan di file README yang ada di folder tersebut.

## 🔐 Default Admin Credentials
Setelah menjalankan seeder, gunakan credentials berikut untuk login:
- **Email**: admin@polban.ac.id
- **Password**: admin123

## 📊 Struktur Database Tambahan

### Table: users
Kolom baru:
- `no_whatsapp` (VARCHAR 15)
- `photo` (VARCHAR 255)
- `role_user` (ENUM: mahasiswa, dosen, admin)
- `status_user` (ENUM: aktif, nonaktif)

### Table: tbl_dosen
Kolom baru:
- `id_dosen` (VARCHAR 10)
- `kode_dosen` (VARCHAR 20)
- `status_dosen` (ENUM: aktif, nonaktif)
- `role_dosen` (ENUM: dosen, koordinator_ta, kajur)
- `id_kbk` (BIGINT UNSIGNED)

### Table: tbl_mahasiswa
Kolom baru:
- `tahun_masuk` (YEAR)
- `kelas` (VARCHAR 4)
- `id_prodi` (BIGINT UNSIGNED)
- `status_ta` (ENUM: mahasiswa_ta, mahasiswa_non_ta)
- `tahun_ta` (YEAR)

### Table: tbl_prodi (NEW)
- `id_prodi` (BIGINT PRIMARY KEY)
- `nama_prodi` (VARCHAR 100)
- `kode_prodi` (VARCHAR 10)

### Table: tbl_kbk (NEW)
- `id_kbk` (BIGINT PRIMARY KEY)
- `kbk` (VARCHAR 100)
- `deskripsi` (TEXT)

## 🎨 UI/UX Features

### Bootstrap 5 Components
- Responsive tables dengan DataTables
- Modal forms untuk CRUD
- Alert notifications
- Badge untuk status
- Filter panel (collapsible)

### JavaScript Libraries
- jQuery 3.7.1
- DataTables 1.13.7
- SweetAlert2
- Font Awesome 6.4.2

## 🔗 Routes Tersedia

### Dosen Management
- `GET /manajemen-akun-dosen` - Halaman utama
- `POST /add_new_dosen` - Tambah dosen baru
- `POST /update-dosen` - Update data dosen
- `POST /update_role` - Update role dosen
- `POST /nonaktif-dosen` - Nonaktifkan dosen
- `POST /aktif-dosen` - Aktifkan dosen
- `POST /import-dosen` - Import Excel
- `POST /updateBulkRole` - Bulk update role

### Mahasiswa Management
- `GET /manajemen-akun-mahasiswa` - Halaman utama
- `POST /addNewMhs` - Tambah mahasiswa baru
- `POST /updateMhs` - Update data mahasiswa
- `POST /nonaktif-mhs` - Nonaktifkan mahasiswa
- `POST /aktif-mhs` - Aktifkan mahasiswa
- `POST /import-mhs` - Import Excel

### Templates
- `GET /download-template-dosen` - Download template Excel dosen
- `GET /download-template-mahasiswa` - Download template Excel mahasiswa

## ⚙️ Middleware & Authorization
Semua route user management dilindungi dengan:
- `auth` - Harus login
- `role:1` - Hanya role 1 (admin/koordinator) yang bisa akses

## 📝 Validasi Data

### Validasi Dosen
- NIP: Required, unique, format nomor
- Email: Required, unique, harus @polban.ac.id
- Nama: Required, string
- ID Dosen: Required, unique
- Kode Dosen: Required, unique
- No WhatsApp: Required, max 15 digit
- KBK: Required

### Validasi Mahasiswa
- NIM: Required, unique, max 22 karakter
- Email: Required, unique, harus @polban.ac.id
- Nama: Required, string
- Tahun Masuk: Required, 4 digit
- Kelas: Required (A/B/C/D)
- Prodi: Required
- No WhatsApp: Required, max 15 digit

## 🔄 Business Logic

### Role Dosen
1. **Dosen**: Role default
2. **Koordinator TA**: Dapat mengelola TA
3. **Kajur**: Hanya boleh 1 orang, jika ada yang diangkat menjadi Kajur, Kajur lama otomatis turun menjadi Dosen

### Tahun TA Mahasiswa
- D3: Tahun masuk + 3 tahun
- D4: Tahun masuk + 4 tahun
- Auto-calculated saat input

## 🐛 Troubleshooting

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Migration already exists
Cek di table `migrations`, hapus entry yang conflict, lalu jalankan ulang.

### Error: Route not found
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

### Error: View not found
Pastikan folder `resources/views/user_management` sudah dibuat dan file view ada.

## 📚 Dependencies
Pastikan package berikut sudah terinstall:
- Laravel 8.x atau lebih tinggi
- PhpSpreadsheet (untuk Excel import)
- Bootstrap 5
- jQuery
- DataTables

## 🎯 Next Steps (Opsional)

1. **Notification System**: Implementasi email notification saat akun dibuat
2. **Audit Log**: Track perubahan data user
3. **Bulk Delete**: Fitur hapus massal
4. **Export Excel**: Export data ke Excel
5. **Advanced Filter**: Filter lebih detail
6. **Photo Upload**: Upload foto profil user

## 📞 Support
Jika ada pertanyaan atau issues, silakan dokumentasikan di repository project.

---
**Created by**: AI Assistant
**Date**: November 14, 2025
**Version**: 1.0.0
