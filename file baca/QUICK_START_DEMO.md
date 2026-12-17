# ⚡ QUICK START GUIDE - CUSTOMER BOOKING FLOW

## 🎬 FASTEST WAY TO TEST THE SYSTEM

---

## **OPTION 1: TEST AS EXISTING CUSTOMER (2 minutes)**

### Step 1: Go to Login
```
URL: http://localhost/Basdat_UI/login.php
```

### Step 2: Click "Customer" Card
```
Opens: client_login.php
```

### Step 3: Login with Demo Credentials
```
Username: Andi Wijaya
Password: PL001
Click: "Login Customer"
```

### Step 4: Click "PESAN LAYANAN BARU" Button
```
Directed to: price_list.php
```

### Step 5: Select 2+ Services
```
- Click "PILIH" on Haircut (Rp 50.000)
- Click "PILIH" on Shaving (Rp 40.000)
- See summary update: Rp 90.000
- Click "LANJUT KE LOKASI"
```

### Step 6: Select Branch
```
Directed to: location.php
- Click any cabang card (e.g., IBIZA Tegalsari)
- Sidebar shows summary
- Optional: Add product if want
- Click "LANJUT KE PEMBAYARAN"
```

### Step 7: Checkout
```
Directed to: transaction.php
- Pilih Staff: Budi
- Pilih Tanggal: tomorrow or later
- Pilih Metode: Tunai
- Click "LANJUT PEMBAYARAN"
```

### Step 8: Get Receipt
```
Directed to: receipt.php
- See booking code (BOOK...)
- See transaction code (TRX...)
- Click "CETAK STRUK" to print
- Click "KEMBALI KE DASHBOARD"
```

### Step 9: Verify in Dashboard
```
Directed to: client_dashboard.php
- Check "Riwayat Pemesanan"
- Your new booking should appear
✅ SUCCESS!
```

---

## **OPTION 2: TEST AS NEW CUSTOMER (3-4 minutes)**

### Step 1: Go to Register
```
URL: http://localhost/Basdat_UI/login.php
Click: "Daftar Akun Baru" link
Opens: register.php
```

### Step 2: Fill Registration Form
```
Nama Lengkap: [Your Name]
Nomor HP: 081234567890 (must be 10-15 digits)
Alamat: Jl. Test Jaya No 123
Click: "DAFTAR SEKARANG"
```

### Step 3: Get Credentials
```
Success page shows:
ID Pelanggan Anda: PL00X

Remember:
- Username: Your name (yang di-input tadi)
- Password: PL00X (ID yang di-generate)
```

### Step 4: Login
```
Click: "Kembali ke Login"
Go to: client_login.php
Username: [Your Name]
Password: PL00X
Click: "Login Customer"
```

### Step 5: Follow Steps 4-9 from Option 1

---

## **OPTION 3: VERIFY DATA IN DATABASE**

```sql
-- Check registered customers
SELECT * FROM PELANGGAN;

-- Check bookings for Andi Wijaya (PL001)
SELECT p.*, c.NAMA_CABANG, pg.NAMA_PEGAWAI 
FROM PEMESANAN p
JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
WHERE p.ID_PELANGGAN = 'PL001';

-- Check services linked to specific booking
SELECT pl.*, l.NAMA_LAYANAN
FROM PEMESANAN_LAYANAN pl
JOIN LAYANAN l ON pl.ID_LAYANAN = l.ID_LAYANAN
WHERE pl.ID_PEMESANAN = 'BOOK...';

-- Check transaction
SELECT * FROM TRANSAKSI WHERE ID_PELANGGAN = 'PL001';
```

---

## **DEMO CREDENTIALS**

### **Customer Demo Account:**
```
Username: Andi Wijaya
Password: PL001
Email: (not used)
```

### **Admin Demo Account (for comparison):**
```
Username: Budi
Password: P001
Role: Admin/Staff
```

---

## **KEY PAGES IN SEQUENCE**

```
1. login.php                 ← Start here
   ↓
2. client_login.php          ← Customer chooses
   ↓
3. client_dashboard.php      ← After successful login
   ↓ [Click "PESAN LAYANAN BARU"]
   ↓
4. price_list.php            ← Select services
   ↓
5. location.php              ← Select branch & products
   ↓
6. transaction.php           ← Final checkout
   ↓
7. receipt.php               ← Get struk digital
   ↓
8. client_dashboard.php      ← Back to main dashboard
```

