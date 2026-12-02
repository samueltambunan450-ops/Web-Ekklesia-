# 🌐 Sesi ngrok Aktif

## Status: ✅ AKTIF

### 📡 URL Public
```
https://entitle-moneybags-dares.ngrok-free.dev
```

### 🔗 Link yang Bisa Dibagikan

#### Halaman Utama (Homepage)
```
https://entitle-moneybags-dares.ngrok-free.dev
```

#### Halaman Kegiatan (dengan pendaftaran)
```
https://entitle-moneybags-dares.ngrok-free.dev/kegiatan
```

#### Halaman Tentang Kami
```
https://entitle-moneybags-dares.ngrok-free.dev/tentang-kami
```

#### Halaman Galeri
```
https://entitle-moneybags-dares.ngrok-free.dev/galeri
```

#### Halaman Kontak
```
https://entitle-moneybags-dares.ngrok-free.dev/kontak
```

#### Admin Login (JANGAN DIBAGIKAN KE PUBLIK!)
```
https://entitle-moneybags-dares.ngrok-free.dev/panel-naposo2026/login
Email: admin@naposo.com
Password: NaposoEkklesia2026!
```

---

## 📱 Cara Membagikan ke Anggota Naposo

### Via WhatsApp:
```
🎉 Halo rekan-rekan Naposo Ekklesia!

Website kita sekarang bisa diakses online! 🌐

🔗 Link: https://entitle-moneybags-dares.ngrok-free.dev

Fitur yang bisa dicoba:
✅ Lihat semua kegiatan Naposo
✅ Daftar ke kegiatan yang buka pendaftaran
✅ Lihat profil pengurus BPH
✅ Lihat galeri foto kegiatan
✅ Kirim pesan ke pengurus

Yuk dicoba dan kasih feedback! 😊

Tuhan Yesus memberkati! 🙏
```

### Via Instagram Story:
1. Screenshot halaman utama website
2. Add text: "Website Naposo Ekklesia sudah online! 🎉"
3. Add link sticker: https://entitle-moneybags-dares.ngrok-free.dev

---

## 🎯 Cara Testing Sistem Pendaftaran

### Untuk Anggota:
1. Buka: https://entitle-moneybags-dares.ngrok-free.dev/kegiatan
2. Cari kegiatan dengan badge hijau "🟢 Buka Pendaftaran"
3. Klik kegiatan tersebut
4. Scroll ke bagian "Daftar Kegiatan"
5. Isi nama lengkap
6. Klik "Daftar Kegiatan Sekarang"
7. Lihat pesan sukses dan nama muncul di daftar peserta

### Untuk Admin:
1. Login: https://entitle-moneybags-dares.ngrok-free.dev/panel-naposo2026/login
2. Masuk ke menu "Kegiatan"
3. Klik tombol "👥 Peserta X" untuk melihat daftar peserta
4. Export atau print daftar jika diperlukan

---

## ⚙️ Informasi Teknis

### Status Server:
- ✅ Laravel Server: Running di port 8000
- ✅ ngrok: Running dan terhubung
- ✅ Database: SQLite (local)
- ✅ APP_URL: Sudah diupdate di .env

### ngrok Web Interface (Local):
```
http://127.0.0.1:4040
```
Buka di browser untuk melihat:
- Request logs
- Traffic statistics
- Replay requests

### Account Info:
- Email: fhradasamuel567@gmail.com
- Plan: Free
- Region: Asia Pacific (ap)

---

## ⚠️ PENTING! Hal yang Perlu Diperhatikan

### 1. URL ngrok Akan Berubah
URL `https://entitle-moneybags-dares.ngrok-free.dev` ini **TEMPORARY**.

Jika Anda restart ngrok, URL akan berubah menjadi URL baru yang berbeda.

**Solusi:**
- **Plan Free**: Harus update URL setiap kali restart ngrok
- **Plan Paid ($8/bulan)**: Bisa pakai custom domain tetap

### 2. Warning Page ngrok
Pengunjung pertama kali akan melihat halaman warning dari ngrok:
```
"You are about to visit: entitle-moneybags-dares.ngrok-free.dev
This site is served by ngrok..."
```

Klik tombol **"Visit Site"** untuk melanjutkan.

