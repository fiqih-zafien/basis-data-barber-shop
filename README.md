# PANDUAN SETUP IBIZA BARBERSHOP - Database & Backend

## 📋 Daftar Isi
1. [Setup Database](#setup-database)
2. [Struktur Database](#struktur-database)
3. [Fitur Sistem](#fitur-sistem)
4. [Cara Testing](#cara-testing)
5. [Screenshot & Demo](#screenshot--demo)
6. [FAQ & Troubleshooting](#faq--troubleshooting)

---

## 🔧 Setup Database

### Langkah 1: Membuat Database
1. Buka **Laragon Control Panel** atau **phpMyAdmin**
2. Pilih **New** → **Database**
3. Ketik nama database: `db_barbershop`
4. Klik **Create**

### Langkah 2: Import File SQL
1. Masuk ke phpMyAdmin (http://localhost/phpmyadmin)
2. Pilih database `db_barbershop` yang baru dibuat
3. Klik tab **Import**
4. **Pilih file** → `db-barber.sql` (struktur tabel)
5. Klik **Go** untuk import struktur tabel
6. Ulangi langkah 3-5 dengan `data-dummy.sql` (untuk data dummy)

### Langkah 3: Verifikasi Koneksi Database
1. Buka file `config.php` di folder project
2. Pastikan setting sudah sesuai:
   ```php
   $host = "localhost";      // ✅ Default Laragon
   $user = "root";           // ✅ Default user MySQL
   $password = "";           // ✅ Default Laragon (kosong)
   $database = "db_barbershop"; // ✅ Nama database yang dibuat
   ```

---

## 📊 Struktur Database

### Tabel Utama:

#### 1. **CABANG**
- Menyimpan informasi cabang barbershop
- Kolom: ID_CABANG, NAMA_CABANG, JAM_OPRASIONAL, ALAMAT_CABANG

#### 2. **PEGAWAI**
- Menyimpan data karyawan barbershop
- Kolom: ID_PEGAWAI, ID_CABANG, NAMA_PEGAWAI, POSISI_PEGAWAI, NO_HP_PEGAWAI, ALAMAT_PEGAWAI, STATUS_PEGAWAI
- **Login System**: Username = NAMA_PEGAWAI, Password = ID_PEGAWAI

#### 3. **PELANGGAN**
- Menyimpan data customer
- Kolom: ID_PELANGGAN, ID_PEGAWAI, NAMA_PELANGGAN, NO_HP_PELANGGAN, ALAMAT_PELANGGAN, TANGGAL_POTONG

#### 4. **LAYANAN**
- Menyimpan jenis-jenis layanan yang ditawarkan
- Kolom: ID_LAYANAN, ID_PELANGGAN, NAMA_LAYANAN, HARGA_LAYANAN, DESKRIPSI

#### 5. **PEMESANAN** ⭐ (Proses Bisnis Utama)
- Menyimpan pemesanan/booking dari pelanggan
- Kolom: KODE_PEMESANAN, ID_PEGAWAI, ID_PELANGGAN, ID_CABANG, TANGGAL_PESAN, TANGGAL_KEDATANGAN
- Ini adalah transactional data yang paling penting

#### 6. **PEMESANAN_LAYANAN**
- Relasi many-to-many antara PEMESANAN dan LAYANAN
- Menyimpan layanan apa saja yang dipesan pada pemesanan tertentu

#### 7. **TRANSAKSI**
- Menyimpan riwayat pembayaran/transaksi
- Kolom: ID_TRANSAKSI, ID_PELANGGAN, ID_PEGAWAI, ID_CABANG, TANGGAL_TRANSAKSI, TOTAL_PEMBAYARAN

#### 8. **PRODUK**
- Menyimpan produk yang dijual (pomade, sampo, dll)
- Kolom: ID_PRODUK, NAMA_PRODUK, JENIS_PRODUK, STOK_PRODUK, HARGA_PRODUK

#### 9. **PELANGGAN_MEMBELI**
- Relasi many-to-many antara PELANGGAN dan PRODUK

#### 10. **ULASAN**
- Menyimpan review/rating dari pelanggan
- Kolom: ID_ULASAN, ID_PELANGGAN, KOMENTAR, RATING

---

## ⭐ Fitur Sistem

### 1. **Login System** 🔐
- **File**: `login.php`
- **Akses**: http://localhost/Basdat_UI/login.php
- **Demo Credentials**:
  - Username: `Budi` (Nama Pegawai)
  - Password: `P001` (ID Pegawai)
- Menggunakan SESSION untuk keamanan

### 2. **Dashboard** 📊
- **File**: `dashboard.php`
- **Akses**: Otomatis redirect setelah login berhasil
- **Fitur**:
  - 📈 Statistik: Total Pemesanan, Pelanggan, Pegawai, Layanan
  - ➕ **Form Tambah Pemesanan** (CREATE)
  - 📋 Tabel Data Pemesanan (READ)
  - 🗑️ Delete Pemesanan (DELETE)
  - 🔗 Link Detail Pemesanan

### 3. **Detail Pemesanan & Report** 📄
- **File**: `detail_pemesanan.php`
- **Akses**: Klik tombol "Detail" pada tabel pemesanan
- **Fitur**:
  - Menampilkan semua data pemesanan (relasi JOIN)
  - Informasi Pelanggan, Pegawai, Cabang
  - Daftar Layanan yang dipesan + Total Harga
  - 🖨️ **Print Button** - Cetak report sebagai bukti fisik

### 4. **Logout** 🚪
- **File**: `logout.php`
- Menghapus SESSION dan redirect ke home page

---

## 🧪 Cara Testing

### Test Login
1. Buka: `http://localhost/Basdat_UI/login.php`
2. Masukkan:
   - Username: `Budi`
   - Password: `P001`
3. Klik **Login**
4. ✅ Seharusnya masuk ke Dashboard

### Test CRUD Pemesanan
1. Di Dashboard, scroll ke bagian **"Buat Pemesanan Baru"**
2. **CREATE**: Isi form:
   - Kode Pemesanan: `PM006`
   - Pelanggan: Pilih dari dropdown
   - Pegawai: Pilih dari dropdown
   - Cabang: Pilih dari dropdown
   - Tanggal Pesan: Tanggal hari ini
   - Tanggal Kedatangan: Tanggal besok
   - Klik **"Buat Pemesanan"**
3. ✅ Data muncul di tabel bawah

### Test READ & View Detail
1. Di tabel "Data Pemesanan", klik tombol **"Detail"**
2. Halaman `detail_pemesanan.php` terbuka
3. ✅ Lihat semua data dengan relasi yang benar

### Test DELETE
1. Di tabel "Data Pemesanan", klik **"Hapus"**
2. Konfirmasi delete
3. ✅ Data hilang dari database

### Test Print Report
1. Buka detail pemesanan
2. Klik **"Cetak Laporan"**
3. ✅ Print dialog terbuka dengan format report profesional

---

## 📸 Screenshot & Demo

### Proses Bisnis Komplit: Pemesanan → Simpan → Report

#### 1. **Step 1: Input Form (Create)**
- Lokasi: Dashboard section "Buat Pemesanan Baru"
- Form lengkap dengan validasi
- Dropdown otomatis dari database

#### 2. **Step 2: Data Tersimpan (Read)**
- Lokasi: Dashboard section "Data Pemesanan"
- Tabel menampilkan semua pemesanan
- Join dengan PELANGGAN, PEGAWAI, CABANG

#### 3. **Step 3: Report (Print)**
- Lokasi: detail_pemesanan.php
- Menampilkan laporan profesional
- Include: Info Pemesanan, Pelanggan, Pegawai, Cabang, Layanan
- Total Harga + Print Button

---

## 📝 Sample Query dari Aljabar Relasional

Semua query ini sudah diimplementasikan di dalam PHP:

### 1. **Projection** (Tampilkan kolom tertentu)
```sql
SELECT NAMA_PELANGGAN, NO_HP_PELANGGAN FROM PELANGGAN;
```

### 2. **Selection** (Filter berdasarkan kondisi)
```sql
SELECT * FROM PELANGGAN WHERE ALAMAT_PELANGGAN LIKE '%Jakarta%';
```

### 3. **Join** (Relasi antar tabel)
```sql
SELECT p.KODE_PEMESANAN, pl.NAMA_PELANGGAN, pg.NAMA_PEGAWAI, c.NAMA_CABANG
FROM PEMESANAN p
LEFT JOIN PELANGGAN pl ON p.ID_PELANGGAN = pl.ID_PELANGGAN
LEFT JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
LEFT JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG;
```

### 4. **Aggregation** (Group & Count)
```sql
SELECT c.NAMA_CABANG, COUNT(*) as total_pemesanan
FROM PEMESANAN p
JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
GROUP BY c.ID_CABANG;
```

### 5. **Natural Join** (Join dengan ALL fields)
```sql
SELECT p.*, pl.NAMA_PELANGGAN, pl.NO_HP_PELANGGAN,
       pg.NAMA_PEGAWAI, pg.POSISI_PEGAWAI,
       c.NAMA_CABANG, c.ALAMAT_CABANG
FROM PEMESANAN p
LEFT JOIN PELANGGAN pl ON p.ID_PELANGGAN = pl.ID_PELANGGAN
LEFT JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
LEFT JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
ORDER BY p.TANGGAL_PESAN DESC;
```

---

## ❓ FAQ & Troubleshooting

### Q: Koneksi Database Error
**A**: Pastikan:
1. MySQL/Laragon sudah running
2. Database `db_barbershop` sudah dibuat
3. File `config.php` setting sudah benar
4. SQL files (db-barber.sql + data-dummy.sql) sudah di-import

### Q: Login Tidak Berhasil
**A**: 
- Pastikan username = NAMA_PEGAWAI dari tabel (case-sensitive)
- Password = ID_PEGAWAI
- Contoh: Username: `Budi`, Password: `P001`
- Status pegawai harus "Aktif"

### Q: Form Dropdown Kosong
**A**: Data di database belum di-import. Jalankan:
1. Import `db-barber.sql` untuk struktur
2. Import `data-dummy.sql` untuk data dummy

### Q: Session Hilang / Logout Otomatis
**A**: Browser restart atau clear cookies. Session otomatis expired setelah browser ditutup.

### Q: Print Report Tidak Sesuai
**A**: Gunakan Print Preview (Ctrl+P) dan:
1. Disable header/footer
2. Pilih A4 landscape untuk hasil optimal
3. Margins: 0.5 inch semua sisi

### Q: Ingin Tambah User Login Baru
**A**: 
1. Buka phpMyAdmin → tabel PEGAWAI
2. Insert data pegawai baru
3. Pastikan STATUS_PEGAWAI = "Aktif"
4. Login dengan NAMA_PEGAWAI sebagai username dan ID_PEGAWAI sebagai password

---

## 📁 File Structure
```
Basdat_UI/
├── config.php                 # Koneksi database
├── login.php                  # Halaman login
├── dashboard.php              # Dashboard utama (CRUD)
├── detail_pemesanan.php       # Detail & Report
├── logout.php                 # Logout
├── index.php                  # Home page (sudah update)
├── db-barber.sql             # Script struktur database
├── data-dummy.sql            # Script data dummy
├── style.css                 # Styling
├── contact.php, price.php, location.php, review.php # File lain
└── README.md                 # File ini
```

---

## 🎯 Kesimpulan

Sistem ini sudah **komplit** untuk keperluan mini project dengan:
✅ Database yang terstruktur (10 tabel)
✅ Login system dengan session
✅ CRUD operations (Create, Read, Delete)
✅ Join queries dengan relasi yang benar
✅ Report dengan print functionality
✅ Proses bisnis komplit (Pemesanan → Simpan → Cetak Report)

Siap untuk **presentasi dan mendapatkan nilai maksimal** dari dosen!

---

**Dibuat untuk: IBIZA BARBERSHOP Mini Project**
**Status: Ready for Presentation ✅**
**Last Updated: December 17, 2025**
