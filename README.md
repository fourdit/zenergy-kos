# ⚡ Zenergy Kos - Sistem Manajemen Listrik Kos-kosan

Platform digital berbasis web untuk mengoptimalkan penggunaan listrik rumah kos dengan skema "listrik include".

---

## 📋 Deskripsi Proyek

**Zenergy Kos** adalah platform manajemen listrik yang dirancang untuk mengatasi masalah ketidakselarasan antara profit Owner dan perilaku Penghuni dalam bisnis kos/kontrakan. Sistem ini memberikan transparansi penggunaan listrik, estimasi biaya real-time, dan penegakan kebijakan fair use.

### 🎯 Fitur Utama

#### **Untuk Owner:**
- ✅ Dashboard monitoring penggunaan listrik seluruh properti
- ✅ Manajemen data rumah dan kamar kos
- ✅ Early warning system untuk kamar over limit
- ✅ Proyeksi biaya listrik bulanan
- ✅ Visualisasi tren penggunaan (chart harian/mingguan)

#### **Untuk Penjaga Kos:**
- ✅ Input catatan alat elektronik per kamar per minggu
- ✅ Update data penggunaan listrik secara berkala
- ✅ Perhitungan otomatis kWh dan biaya
- ✅ View ringkasan penggunaan per kamar

#### **Untuk Penghuni:**
- ✅ Transparansi penggunaan listrik pribadi
- ✅ Real-time estimasi kWh dan sisa kuota Fair Use
- ✅ Rincian penggunaan per alat elektronik
- ✅ Circular progress chart persentase penggunaan
- ✅ Warning system jika mendekati batas (>80%)

---

## 🛠️ Tech Stack

- **Backend:** PHP Native (MVC Architecture)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Server:** Apache (XAMPP/LAMP/MAMP)

---

## 📁 Struktur Folder

```
zenergy-kos/
├── app/
│   ├── controllers/          # AuthController, OwnerController, PenjagaController, PenghuniController
│   ├── models/              # Pengguna, Rumah, Kamar, CatatanPenggunaan, AlatElektronik
│   ├── views/               # Semua file tampilan (auth, owner, penjaga, penghuni, profile)
│   └── core/                # Database, Model, Controller (base classes)
├── config/
│   └── config.php           # Konfigurasi aplikasi
├── public/
│   ├── css/
│   │   └── style.css       # Design system lengkap
│   ├── js/
│   │   └── script.js       # JavaScript interaktif
│   ├── images/
│   └── uploads/
│       ├── rumah/          # Upload foto rumah
│       └── profil/         # Upload foto profil
├── .htaccess               # URL rewriting
├── index.php               # Router utama
├── database.sql            # Database schema + sample data
└── README.md               # Dokumentasi (file ini)
```

---

## 🚀 Cara Instalasi

### **Persyaratan Sistem:**
- PHP >= 7.4
- MySQL >= 5.7
- Apache Server (dengan mod_rewrite enabled)
- Web Browser modern (Chrome, Firefox, Edge, Safari)

### **Langkah-langkah Instalasi:**

#### 1️⃣ **Setup Database**

```sql
-- Buka phpMyAdmin atau MySQL CLI
-- Import file database.sql

mysql -u root -p
source /path/to/database.sql
```

Atau melalui phpMyAdmin:
- Buka `http://localhost/phpmyadmin`
- Buat database baru bernama `zenergy_kos`
- Import file `database.sql`

#### 2️⃣ **Konfigurasi File**

Edit file `config/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Sesuaikan dengan user MySQL Anda
define('DB_PASS', '');              // Sesuaikan dengan password MySQL Anda
define('DB_NAME', 'zenergy_kos');

define('BASE_URL', 'http://localhost/zenergy-kos');  // Sesuaikan dengan path Anda
```

Edit file `.htaccess`:

```apache
RewriteBase /zenergy-kos/  # Sesuaikan dengan folder project Anda
```

#### 3️⃣ **Copy Project ke Folder Web Server**

**Untuk XAMPP (Windows/Linux):**
```bash
# Copy folder ke htdocs
cp -r zenergy-kos/ /opt/lampp/htdocs/
# atau C:\xampp\htdocs\ untuk Windows
```

