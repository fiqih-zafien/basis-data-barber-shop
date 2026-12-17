# 🎯 COMPLETE CUSTOMER BOOKING FLOW - DOCUMENTATION

## 📋 RINGKASAN ALUR SISTEM

Sistem booking barbershop IBIZA sekarang memiliki **complete customer journey** dari registrasi hingga pemesanan:

```
REGISTER → LOGIN → PRICE LIST (Pilih Layanan) → LOCATION (Pilih Cabang) 
→ TRANSACTION (Bayar) → RECEIPT (Struk Digital)
```

---

## 🚀 STEP-BY-STEP ALUR

### **STEP 1: REGISTRASI (register.php)**

**Tujuan:** Customer baru mendaftar dan membuat akun

**Flow:**
```
Customer → Klik "Daftar Akun Baru" → Isi Form:
  - Nama Lengkap (username untuk login)
  - Nomor HP (validasi 10-15 digit)
  - Alamat Lengkap
→ Submit → Database INSERT ke PELANGGAN
→ Sistem auto-generate ID_PELANGGAN (PL001, PL002, dst)
→ Success Page dengan credentials
```

**Database Interaction:**
- **Table:** `PELANGGAN`
- **Columns:** 
  - `ID_PELANGGAN` (auto-generated: PL + sequential number)
  - `NAMA_PELANGGAN` (akan jadi username untuk login)
  - `NO_HP_PELANGGAN`
  - `ALAMAT_PELANGGAN`
  - `TANGGAL_DAFTAR` (NOW())

**Validasi:**
- ✓ Nama tidak boleh kosong
- ✓ No. HP harus 10-15 digit
- ✓ Nama tidak boleh duplikat (check existing)
- ✓ Alamat tidak boleh kosong

**Success Handling:**
- Display ID_PELANGGAN yang baru dibuat
- Instruksi: Username = NAMA_PELANGGAN, Password = ID_PELANGGAN
- Link ke login page

---

### **STEP 2: LOGIN (client_login.php)**

**Tujuan:** Customer login menggunakan credentials dari registrasi

**Flow:**
```
Customer Login Page:
  - Username: Masukkan nama (NAMA_PELANGGAN)
  - Password: Masukkan ID (ID_PELANGGAN)
→ Validasi di database PELANGGAN
→ Query: SELECT * FROM PELANGGAN WHERE NAMA_PELANGGAN = ?
→ Check: Password == ID_PELANGGAN
→ Jika valid:
    - Set $_SESSION['logged_in'] = true
    - Set $_SESSION['user_type'] = 'client'
    - Set $_SESSION['id_pelanggan'] = PL001 (dll)
    - Set $_SESSION['nama_pelanggan'] = Andi Wijaya (dll)
    - Set $_SESSION['no_hp_pelanggan'] = ...
    - Set $_SESSION['alamat_pelanggan'] = ...
    - Redirect ke client_dashboard.php
→ Jika invalid: Show error message
```

**Demo Credentials:**
```
Username: Andi Wijaya
Password: PL001
```

**Session Storage:**
```php
$_SESSION['user_type'] = 'client'
$_SESSION['id_pelanggan'] = 'PL001'
$_SESSION['nama_pelanggan'] = 'Andi Wijaya'
$_SESSION['no_hp_pelanggan'] = '08123456789'
$_SESSION['alamat_pelanggan'] = '...'
```

---

### **STEP 3: CLIENT DASHBOARD (client_dashboard.php)**

**Tujuan:** Customer melihat dashboard mereka dengan option untuk pesan

**Features:**
- ✓ Welcome banner dengan nama customer
- ✓ 3 info cards (Pemesanan aktif, Total pemesanan, Total transaksi)
- ✓ Riwayat pemesanan dengan status
- ✓ Riwayat transaksi
- ✓ **BUTTON: "PESAN LAYANAN BARU"** → Link ke `price_list.php`

**Data Isolation:**
```sql
SELECT * FROM PEMESANAN WHERE ID_PELANGGAN = $id_pelanggan
SELECT * FROM TRANSAKSI WHERE ID_PELANGGAN = $id_pelanggan
```

