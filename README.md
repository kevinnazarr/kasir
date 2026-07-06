# Sistem Kasir Sederhana

Aplikasi sistem kasir sederhana berbasis web menggunakan PHP dan MySQL.

## Fitur

- **Login Multi-level**: Admin dan Kasir
- **Manajemen Produk**: Tambah, Edit, Hapus produk (Admin)
- **Keranjang Belanja**: Tambah, Hapus, Update kuantitas barang (Kasir)
- **Checkout**: Proses pembayaran dan generate invoice (Kasir)
- **Riwayat Transaksi**: Melihat daftar transaksi yang sudah dilakukan (Kasir)
- **Dashboard**: Tampilan ringkasan untuk Admin dan Kasir

## Struktur Proyek

```
.
├── admin/                     # Halaman-halaman khusus Admin
├── assets/                    # File CSS, JS, dan gambar
│   ├── css/
│   │   ├── admin/
│   │   ├── kasir/
│   │   └── index.css
│   ├── img/
│   └── js/
│       ├── admin/
│       └── kasir/
├── function/                  # Logika backend (autentikasi, keranjang, produk)
│   ├── auth/
│   ├── keranjang/
│   └── produk/
├── include/                   # File koneksi database
├── kasir/                     # Halaman-halaman khusus Kasir
├── db_toko.sql                # Skema database
├── index.php                  # Halaman login
└── user.txt                   # Contoh kredensial user
```

## Persyaratan Sistem

- Web Server (Apache/Nginx)
- PHP (>= 7.x)
- MySQL (>= 5.x)

## Instalasi

1.  **Clone repositori:**
    ```bash
    git clone [URL_REPOSITORI_ANDA]
    cd Kasir
    ```
2.  **Import Database:**
    Buat database baru di MySQL (misalnya `db_toko`) dan import file `db_toko.sql`.
    ```bash
    mysql -u [username] -p db_toko < db_toko.sql
    ```
3.  **Konfigurasi Database:**
    Edit file `include/koneksi.php` dengan kredensial database Anda.
    ```php
    <?php
    $host = "localhost";
    $user = "root"; // Ganti dengan username MySQL Anda
    $pass = "";     // Ganti dengan password MySQL Anda
    $db = "db_toko"; // Ganti dengan nama database Anda

    $conn = mysqli_connect($host, $user, $pass, $db);

    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }
    ?>
    ```
4.  **Tempatkan Proyek di Web Server:**
    Pindahkan folder `Kasir` ke direktori root web server Anda (misal `htdocs` untuk Apache atau `www` untuk Nginx).
5.  **Akses Aplikasi:**
    Buka browser Anda dan kunjungi `http://localhost/Kasir` (sesuaikan jika nama folder atau port server Anda berbeda).

## Kredensial Login (Contoh)

Lihat `user.txt` untuk contoh username dan password:

-   **Admin**:
    -   Username: `admin`
    -   Password: `admin123`
-   **Kasir**:
    -   Username: `kasir`
    -   Password: `kasir123`

## Penggunaan

1.  Login sebagai Admin untuk mengelola produk.
2.  Login sebagai Kasir untuk melakukan transaksi, tambah produk ke keranjang, checkout, dan melihat riwayat transaksi.

---
© 2023 Sistem Kasir Sederhana. Dibuat dengan ❤️.
