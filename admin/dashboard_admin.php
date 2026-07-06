<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Admin") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

$query = "SELECT * FROM kasir_produk ORDER BY id_produk DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/admin/dashboard_admin.css">
</head>

<body>
  <nav class="navbar">
    <div class="nav-brand">
      <h1><i class="fas fa-tachometer-alt"></i> Dashboard Admin</h1>
    </div>
    <div class="nav-links">
      <a href="tambah_produk.php" class="nav-link">
        <i class="fas fa-plus"></i> Tambah Produk
      </a>
      <a href="../function/auth/logout.php" class="nav-link logout">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </nav>

  <div class="container">
    <div class="header">
      <h2 class="page-title">
        <i class="fas fa-boxes"></i> Kelola Produk
      </h2>
      <div class="stats">
        <div class="stat-card">
          <div class="stat-icon">
            <i class="fas fa-box"></i>
          </div>
          <div class="stat-info">
            <span class="stat-number">
              <?php
              $total_produk = mysqli_query($conn, "SELECT COUNT(*) as total FROM kasir_produk");
              echo mysqli_fetch_assoc($total_produk)['total'];
              ?>
            </span>
            <span class="stat-label">Total Produk</span>
          </div>
        </div>
      </div>
    </div>

    <div class="table-container">
      <div class="table-responsive">
        <table class="products-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Produk</th>
              <th>Deskripsi</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Foto</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
              <tr>
                <td class="product-id">#<?php echo $row['id_produk']; ?></td>
                <td class="product-name"><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                <td class="product-desc"><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                <td class="product-price">Rp<?php echo number_format($row['harga_produk'], 0, ',', '.'); ?></td>
                <td class="product-stock">
                  <span class="stock-badge <?php echo $row['stok'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                    <?php echo $row['stok']; ?>
                  </span>
                </td>
                <td class="product-image">
                  <?php if (!empty($row['foto'])): ?>
                    <img src="../assets/img/<?php echo htmlspecialchars($row['foto']); ?>" alt="Foto Produk" class="product-img">
                  <?php else: ?>
                    <div class="no-image">
                      <i class="fas fa-image"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td class="product-actions">
                  <a href="edit_produk.php?id=<?php echo $row['id_produk']; ?>" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <a href="hapus_produk.php?id=<?php echo $row['id_produk']; ?>"
                    class="btn-delete"
                    onclick="return confirm('Yakin ingin menghapus produk ini?')">
                    <i class="fas fa-trash"></i> Hapus
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>

        <?php if (mysqli_num_rows($result) === 0): ?>
          <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Belum Ada Produk</h3>
            <p>Mulai dengan menambahkan produk pertama Anda</p>
            <a href="tambah_produk.php" class="btn-primary">
              <i class="fas fa-plus"></i> Tambah Produk Pertama
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>

</html>