# 🔧 Troubleshooting - Database Berhasil Di-import!

## ✅ Status Database
**Database berhasil di-import!**

- ✅ 3 Tabel dibuat: `tb_ruang_kelas`, `tb_dosen`, `tb_jadwal_kelas`
- ✅ 7 Ruang Kelas
- ✅ 5 Dosen  
- ✅ 11 Jadwal

---

## 🔧 Langkah Selanjutnya

### 1. Restart Laragon
1. Buka aplikasi **Laragon**
2. Klik **Stop All**
3. Tunggu beberapa detik
4. Klik **Start All**

### 2. Test Akses Website

#### Test 1: PHP Info
Buka browser dan akses:
```
http://cifirecms.test/test.php
```
✅ Harus muncul halaman PHP Info

#### Test 2: Homepage Project
```
http://cifirecms.test/
```
✅ Harus muncul homepage CiFireCMS

#### Test 3: Backend Admin
```
http://cifirecms.test/l-admin
```
✅ Login dengan akun admin Anda

#### Test 4: Halaman Ruang Kelas Backend
```
http://cifirecms.test/l-admin/ruangkelas
```
✅ Harus muncul halaman kelola ruang kelas dengan data

#### Test 5: Halaman Public Jadwal
```
http://cifirecms.test/jadwalkelas
```
✅ Harus muncul halaman jadwal dengan card-card menarik

---

## ❌ Jika Masih Error "Laragon Page"

### Solusi A: Clear Browser Cache
1. Tekan `Ctrl + Shift + Delete`
2. Pilih "Cached images and files"
3. Clear cache
4. Refresh page dengan `Ctrl + F5`

### Solusi B: Restart Apache di Laragon
Di aplikasi Laragon:
1. Klik kanan **Apache**
2. Pilih **Reload**
3. Tunggu beberapa detik
4. Akses lagi di browser

### Solusi C: Cek .env File
File `.env` sudah diperbaiki dengan:
```
CI_ENV=development
BASE_URL=http://cifirecms.test/
```

### Solusi D: Akses Langsung ke Index.php
Jika masih error, coba akses:
```
http://cifirecms.test/index.php
```

---

## 🔧 Fix phpMyAdmin Forbidden

Jika ingin akses phpMyAdmin juga, edit file:
```
C:\laragon\etc\apache2\sites-enabled\00-default.conf
```

Cari bagian phpMyAdmin dan pastikan ada:
```apache
<Directory "C:/laragon/etc/apps/phpMyAdmin">
    AllowOverride All
    Require all granted
</Directory>
```

Lalu restart Apache.

---

## 📊 Verifikasi Database (Manual)

Anda bisa cek database kapan saja dengan command:

```powershell
# Lihat daftar tabel
c:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root cifirecms_db -e "SHOW TABLES;"

# Lihat data ruang kelas
c:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root cifirecms_db -e "SELECT * FROM tb_ruang_kelas;"

# Lihat data dosen
c:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root cifirecms_db -e "SELECT * FROM tb_dosen;"

# Lihat data jadwal
c:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root cifirecms_db -e "SELECT * FROM tb_jadwal_kelas;"
```

---

## 🎯 Quick Test Checklist

Setelah restart Laragon, test satu per satu:

- [ ] http://cifirecms.test/test.php → Muncul PHP Info
- [ ] http://cifirecms.test/ → Homepage CiFireCMS
- [ ] http://cifirecms.test/l-admin → Login page admin
- [ ] http://cifirecms.test/l-admin/ruangkelas → Halaman ruang kelas
- [ ] http://cifirecms.test/jadwalkelas → Halaman public jadwal

---

## 💡 Tips

1. **Selalu gunakan `cifirecms.test`** bukan `localhost/cifirecms`
2. **Restart Laragon** setelah perubahan konfigurasi
3. **Clear cache browser** jika tampilan tidak berubah
4. **Cek console browser (F12)** untuk lihat JavaScript error

---

## 🆘 Jika Masih Bermasalah

Screenshot error yang muncul dan:
1. Cek console browser (F12 → Console tab)
2. Cek network tab (F12 → Network tab)
3. Lihat file log: `app/logs/log-[tanggal].php`

---

**Database sudah siap! Tinggal restart Laragon dan test akses website! 🚀**
