# 🔧 DATABASE INTEGRATION - COMPLETE RENOVATION PLAN

## Status Update (17 Dec 2025)
- ✅ **COMPLETED**: location.php - CABANG query fixed
- ✅ **COMPLETED**: review.php - ULASAN database integration
- ✅ **COMPLETED**: register.php - TANGGAL_POTONG fix
- ⚠️ **IN PROGRESS**: transaction.php, receipt.php - need PEMESANAN/TRANSAKSI fixes

---

## 📋 Remaining Work

### 1. **transaction.php** - PEMESANAN & TRANSAKSI Implementation
**Current Issues:**
- Tidak insert ke PEMESANAN table
- Tidak insert ke PEMESANAN_LAYANAN junction
- Tidak insert ke TRANSAKSI table
- Tidak handle PELANGGAN_MEMBELI junction

**Required Changes:**
```
When form submitted (POST action='process'):
1. Generate KODE_PEMESANAN (format: PEM01, PEM02, dll)
2. Insert PEMESANAN:
   - KODE_PEMESANAN (auto-generate)
   - ID_PEGAWAI (dari form)
   - ID_PELANGGAN (dari session)
   - ID_CABANG (dari session)
   - TANGGAL_PESAN (date('Y-m-d'))
   - TANGGAL_KEDATANGAN (dari form)

3. Insert PEMESANAN_LAYANAN (for each selected service):
   - ID_LAYANAN (dari session selected_services)
   - KODE_PEMESANAN (yang baru dibuat)

4. Insert PELANGGAN_MEMBELI (if products selected):
   - ID_PELANGGAN
   - ID_PRODUK (dari session selected_products)

5. Generate ID_TRANSAKSI (format: TRX001, TRX002, dll)
6. Insert TRANSAKSI:
   - ID_TRANSAKSI (auto-generate)
   - ID_PELANGGAN
   - ID_PEGAWAI
   - ID_CABANG
   - TANGGAL_TRANSAKSI (date('Y-m-d'))
   - TOTAL_PEMBAYARAN (dari calculation)

7. Simpan IDs ke session untuk receipt.php
   - $_SESSION['last_booking_id'] = KODE_PEMESANAN
   - $_SESSION['last_transaction_id'] = ID_TRANSAKSI
```

### 2. **receipt.php** - Fix Database Queries
**Current Issues:**
- Query PEMESANAN field salah:
  - `TANGGAL_PEMESANAN` → `TANGGAL_PESAN`
  - `POSISI` → `POSISI_PEGAWAI`
  - `NO_HP_CABANG` → NOT EXISTS (CABANG only has: ID_CABANG, NAMA_CABANG, JAM_OPRASIONAL, ALAMAT_CABANG)
  - `TOTAL_HARGA` → NOT EXISTS (calculate dari TRANSAKSI.TOTAL_PEMBAYARAN)

**Required Fixes:**
```sql
-- Correct JOIN (use KODE_PEMESANAN from session or URL)
SELECT 
    p.KODE_PEMESANAN,
    p.ID_PELANGGAN,
    p.TANGGAL_PESAN,          -- FIX: was TANGGAL_PEMESANAN
    p.TANGGAL_KEDATANGAN,
    pl.NAMA_PELANGGAN,
    pl.NO_HP_PELANGGAN,
    pl.ALAMAT_PELANGGAN,
    pg.NAMA_PEGAWAI,
    pg.POSISI_PEGAWAI,        -- FIX: was POSISI
    c.NAMA_CABANG,
    c.JAM_OPRASIONAL,         -- FIX: show working hours instead
    c.ALAMAT_CABANG,
    t.ID_TRANSAKSI,
    t.TANGGAL_TRANSAKSI,
    t.TOTAL_PEMBAYARAN        -- FIX: get from TRANSAKSI not PEMESANAN
FROM PEMESANAN p
JOIN PELANGGAN pl ON p.ID_PELANGGAN = pl.ID_PELANGGAN
JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
LEFT JOIN TRANSAKSI t ON p.ID_PELANGGAN = t.ID_PELANGGAN 
WHERE p.KODE_PEMESANAN = ? AND p.ID_PELANGGAN = ?
```

### 3. **price_list.php** - Verify LAYANAN Implementation
**Status**: ✅ Already queries LAYANAN correctly
**Verify**: Session storage of selected services

### 4. **Admin Files** - Check CRUD Operations
Files to check:
- admin_dashboard.php - CRUD untuk PEGAWAI? CABANG?
- Other admin files tidak ada yet

