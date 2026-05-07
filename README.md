<div align="center">

# 🎓 SIAKAD Mini
### Sistem Informasi Akademik Mahasiswa Berbasis Web

<img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
<img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
<img src="https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite">
<img src="https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
<img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License">

<br/>
<br/>

> **SIAKAD Mini** adalah aplikasi manajemen data mahasiswa yang dibangun dengan **Laravel 12** menggunakan arsitektur MVC yang bersih dan terstruktur. Lengkap dengan fitur CRUD, pencarian, filter, dan upload foto profil.

</div>

---

## ✨ Fitur Unggulan

| Fitur | Deskripsi |
|-------|-----------|
| 📋 **Manajemen Mahasiswa** | Tambah, lihat, edit, dan hapus data mahasiswa |
| 🔍 **Pencarian Cerdas** | Cari berdasarkan NIM, Nama, atau Email secara real-time |
| 🎯 **Filter Dinamis** | Saring data berdasarkan Program Studi & Status mahasiswa |
| 📸 **Upload Foto** | Upload & manajemen foto profil mahasiswa |
| 📄 **Paginasi** | Tampilan data yang rapi dengan navigasi halaman |
| ✅ **Validasi Form** | Validasi input yang ketat di sisi server |

---

## 🗃️ Struktur Data Mahasiswa

```
┌─────────────────────────────────────────────────┐
│               Tabel: mahasiswa                  │
├──────────────────┬──────────────┬───────────────┤
│ Field            │ Tipe         │ Keterangan    │
├──────────────────┼──────────────┼───────────────┤
│ id               │ bigint (PK)  │ Auto increment│
│ nim              │ varchar(10)  │ Unique        │
│ nama             │ varchar(100) │ Required      │
│ email            │ varchar      │ Unique        │
│ jenis_kelamin    │ enum(L,P)    │ Required      │
│ tanggal_lahir    │ date         │ Nullable      │
│ alamat           │ text         │ Nullable      │
│ no_hp            │ varchar(15)  │ Nullable      │
│ foto             │ varchar      │ Nullable      │
│ prodi            │ varchar(50)  │ Required      │
│ angkatan         │ year         │ Required      │
│ ipk              │ decimal(3,2) │ 0.00 – 4.00   │
│ status           │ enum         │ aktif/cuti... │
│ created_at       │ timestamp    │ Auto          │
│ updated_at       │ timestamp    │ Auto          │
└──────────────────┴──────────────┴───────────────┘
```

---

## 🏗️ Arsitektur Aplikasi (MVC)

```
siakad-crud/
├── 📁 app/
│   ├── 📁 Http/Controllers/
│   │   └── 📄 MahasiswaController.php   ← Logika CRUD
│   └── 📁 Models/
│       └── 📄 Mahasiswa.php             ← Model Eloquent
│
├── 📁 database/
│   └── 📁 migrations/
│       └── 📄 ..._create_mahasiswa_table.php
│
├── 📁 resources/
│   └── 📁 views/
│       ├── 📁 layouts/                  ← Template utama
│       └── 📁 mahasiswa/
│           ├── 📄 index.blade.php       ← Daftar mahasiswa
│           ├── 📄 create.blade.php      ← Form tambah
│           ├── 📄 edit.blade.php        ← Form edit
│           └── 📄 show.blade.php        ← Detail mahasiswa
│
└── 📁 routes/
    └── 📄 web.php                       ← Definisi route
```

---

## 🚀 Cara Menjalankan Proyek

### Prasyarat
Pastikan sistem kamu sudah terinstal:
- **PHP** `>= 8.2`
- **Composer** `>= 2.x`
- **Node.js** `>= 18.x` & **NPM**
- **XAMPP / Laragon** (opsional, untuk MySQL)

### Langkah Instalasi

**1. Clone Repository**
```bash
git clone https://github.com/kakaadsp/siakad_mini.git
cd siakad_mini
```

**2. Install Dependensi PHP**
```bash
composer install
```

**3. Salin File Environment**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Konfigurasi Database**

