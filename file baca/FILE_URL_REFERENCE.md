# 📁 COMPLETE FILE & URL REFERENCE

---

## **FOLDER STRUCTURE**

```
c:\laragon\www\Basdat_UI\
│
├── 🔧 CORE FILES
│   ├── config.php                 (Database connection - MAIN CONFIG)
│   ├── logout.php                 (Session destroyer)
│   └── style.css                  (Global styling)
│
├── 🔐 AUTHENTICATION FILES
│   ├── login.php                  (Login choice page - MAIN ENTRY)
│   ├── admin_login.php            (Staff/Barber login)
│   ├── client_login.php           (Customer login)
│   └── register.php               (NEW - Customer registration)
│
├── 📊 DASHBOARD FILES
│   ├── admin_dashboard.php        (Admin management dashboard)
│   └── client_dashboard.php       (Customer tracking dashboard)
│
├── 🛒 BOOKING FLOW FILES (NEW)
│   ├── price_list.php             (Select services - STEP 1)
│   ├── location.php               (Select branch & products - STEP 2)
│   ├── transaction.php            (Checkout & payment - STEP 3)
│   └── receipt.php                (Digital receipt - STEP 4)
│
├── 📄 DETAIL/REPORT FILES
│   ├── detail_pemesanan.php       (Booking details view)
│   └── db-barber.sql              (Database dump)
│
├── 🏠 FRONTEND FILES (UNCHANGED)
│   ├── index.php                  (Home page)
│   ├── price.php                  (Original price page - not used in new flow)
│   ├── location.php               (Original location page - REPLACED)
│   ├── contact.php                (Contact page)
│   └── review.php                 (Review page)
│
└── 📚 DOCUMENTATION FILES
    ├── README.md                  (General documentation)
    ├── DUAL_LOGIN_GUIDE.md        (Admin + Customer dual login system)
    ├── DUAL_LOGIN_QUICK.md        (Quick reference for dual login)
    ├── DUAL_LOGIN_SUMMARY.md      (Summary of dual login)
    ├── CUSTOMER_BOOKING_FLOW.md   (NEW - Complete booking flow guide)
    ├── FINAL_IMPLEMENTATION_SUMMARY.md (NEW - Final summary)
    ├── QUICK_START_DEMO.md        (NEW - Demo quick start)
    ├── RINGKASAN_FINAL.md         (Project summary)
    └── 📋 THIS FILE (FILE & URL REFERENCE)
```

---

## **🌐 ALL URLS & ACCESS POINTS**

### **AUTHENTICATION FLOW**
```
┌─ LOGIN ENTRY POINT ─────────────────────────────────┐
│ http://localhost/Basdat_UI/login.php                │
│ → Shows choice: Admin or Customer                    │
└─────────────────────────────────────────────────────┘
       ↓                          ↓
┌──────────────────┐    ┌────────────────────┐
│ ADMIN LOGIN      │    │ CUSTOMER LOGIN     │
│ admin_login.php  │    │ client_login.php   │
│ Demo: Budi/P001  │    │ Demo: Andi/PL001   │
└──────────────────┘    └────────────────────┘
       ↓                          ↓
┌──────────────────┐    ┌────────────────────┐
│ ADMIN DASHBOARD  │    │ CUSTOMER DASHBOARD │
│ admin_dash...php │    │ client_dash...php  │
└──────────────────┘    └────────────────────┘
```

### **REGISTRATION FLOW**
```
login.php [or click "Daftar Akun Baru" link]
    ↓
register.php → Form submission → Database INSERT → Success page
```

### **CUSTOMER BOOKING FLOW (NEW)**
```
client_dashboard.php
    ↓ [Click "PESAN LAYANAN BARU"]
    ↓
price_list.php (Select services)
    ↓ [Click "LANJUT KE LOKASI"]
    ↓
location.php (Select branch & products)
    ↓ [Click "LANJUT KE PEMBAYARAN"]
    ↓
transaction.php (Checkout)
    ↓ [Click "LANJUT PEMBAYARAN"]
    ↓
receipt.php (Digital receipt)
    ↓ [Click "KEMBALI KE DASHBOARD"]
    ↓
client_dashboard.php (Booking appears in history)
```

---

## **📋 COMPLETE URL LIST**

### **Core URLs**
```
Home:           http://localhost/Basdat_UI/
DB Connection:  http://localhost/Basdat_UI/config.php
Logout:         http://localhost/Basdat_UI/logout.php
```

### **Authentication URLs**
```
Login Choice:       http://localhost/Basdat_UI/login.php
Admin Login:        http://localhost/Basdat_UI/admin_login.php
Customer Login:     http://localhost/Basdat_UI/client_login.php
Customer Register:  http://localhost/Basdat_UI/register.php
Logout:             http://localhost/Basdat_UI/logout.php
```