---

### **STEP 4: PRICE LIST (price_list.php)**

**Tujuan:** Customer memilih 1 atau lebih layanan yang ingin dipesan

**Flow:**
```
Price List Page:
  ↓
Tampilkan semua layanan dari database LAYANAN:
  - Haircut (Rp 50.000)
  - Shaving (Rp 40.000)
  - Cream Bath (Rp 75.000)
  - Beard (Rp 35.000)
  - dll
  ↓
Customer KLIK layanan (bisa multiple):
  - Layanan ditambahkan ke session array
  - $_SESSION['selected_services'][] = {
      'id': 'L001',
      'nama': 'Haircut',
      'harga': 50000
    }
  ↓
Summary section menampilkan:
  - List layanan yang dipilih
  - Harga per layanan
  - Total harga gabungan
  ↓
Button "LANJUT KE LOKASI" → location.php
```

**Session Storage:**
```php
$_SESSION['selected_services'] = [
    [
        'id' => 'L001',
        'nama' => 'Haircut',
        'harga' => 50000
    ],
    [
        'id' => 'L002',
        'nama' => 'Shaving',
        'harga' => 40000
    ]
];
// Total: Rp 90.000
```

**Database Query:**
```sql
SELECT ID_LAYANAN, NAMA_LAYANAN, HARGA_LAYANAN 
FROM LAYANAN 
ORDER BY NAMA_LAYANAN ASC
```

**Validasi:**
- ✓ Minimal 1 layanan harus dipilih
- ✓ Button "Lanjut" disabled jika belum ada pilihan

---

### **STEP 5: LOCATION SELECTION (location.php)**

**Tujuan:** Customer memilih cabang mana yang ingin dikunjungi & optional tambah produk

**Flow:**
```
Location Page:
  ↓
Tampilkan semua cabang dari database CABANG:
  - IBIZA Tegalsari (alamat, no HP)
  - IBIZA Sawahan (alamat, no HP)
  - IBIZA Jambangan (alamat, no HP)
  - dll
  ↓
Customer KLIK 1 cabang (single choice):
  - $_SESSION['selected_cabang'] = 'C001'
  ↓
SIDEBAR (Optional):
  - Summary list layanan yang sudah dipilih di step 4
  - Total harga dari step 4
  - **OPTIONAL:** Tambah Produk dari tabel PRODUK:
    * Pomade / Hair Wax
    * Shampoo Premium
    * Beard Oil
    * dll
  - Jika tambah produk:
    * $_SESSION['selected_products'][] = {
        'id': 'PR001',
        'nama': 'Pomade',
        'harga': 75000,
        'qty': 1,
        'total': 75000
      }
    * Update total harga = layanan + produk
  ↓
Button "LANJUT KE PEMBAYARAN" → transaction.php
```

**Session Storage:**
```php
$_SESSION['selected_cabang'] = 'C001'

// Optional produk
$_SESSION['selected_products'] = [
    [
        'id' => 'PR001',
        'nama' => 'Pomade',
        'harga' => 75000,
        'qty' => 1,
        'total' => 75000
    ]
];
```

**Database Queries:**
```sql
SELECT ID_CABANG, NAMA_CABANG, ALAMAT_CABANG, NO_HP_CABANG 
FROM CABANG 
ORDER BY NAMA_CABANG ASC

SELECT ID_PRODUK, NAMA_PRODUK, HARGA_PRODUK 
FROM PRODUK 
ORDER BY NAMA_PRODUK ASC
```

**Validasi:**
- ✓ Minimal 1 cabang harus dipilih
- ✓ Button "Lanjut" disabled jika belum ada pilihan cabang

---

### **STEP 6: TRANSACTION/CHECKOUT (transaction.php)**

**Tujuan:** Customer melakukan pembayaran dan konfirmasi pesanan

