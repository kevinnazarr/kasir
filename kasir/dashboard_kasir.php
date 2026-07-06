<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Kasir") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
if ($search != '') {
  $produk = mysqli_query($conn, "SELECT * FROM kasir_produk WHERE nama_produk LIKE '%$search%' OR deskripsi LIKE '%$search%' ORDER BY id_produk DESC");
} else {
  $produk = mysqli_query($conn, "SELECT * FROM kasir_produk ORDER BY id_produk DESC");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard Kasir</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/kasir/dashboard_kasir.css">
</head>

<body>
  <nav class="navbar">
    <div class="nav-brand"><strong>Dashboard Kasir</strong></div>
    <div class="nav-links">
      <a href="keranjang.php" class="nav-link">
        <i class="fas fa-shopping-cart"></i> Keranjang
      </a>
      <a href="riwayat_transaksi.php" class="nav-link">
        <i class="fas fa-history"></i> Riwayat
      </a>
      <a href="../function/auth/logout.php" class="nav-link">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </nav>

  <div class="container">
    <div class="search-bar">
      <form method="get" action="">
        <div class="search-group">
          <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($search); ?>">
          <button type="submit" class="btn-search">
            <i class="fas fa-search"></i> Cari
          </button>
          <?php if ($search != ''): ?>
            <a href="dashboard_kasir.php" class="btn-reset">Reset</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <h2 class="page-title">Daftar Produk</h2>

    <div class="products-grid">
      <?php if (mysqli_num_rows($produk) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($produk)) { ?>
          <div class="product-card">
            <div class="product-image">
              <?php if (!empty($row['foto'])): ?>
                <img src="../assets/img/<?php echo htmlspecialchars($row['foto']); ?>" alt="Foto Produk">
              <?php else: ?>
                <div class="no-image">
                  <i class="fas fa-image"></i>
                  <span>Tidak ada foto</span>
                </div>
              <?php endif; ?>
            </div>

            <div class="product-info">
              <h3 class="product-name"><?= htmlspecialchars($row['nama_produk']); ?></h3>
              <p class="product-desc"><?= htmlspecialchars($row['deskripsi']); ?></p>
              <div class="product-meta">
                <span class="product-price">Rp<?= number_format($row['harga_produk'], 0, ',', '.'); ?></span>
                <span class="product-stock">Stok: <?= $row['stok']; ?></span>
              </div>
            </div>

            <div class="product-actions">
              <?php if ($row['stok'] > 0) { ?>
                <form action="../function/keranjang/proses_tambah_keranjang.php" method="POST">
                  <input type="hidden" name="id_produk" value="<?= $row['id_produk']; ?>">
                  <button type="submit" class="btn-add">
                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                  </button>
                </form>
              <?php } else { ?>
                <button class="btn-disabled" disabled>Stok Habis</button>
              <?php } ?>
            </div>
          </div>
        <?php } ?>
      <?php else: ?>
        <div class="no-products">
          <i class="fas fa-search"></i>
          <p>Produk tidak ditemukan.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>

</html>