### **Dashboard URLs**
```
Admin Dashboard:    http://localhost/Basdat_UI/admin_dashboard.php
Customer Dashboard: http://localhost/Basdat_UI/client_dashboard.php
```

### **Booking Flow URLs (NEW)**
```
Price List:         http://localhost/Basdat_UI/price_list.php
Location Select:    http://localhost/Basdat_UI/location.php
Transaction:        http://localhost/Basdat_UI/transaction.php
Receipt/Struk:      http://localhost/Basdat_UI/receipt.php
```

### **Details & Reports**
```
Booking Detail:     http://localhost/Basdat_UI/detail_pemesanan.php?id=BOOK...
```

### **Frontend Pages**
```
Home:               http://localhost/Basdat_UI/index.php
Price (Old):        http://localhost/Basdat_UI/price.php
Location (Old):     http://localhost/Basdat_UI/location.php (REPLACED)
Contact:            http://localhost/Basdat_UI/contact.php
Review:             http://localhost/Basdat_UI/review.php
```

---

## **📄 DETAILED FILE DESCRIPTIONS**

### **CORE INFRASTRUCTURE**

**config.php**
- Database connection (MySQL)
- MySQLi prepared statements
- UTF-8 charset
- Server: localhost, User: root, Password: empty
- Database: db_barbershop

