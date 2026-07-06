<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Kasir") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn, "
  SELECT 
    k.id_produk, 
    p.nama_produk, 
    p.harga_produk, 
    k.jumlah
  FROM kasir_keranjang k
  JOIN kasir_produk p ON k.id_produk = p.id_produk
  WHERE k.id_user = '$id_user'
");

$items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($query)) {
  $subtotal = $row['harga_produk'] * $row['jumlah'];
  $total += $subtotal;

  $items[] = [
    'id_produk' => $row['id_produk'],
    'nama_produk' => $row['nama_produk'],
    'harga_produk' => $row['harga_produk'],
    'jumlah' => $row['jumlah'],
    'subtotal' => $subtotal
  ];
}

if (empty($items)) {
  echo "<script>alert('Keranjang masih kosong!'); window.location='keranjang.php';</script>";
  exit();
}

if (isset($_POST['checkout'])) {
  $bayar = (int) $_POST['bayar'];
  $metode = mysqli_real_escape_string($conn, $_POST['metode']);

  if ($bayar < $total) {
    echo "<script>alert('Uang tidak cukup!');</script>";
  } else {
    $kembalian = $bayar - $total;
    $tanggal = date('Y-m-d');

    mysqli_query($conn, "
      INSERT INTO kasir_transaksi (id_user, tanggal, total_kos)
      VALUES ('$id_user', '$tanggal', '$total')
    ");
    $id_transaksi = mysqli_insert_id($conn);

    foreach ($items as $item) {
      $id_produk = $item['id_produk'];
      $nama_produk = mysqli_real_escape_string($conn, $item['nama_produk']);
      $jumlah = $item['jumlah'];
      $harga = $item['harga_produk'];
      $subtotal = $item['subtotal'];

      mysqli_query($conn, "
        INSERT INTO kasir_detail_transaksi (id_transaksi, id_produk, nama_produk, jumlah, hargaPCS, subtotal)
        VALUES ('$id_transaksi', '$id_produk', '$nama_produk', '$jumlah', '$harga', '$subtotal')
      ");

      mysqli_query($conn, "
        UPDATE kasir_produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'
      ");
    }

    mysqli_query($conn, "DELETE FROM kasir_keranjang WHERE id_user = '$id_user'");

    header("Location: invoice.php?id=$id_transaksi");
    exit();
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/kasir/checkout.css">
</head>

<body>
    <nav class="navbar">
        <div class="nav-brand"><strong>Checkout</strong></div>
        <div class="nav-links">
            <a href="keranjang.php" class="nav-link">
                <i class="fas fa-arrow-left"></i> Kembali ke Keranjang
            </a>
        </div>
    </nav>

    <div class="container">
        <h1 class="page-title">Checkout Pesanan</h1>

        <div class="checkout-layout">
            <div class="order-summary">
                <h2>Ringkasan Pesanan</h2>
                <div class="items-list">
                    <?php foreach ($items as $item): ?>
                    <div class="order-item">
                        <div class="item-info">
                            <h4><?= htmlspecialchars($item['nama_produk']); ?></h4>
                            <p class="item-price">Rp<?= number_format($item['harga_produk'], 0, ',', '.'); ?> x
                                <?= $item['jumlah']; ?></p>
                        </div>
                        <div class="item-subtotal">
                            Rp<?= number_format($item['subtotal'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="order-total">
                    <div class="total-row">
                        <span>Total:</span>
                        <span class="total-amount">Rp<?= number_format($total, 0, ',', '.'); ?></span>
                    </div>
                </div>
            </div>

            <div class="payment-section">
                <div class="payment-card">
                    <h2>Informasi Pembayaran</h2>
                    <form method="post" class="payment-form">
                        <div class="form-group">
                            <label for="metode">Metode Pembayaran:</label>
                            <select name="metode" id="metode" required class="form-select">
                                <option value="Cash">Cash</option>
                                <option value="Transfer">Transfer Bank</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="bayar">Jumlah Bayar:</label>
                            <input type="number" name="bayar" id="bayar" min="1" required class="form-input"
                                placeholder="Masukkan jumlah bayar">
                        </div>

                        <div class="payment-preview">
                            <div class="preview-item">
                                <span>Total:</span>
                                <span id="preview-total">Rp<?= number_format($total, 0, ',', '.'); ?></span>
                            </div>
                            <div class="preview-item">
                                <span>Bayar:</span>
                                <span id="preview-bayar">Rp0</span>
                            </div>
                            <div class="preview-item kembalian">
                                <span>Kembalian:</span>
                                <span id="preview-kembalian">Rp0</span>
                            </div>
                        </div>

                        <button type="submit" name="checkout" class="checkout-btn">
                            <i class="fas fa-credit-card"></i> Konfirmasi Checkout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/kasir/checkout.js"></script>
</body>

</html>