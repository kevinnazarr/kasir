<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Admin") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

if (!isset($_GET['id'])) {
  header("Location: dashboard_admin.php");
  exit();
}

$id_produk = (int) $_GET['id'];
$query = "SELECT * FROM kasir_produk WHERE id_produk = $id_produk LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
  echo "Produk tidak ditemukan!";
  exit();
}

$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit Produk</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/admin/form_produk.css">
</head>

<body>
  <nav class="navbar">
    <div class="nav-brand">
      <h1><i class="fas fa-edit"></i> Edit Produk</h1>
    </div>
    <div class="nav-links">
      <a href="dashboard_admin.php" class="nav-link">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
      </a>
    </div>
  </nav>

  <div class="container">
    <div class="form-container">
      <div class="form-header">
        <h2><i class="fas fa-box"></i> Edit Produk #<?php echo $data['id_produk']; ?></h2>
        <p>Perbarui informasi produk yang sudah ada</p>
      </div>

      <form action="../function/produk/proses_edit_produk.php" method="POST" enctype="multipart/form-data" class="product-form">
        <input type="hidden" name="id_produk" value="<?php echo $data['id_produk']; ?>">
        <input type="hidden" name="foto_lama" value="<?php echo $data['foto']; ?>">

        <div class="form-grid">
          <div class="form-group">
            <label for="nama_produk" class="form-label">
              <i class="fas fa-tag"></i> Nama Produk
            </label>
            <input type="text" id="nama_produk" name="nama_produk"
              value="<?php echo htmlspecialchars($data['nama_produk']); ?>" required
              class="form-input" placeholder="Masukkan nama produk">
          </div>

          <div class="form-group full-width">
            <label for="deskripsi" class="form-label">
              <i class="fas fa-align-left"></i> Deskripsi
            </label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required
              class="form-textarea" placeholder="Masukkan deskripsi produk"><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
          </div>

          <div class="form-group">
            <label for="harga_produk" class="form-label">
              <i class="fas fa-money-bill-wave"></i> Harga
            </label>
            <div class="input-group">
              <span class="input-prefix">Rp</span>
              <input type="number" id="harga_produk" name="harga_produk"
                value="<?php echo $data['harga_produk']; ?>" required
                class="form-input" placeholder="0" min="0">
            </div>
          </div>

          <div class="form-group">
            <label for="stok" class="form-label">
              <i class="fas fa-boxes"></i> Stok
            </label>
            <input type="number" id="stok" name="stok"
              value="<?php echo $data['stok']; ?>" required
              class="form-input" placeholder="0" min="0">
          </div>

          <div class="form-group">
            <label for="tanggal" class="form-label">
              <i class="fas fa-calendar-alt"></i> Tanggal (Opsional)
            </label>
            <input type="date" id="tanggal" name="tanggal"
              value="<?php echo !empty($data['tanggal']) ? $data['tanggal'] : ''; ?>"
              class="form-input">
          </div>

          <div class="form-group full-width">
            <label class="form-label">
              <i class="fas fa-image"></i> Foto Saat Ini
            </label>
            <div class="current-image">
              <?php if (!empty($data['foto'])): ?>
                <div class="image-preview">
                  <img src="../assets/img/<?php echo htmlspecialchars($data['foto']); ?>" alt="Foto Produk">
                  <span class="image-name"><?php echo htmlspecialchars($data['foto']); ?></span>
                </div>
              <?php else: ?>
                <div class="no-image">
                  <i class="fas fa-image"></i>
                  <span>Tidak ada foto</span>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <div class="form-group full-width">
            <label for="foto" class="form-label">
              <i class="fas fa-camera"></i> Ganti Foto (Opsional)
            </label>
            <div class="file-upload">
              <input type="file" id="foto" name="foto" accept="image/*"
                class="file-input">
              <label for="foto" class="file-label">
                <i class="fas fa-sync-alt"></i>
                <span>Ganti Foto Produk</span>
              </label>
              <div class="file-preview" id="file-preview"></div>
            </div>
            <small class="form-help">Kosongkan jika tidak ingin mengganti foto. Format yang didukung: JPG, PNG, GIF. Maksimal 2MB.</small>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-submit">
            <i class="fas fa-save"></i> Simpan Perubahan
          </button>
          <a href="dashboard_admin.php" class="btn-cancel">
            <i class="fas fa-times"></i> Batal
          </a>
        </div>
      </form>
    </div>
  </div>

</body>

</html>