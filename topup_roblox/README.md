# 🎮 SISTEM TOP UP ROBLOX - BISNIS DIGITAL

Website sistem penjualan top up Robux untuk game Roblox dengan panel admin yang lengkap.

## 📋 FITUR UTAMA

### User/Customer:
- ✅ Katalog produk paket Robux dengan berbagai nominal
- ✅ Sistem diskon otomatis untuk paket tertentu
- ✅ Multiple metode pembayaran (Bank Transfer & E-Wallet)
- ✅ Form pemesanan yang mudah
- ✅ Cek status pesanan real-time
- ✅ Responsive design (mobile-friendly)
- ✅ Generate Order ID otomatis

### Admin Panel:
- ✅ Dashboard dengan statistik lengkap
- ✅ Manajemen transaksi (pending, processing, completed, cancelled)
- ✅ Manajemen produk (aktif/nonaktif)
- ✅ Update status pesanan real-time
- ✅ Laporan pendapatan
- ✅ Tabel transaksi terbaru

## 🛠️ TEKNOLOGI YANG DIGUNAKAN

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla JS)
- **Backend**: PHP 7.4+
- **Database**: MySQL / MariaDB
- **Server**: XAMPP (Apache + MySQL)
- **Code Editor**: Visual Studio Code

## 📦 INSTALASI

### 1. Download & Install XAMPP
- Download XAMPP dari https://www.apachefriends.org
- Install XAMPP di komputer Anda
- Pastikan Apache dan MySQL berjalan

### 2. Persiapan File

1. Copy seluruh folder `topup-roblox` ke folder `htdocs` di XAMPP
   - Windows: `C:\xampp\htdocs\`
   - Mac: `/Applications/XAMPP/htdocs/`
   - Linux: `/opt/lampp/htdocs/`

### 3. Setup Database

1. Buka browser, akses: `http://localhost/phpmyadmin`

2. Klik tab "SQL"

3. Copy dan paste isi file `database.sql`, lalu klik "Go"

   ATAU

4. Buat database manual:
   - Klik "New" di sidebar kiri
   - Nama database: `topup_roblox`
   - Collation: `utf8_general_ci`
   - Klik "Create"
   - Pilih database `topup_roblox`
   - Klik tab "SQL"
   - Copy paste isi file `database.sql`
   - Klik "Go"

### 4. Konfigurasi Database

Buka file `config/database.php` dan sesuaikan jika perlu:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Username MySQL Anda
define('DB_PASS', '');            // Password MySQL Anda (default kosong)
define('DB_NAME', 'topup_roblox');
```

### 5. Akses Website

- **Website Utama**: `http://localhost/topup-roblox/`
- **Admin Panel**: `http://localhost/topup-roblox/admin/login.php`

**Login Admin Default:**
- Username: `admin`
- Password: `password`

## 📁 STRUKTUR FOLDER

```
topup-roblox/
│
├── admin/                      # Admin Panel
│   ├── login.php              # Halaman login admin
│   ├── dashboard.php          # Dashboard admin
│   ├── update_status.php      # Update status transaksi
│   ├── toggle_product.php     # Toggle status produk
│   └── logout.php             # Logout admin
│
├── assets/                     # Asset statis
│   ├── css/
│   │   └── style.css          # File CSS utama
│   └── js/
│       └── main.js            # File JavaScript utama
│
├── config/
│   └── database.php           # Konfigurasi database
│
├── index.php                  # Halaman utama website
├── get_product.php            # API get produk
├── process_order.php          # Proses pemesanan
├── check_order.php            # Cek status pesanan
└── database.sql               # SQL dump database
```

## 🎯 CARA PENGGUNAAN

### Untuk Customer:

1. **Membuat Pesanan:**
   - Buka website di browser
   - Pilih paket Robux yang diinginkan
   - Klik "Beli Sekarang"
   - Isi form pemesanan:
     - User ID Roblox
     - Username Roblox
     - Pilih metode pembayaran (Bank/E-Wallet/QRIS)
   - Klik "Buat Pesanan"
   - Catat Order ID yang muncul
   - Ikuti instruksi pembayaran yang ditampilkan

2. **Pembayaran dengan QRIS:**
   - Scan QR Code dengan e-wallet apapun
   - Bayar sesuai nominal
   - Screenshot bukti pembayaran
   - Konfirmasi via WhatsApp