**style.css**
- Global styling
- Color scheme (gold #d4af37, dark #1a1a1a)
- Fonts (Playfair Display, Poppins)
- Responsive design

**logout.php**
- Destroy session
- Redirect to login.php

---

### **AUTHENTICATION FILES**

**login.php** (Choice Page)
- Dual-option login
- Admin card → admin_login.php
- Customer card → client_login.php
- Register link → register.php
- Session redirect if already logged in

**admin_login.php**
- Form: Username (NAMA_PEGAWAI) + Password (ID_PEGAWAI)
- Query PEGAWAI table
- Session: user_type='admin'
- Demo: Budi / P001

**client_login.php**
- Form: Username (NAMA_PELANGGAN) + Password (ID_PELANGGAN)
- Query PELANGGAN table
- Session: user_type='client'
- Demo: Andi Wijaya / PL001
- Register link → register.php

**register.php** (NEW)
- Form: Name, Phone, Address
- Validation (no duplicates, 10-15 digit phone)
- Auto-generate ID_PELANGGAN (PL001, PL002, etc)
- INSERT to PELANGGAN table
- Success page with credentials

---

### **DASHBOARD FILES**

**admin_dashboard.php**
- Dual-user view for staff
- Statistics (4 cards)
- Booking form with dropdowns
- Booking table with JOIN queries
- DELETE functionality
- Session check: user_type='admin'

**client_dashboard.php**
- Customer personal dashboard
- Welcome banner with name
- 3 info cards (active, total, amount)
- Booking history table
- Transaction history table
- NEW: "PESAN LAYANAN BARU" button → price_list.php
- Session check: user_type='client'
- Data isolation: WHERE ID_PELANGGAN=customer's ID

---

### **BOOKING FLOW FILES (NEW)**

**price_list.php**
- Purpose: Select 1+ services
- Query: SELECT * FROM LAYANAN
- Session storage: $_SESSION['selected_services'][]
- AJAX for add/remove
- Summary sidebar with total
- Next button → location.php
- Disable if no services selected

**location.php**
- Purpose: Select branch + optional products
- Query: SELECT * FROM CABANG & PRODUK
- Session storage: $_SESSION['selected_cabang']
- Session storage: $_SESSION['selected_products'][] (optional)
- Cards with info + radio selection
- Sidebar summary from price list
- Product dropdown + qty input
- Next button → transaction.php
- Disable if no branch selected

**transaction.php**
- Purpose: Final checkout with payment
- Form fields:
  * Pilih Staff (dropdown from PEGAWAI)
  * Pilih Tanggal (date input, min=today)
  * Pilih Metode Bayar (dropdown)
- Display summary (read-only)
- Multi-table INSERT on submit:
  * PEMESANAN (1 record)
  * PEMESANAN_LAYANAN (multiple records)
  * TRANSAKSI (1 record)
  * PELANGGAN_MEMBELI (optional)
- Transaction wrapper (BEGIN/COMMIT/ROLLBACK)
- Redirect → receipt.php

**receipt.php**
- Purpose: Digital receipt/struk
- Data source: Joined queries
- Display elements:
  * Booking code (BOOK...)
  * Transaction code (TRX...)
  * Customer info
  * Branch info
  * Staff info
  * Services list
  * Products list (if any)
  * Total amount
  * Payment method
- Print functionality
- Back to dashboard button
- Clear session data

---

### **DETAIL & REPORTS**

**detail_pemesanan.php**
- Booking details view
- Accessible by admin & customer
- Print-friendly format
- Linked from dashboards

---

### **FRONTEND PAGES (Unchanged)**

**index.php**
- Home page
- Link to login.php with new button text

**price.php** (Original, not used)
- Keep for reference

**location.php** (Original - REPLACED by new booking flow)
- Old static location page
- Replaced by new interactive location.php

**contact.php**
- Contact page
- Static content

**review.php**
- Review page
- Static content

---

### **DOCUMENTATION FILES**

**README.md**
- General project documentation
- Initial setup guide
- Technology stack

**DUAL_LOGIN_GUIDE.md**
- Comprehensive dual-login documentation
- Admin features overview
- Customer features overview
- Security implementation
- Test instructions

**DUAL_LOGIN_QUICK.md**
- Quick reference for dual login
- Test credentials
- URLs
- Feature matrix

**DUAL_LOGIN_SUMMARY.md**
- Summary of dual-login system
- Files created/updated
- Key features checklist

**CUSTOMER_BOOKING_FLOW.md** (NEW)
- Complete step-by-step guide
- Each step with SQL queries
- Database table descriptions
- Testing scenarios
- Presentation points
- Session data flow

**FINAL_IMPLEMENTATION_SUMMARY.md** (NEW)
- Complete overview
- What's new
- Flow diagram
- Database changes
- Security features
- Testing guide
- Achievements
- Final checklist

**QUICK_START_DEMO.md** (NEW)
- Quick demo guide
- 2 testing options
- Credentials
- Time estimates
- Demo flow (5 minutes)
- Common issues

**RINGKASAN_FINAL.md**
- Project summary
- Requirements completed
- Database design
- Business process demo

**THIS FILE (FILE & URL REFERENCE)**
- Complete file listing
- URL reference guide
- File descriptions

---

## **🗄️ DATABASE TABLES USED**

```
PELANGGAN           ← Customer registration data
LAYANAN             ← Services available
PRODUK              ← Products for sale
CABANG              ← Branches
PEGAWAI             ← Staff members
PEMESANAN           ← Bookings (main table)
PEMESANAN_LAYANAN   ← Junction table (services per booking)
TRANSAKSI           ← Payment records
PELANGGAN_MEMBELI   ← Products purchased
```

---

## **🔐 SECURITY FEATURES BY PAGE**

```
register.php        ✓ Input validation, duplicate check
client_login.php    ✓ Prepared statements
login.php           ✓ Session check & redirect
price_list.php      ✓ Session validation, AJAX protection
location.php        ✓ Session validation, branch selection
transaction.php     ✓ Transaction wrapper, validated inserts
receipt.php         ✓ Session validation, data isolation
client_dashboard.php ✓ Data isolation (WHERE clause)
admin_dashboard.php ✓ Data isolation for read-only
```

---

## **✅ IMPLEMENTATION STATUS**

### **Complete & Working:**
- [x] Registration system
- [x] Dual login (admin + customer)
- [x] Admin dashboard
- [x] Customer dashboard
- [x] Service selection (multiple)
- [x] Branch selection
- [x] Optional product selection
- [x] Checkout with payment method
- [x] Digital receipt generation
- [x] Database integration (9 tables)
- [x] Transaction safety
- [x] Session management
- [x] Print functionality
- [x] Comprehensive documentation

### **Not Modified/Not Needed:**
- [ ] Original price.php (keep for reference)
- [ ] Original location.php frontend (replaced by booking flow)
- [ ] Static pages (index, contact, review)

---

## **📞 QUICK REFERENCE FOR SUPPORT**

**For Admin/Staff Demo:**
```
Username: Budi
Password: P001
URL: http://localhost/Basdat_UI/admin_login.php
```

**For Customer Demo:**
```
Username: Andi Wijaya
Password: PL001
URL: http://localhost/Basdat_UI/client_login.php
```

**For Registration Test:**
```
URL: http://localhost/Basdat_UI/register.php
Fill any info to test
```

**For Full Booking Demo:**
```
1. Start: client_login.php (demo account)
2. Dashboard: client_dashboard.php
3. Book: price_list.php → location.php → transaction.php → receipt.php
4. Verify: Database queries
Time: 5-10 minutes
```

---

**READY FOR PRESENTATION! ✅**

All files are in place and documented. Use QUICK_START_DEMO.md for presentation flow.