### 5. **Session Variables** - Standardize
Currently being used:
- `$_SESSION['id_pelanggan']` - from client_login
- `$_SESSION['selected_services']` - array dari price_list
- `$_SESSION['selected_cabang']` - string ID_CABANG
- `$_SESSION['selected_products']` - array dari location
- `$_SESSION['last_booking_id']` - KODE_PEMESANAN from transaction
- `$_SESSION['last_transaction_id']` - NEED TO ADD

---

## 🎯 10 Database Tables - Usage Status

| Table | Used? | File | Status |
|-------|-------|------|--------|
| CABANG | ✅ | location.php | Fixed (JAM_OPRASIONAL) |
| PEGAWAI | ✅ | admin_login.php, transaction.php | OK |
| PELANGGAN | ✅ | register.php | Fixed (TANGGAL_POTONG) |
| LAYANAN | ✅ | price_list.php | OK |
| PRODUK | ✅ | location.php | Queries OK |
| PEMESANAN | ⚠️ | transaction.php | Need INSERT |
| PEMESANAN_LAYANAN | ❌ | - | Need INSERT |
| PELANGGAN_MEMBELI | ❌ | - | Need INSERT |
| TRANSAKSI | ⚠️ | receipt.php | Need INSERT |
| ULASAN | ✅ | review.php | Fixed |

---

## 🔄 Data Flow (Complete)

```
1. REGISTER
   Input: nama, no_hp, alamat
   → INSERT PELANGGAN
   → Session: id_pelanggan, nama_pelanggan

2. LOGIN (Admin/Client)
   Input: username, password
   → Query PEGAWAI/PELANGGAN
   → Session: logged_in, user_type, id_pegawai/id_pelanggan

3. PRICE LIST
   → Query LAYANAN
   → Select services
   → Session: selected_services[] = {ID_LAYANAN, NAMA, HARGA}

4. LOCATION
   → Query CABANG (JAM_OPRASIONAL)
   → Query PRODUK
   → Select cabang + products
   → Session: selected_cabang, selected_products[]

5. TRANSACTION (CREATE BOOKING + PAYMENT)
   → SELECT PEGAWAI (for staff assignment)
   → INSERT PEMESANAN
   → INSERT PEMESANAN_LAYANAN (for each service)
   → INSERT PELANGGAN_MEMBELI (for each product if any)
   → INSERT TRANSAKSI
   → Session: last_booking_id, last_transaction_id

6. RECEIPT
   → Query PEMESANAN + TRANSAKSI details
   → Display booking summary
   → Option: Print receipt, back to dashboard

7. REVIEW
   → Query existing ULASAN
   → Form: rating, komentar
   → INSERT ULASAN
   → Display new review

8. ADMIN DASHBOARD (PENDING)
   → Should have CRUD for PEGAWAI, CABANG, LAYANAN, PRODUK
   → View all PEMESANAN, TRANSAKSI
```

---

## 🛠️ SQL Queries - Reference

### Generate ID Helper Function
```php
// For PEMESANAN (PEM01, PEM02, ...)
$stmt = $conn->prepare("SELECT MAX(CAST(SUBSTRING(KODE_PEMESANAN, 4) AS UNSIGNED)) as max_id FROM PEMESANAN");
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$next_id = ($row['max_id'] ?? 0) + 1;
$kode_pemesanan = 'PEM' . str_pad($next_id, 2, '0', STR_PAD_LEFT);

// For TRANSAKSI (TRX001, TRX002, ...)
$stmt = $conn->prepare("SELECT MAX(CAST(SUBSTRING(ID_TRANSAKSI, 4) AS UNSIGNED)) as max_id FROM TRANSAKSI");
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$next_id = ($row['max_id'] ?? 0) + 1;
$id_transaksi = 'TRX' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
```

---

## ✅ Implementation Checklist

- [x] Fix location.php CABANG query
- [x] Implement review.php ULASAN database
- [x] Fix register.php TANGGAL_POTONG
- [ ] Update transaction.php - insert PEMESANAN
- [ ] Update transaction.php - insert PEMESANAN_LAYANAN
- [ ] Update transaction.php - insert PELANGGAN_MEMBELI
- [ ] Update transaction.php - insert TRANSAKSI
- [ ] Fix receipt.php queries (field names)
- [ ] Test full booking flow
- [ ] Add admin CRUD pages (PEGAWAI, CABANG, LAYANAN, PRODUK)
- [ ] Add admin dashboard reports
- [ ] Final comprehensive test

---

## 📝 Notes
- All times use DATETIME format: `date('Y-m-d')` or `date('Y-m-d H:i:s')`
- ID formats: PEM##, TRX###, UL###, etc.
- Foreign Key constraints are RESTRICT - check before delete
- Session variables must be cleaned up after successful transaction
