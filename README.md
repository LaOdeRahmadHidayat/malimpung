# Malimpung - Website Desa Malimpung

Website resmi Pemerintahan Desa Malimpung yang menyediakan informasi, layanan, dan sistem manajemen data desa secara terintegrasi.

---

## 📋 Daftar Isi

- [Tentang Project](#tentang-project)
- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Requirements](#requirements)
- [Instalasi](#instalasi)
- [Penggunaan](#penggunaan)
- [Struktur Folder](#struktur-folder)
- [Database](#database)
- [Kontribusi](#kontribusi)

---

## 🎯 Tentang Project

**Malimpung** adalah sebuah website portal desa yang dirancang untuk:
- Menampilkan visi dan misi Desa Malimpung
- Menyediakan platform komunikasi antara pemerintah desa dan masyarakat
- Manajemen data dan layanan desa secara digital
- Meningkatkan transparansi dan aksesibilitas informasi

---

## ✨ Fitur Utama

✅ **Homepage / Landing Page**
- Menampilkan visi dan misi desa
- Carousel dengan informasi penting
- Struktur organisasi desa

✅ **Sistem Autentikasi**
- Login user biasa
- Login admin
- Register akun baru
- Logout

✅ **Admin Panel**
- Dashboard admin
- Manajemen data dan konten

✅ **User Dashboard**
- Area khusus untuk user yang sudah login
- Akses informasi personal

✅ **Database Terstruktur**
- Manajemen data desa
- Keamanan data terjamin

---

## 💻 Teknologi

**Frontend:**
- HTML5
- CSS3 / Bootstrap
- JavaScript
- Animate.css (animasi)

**Backend:**
- PHP
- MySQL

**Tools:**
- BootstrapMade Template (Multi Template)
- Git

---

## 📦 Requirements

Sebelum memulai, pastikan Anda memiliki:

- PHP >= 7.4
- MySQL / MariaDB
- Web Server (Apache, Nginx, atau XAMPP)
- Browser modern

---

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/LaOdeRahmadHidayat/malimpung.git
cd malimpung
```

### 2. Setup Database

```bash
# Import database
mysql -u root -p < db_malimpung.sql
```

Atau bisa melalui phpMyAdmin:
1. Buka phpMyAdmin
2. Buat database baru atau import `db_malimpung.sql`

### 3. Konfigurasi Koneksi Database

Edit file `koneksi.php`:

```php
<?php
$servername = "localhost";
$username = "root";
$password = "";  // Ubah sesuai konfigurasi Anda
$dbname = "malimpung";

$koneksi = new mysqli($servername, $username, $password, $dbname);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
```

### 4. Jalankan Web Server

**Jika menggunakan XAMPP:**
- Pindahkan folder ke `htdocs`
- Akses via `http://localhost/malimpung`

**Jika menggunakan PHP Built-in Server:**

```bash
php -S localhost:8000
```

Kemudian buka `http://localhost:8000` di browser Anda.

---

## 💡 Penggunaan

### Akses Public

```
http://localhost/malimpung/
```

### Login User

1. Klik tombol "Masuk" di halaman utama
2. Input username dan password
3. Akses dashboard user

### Login Admin

1. Buka `http://localhost/malimpung/login_admin.php`
2. Input credential admin
3. Akses panel admin

### Register User Baru

```
http://localhost/malimpung/register.php
```

---

## 📁 Struktur Folder

```
malimpung/
├── index.php                 # Halaman utama
├── login.php                 # Login user
├── login_admin.php           # Login admin
├── register.php              # Register user baru
├── logout.php                # Logout
├── koneksi.php               # Konfigurasi database
├── function.php              # Fungsi-fungsi utility
├── db_malimpung.sql          # File database
├── admin/                    # Folder admin panel
├── user/                     # Folder user dashboard
│   └── index.php
├── view/                     # Folder template/view
│   ├── asset/
│   ├── viewIndex/
│   └── ...
├── assets/                   # Folder CSS, JS, fonts
│   └── scss/
├── image/                    # Folder gambar
└── berkas/                   # Folder dokumentasi/file

```

---

## 🗄️ Database

Database `malimpung` sudah tersedia di file `db_malimpung.sql` dengan table struktur lengkap.

**Tabel Utama:**
- Tabel user (untuk user biasa)
- Tabel admin (untuk admin)
- Tabel data desa
- Tabel lainnya (sesuai kebutuhan bisnis)

Untuk detail lebih lanjut, buka file `db_malimpung.sql`.

---

## 🤝 Kontribusi

Jika Anda ingin berkontribusi:

1. Fork repository ini
2. Buat branch feature (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 📞 Kontak & Support

**Developer:** La Ode Rahmad Hidayat, S.Kom

- 📧 Email: laoderrahmad23@gmail.com
- 📱 WhatsApp: +62 822-8330-5231
- 💼 LinkedIn: [La Ode Rahmad Hidayat](https://www.linkedin.com/in/la-ode-rahmad-hidayat-s-kom-257857293/)

---

## 📄 License

Template: BootstrapMade - Multi Responsive Bootstrap Template
License: https://bootstrapmade.com/license/

---

**Made with ❤️ by La Ode Rahmad Hidayat**

⭐ Jika project ini bermanfaat, silakan berikan star!
