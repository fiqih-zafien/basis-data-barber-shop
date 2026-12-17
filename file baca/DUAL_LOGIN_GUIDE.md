# 🔐 DUAL LOGIN SYSTEM - ADMIN & CLIENT

Sistem login sudah diupdate dengan 2 tipe login terpisah untuk Admin/Staff dan Customer!

---

## 📋 SISTEM LOGIN YANG BARU

### **1. Login Utama (Pilihan)** 
- **URL**: http://localhost/Basdat_UI/login.php
- **Tampilan**: 2 pilihan button
  - **Admin / Staff** → admin_login.php
  - **Customer** → client_login.php

---

## 🔓 LOGIN ADMIN

### **File**: `admin_login.php`
- **Login dari**: Tabel `PEGAWAI`
- **Username**: Nama Pegawai (dari kolom `NAMA_PEGAWAI`)
- **Password**: ID Pegawai (dari kolom `ID_PEGAWAI`)

### **Demo Credentials**:
```
Username: Budi
Password: P001
```

### **Akses Setelah Login**:
- **URL**: admin_dashboard.php
- **Fitur**:
  - ✅ Statistik dashboard
  - ✅ Form buat pemesanan
  - ✅ Tabel data pemesanan (dengan JOIN)
  - ✅ Delete pemesanan
  - ✅ Lihat detail & print report
  - ✅ Logout

### **Data Yang Disimpan di Session**:
```php
$_SESSION['user_type'] = 'admin';
$_SESSION['id_pegawai'] = '...';
$_SESSION['nama_pegawai'] = '...';
$_SESSION['posisi'] = '...';
$_SESSION['id_cabang'] = '...';
```

---

## 👤 LOGIN CUSTOMER

### **File**: `client_login.php`
- **Login dari**: Tabel `PELANGGAN`
- **Username**: Nama Lengkap Pelanggan (dari kolom `NAMA_PELANGGAN`)
- **Password**: ID Pelanggan (dari kolom `ID_PELANGGAN`)

### **Demo Credentials**:
```
Username: Andi Wijaya
Password: PL001
```

### **Akses Setelah Login**:
- **URL**: client_dashboard.php
- **Fitur**:
  - ✅ Welcome banner
  - ✅ Info cards: Pemesanan aktif, Total pemesanan, Total transaksi
  - ✅ Tabel riwayat pemesanan (hanya milik mereka)
  - ✅ Status pemesanan (Pending/Selesai)
  - ✅ Lihat detail pemesanan
  - ✅ Tabel riwayat transaksi
  - ✅ Logout

### **Data Yang Disimpan di Session**:
```php
$_SESSION['user_type'] = 'client';
$_SESSION['id_pelanggan'] = '...';
$_SESSION['nama_pelanggan'] = '...';
$_SESSION['no_hp_pelanggan'] = '...';
$_SESSION['alamat_pelanggan'] = '...';
```

---

## 📁 FILE STRUCTURE

```
Basdat_UI/
├── login.php                 ← LOGIN PILIHAN (Admin or Client)
│
├── admin_login.php           ← LOGIN UNTUK ADMIN/STAFF
├── admin_dashboard.php       ← DASHBOARD ADMIN (CRUD operations)
├── detail_pemesanan.php      ← DETAIL PEMESANAN (untuk keduanya)
│
├── client_login.php          ← LOGIN UNTUK CUSTOMER
├── client_dashboard.php      ← DASHBOARD CUSTOMER (view only)
│
├── logout.php                ← LOGOUT (untuk keduanya)
└── index.php                 ← HOME (updated link)
```

---

## 🎬 FLOW DIAGRAM

```
index.php
   ↓
login.php (Pilih Admin/Customer)
   ├─→ Admin Login
   │      ↓
   │   admin_login.php
   │      ↓
   │   ✅ Verified → admin_dashboard.php
   │                 (Full CRUD, Statistics, Manage)
   │
   └─→ Customer Login
          ↓
       client_login.php
          ↓
       ✅ Verified → client_dashboard.php
                    (View Bookings, Transactions, Track Status)

Dari manapun:
   ↓
logout.php (destroy session)
   ↓
login.php (kembali ke pilihan login)
```

---

## 🔑 KEAMANAN & FITUR

### **Security Features**:
- ✅ Session checking di setiap page
- ✅ User type verification (admin vs client)
- ✅ Auto redirect ke login jika session tidak valid
- ✅ Prepared statements (SQL injection protection)

### **Data Isolation**:
- ✅ Admin bisa lihat SEMUA pemesanan
- ✅ Customer hanya bisa lihat pemesanan MEREKA SENDIRI
- ✅ Admin bisa CREATE/READ/DELETE
- ✅ Customer hanya bisa READ

---

