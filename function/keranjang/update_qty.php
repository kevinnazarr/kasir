<?php
session_start();
include '../../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Kasir") {
  header("Location: ../../index.php?pesan=belum_login");
  exit();
}

if (isset($_GET['id']) && isset($_GET['qty'])) {
  $id_keranjang = (int) $_GET['id'];
  $qty = (int) $_GET['qty'];

  if ($qty < 1) {
    $qty = 1;
  }

  $query = "UPDATE kasir_keranjang SET jumlah = '$qty' WHERE id_keranjang = '$id_keranjang'";
  $result = mysqli_query($conn, $query);

  if ($result) {
    header("Location: ../../kasir/keranjang.php?pesan=Jumlah produk berhasil diperbarui");
    exit();
  } else {
    header("Location: ../../kasir/keranjang.php?pesan=Gagal memperbarui jumlah produk");
    exit();
  }
} else {
  header("Location: ../../kasir/keranjang.php?pesan=Data tidak valid");
  exit();
}
?>