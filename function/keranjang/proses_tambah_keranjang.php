<?php
session_start();
include '../../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Kasir") {
  header("Location: ../../index.php?pesan=belum_login");
  exit();
}

$id_user   = $_SESSION['id_user'];
$id_produk = (int) $_POST['id_produk'];

$cek = mysqli_query($conn, "SELECT * FROM kasir_keranjang WHERE id_user='$id_user' AND id_produk='$id_produk'");
if (mysqli_num_rows($cek) > 0) {
  mysqli_query($conn, "UPDATE kasir_keranjang SET jumlah = jumlah + 1 WHERE id_user='$id_user' AND id_produk='$id_produk'");
} else {
  mysqli_query($conn, "INSERT INTO kasir_keranjang (id_user, id_produk, jumlah, tanggal) VALUES ('$id_user', '$id_produk', 1, CURDATE())");
}

header("Location: ../../kasir/keranjang.php?pesan=Produk berhasil ditambahkan ke keranjang");
exit();
