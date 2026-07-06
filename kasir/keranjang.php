<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Kasir") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

$id_user = $_SESSION['id_user'];
$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';

$query = mysqli_query($conn, "
  SELECT 
    k.id_keranjang, 
    p.nama_produk, 
    p.harga_produk AS harga, 
    k.jumlah AS qty, 
    (p.harga_produk * k.jumlah) AS subtotal, 
    p.stok,
    p.foto
  FROM kasir_keranjang k
  JOIN kasir_produk p ON k.id_produk = p.id_produk
  WHERE k.id_user = '$id_user'
");

$total = 0;
$item_count = 0;
$cart_items = [];
while ($row = mysqli_fetch_assoc($query)) {
  $cart_items[] = $row;
  $total += $row['subtotal'];
  $item_count += $row['qty'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Keranjang Belanja</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/kasir/keranjang.css">
</head>

<body>
  <nav class="navbar">
    <div class="nav-brand"><strong>Keranjang Kasir</strong></div>
    <div class="nav-links">
      <a href="dashboard_kasir.php" class="nav-link">
        <i class="fas fa-arrow-left"></i> Dashboard
      </a>
      <a href="../function/auth/logout.php" class="nav-link">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </nav>

  <div class="container">
    <h1 class="page-title">Keranjang Belanja</h1>

    <?php if (!empty($pesan)): ?>
      <?php
      $class = (strpos($pesan, 'berhasil') !== false || strpos($pesan, 'ditambah') !== false) ? 'success' : 'error';
      ?>
      <div class="notif <?= $class; ?>">
        <?= htmlspecialchars($pesan); ?>
      </div>
    <?php endif; ?>

    <div class="cart-container">
      <?php if (!empty($cart_items)): ?>
        <div class="cart-items">
          <?php foreach ($cart_items as $item): ?>
            <div class="cart-item">
              <div class="item-image">
                <?php if (!empty($item['foto'])): ?>
                  <img src="../assets/img/<?= htmlspecialchars($item['foto']); ?>" alt="Foto Produk">
                <?php else: ?>
                  <div class="no-image">
                    <i class="fas fa-image"></i>
                  </div>
                <?php endif; ?>
              </div>

              <div class="item-details">
                <h3 class="item-name"><?= htmlspecialchars($item['nama_produk']); ?></h3>
                <p class="item-price">Rp<?= number_format($item['harga'], 0, ',', '.'); ?></p>

                <div class="qty-control">
                  <?php if ($item['qty'] > 1): ?>
                    <a href="../function/keranjang/update_qty.php?id=<?= $item['id_keranjang']; ?>&qty=<?= $item['qty'] - 1 ?>" class="qty-btn">
                      <i class="fas fa-minus"></i>
                    </a>
                  <?php else: ?>
                    <span class="qty-btn disabled"><i class="fas fa-minus"></i></span>
                  <?php endif; ?>

                  <span class="qty-number"><?= $item['qty']; ?></span>

                  <?php if ($item['qty'] < $item['stok']): ?>
                    <a href="../function/keranjang/update_qty.php?id=<?= $item['id_keranjang']; ?>&qty=<?= $item['qty'] + 1 ?>" class="qty-btn">
                      <i class="fas fa-plus"></i>
                    </a>
                  <?php else: ?>
                    <span class="qty-btn disabled"><i class="fas fa-plus"></i></span>
                  <?php endif; ?>
                </div>
              </div>

              <div class="item-actions">
                <p class="item-subtotal">Rp<?= number_format($item['subtotal'], 0, ',', '.'); ?></p>
                <a href="../function/keranjang/hapus_keranjang.php?id=<?= $item['id_keranjang']; ?>" class="delete-btn">
                  <i class="fas fa-trash"></i> Hapus
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="cart-summary">
          <div class="summary-card">
            <h3>Ringkasan Belanja</h3>
            <div class="summary-row">
              <span>Total Item:</span>
              <span><?= $item_count; ?> item</span>
            </div>
            <div class="summary-row total">
              <span>Total Harga:</span>
              <span>Rp<?= number_format($total, 0, ',', '.'); ?></span>
            </div>
            <a href="checkout.php" class="checkout-btn">
              <i class="fas fa-credit-card"></i> Lanjut ke Checkout
            </a>
          </div>
        </div>
      <?php else: ?>
        <div class="empty-cart">
          <i class="fas fa-shopping-cart"></i>
          <h3>Keranjang Kosong</h3>
          <p>Belum ada produk di keranjang Anda</p>
          <a href="dashboard_kasir.php" class="btn-primary">
            <i class="fas fa-shopping-bag"></i> Belanja Sekarang
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>


</html>