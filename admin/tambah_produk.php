<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Admin") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Tambah Produk</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/admin/form_produk.css">
</head>

<body>
  <nav class="navbar">
    <div class="nav-brand">
      <h1><i class="fas fa-plus-circle"></i> Tambah Produk</h1>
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
        <h2><i class="fas fa-box"></i> Tambah Produk Baru</h2>
      </div>

      <form action="../function/produk/proses_tambah_produk.php" method="post" enctype="multipart/form-data" class="product-form">
        <div class="form-grid">
          <div class="form-group">
            <label for="nama_produk" class="form-label">
              <i class="fas fa-tag"></i> Nama Produk
            </label>
            <input type="text" id="nama_produk" name="nama_produk" required
              class="form-input" placeholder="Masukkan nama produk">
          </div>

          <div class="form-group full-width">
            <label for="deskripsi" class="form-label">
              <i class="fas fa-align-left"></i> Deskripsi
            </label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required
              class="form-textarea" placeholder="Masukkan deskripsi produk"></textarea>
          </div>

          <div class="form-group">
            <label for="harga" class="form-label">
              <i class="fas fa-money-bill-wave"></i> Harga
            </label>
            <div class="input-group">
              <span class="input-prefix">Rp</span>
              <input type="number" id="harga" name="harga" required
                class="form-input" placeholder="0" min="0">
            </div>
          </div>

          <div class="form-group">
            <label for="stok" class="form-label">
              <i class="fas fa-boxes"></i> Stok
            </label>
            <input type="number" id="stok" name="stok" required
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
            <label for="foto" class="form-label">
              <i class="fas fa-camera"></i> Foto Produk
            </label>
            <div class="file-upload">
              <input type="file" id="foto" name="foto" accept="image/*"
                class="file-input">
              <label for="foto" class="file-label">
                <i class="fas fa-upload"></i>
                <span>Pilih Foto Produk</span>
              </label>
              <div class="file-preview" id="file-preview"></div>
            </div>
            <small class="form-help">Format yang didukung: JPG, PNG, GIF. Maksimal 2MB.</small>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-submit">
            <i class="fas fa-save"></i> Simpan Produk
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