**Untuk MAMP (Mac):**
```bash
cp -r zenergy-kos/ /Applications/MAMP/htdocs/
```

#### 4️⃣ **Set Permissions (Linux/Mac)**

```bash
cd /opt/lampp/htdocs/zenergy-kos
chmod -R 755 .
chmod -R 777 public/uploads/
```

#### 5️⃣ **Akses Aplikasi**

Buka browser dan akses:
```
http://localhost/zenergy-kos
```

---

## 👥 Akun Default untuk Testing

Database sudah dilengkapi dengan sample data:

| Role | Email | Password | Keterangan |
|------|-------|----------|------------|
| **Owner** | owner@zenergy.com | 123456 | Memiliki 3 rumah kos |
| **Penjaga** | penjaga@zenergy.com | 123456 | Mengelola Kos Menteng Indah |
| **Penghuni** | jiwoo@gmail.com | 123456 | Kamar B1 di Kos Menteng Indah |
| **Penghuni** | rafi@gmail.com | 123456 | Kamar A1 di Kos Menteng Indah |
| **Penghuni** | udin@gmail.com | 123456 | Kamar A2 di Kos Menteng Indah |

---

## 📖 Panduan Penggunaan

### **A. Sebagai Owner**

1. **Login** menggunakan akun owner
2. **Dashboard** akan menampilkan:
   - Total properti, kamar, dan biaya listrik
   - Card untuk setiap rumah kos
3. **Tambah Rumah Baru:**
   - Klik tombol "Tambah Rumah"
   - Isi informasi dasar (nama, harga per kWh, foto)
   - Masukkan email penjaga (pastikan sudah terdaftar sebagai role penjaga)
   - Tambahkan kamar (minimal 1)
   - Klik "Simpan"
4. **Lihat Detail Rumah:**
   - Klik card rumah
   - Lihat chart penggunaan listrik
   - Monitor penggunaan per kamar
   - Cek status (Hemat/Normal/Mendekati Batas)
5. **Edit Rumah:**
   - Klik icon pensil di card rumah
   - Update data rumah/kamar
   - Tambah/hapus kamar

### **B. Sebagai Penjaga Kos**

1. **Login** menggunakan akun penjaga
2. **Dashboard** menampilkan rumah yang Anda kelola
3. **Input Catatan Penggunaan:**
   - Klik rumah → Pilih kamar → Klik tombol "+"
   - Pilih minggu yang tersedia
   - Input data alat elektronik:
     - Nama alat (contoh: Kulkas Mini)
     - Jumlah alat
     - Daya (Watt)
     - Durasi penggunaan (jam/minggu)
   - Sistem akan menghitung kWh dan biaya secara otomatis
   - Klik "Simpan Catatan"
4. **Edit Catatan:**
   - Pilih minggu yang sudah terisi
   - Update/tambah/hapus alat elektronik
   - Klik "Simpan Perubahan"

### **C. Sebagai Penghuni**

1. **Login** menggunakan akun penghuni
2. **Dashboard** otomatis menampilkan:
   - Total penggunaan listrik mingguan
   - Estimasi biaya
   - Rata-rata penggunaan harian
   - Circular chart persentase penggunaan
3. **Navigasi Minggu:**
   - Klik tab "Minggu 1", "Minggu 2", dll.
   - Lihat detail penggunaan per alat elektronik
4. **Monitor Status:**
   - Badge hijau = Hemat (< 70%)
   - Badge orange = Normal (70-90%)
   - Badge merah = Mendekati Batas (> 90%)
5. **Warning System:**
   - Jika penggunaan > 80%, akan muncul alert merah

---

## 🔐 Fitur Keamanan

- ✅ Password hashing menggunakan `bcrypt`
- ✅ Session management
- ✅ Role-based access control (RBAC)
- ✅ Input sanitization & validation
- ✅ SQL injection prevention (PDO prepared statements)
- ✅ File upload validation (type, size)
- ✅ CSRF protection pada form sensitif

---

## 📊 Rumus Perhitungan

### **1. kWh per Alat Elektronik:**
```
kWh = (Daya Watt × Durasi Jam) / 1000
```

