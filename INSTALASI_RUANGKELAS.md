# 📦 Panduan Instalasi Sistem Kelola Ruang Kelas

## Langkah 1: Import Database

### Opsi A: Menggunakan phpMyAdmin
1. Buka **phpMyAdmin** di browser: `http://localhost/phpmyadmin`
2. Pilih database CiFireCMS Anda di sidebar kiri
3. Klik tab **"Import"** di menu atas
4. Klik tombol **"Choose File"** atau **"Pilih File"**
5. Pilih file `database_migration.sql` dari folder project
6. Scroll ke bawah, klik tombol **"Go"** atau **"Kirim"**
7. Tunggu hingga muncul pesan sukses
8. Cek tab **"Structure"** untuk memastikan 3 tabel baru sudah terbuat:
   - `tb_ruang_kelas`
   - `tb_dosen`
   - `tb_jadwal_kelas`

### Opsi B: Menggunakan Command Line (Terminal/CMD)
```bash
# Masuk ke folder project
cd c:\laragon\www\cifirecms

# Import database (sesuaikan username, password, dan database name)
mysql -u root -p nama_database < database_migration.sql
```

**Cek hasil import:**
```bash
mysql -u root -p nama_database -e "SHOW TABLES LIKE 'tb_%';"
```

Harus muncul 3 tabel baru.

---

## Langkah 2: Verifikasi File

Pastikan semua file sudah ada di tempat yang benar:

### ✅ Model
```
app/models/mod/Ruangkelas_model.php
```

### ✅ Controller Backend
```
app/controllers/l-admin/Ruangkelas.php
```

### ✅ Controller Frontend
```
app/controllers/l-web/Jadwalkelas.php
```

### ✅ Views Backend
```
app/views/backend/ruangkelas/
    ├── index.php
    ├── form_ruang.php
    ├── dosen.php
    ├── form_dosen.php
    ├── jadwal.php
    └── form_jadwal.php
```

### ✅ Views Frontend
```
app/views/themes/sovi/jadwalkelas.php
```

---

## Langkah 3: Setup Routing (Jika Diperlukan)

Biasanya CodeIgniter akan auto-detect routing, tapi jika tidak berfungsi, tambahkan di `app/config/routes.php`:

```php
// Buka file: app/config/routes.php
// Tambahkan sebelum baris: $route['404_override'] = '';

// ========== Ruang Kelas Routes ==========
// Backend Admin
$route['l-admin/ruangkelas'] = 'l-admin/ruangkelas/index';
$route['l-admin/ruangkelas/add_ruang'] = 'l-admin/ruangkelas/add_ruang';
$route['l-admin/ruangkelas/edit_ruang/(:num)'] = 'l-admin/ruangkelas/edit_ruang/$1';
$route['l-admin/ruangkelas/dosen'] = 'l-admin/ruangkelas/dosen';
$route['l-admin/ruangkelas/add_dosen'] = 'l-admin/ruangkelas/add_dosen';
$route['l-admin/ruangkelas/edit_dosen/(:num)'] = 'l-admin/ruangkelas/edit_dosen/$1';
$route['l-admin/ruangkelas/jadwal'] = 'l-admin/ruangkelas/jadwal';
$route['l-admin/ruangkelas/add_jadwal'] = 'l-admin/ruangkelas/add_jadwal';
$route['l-admin/ruangkelas/edit_jadwal/(:num)'] = 'l-admin/ruangkelas/edit_jadwal/$1';
$route['l-admin/ruangkelas/get_dosen_data'] = 'l-admin/ruangkelas/get_dosen_data';

// Frontend Public
$route['jadwalkelas'] = 'l-web/jadwalkelas/index';
$route['jadwalkelas/detail'] = 'l-web/jadwalkelas/detail';
```

---

## Langkah 4: Testing

### A. Test Backend (Admin Panel)

1. **Login ke Admin Panel**
   ```
   http://cifirecms.test/l-admin
   ```
   Login dengan kredensial admin Anda

