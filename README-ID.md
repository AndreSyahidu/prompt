# 🚀 PromptForge - Platform Manajemen Prompt AI Terbaik

**Platform SaaS Laravel 11 yang dirancang khusus untuk hosting cPanel murah (Hostinger, Niagahoster, dll.) tanpa memerlukan VPS, Node.js, atau build pipeline eksternal.**

---

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi di cPanel (10 Menit)](#-instalasi-di-cpanel-10-menit)
- [Konfigurasi API Key](#-konfigurasi-api-key)
- [Setup Cron Job](#-setup-cron-job)
- [Penggunaan](#-penggunaan)
- [Troubleshooting](#-troubleshooting)

---

## ✨ Fitur Utama

### 🗂️ Prompt Vault
- **Folder Tak Terbatas**: Organisasi hierarki seperti sistem file
- **Tagging Cerdas**: Label dan kategorisasi otomatis
- **Git-Style Versioning**: Tracking perubahan dengan commit hash
- **Full-Text Search**: Pencarian cepat di seluruh konten

### 🤖 Multi-Model AI Optimizer
- **GPT-4o & GPT-4o Mini** (OpenAI)
- **Claude 3.5 Sonnet & Haiku** (Anthropic)
- **Llama 3.1 70B** (Groq)
- **Gemini 1.5 Pro** (Google AI)
- **Scoring Otomatis**: Analisis clarity, specificity, structure
- **Cost Tracking**: Monitor biaya per optimization

### 🎮 Prompt Playground
- **Split View**: Input dan output side-by-side
- **Diff Checker**: Bandingkan versi prompt
- **Real-time Testing**: Langsung test dengan AI
- **Parameter Tuning**: Temperature, max tokens, dll.

### 📊 Analytics Dashboard
- **Usage Tracking**: Views, uses, favorites
- **Performance Metrics**: Response time, token usage
- **Cost Analysis**: Breakdown biaya per model
- **Export Data**: CSV/JSON untuk reporting

### 🛠️ Admin Panel (Filament v3)
- **User Management**: CRUD users & roles
- **Content Moderation**: Approve/reject public prompts
- **System Logs**: Audit trail lengkap
- **Dark Mode**: UI cantik siap pakai

---

## 🔧 Persyaratan Sistem

### Minimum Requirements
- ✅ PHP 8.3 atau lebih tinggi
- ✅ MySQL 8.0 atau MariaDB 10.5+
- ✅ 512 MB RAM (shared hosting OK!)
- ✅ 1 GB disk space
- ✅ cPanel dengan File Manager

### PHP Extensions (biasanya sudah aktif di cPanel)
- PDO & PDO_MySQL
- Mbstring
- OpenSSL
- Tokenizer
- XML
- Ctype
- JSON
- BCMath
- Fileinfo

---

## 🎯 Instalasi di cPanel (10 Menit)

### Langkah 1: Download & Upload

#### Opsi A: Upload via File Manager (Recommended)
1. **Download source code** sebagai ZIP dari repository ini
2. Login ke **cPanel** → **File Manager**
3. Navigate ke `public_html` (atau subdomain folder)
4. Klik **Upload** dan upload file ZIP
5. Klik kanan file ZIP → **Extract**
6. Pindahkan semua isi folder hasil extract ke root `public_html`
7. **Hapus** file ZIP dan folder kosong

#### Opsi B: Via FTP (FileZilla)
1. Connect ke FTP server (host, username, password dari cPanel)
2. Upload semua file ke `public_html`
3. Tunggu hingga selesai (bisa 10-15 menit tergantung koneksi)

### Langkah 2: Set Permissions (Penting!)

Di **File Manager**, set permissions untuk folder berikut:

```bash
storage/                → 755 (Centang semua: Read, Write, Execute)
storage/framework/      → 755
storage/logs/           → 755
bootstrap/cache/        → 755
```

**Cara set permissions:**
1. Klik kanan folder → **Change Permissions**
2. Centang semua kotak (Owner, Group, World)
3. Atau ketik **755** di kotak numeric value
4. Centang **"Recurse into subdirectories"**
5. Klik **Change Permissions**

### Langkah 3: Buat Database MySQL

1. Di cPanel, masuk ke **MySQL Databases**
2. **Buat database baru**:
   - Database Name: `promptforge` (atau nama lain)
   - Klik **Create Database**
3. **Buat user baru**:
   - Username: `promptforge_user`
   - Password: Generate strong password (simpan!)
   - Klik **Create User**
4. **Tambahkan user ke database**:
   - Pilih user dan database yang baru dibuat
   - Centang **ALL PRIVILEGES**
   - Klik **Add**

**Catat informasi ini:**
```
DB_HOST: localhost
DB_NAME: cpanelusername_promptforge
DB_USER: cpanelusername_promptforge_user
DB_PASS: your_strong_password
```

> ⚠️ **Catatan**: cPanel biasanya menambahkan prefix username Anda ke nama database!

### Langkah 4: Jalankan Installer Web

1. **Buka browser** dan akses domain Anda: `https://yourdomain.com`
2. Anda akan otomatis diarahkan ke **Installer PromptForge**

#### Step 1: Requirements Check
- Installer akan cek PHP version, extensions, dan permissions
- Jika ada yang ❌ merah, hubungi provider hosting Anda
- Klik **"Lanjutkan ke Konfigurasi Database"**

#### Step 2: Konfigurasi Database
Masukkan informasi database yang Anda catat:
- **Host Database**: `localhost`
- **Port Database**: `3306`
- **Nama Database**: `cpanelusername_promptforge`
- **Username Database**: `cpanelusername_promptforge_user`
- **Password Database**: (password yang tadi dibuat)
- **URL Aplikasi**: `https://yourdomain.com` (otomatis terisi)

Klik **"Test Koneksi & Lanjutkan"**

#### Step 3: Buat Akun Admin
- **Nama Lengkap**: Admin PromptForge
- **Email**: admin@yourdomain.com
- **Password**: (minimal 8 karakter, simpan!)

Klik **"Mulai Instalasi"**

#### Step 4: Instalasi Otomatis
Installer akan menjalankan:
- ✅ Membuat file `.env`
- ✅ Generate APP_KEY
- ✅ Migrasi database
- ✅ Membuat symbolic link storage
- ✅ Membuat user admin pertama

Tunggu hingga muncul **"🎉 Instalasi Berhasil!"**

### Langkah 5: Hapus File Installer (PENTING!)

**Untuk keamanan, WAJIB hapus file installer:**

Di **File Manager** cPanel:
1. Navigate ke `public_html`
2. Cari file `install.php`
3. Klik kanan → **Delete**
4. Confirm delete

Atau via SSH (jika ada akses):
```bash
rm public_html/install.php
```

### Langkah 6: Login!

1. Buka `https://yourdomain.com/login`
2. Masukkan email dan password admin yang tadi dibuat
3. **Selamat! PromptForge sudah siap digunakan!** 🎉

---

## 🔑 Konfigurasi API Key

Untuk menggunakan fitur AI Optimizer, Anda perlu menambahkan API keys provider AI.

### 1. Edit File .env

Di **File Manager** cPanel:
1. Navigate ke root folder (`public_html`)
2. Cari file `.env`
3. Klik kanan → **Edit**
4. Tambahkan API keys Anda:

```env
# OpenAI (GPT-4o, GPT-4o Mini)
OPENAI_API_KEY=sk-proj-xxxxxxxxxxxxx

# Anthropic (Claude 3.5 Sonnet, Haiku)
ANTHROPIC_API_KEY=sk-ant-xxxxxxxxxxxxx

# Groq (Llama 3.1 70B) - Gratis!
GROQ_API_KEY=gsk_xxxxxxxxxxxxx

# Google AI (Gemini 1.5 Pro)
GOOGLE_AI_API_KEY=AIzaSyxxxxxxxxxxxxx
```

5. **Save Changes** (Ctrl+S atau tombol Save)

### 2. Cara Mendapatkan API Keys

#### OpenAI (GPT-4o)
1. Daftar di https://platform.openai.com
2. Masuk ke **API Keys** → **Create new secret key**
3. Copy key dan simpan (hanya muncul 1x!)
4. Top-up minimal $5 di **Billing**

**Biaya:**
- GPT-4o: $0.005/1K input, $0.015/1K output
- GPT-4o Mini: $0.00015/1K input, $0.0006/1K output

#### Anthropic (Claude)
1. Daftar di https://console.anthropic.com
2. **API Keys** → **Create Key**
3. Top-up minimal $5

**Biaya:**
- Claude 3.5 Sonnet: $0.003/1K input, $0.015/1K output
- Claude 3 Haiku: $0.00025/1K input, $0.00125/1K output

#### Groq (Llama) - GRATIS!
1. Daftar di https://console.groq.com
2. **API Keys** → **Create API Key**
3. **Gratis** 30 requests/minute!

**Biaya:**
- Llama 3.1 70B: $0.00059/1K input, $0.00079/1K output (super murah!)

#### Google AI (Gemini)
1. Buka https://aistudio.google.com/apikey
2. Klik **Get API Key**
3. **Gratis** 60 requests/minute!

**Biaya:**
- Gemini 1.5 Pro: $0.00125/1K input, $0.005/1K output

> 💡 **Tips**: Mulai dengan Groq atau Gemini karena gratis dan cepat!

---

## ⏰ Setup Cron Job

PromptForge menggunakan **database queue** untuk background jobs. Setup cron untuk menjalankan queue worker.

### Cara Setup di cPanel

1. Di cPanel, masuk ke **Cron Jobs**
2. Pilih **Common Settings**: Once Per Minute (atau Custom)
3. **Command** isi dengan:

```bash
cd /home/username/public_html && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```

**Ganti:**
- `/home/username/public_html` → path lengkap ke folder aplikasi
- `/usr/local/bin/php` → path PHP 8.3 (bisa cek di **Select PHP Version**)

4. Klik **Add New Cron Job**

### Cek Path PHP yang Benar

Buat file `phpinfo.php` di `public_html`:
```php
<?php
phpinfo();
```

Buka di browser: `https://yourdomain.com/phpinfo.php`

Cari bagian **"Server API"** untuk melihat path PHP.

**Contoh path di berbagai hosting:**
- Hostinger: `/usr/bin/php`
- Niagahoster: `/usr/local/bin/php`
- Rumahweb: `/opt/alt/php83/usr/bin/php`

Hapus file `phpinfo.php` setelah selesai!

### Alternatif: Manual Queue Worker

Jika cron tidak bisa disetup, jalankan ini via SSH (jika ada akses):

```bash
php artisan queue:work --daemon --tries=3 --timeout=90
```

---

## 📚 Penggunaan

### Dashboard Utama
```
https://yourdomain.com/dashboard
```
Overview statistik, prompt populer, activity feed.

### Prompt Vault
```
https://yourdomain.com/vault
```
Kelola semua prompt Anda:
- Buat folder baru (klik icon folder)
- Drag & drop untuk reorganisasi
- Tag untuk kategorisasi
- Search full-text

### Playground
```
https://yourdomain.com/playground
```
Test dan optimize prompt:
1. Paste prompt Anda
2. Pilih model AI
3. Klik **Execute** untuk test
4. Klik **Optimize** untuk improve
5. Compare hasil dari berbagai model

### Admin Panel
```
https://yourdomain.com/admin
```
Login dengan akun admin untuk:
- Manage users dan roles
- Moderate public prompts
- View analytics & logs
- System settings

### Magic Import (Coming Soon)
Import prompt dari:
- ChatGPT share links
- Claude.ai conversations
- Text files & documents

---

## 🐛 Troubleshooting

### 1. Error 500 - Internal Server Error

**Penyebab**: Biasanya permission atau missing .env

**Solusi:**
1. Cek permissions folder `storage/` dan `bootstrap/cache/` (harus 755)
2. Pastikan file `.env` ada dan readable
3. Clear cache:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   ```

### 2. "APP_KEY" tidak ditemukan

**Solusi:**
```bash
php artisan key:generate
```

Atau edit `.env` manual:
```env
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

### 3. Error Database Connection

**Cek:**
- Apakah DB_HOST, DB_NAME, DB_USER, DB_PASS benar?
- Apakah user sudah ditambahkan ke database dengan ALL PRIVILEGES?
- Coba ping database:
  ```bash
  php artisan tinker
  >>> DB::connection()->getPdo();
  ```

### 4. "SQLSTATE[HY000] [2002] No such file or directory"

**Solusi**: Ganti `DB_HOST` di `.env`:
```env
DB_HOST=127.0.0.1  # bukan localhost
```

### 5. "Composer dependencies not installed"

**Solusi**: Upload ulang folder `vendor/` atau jalankan:
```bash
composer install --no-dev --optimize-autoloader
```

### 6. Installer Loop (terus redirect ke install.php)

**Penyebab**: APP_INSTALLED masih false

**Solusi**: Edit `.env`:
```env
APP_INSTALLED=true
```

### 7. CSS/JS Tidak Load

**Penyebab**: Symlink storage belum dibuat

**Solusi:**
```bash
php artisan storage:link
```

Atau buat manual symlink `public/storage` → `../storage/app/public`

### 8. Queue Jobs Tidak Jalan

**Cek:**
1. Apakah cron job sudah setup?
2. Test manual:
   ```bash
   php artisan queue:work --once
   ```
3. Cek logs:
   ```bash
   tail -f storage/logs/laravel.log
   ```

### 9. "Class 'Livewire\Component' not found"

**Solusi**: Autoload ulang:
```bash
composer dump-autoload
php artisan optimize:clear
```

### 10. API Rate Limit Exceeded

**Solusi**:
- Gunakan model yang berbeda (Groq/Gemini lebih generous)
- Tambahkan delay antar requests
- Upgrade tier API key

---

## 🚀 Optimasi Performa

### 1. Enable OPcache

Di cPanel → **Select PHP Version** → **Options**:
- Centang **opcache.enable**
- Set **opcache.memory_consumption** = 128

### 2. Cache Configuration

Setelah deployment:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Database Indexing

Jika data sudah banyak (>10K prompts):
```sql
ALTER TABLE prompts ADD INDEX idx_search (title, content);
ALTER TABLE prompt_analytics ADD INDEX idx_date (created_at);
```

### 4. Enable Gzip

Di `.htaccess` (sudah include di Laravel):
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css application/javascript
</IfModule>
```

---

## 📦 Backup & Restore

### Backup Manual

1. **Database**:
   - cPanel → phpMyAdmin
   - Pilih database → Export → Go
   - Download file SQL

2. **Files**:
   - cPanel → File Manager
   - Compress folder `storage/app/`
   - Download ZIP

### Restore

1. Upload files ke folder baru
2. Import database via phpMyAdmin
3. Update `.env` dengan DB credentials baru
4. Run:
   ```bash
   php artisan migrate --force
   php artisan storage:link
   ```

---

## 🆘 Support

### Dokumentasi
- **Docs**: https://docs.promptforge.com (coming soon)
- **API Reference**: https://api.promptforge.com/docs

### Community
- **Discord**: https://discord.gg/promptforge
- **Forum**: https://forum.promptforge.com
- **GitHub Issues**: https://github.com/promptforge/laravel-saas-starter/issues

### Hosting Recommendations

**Rekomendasi hosting murah yang sudah ditest:**

1. **Hostinger** (Mulai Rp 20.000/bulan)
   - ✅ PHP 8.3
   - ✅ cPanel
   - ✅ 100 GB SSD
   - Link: https://hostinger.com

2. **Niagahoster** (Mulai Rp 10.000/bulan)
   - ✅ PHP 8.3
   - ✅ cPanel
   - ✅ Unlimited bandwidth
   - Link: https://niagahoster.co.id

3. **Rumahweb** (Mulai Rp 15.000/bulan)
   - ✅ PHP 8.3
   - ✅ cPanel
   - ✅ Support lokal
   - Link: https://rumahweb.com

---

## 📄 Lisensi

MIT License - Gratis untuk personal dan commercial use!

---

## 🎉 Selamat!

PromptForge Anda sudah siap! 🚀

Mulai buat prompt, optimize dengan AI, dan tingkatkan produktivitas Anda.

**Happy Prompting!** ✨

---

**Dibuat dengan ❤️ untuk komunitas AI Indonesia**

Website: https://promptforge.com
Email: hello@promptforge.com
Twitter: @promptforge