**Flow:**
```
Transaction Page:
  ↓
Form dengan field:
  1. Pilih Barber/Staff (dropdown dari PEGAWAI)
  2. Pilih Tanggal Kedatangan (date picker, min: today)
  3. Metode Pembayaran (dropdown):
     - Tunai
     - Debit Card
     - Kredit Card
     - E-Wallet (GoPay/OVO/Dana)
     - Transfer Bank
  ↓
Summary Display (read-only):
  - Lokasi Cabang (dari step 5)
  - List Layanan (dari step 4)
  - List Produk (dari step 5)
  - Total Harga
  ↓
Customer Submit Form
  ↓
DATABASE TRANSACTIONS (Multi-step insert):
  
  1. INSERT ke PEMESANAN:
     - ID_PEMESANAN: auto-generate (BOOK + timestamp + random)
     - ID_PELANGGAN: dari session
     - ID_PEGAWAI: dari form pilihan
     - ID_CABANG: dari step 5
     - TANGGAL_PEMESANAN: NOW()
     - TANGGAL_KEDATANGAN: dari form
     - TOTAL_HARGA: layanan + produk
  
  2. INSERT ke PEMESANAN_LAYANAN (for each service):
     - ID_PEMESANAN: dari step 1
     - ID_LAYANAN: dari step 4
     - HARGA: harga layanan saat booking
  
  3. INSERT ke TRANSAKSI:
     - KODE_TRANSAKSI: auto-generate (TRX + timestamp)
     - ID_PEMESANAN: dari step 1
     - TOTAL_PEMBAYARAN: total harga
     - TANGGAL_TRANSAKSI: NOW()
     - METODE_PEMBAYARAN: dari form
  
  4. INSERT ke PELANGGAN_MEMBELI (if produk ada):
     - ID_PELANGGAN: dari session
     - ID_PRODUK: dari step 5
     - JUMLAH: quantity
     - TANGGAL_PEMBELIAN: NOW()
  ↓
Jika semua INSERT berhasil:
  - Commit transaksi
  - Simpan $_SESSION['last_booking_id'] = ID_PEMESANAN
  - Simpan $_SESSION['last_transaction_code'] = KODE_TRANSAKSI
  - Clear session: unset($_SESSION['selected_services'])
  - Clear session: unset($_SESSION['selected_cabang'])
  - Clear session: unset($_SESSION['selected_products'])
  - Redirect ke receipt.php
  ↓
Jika error:
  - Rollback semua insert
  - Show error message
```

**Database Inserts:**
```sql
-- 1. PEMESANAN
INSERT INTO PEMESANAN 
(ID_PEMESANAN, ID_PELANGGAN, ID_PEGAWAI, ID_CABANG, 
 TANGGAL_PEMESANAN, TANGGAL_KEDATANGAN, TOTAL_HARGA)
VALUES ('BOOK...', 'PL001', 'P001', 'C001', NOW(), '2024-01-20', 130000)

-- 2. PEMESANAN_LAYANAN (multiple rows)
INSERT INTO PEMESANAN_LAYANAN (ID_PEMESANAN, ID_LAYANAN, HARGA)
VALUES ('BOOK...', 'L001', 50000)
INSERT INTO PEMESANAN_LAYANAN (ID_PEMESANAN, ID_LAYANAN, HARGA)
VALUES ('BOOK...', 'L002', 40000)

-- 3. TRANSAKSI
INSERT INTO TRANSAKSI 
(KODE_TRANSAKSI, ID_PEMESANAN, TOTAL_PEMBAYARAN, TANGGAL_TRANSAKSI, METODE_PEMBAYARAN)
VALUES ('TRX...', 'BOOK...', 130000, NOW(), 'Tunai')

-- 4. PELANGGAN_MEMBELI (jika produk)
INSERT INTO PELANGGAN_MEMBELI (ID_PELANGGAN, ID_PRODUK, JUMLAH, TANGGAL_PEMBELIAN)
VALUES ('PL001', 'PR001', 1, NOW())
```

**Validasi:**
- ✓ Staff harus dipilih
- ✓ Tanggal harus di masa depan (min: today)
- ✓ Metode pembayaran harus dipilih
- ✓ Semua insert harus berhasil (transaction safety)

---

### **STEP 7: RECEIPT/STRUK (receipt.php)**

**Tujuan:** Customer melihat bukti pemesanan & bukti transaksi

