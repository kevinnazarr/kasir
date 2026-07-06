<?php
session_start();
include '../../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Kasir") {
  header("Location: ../../index.php?pesan=belum_login");
  exit();
}

$id_keranjang = (int) $_GET['id'];
$id_user = $_SESSION['id_user'];

mysqli_query($conn, "DELETE FROM kasir_keranjang WHERE id_keranjang='$id_keranjang' AND id_user='$id_user'");

header("Location: ../../kasir/keranjang.php");
exit();