2. **Akses Menu Ruang Kelas**
   
   Jika menu belum muncul di sidebar, akses langsung via URL:
   ```
   http://cifirecms.test/l-admin/ruangkelas
   ```

3. **Test CRUD Ruang Kelas**
   - Klik tombol **"Tambah Ruang"**
   - Isi form dengan data test:
     - Kode Ruang: `TEST-01`
     - Nama Ruang: `Ruang Test`
     - Gedung: `A`
     - Kapasitas: `30`
     - Status: `Aktif`
   - Klik **"Simpan"**
   - Pastikan data muncul di tabel
   - Coba **Edit** dan **Hapus**

4. **Test CRUD Dosen**
   ```
   http://cifirecms.test/l-admin/ruangkelas/dosen
   ```
   - Klik **"Tambah Dosen"**
   - Isi data test:
     - Kode Dosen: `TEST001`
     - Nama: `Dosen Test`
     - Mata Kuliah: `Testing 101`
     - Status: `Aktif`
   - Simpan dan test edit/hapus

5. **Test CRUD Jadwal**
   ```
   http://cifirecms.test/l-admin/ruangkelas/jadwal
   ```
   - Klik **"Tambah Jadwal"**
   - Pilih ruang dan dosen yang sudah dibuat
   - Isi hari dan jam
   - Simpan

### B. Test Frontend (Public)

1. **Akses Halaman Public**
   ```
   http://cifirecms.test/jadwalkelas
   ```

2. **Cek Tampilan**
   - ✅ Harus muncul statistik di atas (4 card)
   - ✅ Harus muncul filter (Hari & Gedung)
   - ✅ Harus muncul card-card jadwal dengan data sample
   - ✅ Setiap card harus menampilkan:
     - Kode ruang
     - Status badge (warna)
     - Gedung badge
     - Mata kuliah
     - Nama dosen
     - Hari
     - Jam

3. **Test Fitur**
   - Test **Filter Hari**: Pilih hari berbeda, data harus berubah
   - Test **Filter Gedung**: Pilih gedung berbeda
   - Test **Klik Card**: Harus muncul modal popup dengan detail lengkap
   - Test **Responsive**: Resize browser, layout harus menyesuaikan

---

## Langkah 5: Troubleshooting

### ❌ Error: "404 Page Not Found"

**Penyebab**: Routing tidak terdeteksi atau .htaccess bermasalah

**Solusi**:
1. Pastikan file `.htaccess` ada di folder `public/`:
   ```apache
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php/$1 [L]
   ```

2. Pastikan mod_rewrite Apache aktif (di Laragon biasanya sudah)

3. Cek `app/config/config.php`:
   ```php
   $config['base_url'] = 'http://cifirecms.test/';
   $config['index_page'] = ''; // Harus kosong
   ```

4. Tambahkan routing manual (Langkah 3 di atas)

### ❌ Error: "Table doesn't exist"

**Penyebab**: Database belum di-import

**Solusi**:
1. Import ulang `database_migration.sql`
2. Cek nama database di `.env` atau `app/config/database.php`

### ❌ Datatable Tidak Muncul (Blank/Loading)

**Penyebab**: JavaScript error atau AJAX gagal

**Solusi**:
1. Buka **Developer Tools** (F12) → Tab **Console**
2. Lihat error yang muncul
3. Biasanya masalah CSRF token, cek file view pastikan ada:
   ```javascript
   var csrfName = '<?=$this->CI->security->get_csrf_token_name();?>';
   var csrfToken = '<?=$this->CI->security->get_csrf_hash();?>';
   ```

### ❌ Modal Detail Tidak Muncul

**Penyebab**: jQuery tidak terload atau AJAX error

**Solusi**:
1. Cek console browser (F12)
2. Pastikan jQuery sudah terload sebelum script modal
3. Cek network tab untuk AJAX request, pastikan return 200 OK

### ❌ Style Tampilan Berantakan

**Penyebab**: CSS tidak terload atau conflict