**Display Elements:**
```
┌─────────────────────────────────────┐
│         ✓ PEMBAYARAN BERHASIL        │
│                IBIZA                │
│           Barbershop Premium         │
└─────────────────────────────────────┘

INFORMASI PEMESANAN:
  - Kode Booking: BOOK202401201530123
  - Kode Transaksi: TRX202401201530
  - Tanggal Pemesanan: 20 Jan 2024 15:30
  - Tanggal Kunjungan: 21 Jan 2024

DATA PELANGGAN:
  - Nama: Andi Wijaya
  - No. HP: 08123456789
  - Alamat: Jl. Contoh...

LOKASI CABANG:
  - Cabang: IBIZA Tegalsari
  - Alamat: Jl. Kp. Malang Tengah I No.11...
  - Telepon: 08123456789

STAFF ANDA:
  - Nama: Budi
  - Posisi: Barber Kepala

LAYANAN YANG DIPESAN:
  ✓ Haircut..................Rp 50.000
  ✓ Shaving...................Rp 40.000
  
RINGKASAN PEMBAYARAN:
  Subtotal Layanan........Rp 90.000
  Diskon/Promo............Rp 0
  Pajak (0%)..............Rp 0
  ─────────────────────────────────
  TOTAL BAYAR.............Rp 90.000

METODE PEMBAYARAN:
  - Metode: Tunai
  - Waktu Transaksi: 20 Jan 2024 15:30:45
  - Status: ✓ BERHASIL

[KODE REFERENSI QR/BARCODE]
BOOK202401201530123

[TOMBOL: CETAK STRUK | KEMBALI KE DASHBOARD]
```

**Data Source:**
```sql
SELECT * FROM PEMESANAN WHERE ID_PEMESANAN = 'BOOK...'
SELECT * FROM PELANGGAN WHERE ID_PELANGGAN = 'PL001'
SELECT * FROM PEGAWAI WHERE ID_PEGAWAI = 'P001'
SELECT * FROM CABANG WHERE ID_CABANG = 'C001'
SELECT * FROM PEMESANAN_LAYANAN WHERE ID_PEMESANAN = 'BOOK...'
SELECT * FROM TRANSAKSI WHERE ID_PEMESANAN = 'BOOK...'
```

**Features:**
- ✓ Display lengkap semua detail
- ✓ Tombol CETAK (print-friendly layout)
- ✓ Tombol kembali ke dashboard
- ✓ Auto-clear session data (untuk prevent duplikat booking)

---

## 🗄️ DATABASE TABLES & RELATIONSHIPS

