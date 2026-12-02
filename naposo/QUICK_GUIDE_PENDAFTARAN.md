# Panduan Singkat: Sistem Pendaftaran Kegiatan

## 🎯 Untuk Anggota Naposo

### Cara Mendaftar ke Kegiatan:

1. **Lihat Kegiatan yang Buka Pendaftaran**
   ```
   Buka: http://127.0.0.1:8000/kegiatan
   
   Cari kegiatan dengan badge hijau:
   "🟢 Buka Pendaftaran"
   ```

2. **Klik Kegiatan untuk Melihat Detail**
   ```
   Klik pada card kegiatan
   ```

3. **Isi Form Pendaftaran**
   ```
   Di sidebar kanan (atau di bawah di HP):
   
   📋 DAFTAR KEGIATAN
   ├─ Lihat jumlah peserta: "15/50 peserta"
   ├─ Baca instruksi (kotak biru)
   ├─ Isi Nama Lengkap (wajib)
   ├─ Isi Catatan (opsional)
   └─ Klik "Daftar Kegiatan Sekarang"
   ```

4. **Konfirmasi Pendaftaran**
   ```
   Setelah klik tombol:
   ✅ Muncul pesan hijau: "Pendaftaran Berhasil! 🎉"
   ✅ Nama Anda muncul di "Daftar Peserta"
   ```

---

## 👥 Melihat Siapa Saja yang Daftar

Di halaman detail kegiatan, scroll ke bawah:

```
📋 DAFTAR PESERTA
├─ 1. Johanes Sitanggang
│   └─ "Saya bisa bantu persiapan"
│   └─ 2 jam yang lalu
│
├─ 2. Maria Siahaan
│   └─ 30 menit yang lalu
│
└─ 3. David Hutabarat
    └─ "Bawa gitar untuk worship"
    └─ 15 menit yang lalu
```

---

## 🔧 Untuk Admin

### Membuat Kegiatan dengan Pendaftaran:

1. **Login ke Admin**
   ```
   URL: http://127.0.0.1:8000/panel-naposo2026/login
   Email: admin@naposo.com
   Password: NaposoEkklesia2026!
   ```

2. **Tambah Kegiatan Baru**
   ```
   Kegiatan > Tambah Kegiatan Baru
   ```

3. **Aktifkan Pendaftaran**
   ```
   Scroll ke bagian "Pendaftaran Peserta"
   
   ☑️ Kegiatan Ini Membutuhkan Pendaftaran
   
   Opsional:
   ├─ Maks. Peserta: [50]
   └─ Batas Pendaftaran: [2026-11-25 12:00]
   ```

4. **Simpan Kegiatan**
   ```
   Klik "Simpan Kegiatan"
   ```

### Melihat Daftar Peserta:

1. **Dari Halaman Kegiatan Admin**
   ```
   Kegiatan > Lihat Semua Kegiatan
   
   Klik tombol: "👥 Peserta 15"
   ```

2. **Lihat Tabel Peserta**
   ```
   Tabel berisi:
   ├─ Nama
   ├─ Catatan
   └─ Waktu Daftar
   ```

---

## 📱 Tampilan UI yang Diperbaiki

### ✨ Halaman Daftar Kegiatan

**Badge di Poster:**
```
┌─────────────────────┐
│  🟢 Buka Pendaftaran │ ← Badge hijau
│                      │
│   [FOTO POSTER]      │
│                      │
│  📅 25 Nov 2026      │
└─────────────────────┘
```

**Info Box di Card:**
```
┌──────────────────────────┐
│ 👤 Buka Pendaftaran      │
│    15/50 peserta    ────→│
└──────────────────────────┘
```

### ✨ Halaman Detail Kegiatan

**Form Pendaftaran (Sidebar):**
```
╔══════════════════════════════╗
║  📋 DAFTAR KEGIATAN          ║
║  ━━━━━━━━━━━━━━━━━━━━━      ║
║  👥 15/50 peserta            ║
║  ━━━━━━━━━━━━━━━━━━━━━      ║
║                              ║
║  ℹ️ Cara Mendaftar:          ║
║  Isi formulir dengan nama    ║
║  lengkap Anda...             ║
║                              ║
║  👤 Nama Lengkap *           ║
║  [Johanes Sitanggang___]     ║
║                              ║
║  📝 Catatan (opsional)       ║
║  [Saya bisa bantu...___]     ║
║                              ║
║  ┌────────────────────────┐  ║
║  │ ✓ Daftar Sekarang      │  ║
║  └────────────────────────┘  ║
╚══════════════════════════════╝
```

