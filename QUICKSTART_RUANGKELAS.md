# 🚀 Quick Start - Sistem Ruang Kelas

## 3 Langkah Cepat untuk Mulai

### 1️⃣ Import Database (2 menit)
```bash
# Buka phpMyAdmin atau jalankan:
mysql -u root -p nama_database < database_migration.sql
```

### 2️⃣ Akses Backend Admin
```
http://cifirecms.test/l-admin/ruangkelas
```
✅ Login dengan akun admin Anda

### 3️⃣ Lihat Tampilan Public
```
http://cifirecms.test/jadwalkelas
```
✅ Langsung muncul jadwal dengan data sample!

---

## 📋 Data Sample yang Sudah Tersedia

Setelah import database, Anda langsung dapat:

### ✅ 7 Ruang Kelas
- UGM-101, UGM-102, UGM-201 (Gedung A)
- UGM-12, UGM-B201 (Gedung B)  
- UGM-C101, UGM-C102 (Gedung C)

### ✅ 5 Dosen
- Prof. Dr. Budi Santoso (Ilmu Politik)
- Dr. Siti Rahmawati (Sosiologi)
- Dr. Ahmad Fauzi (Pemrograman Web)
- Dr. Rina Kusuma (Pendidikan Kewarganegaraan)
- Prof. Ir. Joko Widodo (Sistem Informasi)

### ✅ 11 Jadwal Aktif
Senin sampai Jumat dengan berbagai waktu dan mata kuliah

---

## 🎯 Workflow Penggunaan

```
1. ADMIN PANEL
   ├─ Kelola Ruang Kelas (tambah/edit/hapus ruangan)
   ├─ Kelola Dosen (tambah dosen dengan mata kuliahnya)
   └─ Buat Jadwal (pilih ruang + dosen + waktu)
        └─ ✨ Mata kuliah OTOMATIS dari dosen
        └─ ✨ Validasi BENTROK otomatis

2. PUBLIC PAGE
   ├─ Filter berdasarkan Hari atau Gedung
   ├─ Lihat status REAL-TIME:
   │   ├─ 🟢 Selesai
   │   ├─ 🟡 Akan Digunakan  
   │   └─ 🔴 Sedang Digunakan
   └─ Klik card → popup detail lengkap
```

---

## 💡 Tips Cepat

### Membuat Jadwal Baru
1. Buat dulu Ruangan (jika belum ada)
2. Buat Dosen dengan mata kuliahnya
3. Buat Jadwal → Pilih ruang & dosen
4. **Mata kuliah otomatis terisi!**

### Filter di Public Page
- Default: Jadwal hari ini
- Filter Hari: Lihat jadwal hari tertentu
- Filter Gedung: Lihat jadwal per gedung
- Kombinasi: Hari + Gedung

### Status Otomatis
Status berubah otomatis sesuai waktu:
- **Sebelum jam mulai** = 🟡 Akan Digunakan
- **Saat berlangsung** = 🔴 Sedang Digunakan  
- **Setelah selesai** = 🟢 Selesai

---

## 🎨 Tampilan Public Features

✨ **Design Modern**
- Gradient hero section
- Card dengan shadow & hover effect
- Badge untuk status & gedung
- Modal popup untuk detail

✨ **Responsive**
- Desktop: 3 kolom
- Tablet: 2 kolom
- Mobile: 1 kolom

✨ **Statistik Dashboard**
- Total Ruang Aktif
- Total Jadwal Aktif
- Total Dosen Aktif
- Jadwal Hari Ini

---

## 🔧 Troubleshooting Cepat

### ❌ Jadwal tidak muncul?
- Pastikan status jadwal = **"aktif"**
- Pastikan status ruang = **"aktif"**
- Cek filter yang dipilih

### ❌ Error saat simpan jadwal?
- Cek bentrok: ruang sama, hari sama, jam overlap
- Pastikan jam selesai > jam mulai

### ❌ Modal tidak muncul?
- Tekan F12, cek console untuk error
- Pastikan jQuery sudah terload

---

## 📁 File Penting

```
database_migration.sql          ← Import ini dulu!
app/models/mod/Ruangkelas_model.php
app/controllers/l-admin/Ruangkelas.php
app/controllers/l-web/Jadwalkelas.php
app/views/backend/ruangkelas/   ← 6 file view backend
app/views/themes/sovi/jadwalkelas.php
```

---

## 📖 Dokumentasi Lengkap

- `README_RUANGKELAS.md` - Dokumentasi lengkap fitur & customization
- `INSTALASI_RUANGKELAS.md` - Panduan instalasi detail step-by-step

---

## ✅ Checklist Awal

- [ ] Import `database_migration.sql`
- [ ] Cek 3 tabel baru di database
- [ ] Login admin, akses `/l-admin/ruangkelas`
- [ ] Lihat data sample di tabel
- [ ] Buka `/jadwalkelas` di browser
- [ ] Test filter hari & gedung
- [ ] Klik card, cek modal detail

**Selesai dalam 5 menit! 🎉**

---

## 🚀 Next Steps

1. **Hapus Data Sample** (jika perlu):
   ```sql
   TRUNCATE tb_jadwal_kelas;
   TRUNCATE tb_dosen;
   TRUNCATE tb_ruang_kelas;
   ```

2. **Input Data Real**:
   - Masukkan ruang kelas sesuai kampus Anda
   - Masukkan data dosen dengan mata kuliah
   - Buat jadwal semester aktif

3. **Customize Tampilan**:
   - Edit warna di CSS
   - Ubah text/label sesuai kebutuhan
   - Tambah logo institusi

4. **Share Link Public**:
   ```
   Berikan link: http://domain-anda.com/jadwalkelas
   ```
   Mahasiswa bisa langsung cek jadwal kelas!

---

**Happy Coding! 💻✨**

Butuh bantuan? Cek `INSTALASI_RUANGKELAS.md` untuk troubleshooting detail.
