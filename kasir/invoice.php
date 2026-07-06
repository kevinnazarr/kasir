<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Kasir") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

$id_user      = $_SESSION['id_user'];
$id_transaksi = (int) $_GET['id'];

$transaksi = mysqli_query($conn, "
  SELECT * FROM kasir_transaksi 
  WHERE id_transaksi='$id_transaksi' 
  AND id_user='$id_user'
");
if (mysqli_num_rows($transaksi) == 0) {
  echo "<script>alert('Transaksi tidak ditemukan!'); window.location='riwayat_transaksi.php';</script>";
  exit();
}
$data_transaksi = mysqli_fetch_assoc($transaksi);

$detail = mysqli_query($conn, "
  SELECT 
    p.nama_produk, 
    d.jumlah AS qty, 
    d.hargaPCS AS harga, 
    d.subtotal
  FROM kasir_detail_transaksi d
  JOIN kasir_produk p ON d.id_produk = p.id_produk
  WHERE d.id_transaksi='$id_transaksi'
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Invoice #<?= $id_transaksi; ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/kasir/invoice.css">
</head>

<body onload="window.print()">
  <div class="invoice-container">
    <div class="no-print">
      <nav class="navbar">
        <div class="nav-brand"><strong>Struk Pembelian</strong></div>
        <div class="nav-links">
          <a href="dashboard_kasir.php" class="nav-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
          </a>
          <button onclick="window.print()" class="nav-link print-btn">
            <i class="fas fa-print"></i> Cetak Struk
          </button>
        </div>
      </nav>
    </div>

    <div class="invoice">
      <div class="invoice-header">
        <div class="invoice-meta">
          <h2>STRUK PEMBELIAN</h2>
          <div class="invoice-details">
            <p><strong>No Transaksi:</strong> #<?= $data_transaksi['id_transaksi']; ?></p>
            <p><strong>Tanggal:</strong> <?= $data_transaksi['tanggal']; ?></p>
            <p><strong>Metode:</strong> <?= $data_transaksi['metode_pembayaran']; ?></p>
          </div>
        </div>
      </div>

      <div class="divider"></div>

      <div class="invoice-body">
        <table class="items-table">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Harga</th>
              <th>Qty</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($detail)) { ?>
              <tr>
                <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                <td>Rp<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= $row['qty']; ?></td>
                <td>Rp<?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>

        <div class="invoice-totals">
          <div class="total-row">
            <span>Total:</span>
            <span>Rp<?= number_format($data_transaksi['total_kos'], 0, ',', '.'); ?></span>
          </div>
          <div class="total-row">
            <span>Bayar:</span>
            <span>Rp<?= number_format($data_transaksi['bayar'], 0, ',', '.'); ?></span>
          </div>
          <div class="total-row final">
            <span>Kembalian:</span>
            <span>Rp<?= number_format($data_transaksi['kembalian'], 0, ',', '.'); ?></span>
          </div>
        </div>
      </div>

      <div class="divider"></div>

      <div class="invoice-footer">
        <div class="thank-you">
          <p><strong>Terima kasih telah berbelanja!</strong></p>
          <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
        </div>
        <div class="signature">
          <p>Hormat Kami,</p>
          <p class="store-name">Minimarket GWH</p>
        </div>
      </div>
    </div>
  </div>
</body>

</html>