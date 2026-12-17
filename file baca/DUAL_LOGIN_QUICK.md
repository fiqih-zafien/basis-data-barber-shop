# ⚡ QUICK REFERENCE - DUAL LOGIN SYSTEM

## 🔗 URLS

| Page | URL | Purpose |
|------|-----|---------|
| **Login Utama** | `/login.php` | Pilih Admin atau Customer |
| **Admin Login** | `/admin_login.php` | Form login admin |
| **Customer Login** | `/client_login.php` | Form login customer |
| **Admin Dashboard** | `/admin_dashboard.php` | Management CRUD |
| **Customer Dashboard** | `/client_dashboard.php` | Tracking & View |
| **Logout** | `/logout.php` | Destroy session |

---

## 👤 LOGIN CREDENTIALS

### **Admin / Staff**
```
Demo User: Budi
ID: P001

Other Users:
- Ahmad (P002)
- Rini (P003)
- Joni (P004)
- Hendra (P005)
- Bambang (P006)
```

### **Customer**
```
Demo User: Andi Wijaya
ID: PL001

Other Users:
- Budi Santoso (PL002)
- Citra Dewi (PL003)
- Doni Hermawan (PL004)
- Erwin Kusuma (PL005)
```

---

## 🎯 FLOW

```
START: http://localhost/Basdat_UI/

login.php (pilih)
    ├─ Admin → admin_login.php → admin_dashboard.php
    └─ Customer → client_login.php → client_dashboard.php

Dari manapun → logout.php → login.php
```

---

## 📊 ADMIN DASHBOARD

- **Statistik**: 4 cards (Pemesanan, Pelanggan, Pegawai, Layanan)
- **Form**: Buat pemesanan dengan dropdown
- **Tabel**: Semua pemesanan dengan JOIN queries
- **Aksi**: Detail, Delete
- **Query**: LEFT JOIN ke PELANGGAN, PEGAWAI, CABANG

---

## 👥 CUSTOMER DASHBOARD

- **Welcome**: Greeting & intro
- **Info Cards**: 3 cards (Pemesanan Aktif, Total Pemesanan, Total Transaksi)
- **Tabel 1**: Riwayat Pemesanan (filtered by their ID)
- **Tabel 2**: Riwayat Transaksi (filtered by their ID)
- **Status**: Auto Pending/Selesai based on date

---

## ✅ TEST CHECKLIST

- [ ] Login utama buka
- [ ] Pilihan Admin & Customer terlihat
- [ ] Admin login berhasil (Budi/P001)
- [ ] Admin dashboard muncul dengan statistik
- [ ] Bisa buat pemesanan & muncul di tabel
- [ ] Detail pemesanan & print berfungsi
- [ ] Logout & kembali ke login
- [ ] Customer login berhasil (Andi Wijaya/PL001)
- [ ] Customer dashboard muncul dengan welcome
- [ ] Customer hanya lihat pemesanan mereka
- [ ] Customer hanya lihat transaksi mereka
- [ ] Status pemesanan auto update (Pending/Selesai)
- [ ] Logout dari customer & kembali ke login

---

## 🔐 SECURITY

- ✅ Session check di setiap page
- ✅ User type validation
- ✅ Prepared statements
- ✅ Data isolation (admin all, customer own only)
- ✅ Auto redirect if not logged in

---

## 📝 KEY DIFFERENCES

| Feature | Admin | Customer |
|---------|-------|----------|
| **Dashboard** | Management | Tracking |
| **Statistik** | Lengkap | Basic 3 cards |
| **Form** | Create pemesanan | Tidak ada |
| **Tabel** | Semua data | Data sendiri aja |
| **Aksi** | CRUD | View saja |
| **Delete** | Ya | Tidak |
| **Print** | Ya | Ya |

---

## 🚀 PRESENTASI SCRIPT

*"Sistem kami punya 2 tipe login terpisah.*

*Login Admin untuk staff barbershop dengan akses CRUD management.*

*Login Customer untuk pelanggan untuk tracking pemesanan mereka.*

*Mari saya demo kedua-duanya..."*

[Demo Admin → Demo Customer → Q&A]

---

**Ready to Present! 🎉**

