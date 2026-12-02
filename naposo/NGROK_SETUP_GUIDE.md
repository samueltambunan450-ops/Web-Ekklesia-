# NGROK SETUP GUIDE - Laravel Website ✅

## Status: ngrok sudah terinstall (v3.39.11)

Website Laravel Anda bisa diakses dari internet menggunakan ngrok!

---

## 🚀 QUICK START (3 LANGKAH)

### **Step 1: Jalankan Laravel Server**
```bash
cd d:\web_ekklesia\naposo
php artisan serve
```
Server akan berjalan di: `http://127.0.0.1:8000`

### **Step 2: Buka Terminal Baru & Jalankan ngrok**
```bash
ngrok http 8000
```

### **Step 3: Copy URL & Share!**
ngrok akan memberikan URL seperti:
```
https://abc123.ngrok-free.app
```
**URL ini bisa diakses dari mana saja!**

---

## 📖 DETAILED SETUP

### **A. Setup Akun ngrok (GRATIS)**

**1. Buat Akun (Jika belum punya):**
- Go to: https://dashboard.ngrok.com/signup
- Sign up dengan Google/GitHub atau Email
- Gratis selamanya!

**2. Get Authtoken:**
- Login ke: https://dashboard.ngrok.com/get-started/your-authtoken
- Copy token Anda (contoh: `2abc123def456ghi789jkl0mnop`)

**3. Setup Authtoken di PC:**
```bash
ngrok config add-authtoken YOUR_TOKEN_HERE
```
Contoh:
```bash
ngrok config add-authtoken 2abc123def456ghi789jkl0mnop
```

✅ **Token tersimpan! Hanya perlu 1x setup.**

---

### **B. Jalankan Laravel + ngrok**

**Terminal 1 - Laravel Server:**
```bash
cd d:\web_ekklesia\naposo
php artisan serve
```
Output:
```
Starting Laravel development server: http://127.0.0.1:8000
```

**Terminal 2 - ngrok Tunnel:**
```bash
ngrok http 8000
```

**Output ngrok:**
```
ngrok

Session Status                online
Account                       Your Name (Plan: Free)
Version                       3.39.11
Region                        Asia Pacific (ap)
Latency                       50ms
Web Interface                 http://127.0.0.1:4040
Forwarding                    https://abc123.ngrok-free.app -> http://localhost:8000

Connections                   ttl     opn     rt1
                              0       0       0.00
```

**🎉 WEBSITE LIVE:** `https://abc123.ngrok-free.app`

---

### **C. Update Laravel .env**

**PENTING!** Update `.env` agar Laravel recognize ngrok URL:

**Edit file:** `d:\web_ekklesia\naposo\.env`

**Tambahkan:**
```env
# Ngrok Configuration
NGROK_URL=https://abc123.ngrok-free.app
APP_URL="${NGROK_URL:-http://localhost:8000}"
```

**Atau langsung set:**
```env
APP_URL=https://abc123.ngrok-free.app
```

**Restart Laravel server** setelah edit `.env`:
```bash
# Ctrl+C di terminal Laravel
# Kemudian jalankan lagi:
php artisan serve
```

---

## 🎨 UPGRADE SETUP (CUSTOM DOMAIN)

### **Cara 1: Custom Subdomain (Paid)**

**ngrok Pro/Enterprise:**
```bash
ngrok http 8000 --subdomain=naposo-ekklesia
```
URL: `https://naposo-ekklesia.ngrok-free.app`

**Harga:** $8-$20/bulan
**Benefit:** Fixed URL (tidak berubah-ubah)

### **Cara 2: Custom Domain (Advanced)**

**Setup Custom Domain:**
```bash
ngrok http 8000 --domain=naposo.yourdomain.com
```

**Requirements:**
- Domain sendiri (beli di Namecheap, GoDaddy, dll)
- ngrok paid plan
- DNS Configuration

---

## 📱 FITUR NGROK

### **1. Web Interface Dashboard**

Buka: `http://127.0.0.1:4040`

