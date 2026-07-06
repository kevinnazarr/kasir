<?php
session_start();
include '../../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'Admin') {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_produk  = mysqli_real_escape_string($conn, $_POST['nama_produk']);
  $harga_produk = (int) $_POST['harga'];
  $deskripsi    = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $stok         = (int) $_POST['stok'];
  $tanggal      = date('Y-m-d');
  $foto         = '';

  if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $nama_asli = basename($_FILES['foto']['name']);
    $ext = pathinfo($nama_asli, PATHINFO_EXTENSION);
    $nama_baru = time() . '_' . preg_replace("/[^a-zA-Z0-9]/", "", pathinfo($nama_asli, PATHINFO_FILENAME)) . '.' . $ext;
    $target = '../../assets/img/' . $nama_baru;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
      $foto = $nama_baru;
    }
  }

  $query = "INSERT INTO kasir_produk (nama_produk, harga_produk, deskripsi, stok, tanggal, foto)
            VALUES ('$nama_produk', '$harga_produk', '$deskripsi', '$stok', NOW(), '$foto')";
  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>alert('Produk berhasil ditambahkan!'); window.location='../../admin/dashboard_admin.php';</script>";
  } else {
    echo "<script>alert('Gagal menambahkan produk: " . mysqli_error($conn) . "'); history.back();</script>";
  }
}
