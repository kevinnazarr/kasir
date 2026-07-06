<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Kasir") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn, "
  SELECT * FROM kasir_transaksi 
  WHERE id_user='$id_user' 
  ORDER BY tanggal DESC
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Riwayat Transaksi</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/kasir/riwayat_transaksi.css">
</head>

<body>
  <nav class="navbar">
    <div class="nav-brand"><strong>Riwayat Transaksi</strong></div>
    <div class="nav-links">
      <a href="dashboard_kasir.php" class="nav-link">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
      </a>
    </div>
  </nav>

  <div class="container">
    <h1 class="page-title">Riwayat Transaksi</h1>

    <div class="transactions-grid">
      <?php if (mysqli_num_rows($query) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($query)): ?>
          <div class="transaction-card">
            <div class="transaction-header">
              <div class="transaction-id">
                <h3>#<?= $row['id_transaksi']; ?></h3>
                <span class="transaction-date">
                  <i class="fas fa-calendar"></i>
                  <?= $row['tanggal']; ?>
                </span>
              </div>
              <div class="transaction-method">
                <span class="method-badge <?= strtolower(str_replace(' ', '-', $row['metode_pembayaran'])); ?>">
                  <?= $row['metode_pembayaran']; ?>
                </span>
              </div>
            </div>

            <div class="transaction-details">
              <div class="detail-item">
                <span class="label">Total Belanja:</span>
                <span class="value total">Rp<?= number_format($row['total_kos'], 0, ',', '.'); ?></span>
              </div>
              <div class="detail-item">
                <span class="label">Jumlah Bayar:</span>
                <span class="value paid">Rp<?= number_format($row['bayar'], 0, ',', '.'); ?></span>
              </div>
              <div class="detail-item">
                <span class="label">Kembalian:</span>
                <span class="value change">Rp<?= number_format($row['kembalian'], 0, ',', '.'); ?></span>
              </div>
            </div>

            <div class="transaction-actions">
              <a href="invoice.php?id=<?= $row['id_transaksi']; ?>" class="btn-invoice" target="_blank">
                <i class="fas fa-receipt"></i> Lihat / Cetak Invoice
              </a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="empty-state">
          <i class="fas fa-receipt"></i>
          <h3>Belum Ada Transaksi</h3>
          <p>Belum ada riwayat transaksi yang tercatat</p>
          <a href="dashboard_kasir.php" class="btn-primary">
            <i class="fas fa-shopping-bag"></i> Mulai Belanja
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>

</html>