<?php
session_start();
include '../../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'Admin') {
  header("Location: ../../index.php?pesan=belum_login");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_produk    = (int) $_POST['id_produk'];
  $nama_produk  = mysqli_real_escape_string($conn, $_POST['nama_produk']);
  $deskripsi    = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $harga_produk = (int) $_POST['harga_produk'];
  $stok         = (int) $_POST['stok'];

  $tanggal_raw = trim($_POST['tanggal'] ?? '');
  $tanggal = 'NULL';
  if ($tanggal_raw !== '') {
    $dt = DateTime::createFromFormat('Y-m-d', $tanggal_raw);
    if ($dt && $dt->format('Y-m-d') === $tanggal_raw) {
      $tanggal = "'" . mysqli_real_escape_string($conn, $tanggal_raw) . "'";
    }
  }

  $foto_lama = $_POST['foto_lama'];
  $foto = $foto_lama;

  if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $nama_asli = basename($_FILES['foto']['name']);
    $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
    $nama_baru = time() . '_' . preg_replace("/[^a-zA-Z0-9]/", "", pathinfo($nama_asli, PATHINFO_FILENAME)) . '.' . $ext;
    $target = '../../assets/img/' . $nama_baru;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
      if (!empty($foto_lama) && file_exists('../../assets/img/' . $foto_lama)) {
        unlink('../../assets/img/' . $foto_lama);
      }
      $foto = $nama_baru;
    }
  }

  $query = "
    UPDATE kasir_produk SET 
      nama_produk   = '$nama_produk',
      deskripsi     = '$deskripsi',
      harga_produk  = '$harga_produk',
      stok          = '$stok',
      foto          = '$foto',
      tanggal       = $tanggal
    WHERE id_produk = '$id_produk'
  ";

  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>alert('Produk berhasil diperbarui!'); window.location='../../admin/dashboard_admin.php';</script>";
  } else {
    echo "<script>alert('Gagal memperbarui produk: " . mysqli_error($conn) . "'); history.back();</script>";
  }
}