**Solusi:** Upgrade ke ngrok paid plan untuk menghilangkan warning ini.

### 3. Session Timeout
Free plan ngrok memiliki batasan:
- 8 jam per session
- 40 connections per minute

Jika melebihi, session akan disconnect.

### 4. Database Local
Database masih menggunakan SQLite di komputer Anda.
- Data yang ditambahkan via ngrok akan tersimpan di local
- Jika komputer mati, website tidak bisa diakses

---

## 🛑 Cara Menghentikan ngrok

### Untuk Stop Sementara:
Tekan `Ctrl + C` di terminal ngrok

### Untuk Stop Permanent:
1. Stop ngrok (Ctrl + C)
2. Stop Laravel server (Ctrl + C di terminal server)
3. Update `APP_URL` kembali ke `http://localhost:8000` di `.env`

---

## 🔄 Cara Restart ngrok (Jika URL Berubah)

1. **Stop ngrok** (Ctrl + C)
2. **Jalankan ulang:**
   ```bash
   ngrok http 8000
   ```
3. **Copy URL baru** yang muncul (akan berbeda!)
4. **Update .env:**
   ```
   APP_URL=https://[URL-BARU].ngrok-free.dev
   ```
5. **Clear config:**
   ```bash
   php artisan config:clear
   ```
6. **Bagikan URL baru** ke anggota

---

## 📊 Monitoring & Analytics

### Lihat Traffic Real-time:
1. Buka: http://127.0.0.1:4040
2. Tab "Inspect" untuk melihat:
   - Semua HTTP requests
   - Response time
   - Status codes
   - Request/response body

### Useful Info:
- Berapa banyak orang yang akses
- Halaman mana yang paling banyak dikunjungi
- Ada error atau tidak
- Berapa lama loading time

---

## 🚀 Upgrade Plan (Opsional)

### ngrok Free vs Paid:

| Fitur | Free | Personal ($8/bln) |
|-------|------|-------------------|
| Custom Domain | ❌ | ✅ |
| No Warning Page | ❌ | ✅ |
| Session Limit | 8 jam | Unlimited |
| Bandwidth | Limited | Unlimited |
| Reserved Domain | ❌ | ✅ |

Link upgrade: https://dashboard.ngrok.com/billing/subscription

---

## 💡 Tips Penggunaan

### 1. Share Link Pendek
Gunakan bit.ly atau s.id untuk membuat link lebih pendek:
```
Before: https://entitle-moneybags-dares.ngrok-free.dev
After:  https://bit.ly/naposo-ekklesia
```

### 2. Buat QR Code
Generate QR Code dari URL untuk dipasang di:
- Bulletin gereja
- Banner kegiatan
- Instagram bio

Website: https://qr-code-generator.com

### 3. Testing dari HP
- Buka link ngrok di HP Anda
- Test responsive design
- Test form pendaftaran
- Test semua fitur

### 4. Minta Feedback
Share ke pengurus dulu sebelum ke semua anggota:
- Test semua fitur
- Cari bug
- Minta saran perbaikan

---

## 📞 Support

Jika ada masalah:
1. Check ngrok status: http://127.0.0.1:4040
2. Check Laravel logs: `storage/logs/laravel.log`
3. Restart ngrok dan Laravel server
4. Contact: +62 823-6990-8303

---

## ✅ Checklist Sebelum Dibagikan

- [ ] Test akses dari HP/tablet
- [ ] Test pendaftaran kegiatan
- [ ] Pastikan foto/poster tampil dengan baik
- [ ] Test kirim pesan di halaman kontak
- [ ] Pastikan admin panel bisa login
- [ ] Lihat daftar peserta dari admin
- [ ] Screenshot website untuk promosi
- [ ] Buat post Instagram/WhatsApp Status
- [ ] Share link ke group pengurus dulu
- [ ] Setelah OK, share ke semua anggota

---

**Status**: Website Naposo Ekklesia sudah ONLINE dan siap digunakan! 🎉

**Timestamp**: 20 November 2026
**Duration**: Unlimited (selama komputer & ngrok tetap jalan)

---

_Diberkati untuk melayani! 🙏_
_Naposo Ekklesia HKBP Mahanaim Batam_
