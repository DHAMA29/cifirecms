# Sistem Kelola Ruang Kelas - CiFireCMS

Sistem manajemen ruang kelas untuk kuliah dengan fitur CRUD lengkap untuk admin dan tampilan jadwal publik yang menarik.

## 📋 Fitur

### Backend (Admin Panel)
- ✅ **CRUD Ruang Kelas**: Kelola data ruang kelas (kode, nama, gedung, kapasitas, fasilitas, status)
- ✅ **CRUD Dosen**: Kelola data dosen dengan mata kuliah yang diampu
- ✅ **CRUD Jadwal**: Kelola jadwal kelas dengan validasi bentrok otomatis
- ✅ **Dashboard Statistik**: Tampilan statistik ruang, dosen, dan jadwal
- ✅ **DataTables**: Tabel interaktif dengan search, sorting, dan pagination

### Frontend (Web Public)
- ✅ **Tampilan Card Menarik**: Design modern dengan Bootstrap
- ✅ **Real-time Status**: Menampilkan status ruang (Tersedia/Terpakai/Akan Digunakan)
- ✅ **Filter Multi**: Filter berdasarkan Hari dan Gedung
- ✅ **Popup Detail**: Modal popup dengan informasi lengkap jadwal
- ✅ **Responsive**: Tampilan optimal di desktop dan mobile
- ✅ **Statistik Dashboard**: Menampilkan jumlah ruang, jadwal, dan dosen aktif

## 🚀 Instalasi

### 1. Import Database

Jalankan file SQL migration untuk membuat tabel dan data sample:

```bash
# Import database_migration.sql ke database Anda
mysql -u username -p database_name < database_migration.sql
```

Atau import melalui phpMyAdmin:
1. Buka phpMyAdmin
2. Pilih database Anda
3. Klik tab "Import"
4. Pilih file `database_migration.sql`
5. Klik "Go"

Database akan membuat 3 tabel:
- `tb_ruang_kelas` - Master data ruang kelas
- `tb_dosen` - Master data dosen
- `tb_jadwal_kelas` - Data jadwal kelas

### 2. Routing (Opsional - Jika Belum Otomatis)

Jika routing tidak otomatis terdeteksi, tambahkan di `app/config/routes.php`:

```php
// Backend Routes
$route['l-admin/ruangkelas'] = 'l-admin/ruangkelas/index';
$route['l-admin/ruangkelas/(:any)'] = 'l-admin/ruangkelas/$1';
$route['l-admin/ruangkelas/(:any)/(:any)'] = 'l-admin/ruangkelas/$1/$2';

// Frontend Routes  
$route['jadwalkelas'] = 'l-web/jadwalkelas/index';
$route['jadwalkelas/(:any)'] = 'l-web/jadwalkelas/$1';
```

### 3. Akses Halaman

**Backend Admin:**
```
http://cifirecms.test/l-admin/ruangkelas
http://cifirecms.test/l-admin/ruangkelas/dosen
http://cifirecms.test/l-admin/ruangkelas/jadwal
```

**Frontend Public:**
```
http://cifirecms.test/jadwalkelas
```

## 📁 Struktur File

```
cifirecms/
├── database_migration.sql              # SQL untuk tabel dan data sample
├── app/
│   ├── models/
│   │   └── mod/
│   │       └── Ruangkelas_model.php   # Model untuk semua operasi database
│   ├── controllers/
│   │   ├── l-admin/
│   │   │   └── Ruangkelas.php         # Controller backend admin
│   │   └── l-web/
│   │       └── Jadwalkelas.php        # Controller frontend public
│   └── views/
│       ├── backend/
│       │   └── ruangkelas/
│       │       ├── index.php          # List ruang kelas
│       │       ├── form_ruang.php     # Form tambah/edit ruang
│       │       ├── dosen.php          # List dosen
│       │       ├── form_dosen.php     # Form tambah/edit dosen
│       │       ├── jadwal.php         # List jadwal
│       │       └── form_jadwal.php    # Form tambah/edit jadwal
│       └── themes/
│           └── sovi/
│               └── jadwalkelas.php    # Tampilan public jadwal
└── README_RUANGKELAS.md               # File ini
```

## 💡 Cara Penggunaan

### Admin Panel

#### 1. Mengelola Ruang Kelas
1. Login ke admin panel
2. Buka menu **Ruang Kelas**
3. Klik **Tambah Ruang** untuk menambah ruangan baru
4. Isi form:
   - Kode Ruang (unique, misal: UGM-101)
   - Nama Ruang
   - Gedung (A/B/C)
   - Lantai
   - Kapasitas
   - Fasilitas
   - Status (Aktif/Tidak Aktif)
5. Klik **Simpan**

#### 2. Mengelola Dosen
1. Dari halaman Ruang Kelas, klik tombol **Dosen**
2. Klik **Tambah Dosen**
3. Isi data dosen:
   - Kode Dosen (unique)
   - Nama Dosen
   - NIP (opsional)
   - **Mata Kuliah** (penting - akan otomatis muncul saat membuat jadwal)
   - Fakultas
   - Email & Telepon (opsional)
4. Klik **Simpan**

#### 3. Membuat Jadwal Kelas
1. Klik tombol **Jadwal**
2. Klik **Tambah Jadwal**
3. Isi form:
   - Pilih **Ruang Kelas**
   - Pilih **Dosen** (mata kuliah akan otomatis terisi)
   - Pilih **Hari**
   - Isi **Jam Mulai** dan **Jam Selesai**
   - Semester (opsional)
   - Status