**Fitur:**
- ✅ Lihat semua requests
- ✅ Inspect request/response
- ✅ Replay requests
- ✅ Debugging tools

### **2. Basic Auth (Password Protect)**

```bash
ngrok http 8000 --basic-auth="admin:password123"
```
Visitor harus login untuk akses!

### **3. Custom Region**

```bash
ngrok http 8000 --region=ap  # Asia Pacific (fastest for Indonesia)
ngrok http 8000 --region=us  # United States
ngrok http 8000 --region=eu  # Europe
```

### **4. Multiple Tunnels**

**File:** `ngrok.yml`
```yaml
version: "2"
authtoken: YOUR_TOKEN
tunnels:
  naposo-web:
    proto: http
    addr: 8000
  naposo-admin:
    proto: http
    addr: 8001
```

**Run:**
```bash
ngrok start --all
```

---

## 🔒 SECURITY TIPS

### **1. Environment Check**

**Edit:** `d:\web_ekklesia\naposo\.env`
```env
# IMPORTANT: Set to local for ngrok testing
APP_ENV=local
APP_DEBUG=true

# For production ngrok (public demo):
# APP_ENV=production
# APP_DEBUG=false
```

### **2. Trusted Proxies**

**File:** `app/Http/Middleware/TrustProxies.php`

**Update:**
```php
protected $proxies = '*';

protected $headers = Request::HEADER_X_FORWARDED_ALL;
```

### **3. CSRF Protection**

Laravel automatically handles CSRF for ngrok URLs.

### **4. Rate Limiting**

**Free Plan Limits:**
- 40 connections/minute
- 3 simultaneous tunnels
- Random subdomain (berubah tiap restart)

**Paid Plans:**
- No connection limit
- Custom subdomain
- Multiple tunnels
- More regions

---

## 🎯 USE CASES

### **1. Testing dengan Tim**
```
Share URL ke developer lain:
"Coba buka https://abc123.ngrok-free.app"
```

### **2. Demo ke Client**
```
"Pak, website bisa dilihat di:
https://abc123.ngrok-free.app"
```

### **3. Testing di HP/Tablet**
```
Buka URL ngrok di browser HP
Test responsive design real device
```

### **4. Webhook Testing**
```
Payment Gateway callback:
https://abc123.ngrok-free.app/api/payment/callback
```

### **5. Share dengan Teman**
```
"Liat website Naposo gue:
https://abc123.ngrok-free.app"
```

---

## 🛠️ TROUBLESHOOTING

### **Problem 1: "Invalid Host Header"**

**Solution 1 - Update `.env`:**
```env
APP_URL=https://YOUR-NGROK-URL.ngrok-free.app
```

**Solution 2 - Disable host check:**
```bash
php artisan serve --host=0.0.0.0
```

### **Problem 2: "CSRF Token Mismatch"**

**Clear cache:**
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

**Restart server:**
```bash
# Ctrl+C
php artisan serve
```

### **Problem 3: Assets not loading**

**Update asset URLs in `.env`:**
```env
ASSET_URL=https://YOUR-NGROK-URL.ngrok-free.app
```

**Or use relative URLs in views:**
```blade
{{-- Good --}}
<link href="{{ asset('css/app.css') }}" rel="stylesheet">

{{-- Avoid --}}
<link href="http://localhost:8000/css/app.css" rel="stylesheet">
```

### **Problem 4: Database Connection**

SQLite works fine!
MySQL/PostgreSQL: Make sure DB is running.

### **Problem 5: ngrok "Tunnel not found"**

**Check ngrok status:**
```bash
ngrok diagnose
```

**Restart ngrok:**
```bash
# Ctrl+C to stop
# Run again:
ngrok http 8000
```

---

## 📊 MONITORING

### **Check Active Tunnels:**
```bash
ngrok api tunnels list
```

### **View Logs:**
```bash
# ngrok logs
tail -f ~/.ngrok2/ngrok.log

# Laravel logs
tail -f storage/logs/laravel.log
```

---

## ⚡ QUICK COMMANDS CHEAT SHEET