## 📊 ADMIN DASHBOARD FITUR

### **Statistik**:
- Total Pemesanan
- Total Pelanggan
- Total Pegawai
- Total Layanan

### **Form Buat Pemesanan**:
- Kode Pemesanan (input)
- Pelanggan (dropdown)
- Pegawai (dropdown)
- Cabang (dropdown)
- Tanggal Pesan (date picker)
- Tanggal Kedatangan (date picker)

### **Tabel Pemesanan**:
- Kolom: Kode, Pelanggan, Pegawai, Cabang, Tanggal Pesan, Tanggal Kedatangan
- Aksi: Detail (view), Hapus (delete)

### **Query JOIN**:
```sql
SELECT p.*, pl.NAMA_PELANGGAN, pg.NAMA_PEGAWAI, c.NAMA_CABANG
FROM PEMESANAN p
LEFT JOIN PELANGGAN pl ON p.ID_PELANGGAN = pl.ID_PELANGGAN
LEFT JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
LEFT JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
```

---

## 👥 CLIENT DASHBOARD FITUR

### **Welcome Section**:
- Nama customer
- Greeting message

### **Info Cards**:
- Pemesanan Aktif (count pemesanan dengan TANGGAL_KEDATANGAN >= hari ini)
- Total Pemesanan (count semua pemesanan)
- Total Transaksi (sum TOTAL_PEMBAYARAN)

### **Tabel Riwayat Pemesanan**:
- Filter: WHERE ID_PELANGGAN = customer's ID
- Kolom: Kode, Pegawai, Cabang, Tanggal Pesan, Tanggal Kedatangan, Status
- Status otomatis: Pending (if TANGGAL_KEDATANGAN >= hari ini) atau Selesai
- Aksi: Detail

### **Tabel Riwayat Transaksi**:
- Filter: WHERE ID_PELANGGAN = customer's ID
- Kolom: ID Transaksi, Tanggal, Pegawai, Cabang, Jumlah
- Sorted: DESC by TANGGAL_TRANSAKSI

---

## ✅ TESTING CREDENTIALS

### **Admin Credentials**:
| Username | Password | Role |
|----------|----------|------|
| Budi | P001 | Barber Kepala |
| Ahmad | P002 | Barber |
| Rini | P003 | Resepsionis |
| Joni | P004 | Barber Kepala |
| Hendra | P005 | Barber |
| Bambang | P006 | Barber Kepala |

### **Customer Credentials**:
| Username | Password | Contact |
|----------|----------|---------|
| Andi Wijaya | PL001 | 081987654321 |
| Budi Santoso | PL002 | 081987654322 |
| Citra Dewi | PL003 | 081987654323 |
| Doni Hermawan | PL004 | 082098765432 |
| Erwin Kusuma | PL005 | 083123456789 |

---

## 🚀 CARA TEST

### **Test Admin Login**:
1. Buka: http://localhost/Basdat_UI/login.php
2. Klik **"Admin / Staff"**
3. Username: `Budi` | Password: `P001`
4. Klik **Login Admin**
5. ✅ Masuk ke `admin_dashboard.php`
6. Lihat statistik, form, tabel
7. Klik logout

### **Test Customer Login**:
1. Buka: http://localhost/Basdat_UI/login.php
2. Klik **"Customer"**
3. Username: `Andi Wijaya` | Password: `PL001`
4. Klik **Login Customer**
5. ✅ Masuk ke `client_dashboard.php`
6. Lihat welcome, info cards, pemesanan mereka
7. Klik logout

### **Test Session Check**:
1. Coba akses: http://localhost/Basdat_UI/admin_dashboard.php (tanpa login)
2. ❌ Auto redirect ke login.php
3. (sama untuk client_dashboard.php)

---

## 📝 NOTES

- **Session timeout**: Otomatis hilang saat browser ditutup
- **User type check**: Di setiap page ada validasi user_type
- **Password demo**: ID pegawai/pelanggan (untuk kemudahan testing)
- **Real implementation**: Gunakan password hashing (password_hash) di production
- **Responsive**: Dashboard keduanya responsive untuk mobile

---

## 🎯 UNTUK PRESENTASI

Demostrasikan:
1. **Login Page**: Tunjukkan pilihan Admin & Customer
2. **Admin Login**: Budi/P001 → Dashboard CRUD
3. **Customer Login**: Andi Wijaya/PL001 → Dashboard tracking
4. **Join Query**: Di admin dashboard, tunjukkan JOIN bekerja
5. **Data Isolation**: Customer hanya lihat data mereka
6. **Logout**: Kembali ke login page

---

**Status: DUAL LOGIN SYSTEM READY ✅**

Sekarang sistemnya lebih professional dengan 2 tipe user berbeda!

