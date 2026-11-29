<div align="center">

# 🛒 CRUD Toko

**Aplikasi manajemen data toko berbasis PHP dan MySQL dengan tiga tabel yang saling berelasi.**

Kelola kategori, supplier, dan produk lewat antarmuka Bootstrap yang bersih dan responsif.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

[Fitur](#-fitur) •
[Tampilan](#-tampilan) •
[Instalasi](#-instalasi) •
[Struktur Database](#-struktur-database) •
[Struktur Proyek](#-struktur-proyek) •
[Pengembangan](#-ide-pengembangan)

</div>

---

## ✨ Fitur

| Modul | Create | Read | Update | Delete |
|---|:---:|:---:|:---:|:---:|
| 📦 **Kategori** | ✅ | ✅ | ✅ | ✅ |
| 🚚 **Supplier** | ✅ | ✅ | ✅ | ✅ |
| 🛍️ **Produk** | ✅ | ✅ | ✅ | ✅ |

**Sorotan:**

- 📊 **Dashboard** yang menampilkan jumlah kategori, supplier, dan produk.
- 🔗 **Relasi antar tabel**: setiap produk terhubung ke satu kategori dan satu supplier lewat *foreign key*.
- 🧾 **Tabel produk dengan JOIN**, jadi yang tampil adalah nama kategori dan supplier, bukan angka ID.
- 💰 **Format harga rupiah** otomatis, misalnya `Rp 85.000`.
- ⚠️ **Konfirmasi sebelum menghapus** data.
- 🔔 **Notifikasi** setelah data ditambah, diubah, atau dihapus.
- 🛡️ **Keamanan dasar**: output di-*escape* dengan `htmlspecialchars`, input ID dikonversi dengan `intval`, dan penyimpanan produk memakai *prepared statement*.
- 📱 **Responsif**, nyaman dibuka di laptop maupun ponsel.

---

## 🖼️ Tampilan

<!--
Tambahkan screenshot ke folder docs/screenshots/, lalu hapus tanda komentar di bawah ini.
Nama file yang disarankan: dashboard.png, produk.png, form-produk.png

<p align="center">
  <img src="docs/screenshots/dashboard.png" alt="Dashboard" width="800"><br>
  <em>Dashboard ringkasan data</em>
</p>

<p align="center">
  <img src="docs/screenshots/produk.png" alt="Data Produk" width="800"><br>
  <em>Daftar produk lengkap dengan kategori dan supplier</em>
</p>
-->

| Halaman | Isi |
|---|---|
| **Dashboard** (`index.php`) | Tiga kartu ringkasan: jumlah kategori, supplier, dan produk |
| **Kategori** (`kategori.php`) | Tabel kategori dengan tombol tambah, edit, dan hapus |
| **Supplier** (`supplier.php`) | Tabel supplier lengkap dengan alamat dan telepon |
| **Produk** (`produk.php`) | Tabel produk dengan kategori, supplier, harga, dan stok |

---

## 🧰 Teknologi

| Teknologi | Kegunaan |
|---|---|
| **PHP 8** (`mysqli`) | Logika aplikasi dan akses database |
| **MySQL / MariaDB** | Penyimpanan data |
| **Bootstrap 5.3** (CDN) | Tampilan dan responsivitas |
| **XAMPP / Laragon** | Lingkungan pengembangan lokal |

---

## 🚀 Instalasi

### Prasyarat

- [XAMPP](https://www.apachefriends.org/) atau [Laragon](https://laragon.org/) (sudah termasuk Apache, PHP, dan MySQL)
- Koneksi internet saat membuka aplikasi, karena Bootstrap dimuat dari CDN

### Langkah-langkah

**1. Salin proyek ke folder web server**

```bash
# XAMPP (Windows): C:\xampp\htdocs
cd C:\xampp\htdocs
git clone https://github.com/USERNAME/crud-toko-php.git
```

Tanpa Git, unduh lewat tombol **Code → Download ZIP**, ekstrak ke `htdocs`, lalu ganti nama foldernya menjadi `crud-toko-php`.

**2. Jalankan Apache dan MySQL**

Buka *XAMPP Control Panel* (atau Laragon) lalu klik **Start** pada Apache dan MySQL.

**3. Impor database**

1. Buka <http://localhost/phpmyadmin>
2. Klik tab **Import**
3. Pilih berkas `database.sql`, lalu klik **Go**

Database `toko_db` beserta tiga tabel dan data contohnya akan terbuat otomatis.

**4. Cek konfigurasi koneksi** (`config.php`)

```php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "toko_db";
```

Nilai bawaan ini sudah cocok untuk XAMPP dan Laragon. Ubah hanya jika MySQL kamu memakai pengaturan lain.

**5. Buka aplikasi**

<http://localhost/crud-toko-php/>

---

## 🗄️ Struktur Database

Database `toko_db` terdiri dari tiga tabel. Tabel `produk` adalah tabel pusat yang menghubungkan kategori dan supplier.

```mermaid
erDiagram
    KATEGORI ||--o{ PRODUK : "mengelompokkan"
    SUPPLIER ||--o{ PRODUK : "memasok"

    KATEGORI {
        int id PK
        varchar nama_kategori
        varchar deskripsi
        timestamp created_at
    }
    SUPPLIER {
        int id PK
        varchar nama_supplier
        varchar alamat
        varchar telepon
        timestamp created_at
    }
    PRODUK {
        int id PK
        varchar nama_produk
        int kategori_id FK
        int supplier_id FK
        decimal harga
        int stok
        timestamp created_at
    }
```

> ⚠️ **Perhatian:** relasi memakai `ON DELETE CASCADE`. Menghapus sebuah kategori atau supplier akan ikut **menghapus semua produk** yang terhubung dengannya.

---

## 📁 Struktur Proyek

```
crud-toko-php/
├── 📄 index.php              # Dashboard
├── 📄 config.php             # Koneksi database
├── 📄 database.sql           # Skema dan data contoh
│
├── 📦 kategori.php           # Daftar + hapus kategori
├── 📦 kategori_tambah.php    # Form tambah kategori
├── 📦 kategori_edit.php      # Form edit kategori
│
├── 🚚 supplier.php           # Daftar + hapus supplier
├── 🚚 supplier_tambah.php    # Form tambah supplier
├── 🚚 supplier_edit.php      # Form edit supplier
│
├── 🛍️ produk.php             # Daftar + hapus produk
├── 🛍️ produk_tambah.php      # Form tambah produk
├── 🛍️ produk_edit.php        # Form edit produk
│
├── 📂 includes/
│   ├── header.php            # Kepala halaman dan navigasi
│   └── footer.php            # Kaki halaman
│
└── 📂 docs/screenshots/      # Tempat screenshot untuk README
```

**Alur satu modul** (contoh: produk):

```
produk.php ──(+ Tambah)──▶ produk_tambah.php ──(simpan)──▶ produk.php
    │
    ├──(Edit)───▶ produk_edit.php ──(update)──▶ produk.php
    └──(Hapus)──▶ konfirmasi ──▶ DELETE ──▶ produk.php
```

---

## 🧪 Data Contoh

Setelah impor `database.sql`, aplikasi sudah berisi data untuk dicoba:

- **Kategori:** Elektronik, Makanan, Alat Tulis
- **Supplier:** CV Sumber Jaya, PT Maju Bersama, UD Berkah Abadi
- **Produk:** Mouse Wireless, Keripik Singkong, Pulpen Standard

Data ini opsional dan boleh dihapus dari `database.sql` sebelum diimpor.

---

## 🛠️ Pemecahan Masalah

| Masalah | Solusi |
|---|---|
| `Koneksi database gagal` | Pastikan MySQL sudah *Start* dan isi `config.php` sudah benar |
| `Unknown database 'toko_db'` | Impor `database.sql` lewat phpMyAdmin terlebih dahulu |
| Tampilan berantakan | Periksa koneksi internet, karena Bootstrap dimuat dari CDN |
| `Class 'mysqli' not found` | Aktifkan ekstensi `mysqli` di `php.ini` lalu restart Apache |
| Halaman 404 | Pastikan nama folder di `htdocs` sama dengan alamat yang dibuka |

---

## 💡 Ide Pengembangan

- [ ] Fitur pencarian dan filter produk
- [ ] Pagination untuk tabel yang besar
- [ ] Sistem login dan pembagian peran (admin dan kasir)
- [ ] Penghapusan lewat metode `POST` dengan token CSRF
- [ ] Prepared statement di semua modul
- [ ] Unggah foto produk
- [ ] Ekspor data ke Excel atau PDF
- [ ] Peringatan otomatis untuk stok menipis

---

## 🤝 Kontribusi

Saran dan perbaikan sangat diterima.

1. *Fork* repositori ini
2. Buat *branch* baru: `git checkout -b fitur-baru`
3. *Commit* perubahan: `git commit -m "Tambah fitur baru"`
4. *Push* ke branch: `git push origin fitur-baru`
5. Buka *Pull Request*

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

---

<div align="center">

Dibuat dengan ☕ dan PHP oleh **[Nama Kamu]**

Kalau proyek ini membantu, jangan lupa kasih ⭐

</div>