**Solusi**:
1. Hard refresh browser: `Ctrl + F5`
2. Clear cache browser
3. Cek file `jadwalkelas.php` pastikan tag `<style>` ada di dalam

### ❌ Status Ruang Tidak Berubah Otomatis

**Penyebab**: JavaScript time comparison error

**Solusi**:
1. Pastikan format waktu di database TIME bukan VARCHAR
2. Cek timezone server sama dengan timezone local

---

## Langkah 6: Menambahkan Menu di Sidebar Admin (Opsional)

Jika ingin menambahkan menu di sidebar admin panel:

### Opsi A: Via Database (Jika CMS Punya Menu Manager)

1. Login admin panel
2. Cari menu **Menu Manager** atau **Navigation**
3. Tambah menu baru:
   - Title: `Ruang Kelas`
   - URL: `l-admin/ruangkelas`
   - Icon: `licon-home` atau icon lain
   - Parent: Dashboard atau buat parent baru
   - Order: sesuaikan

### Opsi B: Manual Edit View (Jika Tidak Ada Menu Manager)

Cari file sidebar menu, biasanya di:
- `app/views/backend/partials/sidebar.php` atau
- `app/views/backend/dashboard.php`

Tambahkan menu item:
```html
<li>
    <a href="<?= admin_url('ruangkelas'); ?>">
        <i class="cificon licon-home"></i>
        <span>Ruang Kelas</span>
    </a>
    <ul class="sub-menu">
        <li><a href="<?= admin_url('ruangkelas'); ?>">Daftar Ruang</a></li>
        <li><a href="<?= admin_url('ruangkelas/dosen'); ?>">Dosen</a></li>
        <li><a href="<?= admin_url('ruangkelas/jadwal'); ?>">Jadwal</a></li>
    </ul>
</li>
```

---

## Langkah 7: Customization (Opsional)

### Mengubah Warna Theme

Edit file: `app/views/themes/sovi/jadwalkelas.php`

```css
/* Ganti gradient hero */
.jadwal-hero {
    background: linear-gradient(135deg, #FF6B6B 0%, #4ECDC4 100%);
}

/* Ganti warna card border */
.class-card {
    border-left: 5px solid #FF6B6B; /* Ganti warna */
}
```

### Menambah Field di Database

Jika ingin menambah field baru, misalnya "Foto Ruangan":

1. Alter table via SQL:
```sql
ALTER TABLE tb_ruang_kelas ADD COLUMN foto VARCHAR(255) AFTER keterangan;
```

2. Update Model: tambahkan field di query insert/update
3. Update Form: tambahkan input file upload
4. Update View: tampilkan foto

---

## ✅ Checklist Instalasi Berhasil

- [ ] Database 3 tabel sudah dibuat
- [ ] Sample data sudah ter-import (7 ruang, 5 dosen, 11 jadwal)
- [ ] Backend ruang kelas bisa diakses
- [ ] Datatable muncul dengan data
- [ ] Form tambah/edit berfungsi
- [ ] Frontend jadwalkelas bisa diakses
- [ ] Card jadwal muncul dengan style yang benar
- [ ] Modal detail berfungsi saat klik card
- [ ] Filter hari & gedung berfungsi
- [ ] Status real-time (Tersedia/Terpakai/Akan Digunakan) muncul

---

## 📞 Butuh Bantuan?

Jika masih ada masalah:

1. **Check Log Error**:
   ```
   app/logs/log-YYYY-MM-DD.php
   ```

2. **Enable Debug Mode**:
   Edit `public/index.php`:
   ```php
   define('ENVIRONMENT', 'development'); // Ubah dari production
   ```

3. **Browser Console**:
   Tekan `F12` → Tab Console untuk lihat JavaScript error

4. **Database Connection**:
   Cek `app/config/database.php` atau `.env` file

---

**Selamat! Instalasi selesai. Sistem Kelola Ruang Kelas sudah siap digunakan! 🎉**