Proyek ini menggunakan **SQLite** secara default (tanpa konfigurasi tambahan):
```bash
# SQLite sudah dikonfigurasi, langsung jalankan migrasi:
php artisan migrate
```

> Atau jika ingin menggunakan **MySQL**, ubah `.env`:
> ```env
> DB_CONNECTION=mysql
> DB_HOST=127.0.0.1
> DB_PORT=3306
> DB_DATABASE=siakad_mini
> DB_USERNAME=root
> DB_PASSWORD=
> ```

**5. Install Dependensi Frontend & Build Aset**
```bash
npm install
npm run dev
```

**6. Jalankan Aplikasi**
```bash
php artisan serve
```

🎉 Buka browser dan akses: **http://localhost:8000**

---

## 🔗 Daftar Route

| Method | URI | Controller | Deskripsi |
|--------|-----|------------|-----------|
| `GET` | `/mahasiswa` | `index` | Daftar semua mahasiswa |
| `GET` | `/mahasiswa/create` | `create` | Form tambah mahasiswa |
| `POST` | `/mahasiswa` | `store` | Simpan data baru |
| `GET` | `/mahasiswa/{id}` | `show` | Detail mahasiswa |
| `GET` | `/mahasiswa/{id}/edit` | `edit` | Form edit mahasiswa |
| `PUT` | `/mahasiswa/{id}` | `update` | Perbarui data |
| `DELETE` | `/mahasiswa/{id}` | `destroy` | Hapus data |

---

## 🛠️ Tech Stack

<div align="center">

| Teknologi | Versi | Fungsi |
|-----------|-------|--------|
| ![Laravel](https://img.shields.io/badge/Laravel-FF2D20?logo=laravel&logoColor=white) | 12.x | Backend Framework |
| ![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white) | 8.2+ | Server-side Language |
| ![SQLite](https://img.shields.io/badge/SQLite-003B57?logo=sqlite&logoColor=white) | 3.x | Database |
| ![Vite](https://img.shields.io/badge/Vite-646CFF?logo=vite&logoColor=white) | Latest | Asset Bundler |
| ![Blade](https://img.shields.io/badge/Blade-FF2D20?logo=laravel&logoColor=white) | - | Templating Engine |

</div>

---

## 📸 Screenshot

> *Halaman Daftar Mahasiswa dengan fitur pencarian dan filter*

```
┌─────────────────────────────────────────────────────────────┐
│  🎓 SIAKAD Mini                             [+ Tambah]      │
│─────────────────────────────────────────────────────────────│
│  🔍 Cari mahasiswa...    [Prodi ▼]  [Status ▼]  [Filter]   │
│─────────────────────────────────────────────────────────────│
│  NIM      │ Nama          │ Prodi    │ Status  │ Aksi       │
│───────────┼───────────────┼──────────┼─────────┼────────────│
│  2021001  │ Budi Santoso  │ TI       │ Aktif   │ 👁 ✏ 🗑  │
│  2021002  │ Siti Rahayu   │ SI       │ Aktif   │ 👁 ✏ 🗑  │
│  2020010  │ Ahmad Fauzi   │ TI       │ Lulus   │ 👁 ✏ 🗑  │
│─────────────────────────────────────────────────────────────│
│  ◀ 1  2  3 ... ▶                         Total: 25 data    │
└─────────────────────────────────────────────────────────────┘
```

---

## 🤝 Kontribusi

Kontribusi sangat terbuka! Berikut cara berkontribusi:

1. **Fork** repository ini
2. Buat **branch** fitur baru: `git checkout -b fitur/nama-fitur`
3. **Commit** perubahan: `git commit -m 'feat: menambahkan fitur X'`
4. **Push** ke branch: `git push origin fitur/nama-fitur`
5. Buat **Pull Request**

---

## 📝 Lisensi

Proyek ini menggunakan lisensi **MIT** — bebas digunakan, dimodifikasi, dan didistribusikan.

---

<div align="center">

Dibuat dengan ❤️ menggunakan [Laravel](https://laravel.com)

⭐ **Jangan lupa beri bintang jika proyek ini bermanfaat!** ⭐

</div>