3. **Cek Status Pesanan:**
   - Klik menu "Cek Pesanan" di navbar
   - Masukkan Order ID
   - Klik "Cek Status"

### Untuk Admin:

1. **Login:**
   - Akses `/admin/login.php`
   - Login dengan kredensial admin

2. **Dashboard:**
   - Lihat statistik: Total transaksi, Pending, Completed, Revenue
   - Kelola transaksi di tab "Transaksi"
   - Kelola produk di tab "Produk"

3. **Update Status Pesanan:**
   - Pending → Proses: Ketika mulai memproses
   - Processing → Selesai: Ketika Robux sudah dikirim
   - Batal: Untuk membatalkan pesanan

4. **Kelola Produk:**
   - Aktifkan/Nonaktifkan produk
   - Edit harga dan diskon (melalui database)

## 🔧 KUSTOMISASI

### Menambah Produk Baru:

```sql
INSERT INTO products (name, robux_amount, price, discount, description) 
VALUES ('2000 Robux', 2000, 350000, 15, 'Paket 2000 Robux hemat');
```

### Menambah Metode Pembayaran:

```sql
INSERT INTO payment_methods (name, type, account_number, account_name, status) 
VALUES ('ShopeePay', 'ewallet', '081234567890', 'Top Up Store', 'active');
```

### Mengubah Warna Theme:

Edit file `assets/css/style.css`:

```css
:root {
    --primary: #e74c3c;    /* Warna utama */
    --secondary: #3498db;  /* Warna sekunder */
    --dark: #2c3e50;       /* Warna gelap */
}
```

## 🔐 KEAMANAN

### Rekomendasi untuk Production:

1. **Ganti Password Admin:**
```sql
UPDATE admin 
SET password = '$2y$10$[hash_password_baru]' 
WHERE username = 'admin';
```

Atau gunakan script PHP:
```php
echo password_hash('password_baru_anda', PASSWORD_DEFAULT);
```

2. **Aktifkan HTTPS** (SSL Certificate)

3. **Backup Database secara rutin**

4. **Validasi Input** - Sudah terimplementasi dengan `mysqli_real_escape_string`

5. **Gunakan Prepared Statements** untuk query yang lebih aman

## 📱 RESPONSIVE DESIGN

Website sudah responsive dan mobile-friendly. Akan tampil baik di:
- Desktop (1920px+)
- Laptop (1366px - 1920px)
- Tablet (768px - 1365px)
- Mobile (< 768px)

## 🐛 TROUBLESHOOTING

### Error: "Database connection failed"
- Pastikan MySQL di XAMPP sudah running
- Cek username dan password di `config/database.php`
- Pastikan database `topup_roblox` sudah dibuat

### Error: "Call to undefined function mysqli_connect"
- Aktifkan extension mysqli di php.ini
- Restart Apache di XAMPP

### Halaman Blank / Error 500
- Cek error log di XAMPP: `xampp/apache/logs/error.log`
- Pastikan PHP version minimal 7.4

### CSS/JS Tidak Load
- Periksa path file di `index.php`
- Clear browser cache (Ctrl + F5)

## 🚀 PENGEMBANGAN LANJUTAN

Fitur yang bisa ditambahkan:

1. **Integrasi Payment Gateway** (Midtrans, Xendit, dll)
2. **Email Notification** untuk customer
3. **WhatsApp API** untuk notifikasi
4. **Invoice PDF** generator
5. **Loyalty Points** system
6. **Referral Program**
7. **Multi-language support**
8. **Advanced Admin Analytics**

## 📞 SUPPORT

Jika ada pertanyaan atau masalah:

1. Cek dokumentasi di file README ini
2. Periksa error log di XAMPP
3. Pastikan semua file ter-upload dengan benar

## 📝 LISENSI

Project ini dibuat untuk keperluan pembelajaran dan bisnis digital.
Anda bebas menggunakan dan memodifikasi sesuai kebutuhan.

## ⚡ TIPS OPTIMASI

1. **Performance:**
   - Enable Gzip compression di Apache
   - Minify CSS dan JavaScript
   - Optimize gambar produk

2. **SEO:**
   - Tambahkan meta tags
   - Buat sitemap.xml
   - Optimize page speed

3. **Database:**
   - Tambahkan index pada kolom yang sering di-query
   - Regular cleanup data lama
   - Backup otomatis

---

**Selamat Berbisnis! 🎮💰**

Dibuat dengan ❤️ untuk membantu bisnis digital top up game