**Contoh:**
- Kulkas Mini: 100W × 168 jam/minggu = 16,800 Wh = **16.8 kWh/minggu**
- AC: 1000W × 70 jam/minggu = 70,000 Wh = **70 kWh/minggu**

### **2. Biaya per Alat:**
```
Biaya = kWh × Harga per kWh
```

**Contoh:**
- 16.8 kWh × Rp 1,352 = **Rp 22,714**

### **3. Persentase Penggunaan:**
```
Persentase = (Total kWh Bulan / Jatah Maksimal) × 100%
```

**Contoh:**
- 125 kWh / 150 kWh = **83.3%** → Status: Normal (Orange)

### **4. Status Badge Logic:**
```php
if ($persentase < 70) {
    return 'Hemat (Hijau)';
} elseif ($persentase >= 70 && $persentase < 90) {
    return 'Normal (Orange)';
} else {
    return 'Mendekati Batas (Merah)';
}
```

---

## 🐛 Troubleshooting

### **Problem: Halaman tidak muncul / Error 404**
**Solution:**
- Pastikan Apache mod_rewrite sudah diaktifkan
- Periksa `.htaccess` dan sesuaikan `RewriteBase`
- Restart Apache server

### **Problem: Database connection error**
**Solution:**
- Cek kredensial di `config/config.php`
- Pastikan MySQL service running
- Pastikan database `zenergy_kos` sudah dibuat

### **Problem: Upload gambar gagal**
**Solution:**
- Periksa permissions folder `public/uploads/`
- `chmod 777 public/uploads/` (Linux/Mac)
- Pastikan ukuran file < 5MB dan format JPG/PNG/WEBP

### **Problem: Chart tidak muncul**
**Solution:**
- Periksa console browser (F12)
- Pastikan `script.js` ter-load
- Clear browser cache (Ctrl+Shift+R)

---

## 📝 Catatan Pengembangan

### **Flow Aplikasi:**

1. **Register** → Pilih role (Owner/Penjaga/Penghuni)
2. **Owner:** Tambah rumah → Assign email penjaga & penghuni
3. **Penjaga:** Input catatan mingguan per kamar
4. **Penghuni:** Lihat transparansi penggunaan
5. **Sistem:** Hitung otomatis kWh, biaya, persentase, status

### **Database Relations:**
```
pengguna (1) ──── (N) rumah (id_owner)
rumah (1) ──── (N) kamar (id_rumah)
kamar (1) ──── (N) catatan_penggunaan (id_kamar)
catatan_penggunaan (1) ──── (N) alat_elektronik (id_catatan)
```

### **Key Features Implemented:**
- ✅ MVC Architecture
- ✅ CRUD Operations (Create, Read, Update, Delete)
- ✅ Dynamic Forms (tambah/hapus kamar & alat elektronik)
- ✅ Real-time Calculation (JavaScript)
- ✅ Chart Visualization (Canvas API)
- ✅ Responsive Design (Mobile-first)
- ✅ File Upload (foto rumah & profil)
- ✅ Month/Week Navigation
- ✅ Flash Messages
- ✅ Empty States
- ✅ Modal Dialogs

---

## 👨‍💻 Tim Pengembang

**Kelompok 8 - Rekayasa Sistem Informasi**

**Dosen Pengampu:** Dr. Achmad Arwan, S.Kom., M.Kom.

**Program Studi:** Sistem Informasi  
**Fakultas:** Ilmu Komputer  
**Universitas:** Brawijaya  
**Tahun:** 2025

---

## 📞 Support

Jika ada pertanyaan atau masalah:
1. Cek bagian **Troubleshooting** di atas
2. Periksa console browser (F12) untuk error JavaScript
3. Periksa Apache error log untuk error PHP

---

## 📜 License

© 2025 Zenergy Kos - Kelompok 8. All rights reserved.

Dibuat untuk keperluan akademik Mata Kuliah Rekayasa Sistem Informasi.

---

## 🎉 Selamat Menggunakan Zenergy Kos!

**Kelola listrik kos-kosan dengan lebih efisien dan transparan! ⚡**