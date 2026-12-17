# 🚀 QUICK START GUIDE - IBIZA BARBERSHOP

## 1️⃣ SETUP (3 Menit)

### Langkah A: Buat Database
```
1. Buka http://localhost/phpmyadmin
2. Klik "+ New" atau "New"
3. Database name: db_barbershop → Create
```

### Langkah B: Import SQL Files
```
1. Pilih db_barbershop
2. Klik "Import"
3. Upload "db-barber.sql" → Go
4. Upload "data-dummy.sql" → Go
5. Done! ✅
```

### Langkah C: Buka Aplikasi
```
http://localhost/Basdat_UI/
```

---

## 2️⃣ LOGIN

- **URL**: http://localhost/Basdat_UI/login.php
- **Username**: Budi
- **Password**: P001
- Click **Login** ✅

---

## 3️⃣ DEMO (Live Testing)

### A. Lihat Dashboard
- Statistik: Pemesanan, Pelanggan, Pegawai, Layanan
- Scroll ke bawah

### B. Buat Pemesanan Baru (CREATE)
```
Form: "Buat Pemesanan Baru"
- Kode Pemesanan: PM006 (atau unique)
- Pelanggan: (pilih dari dropdown)
- Pegawai: (pilih dari dropdown)
- Cabang: (pilih dari dropdown)
- Tanggal Pesan: (hari ini)
- Tanggal Kedatangan: (besok)
- Klik "Buat Pemesanan"
```

### C. Lihat Data Tersimpan (READ)
```
Tabel: "Data Pemesanan"
- Lihat PM006 muncul
- Lihat data pelanggan, pegawai, cabang terpopulasi (JOIN working!)
- Klik "Detail" untuk lihat lengkap
```

### D. Buka Report & Print (REPORT)
```
detail_pemesanan.php page:
- Lihat semua detail pemesanan
- Lihat layanan yang dipesan + total harga
- Klik "Cetak Laporan" (atau Ctrl+P)
- Cetak/Save as PDF
```

### E. Delete (DELETE) - Optional
```
Tabel: Klik "Hapus" di pemesanan manapun
- Konfirmasi delete
- Data hilang ✅
```

---

## 4️⃣ DATABASE QUERIES (Show at Presentation)

Buka phpMyAdmin, pilih db_barbershop, tab "SQL":

### Query 1: Projection
```sql
SELECT NAMA_PELANGGAN, NO_HP_PELANGGAN FROM PELANGGAN;
```

### Query 2: Selection
```sql
SELECT * FROM PELANGGAN WHERE ALAMAT_PELANGGAN LIKE '%Jakarta%';
```

### Query 3: Join (Most Important!)
```sql
SELECT p.KODE_PEMESANAN, pl.NAMA_PELANGGAN, pg.NAMA_PEGAWAI, c.NAMA_CABANG
FROM PEMESANAN p
LEFT JOIN PELANGGAN pl ON p.ID_PELANGGAN = pl.ID_PELANGGAN
LEFT JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
LEFT JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG;
```

### Query 4: Aggregation
```sql
SELECT COUNT(*) as total_pemesanan FROM PEMESANAN;
```

---

## 5️⃣ FILE REFERENCE

| File | Fungsi | URL |
|------|--------|-----|
| login.php | Login | /login.php |
| dashboard.php | CRUD & Statistik | /dashboard.php (setelah login) |
| detail_pemesanan.php | Report & Print | /detail_pemesanan.php?kode=PM001 |
| config.php | Database Connection | (backend) |
| db-barber.sql | Struktur Database | (import) |
| data-dummy.sql | Data Contoh | (import) |
| README.md | Full Documentation | (baca sebelum presentasi) |
| PRESENTASI_CHECKLIST.md | Checklist Lengkap | (baca ini) |

---

## 6️⃣ PROSES BISNIS (Summary)

**SCENARIO: Pelanggan Mau Potong Rambut**

1. **INPUT** - Form di Dashboard
   - Admin input data pemesanan
   - Pilih: pelanggan, pegawai, cabang, tanggal

2. **SIMPAN** - INSERT ke Database
   - Data disimpan ke tabel PEMESANAN
   - Relasi ke PELANGGAN, PEGAWAI, CABANG

3. **TAMPIL** - Tabel Data Pemesanan
   - Admin lihat semua pemesanan
   - Terlihat detail via JOIN queries

4. **REPORT** - Detail & Print
   - Buka halaman detail
   - Lihat semua info lengkap
   - Cetak sebagai bukti fisik

---

## 7️⃣ DEMO CREDENTIALS

Selain "Budi", ada juga:
- Username: `Ahmad` / Password: `P002`
- Username: `Joni` / Password: `P004`
- Username: `Hendra` / Password: `P005`
- Username: `Bambang` / Password: `P006`

(Lihat tabel PEGAWAI di database untuk semua user)

---

## 8️⃣ TROUBLESHOOTING

| Problem | Solution |
|---------|----------|
| Database error | Pastikan MySQL running, db_barbershop created, SQL files imported |
| Login gagal | Username: Budi (case-sensitive), Password: P001 |
| Dropdown kosong | Import data-dummy.sql |
| Session hilang | Normal, close browser atau clear cookies |
| Print format jelek | Gunakan Print Preview (Ctrl+P), disable header/footer |

---

## 9️⃣ PRESENTATION TIMELINE

```
Total: 5-7 menit

0:00-0:30 → Perkenalan & penjelasan project
0:30-1:00 → Tunjukkan database design (phpMyAdmin)
1:00-2:00 → Demo login
2:00-4:00 → Demo proses bisnis (input → simpan → lihat → cetak)
4:00-4:30 → Tunjukkan queries di phpMyAdmin
4:30-5:00 → Q&A / Kesimpulan
```

---

## 🔟 SUCCESS CHECKLIST

Sebelum presentasi, pastikan:

- [ ] Laragon & MySQL running
- [ ] Database db_barbershop created
- [ ] db-barber.sql imported (struktur)
- [ ] data-dummy.sql imported (data)
- [ ] Bisa akses http://localhost/Basdat_UI/
- [ ] Login berhasil dengan Budi/P001
- [ ] Dashboard tampil statistik
- [ ] Bisa buat pemesanan baru
- [ ] Data muncul di tabel
- [ ] Detail pemesanan buka
- [ ] Print report berhasil
- [ ] phpMyAdmin siap untuk query demo

---

## 📚 FULL DOCUMENTATION

Baca file ini untuk info lengkap:
- `README.md` - Setup & FAQ
- `PRESENTASI_CHECKLIST.md` - Requirement lengkap
- `QUICK_START.md` - File ini (you are here)

---

## 💡 Pro Tips

1. **Test sebelum presentasi** - Jangan kaget live
2. **Siapkan 2 browser** - Satu login, satu phpMyAdmin
3. **Hapus test data sebelum presentasi** - Terlihat lebih rapi
4. **Prepare talking points** - Jelaskan design decisions
5. **Have backup** - Screenshot setiap step (just in case)

---

**SIAP PRESENTASI? GOOD LUCK! 🎉**

*Dibuat dengan ❤️ untuk kesuksesan presentasi Anda*