```bash
# Start Laravel
cd d:\web_ekklesia\naposo && php artisan serve

# Start ngrok (basic)
ngrok http 8000

# Start ngrok (with subdomain - paid)
ngrok http 8000 --subdomain=naposo

# Start ngrok (with auth)
ngrok http 8000 --basic-auth="user:pass"

# Start ngrok (specific region)
ngrok http 8000 --region=ap

# View web interface
start http://127.0.0.1:4040

# Stop ngrok
# Ctrl+C in ngrok terminal
```

---

## 🎉 COMPLETE WORKFLOW

**1. Setup (One-time):**
```bash
# Get authtoken from: https://dashboard.ngrok.com/get-started/your-authtoken
ngrok config add-authtoken YOUR_TOKEN

# Update .env
# Edit: APP_URL to use ${NGROK_URL:-http://localhost:8000}
```

**2. Daily Usage:**

**Terminal 1:**
```bash
cd d:\web_ekklesia\naposo
php artisan serve
```

**Terminal 2:**
```bash
ngrok http 8000
```

**Copy URL from ngrok output:**
```
Forwarding: https://abc123.ngrok-free.app
```

**3. Share & Test:**
```
✅ Share URL dengan siapa saja
✅ Test di HP, tablet, laptop lain
✅ Show ke client atau team
```

**4. Selesai:**
```bash
# Stop ngrok: Ctrl+C di terminal ngrok
# Stop Laravel: Ctrl+C di terminal Laravel
```

---

## 💰 PRICING

### **Free Plan (Selamanya):**
- ✅ Random subdomain
- ✅ 40 connections/minute
- ✅ HTTP/HTTPS tunnel
- ✅ Web interface
- ❌ Custom subdomain
- ❌ Reserved domain

### **Personal ($8/month):**
- ✅ Everything in Free
- ✅ Custom subdomain (1)
- ✅ More connections
- ✅ 3 authtokens

### **Pro ($20/month):**
- ✅ Everything in Personal
- ✅ Custom domains (3)
- ✅ IP restrictions
- ✅ Priority support

**Recommendation:** Start with **FREE** plan!

---

## 📚 RESOURCES

- **ngrok Dashboard:** https://dashboard.ngrok.com
- **Documentation:** https://ngrok.com/docs
- **Pricing:** https://ngrok.com/pricing
- **Download:** https://ngrok.com/download
- **Support:** https://ngrok.com/support

---

## ✅ FINAL CHECKLIST

**Before Sharing URL:**
- [ ] Laravel server running (`php artisan serve`)
- [ ] ngrok running (`ngrok http 8000`)
- [ ] `.env` APP_URL updated (optional but recommended)
- [ ] Test URL in browser (yourself first)
- [ ] Check assets loading (CSS, JS, images)
- [ ] Test forms (CSRF should work)
- [ ] Check database connection
- [ ] Test on mobile device
- [ ] Ready to share! 🎉

---

## 🎊 SUCCESS!

**Your Laravel Website is NOW PUBLIC!**

Anyone with the ngrok URL can access:
- ✅ Public pages (Home, About, Activities, Gallery, Contact)
- ✅ Admin panel (if they know the URL)
- ✅ All features working remotely

**Share your naposo-ekklesia website with the world!** 🌍

---

**Last Updated:** November 17, 2026  
**Project:** Naposo HKBP Mahanaim - Unit EKKLESIA Website  
**Developer:** Kiro AI Assistant

---

## 🚨 IMPORTANT NOTES

**Security Warnings:**
1. ⚠️ Don't share admin URL publicly
2. ⚠️ Change default admin password
3. ⚠️ Monitor web interface for suspicious activity
4. ⚠️ Use APP_ENV=production for public demos
5. ⚠️ Free plan URL changes every restart

**Performance:**
- May be slower than direct connection
- Depends on ngrok servers
- Asia Pacific region is fastest for Indonesia

**Limitations:**
- Free plan: Random URL setiap restart
- Paid plan: Fixed URL, better performance
- Database: SQLite works great, no remote DB needed

---

**READY TO GO! 🚀**