4. System akan otomatis **validasi bentrok jadwal**
5. Klik **Simpan**

### Frontend Public

Pengunjung dapat:
1. Melihat jadwal ruang kelas hari ini (default)
2. **Filter** berdasarkan:
   - Hari (Senin - Minggu)
   - Gedung (A, B, C)
3. Melihat **status real-time**:
   - 🟢 **Tersedia/Selesai** - Kelas sudah selesai
   - 🟡 **Akan Digunakan** - Kelas belum dimulai
   - 🔴 **Sedang Digunakan** - Kelas sedang berlangsung
4. Klik **card** untuk melihat detail lengkap di popup modal

## 🎨 Fitur Tampilan Public

### Card Design
- Gradient background yang menarik
- Informasi lengkap di card
- Hover effect yang smooth
- Badge untuk status dan gedung
- Icon yang informatif

### Status Otomatis
System secara otomatis menentukan status berdasarkan waktu sekarang:
```php
if (waktu_sekarang < jam_mulai) {
    status = "Akan Digunakan" (kuning)
} 
else if (waktu_sekarang >= jam_mulai && waktu_sekarang <= jam_selesai) {
    status = "Sedang Digunakan" (merah)
}
else {
    status = "Selesai" (hijau)
}
```

### Modal Detail
Saat card diklik, muncul modal dengan informasi:
- Kode & Nama Ruangan
- Gedung & Kapasitas
- Status (dengan badge)
- Mata Kuliah
- Dosen Pengampu
- Fakultas
- Hari & Waktu
- Semester
- Keterangan

## 🔧 Kustomisasi

### Mengubah Warna
Edit bagian CSS di `app/views/themes/sovi/jadwalkelas.php`:

```css
/* Warna Gradient Hero */
.jadwal-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Warna Status */
.status-badge.available { background: #d1fae5; color: #065f46; }
.status-badge.occupied { background: #fee2e2; color: #991b1b; }
.status-badge.upcoming { background: #fef3c7; color: #92400e; }
```

### Menambah Gedung
Edit di beberapa tempat:

1. **Database** (`database_migration.sql`):
```sql
`gedung` ENUM('A','B','C','D') NOT NULL DEFAULT 'A'
```

2. **Form** (`form_ruang.php`, `form_jadwal.php`):
```php
<option value="D">Gedung D</option>
```

3. **Filter** (`jadwalkelas.php`):
```php
<option value="D">Gedung D</option>
```

## 🐛 Troubleshooting

### Jadwal Tidak Muncul
1. Pastikan jadwal statusnya **"aktif"**
2. Pastikan ruang kelas statusnya **"aktif"**
3. Cek filter hari yang dipilih

### Tidak Bisa Simpan Jadwal (Bentrok)
System memvalidasi jadwal yang bentrok. Pastikan:
- Tidak ada jadwal lain di ruang yang sama
- Pada hari yang sama
- Dengan waktu yang overlapping

### Modal Detail Tidak Muncul
Pastikan jQuery sudah terload. Cek console browser untuk error JavaScript.

## 📊 Data Sample

Database migration sudah include data sample:
- ✅ 7 Ruang kelas (berbagai gedung dan kapasitas)
- ✅ 5 Dosen (dengan mata kuliah berbeda)
- ✅ 11 Jadwal kelas (Senin-Jumat)

## 🔐 Keamanan

- ✅ CSRF Protection untuk semua form
- ✅ XSS Filter untuk input
- ✅ Validasi data di backend
- ✅ Prepared statements di query database
- ✅ Role permission check di controller

## 📱 Responsive Design

Tampilan otomatis menyesuaikan dengan ukuran layar:
- Desktop: 3 kolom card
- Tablet: 2 kolom card
- Mobile: 1 kolom card (full width)

## 🎯 Tips Penggunaan

1. **Buat Master Data Dulu**: Ruang Kelas → Dosen → Jadwal
2. **Perhatikan Mata Kuliah**: Pastikan mata kuliah di dosen sudah benar karena akan otomatis muncul di jadwal
3. **Validasi Bentrok**: System akan otomatis cek, pastikan tidak ada jadwal yang overlap
4. **Status Ruang**: Set status "Tidak Aktif" untuk ruang yang sedang maintenance
5. **Filter Jadwal**: Gunakan filter untuk mempermudah pencarian jadwal tertentu

## 📞 Support

Jika ada pertanyaan atau issue:
1. Cek error log di `app/logs/`
2. Enable debug mode di `index.php`: `ENVIRONMENT = 'development'`
3. Cek console browser untuk JavaScript error

## 📝 Changelog

**Version 1.0.0** - December 30, 2025
- ✅ Initial release
- ✅ CRUD Ruang Kelas, Dosen, Jadwal
- ✅ Frontend public dengan card design
- ✅ Filter dan search
- ✅ Modal detail popup
- ✅ Validasi bentrok jadwal
- ✅ Status real-time
- ✅ Responsive design
- ✅ Sample data included

---

**Dibuat untuk**: CiFireCMS Framework
**Framework**: CodeIgniter 3.1.11
**Bootstrap**: 4.x
**jQuery**: 3.4.1

**Selamat menggunakan! 🎉**