**Pesan Sukses:**
```
╔══════════════════════════════╗
║  ✅ Pendaftaran Berhasil! 🎉 ║
║  Sampai bertemu di kegiatan. ║
╚══════════════════════════════╝
(dengan animasi bounce)
```

**Daftar Peserta:**
```
╔══════════════════════════════╗
║  👥 DAFTAR PESERTA           ║
║  15 anggota terdaftar        ║
║  ━━━━━━━━━━━━━━━━━━━━━      ║
║                              ║
║  ⓵ Johanes Sitanggang        ║
║     "Saya bisa bantu..."     ║
║     2 jam yang lalu          ║
║  ━━━━━━━━━━━━━━━━━━━━━      ║
║  ⓶ Maria Siahaan             ║
║     30 menit yang lalu       ║
║  ━━━━━━━━━━━━━━━━━━━━━      ║
║  ⓷ David Hutabarat           ║
║     "Bawa gitar..."          ║
║     15 menit yang lalu       ║
╚══════════════════════════════╝
```

---

## 🎨 Perbedaan Sebelum & Sesudah

### Sebelum:
- ❌ Form pendaftaran kurang mencolok
- ❌ Tidak ada badge di daftar kegiatan
- ❌ Tidak terlihat siapa saja yang sudah daftar
- ❌ Pesan sukses sederhana
- ❌ Sulit tahu kegiatan mana yang buka pendaftaran

### Sesudah:
- ✅ Form dengan gradient, shadow besar, instruksi jelas
- ✅ Badge hijau "Buka Pendaftaran" di poster
- ✅ Info box di setiap card kegiatan
- ✅ Daftar peserta dengan nomor urut
- ✅ Pesan sukses dengan animasi dan icon besar
- ✅ Counter peserta real-time

---

## 🔄 Alur Lengkap dari Awal sampai Akhir

```
ADMIN                           ANGGOTA
  │                               │
  ├─ Create Kegiatan              │
  │  ☑️ Buka Pendaftaran          │
  │  Max: 50 peserta              │
  │                               │
  ↓                               │
[Kegiatan Disimpan]               │
  │                               │
  │                               ├─ Buka /kegiatan
  │                               │  Lihat badge hijau
  │                               │
  │                               ├─ Klik kegiatan
  │                               │  Lihat form pendaftaran
  │                               │
  │                               ├─ Isi nama & catatan
  │                               │
  │                               ├─ Submit form
  │                               │
  │                               ↓
  │                         [Pesan Sukses ✅]
  │                               │
  │                               ├─ Nama muncul di daftar
  │                               │
  ├─ Klik "Peserta 15"            │
  │  Lihat tabel lengkap          │
  │                               │
  ↓                               ↓
[Export/Print]              [Tunggu Kegiatan]
```

---

## 📊 Status Pendaftaran

| Kondisi | Status | Warna | Action |
|---------|--------|-------|--------|
| Belum deadline & kuota tersedia | Buka | 🟢 Hijau | Bisa daftar |
| Sudah deadline | Ditutup | ⚫ Abu-abu | Tidak bisa |
| Kuota penuh | Ditutup | ⚫ Abu-abu | Tidak bisa |
| Kegiatan sudah lewat | Ditutup | ⚫ Abu-abu | Tidak bisa |

---

## 💡 Tips

### Untuk Anggota:
1. Daftar segera kalau mau ikut (kuota terbatas!)
2. Isi catatan jika ada info penting untuk pengurus
3. Lihat daftar peserta untuk tahu siapa saja yang ikut

### Untuk Admin:
1. Set max participants jika ada batasan ruangan/transport
2. Set deadline jika butuh waktu persiapan
3. Cek daftar peserta berkala lewat admin panel
4. Share link kegiatan ke group WhatsApp

---

## 🐛 Troubleshooting

### "Form tidak bisa submit"
- Pastikan nama sudah diisi (wajib)
- Cek koneksi internet
- Refresh halaman dan coba lagi

### "Pendaftaran ditutup padahal masih ada kuota"
- Cek apakah deadline sudah lewat
- Cek status kegiatan (past/upcoming)
- Hubungi admin jika masih issue

### "Nama tidak muncul di daftar"
- Refresh halaman
- Pastikan dapat pesan sukses
- Cek status: harus "confirmed"

---

## 📞 Kontak Support

Jika ada masalah atau pertanyaan:
- WhatsApp: +62 823-6990-8303
- Instagram: @ekklesia.nhkbpmahanaimbatam
- Email: admin@naposo.com (via contact form di website)

---

**Happy Serving! 🙏**
*Naposo Ekklesia HKBP Mahanaim*
