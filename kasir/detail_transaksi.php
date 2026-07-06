<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Kasir") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

$id_user      = $_SESSION['id_user'];
$id_transaksi = (int) $_GET['id'];

$transaksi = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_transaksi='$id_transaksi' AND id_user='$id_user'");
if (mysqli_num_rows($transaksi) == 0) {
  echo "<script>alert('Transaksi tidak ditemukan!'); window.location='riwayat_transaksi.php';</script>";
  exit();
}
$data_transaksi = mysqli_fetch_assoc($transaksi);

$query = mysqli_query($conn, "
    SELECT p.nama_produk, d.qty, d.harga, d.subtotal
    FROM detail_transaksi d
    JOIN produk p ON d.id_produk = p.id_produk
    WHERE d.id_transaksi = '$id_transaksi'
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Detail Transaksi</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/kasir/detail_transaksi.css">
</head>

<body>
  <nav class="navbar">
    <div class="nav-brand"><strong>Detail Transaksi</strong></div>
    <div class="nav-links">
      <a href="riwayat_transaksi.php" class="nav-link">
        <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
      </a>
    </div>
  </nav>

  <div class="container">
    <div class="transaction-header">
      <h1 class="page-title">Detail Transaksi #<?= $data_transaksi['id_transaksi']; ?></h1>
      <div class="transaction-meta">
        <div class="meta-item">
          <i class="fas fa-calendar"></i>
          <span><?= $data_transaksi['tanggal']; ?></span>
        </div>
        <div class="meta-item">
          <i class="fas fa-money-bill-wave"></i>
          <span><?= $data_transaksi['metode_pembayaran']; ?></span>
        </div>
      </div>
    </div>

    <div class="transaction-layout">
      <div class="transaction-summary">
        <div class="summary-card">
          <h3>Ringkasan Transaksi</h3>
          <div class="summary-item">
            <span>Total Belanja:</span>
            <span class="amount">Rp<?= number_format($data_transaksi['total'], 0, ',', '.'); ?></span>
          </div>
          <div class="summary-item">
            <span>Jumlah Bayar:</span>
            <span class="amount paid">Rp<?= number_format($data_transaksi['bayar'], 0, ',', '.'); ?></span>
          </div>
          <div class="summary-item total">
            <span>Kembalian:</span>
            <span class="amount change">Rp<?= number_format($data_transaksi['kembalian'], 0, ',', '.'); ?></span>
          </div>
        </div>
      </div>

      <div class="transaction-details">
        <div class="details-card">
          <h3>Produk yang Dibeli</h3>
          <div class="items-list">
            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
              <div class="detail-item">
                <div class="item-info">
                  <h4><?= htmlspecialchars($row['nama_produk']); ?></h4>
                  <div class="item-meta">
                    <span class="price">Rp<?= number_format($row['harga'], 0, ',', '.'); ?></span>
                    <span class="qty">x <?= $row['qty']; ?></span>
                  </div>
                </div>
                <div class="item-subtotal">
                  Rp<?= number_format($row['subtotal'], 0, ',', '.'); ?>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>