---

## **FEATURES TO SHOWCASE**

### **During Demo:**

✅ **Registration:**
- Fill form with validation
- Auto-generate unique ID
- Explain credentials

✅ **Login:**
- Use demo account
- Show session management
- Redirect to dashboard

✅ **Service Selection:**
- Show multiple services can be selected
- Real-time price calculation
- Summary update

✅ **Location Selection:**
- Show branch options
- Show optional product add
- Sidebar summary

✅ **Transaction:**
- Show form fields
- Show total summary
- Explain database insert

✅ **Receipt:**
- Show all booking details
- Show print functionality
- Explain code reference

✅ **Dashboard:**
- Show booking history
- Explain data isolation
- Show transaction history

✅ **Database:**
- Show tables (PEMESANAN, PEMESANAN_LAYANAN, TRANSAKSI)
- Show relationships
- Explain junction table

---

## **COMMON ISSUES & SOLUTIONS**

### **Issue 1: "Redirect to login after register"**
```
Solution: This is normal. Registration success page provides credentials.
Click "Kembali ke Login" and use the provided ID_PELANGGAN as password.
```

### **Issue 2: "Session expired/redirect"**
```
Solution: This means:
- You're not logged in
- Session timed out
- Trying to access wrong page
Recommendation: Start from login.php again
```

### **Issue 3: "Database connection error"**
```
Solution: Check:
1. Laragon is running (MySQL server active)
2. Database name: db_barbershop
3. config.php has correct credentials
4. All required tables exist
```

### **Issue 4: "Layanan/Cabang tidak muncul"**
```
Solution: Check:
1. LAYANAN table has data
2. CABANG table has data
3. PEGAWAI table has data with STATUS_PEGAWAI='Aktif'
```

---

## **WHAT TO HIGHLIGHT IN PRESENTATION**

1. **Complete Customer Journey** - From register to receipt
2. **Multi-Service Support** - Multiple services in one booking
3. **Professional Receipt** - Digital struk with all details
4. **Database Integration** - All data properly saved
5. **Security** - Session validation, prepared statements
6. **Transaction Safety** - Multi-table insert with rollback
7. **Data Isolation** - Each customer sees only their data
8. **Optional Features** - Product add-ons for upselling

---

## **TIME ESTIMATES**

- **Quick Test (existing customer):** 2-3 minutes
- **Full Test (new registration + booking):** 4-5 minutes
- **Database verification:** 2-3 minutes
- **Total Demo Time:** 5-10 minutes

---

## **URLS QUICK REFERENCE**

```
Registration:    http://localhost/Basdat_UI/register.php
Login (Choice):  http://localhost/Basdat_UI/login.php
Customer Login:  http://localhost/Basdat_UI/client_login.php
Admin Login:     http://localhost/Basdat_UI/admin_login.php
Price List:      http://localhost/Basdat_UI/price_list.php
Location:        http://localhost/Basdat_UI/location.php
Transaction:     http://localhost/Basdat_UI/transaction.php
Receipt:         http://localhost/Basdat_UI/receipt.php
Customer DB:     http://localhost/Basdat_UI/client_dashboard.php
Admin DB:        http://localhost/Basdat_UI/admin_dashboard.php
```

---

## **STEP-BY-STEP PRESENTATION FLOW (5 minutes)**

```
1:00-1:30 - Show Registration
  → Go to register.php
  → Fill form
  → Show ID generated
  → Get credentials

1:30-2:00 - Show Login & Dashboard
  → Go to login.php
  → Choose Customer
  → Login with Andi Wijaya/PL001
  → Show dashboard

2:00-3:30 - Show Booking Flow
  → Click "PESAN LAYANAN BARU"
  → Select 2 services
  → Select branch
  → Optional: add product
  → Fill checkout form
  → Show receipt

3:30-4:00 - Verify Database
  → Show PEMESANAN record created
  → Show PEMESANAN_LAYANAN (2 records)
  → Show TRANSAKSI record
  → Explain relationships

4:00-5:00 - Explain Technical Details
  → Describe database design
  → Mention security features
  → Explain transaction safety
  → Highlight junction table

5:00+ - Q&A
```

---

**READY TO PRESENT! 🎉**

Semua sudah siap untuk demo di kelas. Tinggal jalankan flow ini dan jelaskan alur sistemnya!