### **PELANGGAN** (Customer data)
```sql
CREATE TABLE PELANGGAN (
    ID_PELANGGAN VARCHAR(10) PRIMARY KEY,
    NAMA_PELANGGAN VARCHAR(100),
    NO_HP_PELANGGAN VARCHAR(15),
    ALAMAT_PELANGGAN TEXT,
    TANGGAL_DAFTAR TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### **LAYANAN** (Services)
```sql
CREATE TABLE LAYANAN (
    ID_LAYANAN VARCHAR(10) PRIMARY KEY,
    NAMA_LAYANAN VARCHAR(100),
    HARGA_LAYANAN DECIMAL(10,2)
);
```

### **PRODUK** (Products for sale)
```sql
CREATE TABLE PRODUK (
    ID_PRODUK VARCHAR(10) PRIMARY KEY,
    NAMA_PRODUK VARCHAR(100),
    HARGA_PRODUK DECIMAL(10,2)
);
```

### **CABANG** (Branches)
```sql
CREATE TABLE CABANG (
    ID_CABANG VARCHAR(10) PRIMARY KEY,
    NAMA_CABANG VARCHAR(100),
    ALAMAT_CABANG TEXT,
    NO_HP_CABANG VARCHAR(15)
);
```

### **PEGAWAI** (Staff)
```sql
CREATE TABLE PEGAWAI (
    ID_PEGAWAI VARCHAR(10) PRIMARY KEY,
    NAMA_PEGAWAI VARCHAR(100),
    POSISI VARCHAR(50),
    ID_CABANG VARCHAR(10),
    STATUS_PEGAWAI VARCHAR(20),
    FOREIGN KEY (ID_CABANG) REFERENCES CABANG(ID_CABANG)
);
```

### **PEMESANAN** (Bookings) - MAIN TABLE
```sql
CREATE TABLE PEMESANAN (
    ID_PEMESANAN VARCHAR(50) PRIMARY KEY,
    ID_PELANGGAN VARCHAR(10),
    ID_PEGAWAI VARCHAR(10),
    ID_CABANG VARCHAR(10),
    TANGGAL_PEMESANAN TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    TANGGAL_KEDATANGAN DATE,
    TOTAL_HARGA DECIMAL(10,2),
    FOREIGN KEY (ID_PELANGGAN) REFERENCES PELANGGAN(ID_PELANGGAN),
    FOREIGN KEY (ID_PEGAWAI) REFERENCES PEGAWAI(ID_PEGAWAI),
    FOREIGN KEY (ID_CABANG) REFERENCES CABANG(ID_CABANG)
);
```

### **PEMESANAN_LAYANAN** (Services per booking - JUNCTION TABLE)
```sql
CREATE TABLE PEMESANAN_LAYANAN (
    ID_PEMESANAN VARCHAR(50),
    ID_LAYANAN VARCHAR(10),
    HARGA DECIMAL(10,2),
    PRIMARY KEY (ID_PEMESANAN, ID_LAYANAN),
    FOREIGN KEY (ID_PEMESANAN) REFERENCES PEMESANAN(ID_PEMESANAN),
    FOREIGN KEY (ID_LAYANAN) REFERENCES LAYANAN(ID_LAYANAN)
);
```

### **TRANSAKSI** (Transactions/Payments)
```sql
CREATE TABLE TRANSAKSI (
    KODE_TRANSAKSI VARCHAR(50) PRIMARY KEY,
    ID_PEMESANAN VARCHAR(50),
    TOTAL_PEMBAYARAN DECIMAL(10,2),
    TANGGAL_TRANSAKSI TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    METODE_PEMBAYARAN VARCHAR(50),
    FOREIGN KEY (ID_PEMESANAN) REFERENCES PEMESANAN(ID_PEMESANAN)
);
```

### **PELANGGAN_MEMBELI** (Products purchased)
```sql
CREATE TABLE PELANGGAN_MEMBELI (
    ID_PELANGGAN VARCHAR(10),
    ID_PRODUK VARCHAR(10),
    JUMLAH INT,
    TANGGAL_PEMBELIAN TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (ID_PELANGGAN, ID_PRODUK, TANGGAL_PEMBELIAN),
    FOREIGN KEY (ID_PELANGGAN) REFERENCES PELANGGAN(ID_PELANGGAN),
    FOREIGN KEY (ID_PRODUK) REFERENCES PRODUK(ID_PRODUK)
);
```

---

## 📁 FILES CREATED/UPDATED

### **New Files:**
1. **register.php** - Customer registration
2. **price_list.php** - Service selection
3. **location.php** - Branch & product selection
4. **transaction.php** - Checkout & payment
5. **receipt.php** - Digital receipt

### **Updated Files:**
1. **login.php** - Added register link
2. **client_login.php** - Added register link
3. **client_dashboard.php** - Added "PESAN LAYANAN BARU" button

### **Unchanged (Still Working):**
1. **admin_login.php**
2. **admin_dashboard.php**
3. **config.php**
4. **logout.php**
5. **detail_pemesanan.php**

---

## 🔐 SECURITY FEATURES

✅ **Session Validation** - Every page checks `$_SESSION['user_type']` & `$_SESSION['logged_in']`  
✅ **Data Isolation** - Customers only see their own data (WHERE clauses with id_pelanggan)  
✅ **Prepared Statements** - All queries use MySQLi prepared statements (prevent SQL injection)  
✅ **Transaction Safety** - Multi-step inserts wrapped in `BEGIN_TRANSACTION` / `COMMIT` / `ROLLBACK`  
✅ **Input Validation** - Forms validate before processing  
✅ **Duplicate Prevention** - Check if name already exists in register  

---

## 🧪 TESTING SCENARIOS

### **Scenario 1: New Customer Full Journey**
```
1. Go to login.php
2. Click "Daftar Akun Baru"
3. Register dengan nama baru, no HP, alamat
4. Get credentials (ID_PELANGGAN)
5. Login dengan credentials baru
6. Dashboard muncul
7. Click "PESAN LAYANAN BARU"
8. Select 2+ services (e.g., Haircut + Shaving)
9. Click "Lanjut ke Lokasi"
10. Select 1 cabang
11. Optional: Add 1-2 produk
12. Click "Lanjut ke Pembayaran"
13. Fill: Staff, Tanggal, Metode Bayar
14. Submit
15. Receipt muncul dengan booking ID & transaction code
16. Print struk
17. Kembali ke dashboard
18. Verify booking muncul di riwayat pemesanan
```

### **Scenario 2: Existing Customer Login & Book**
```
1. Go to login.php → client_login.php
2. Use: Andi Wijaya / PL001
3. Dashboard shows history & button to book
4. Click "PESAN LAYANAN BARU"
5. Follow steps 8-17 dari scenario 1
```

### **Scenario 3: Error Handling**
```
- Try register with blank field → error
- Try register with duplicate name → error
- Try login dengan wrong password → error
- Go directly to price_list tanpa login → redirect to login
- Skip layanan selection → button disabled
- Skip cabang selection → button disabled
- Try checkout tanpa melengkapi form → error
```

---

## 🎯 PRESENTATION POINTS

**Untuk presentasi di kelas, bisa demo:**

1. **Registration Flow:**
   - Show form validation
   - Show auto-generated customer ID
   - Explain data masuk ke PELANGGAN table

2. **Login Flow:**
   - Show session management
   - Show redirect ke dashboard
   - Explain security validation

3. **Booking Flow:**
   - Show multiple service selection
   - Show session array storage
   - Show total calculation real-time

4. **Location Flow:**
   - Show branch selection
   - Show optional product add
   - Show summary update

5. **Transaction Flow:**
   - Show multi-table insert
   - Show transaction safety
   - Explain PEMESANAN_LAYANAN junction table

6. **Receipt Generation:**
   - Show all details from database
   - Demo print functionality
   - Explain data persistence

7. **Database Queries:**
   - Show JOINs digunakan
   - Show WHERE clauses untuk data isolation
   - Explain transaction flow

---

## 📝 NOTES FOR PRESENTATION

**Key Messages:**
- "Sistem ini complete end-to-end dari customer perspective"
- "Multi-layanan support (customer bisa pilih lebih dari 1 layanan)"
- "Optional produk untuk upsell"
- "Transaction-safe booking (semua data atau nothing)"
- "Professional receipt generation"
- "Data security dengan session validation & prepared statements"

**Database Achievements:**
- 8+ tables dengan relationships
- Junction table (PEMESANAN_LAYANAN) untuk many-to-many
- Transaction safety dengan BEGIN/COMMIT/ROLLBACK
- Complex queries dengan multiple JOINs
- Data isolation dengan WHERE clauses

**Technical Achievements:**
- Complete PHP MVC-like architecture
- Ajax untuk select/deselect tanpa page reload
- Session management untuk multi-step forms
- Print-friendly receipt
- Responsive UI design

---

## ✅ CHECKLIST BEFORE PRESENTATION

- [ ] Test register flow dengan data baru
- [ ] Test login dengan demo credentials
- [ ] Test full booking flow (select services → location → payment → receipt)
- [ ] Test print receipt
- [ ] Verify data tersimpan di database
- [ ] Check booking muncul di riwayat pemesanan
- [ ] Test error handling (blank fields, invalid data)
- [ ] Demo data isolation (customer hanya lihat data mereka)
- [ ] Explain database design & relationships
- [ ] Explain security features

---

**Status:** ✅ COMPLETE & READY FOR DEMO  
**Last Updated:** December 17, 2024  
**Project:** IBIZA Barbershop - Complete Customer Booking System
