<?php
session_start();
include '../include/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== "Admin") {
  header("Location: ../index.php?pesan=belum_login");
  exit();
}

if (isset($_GET['id'])) {
  $id_produk = (int) $_GET['id'];

  $cek = mysqli_query($conn, "SELECT * FROM kasir_detail_transaksi WHERE id_produk = $id_produk");
  if (mysqli_num_rows($cek) > 0) {
    echo "
      <script>
        alert('Produk tidak bisa dihapus karena sudah pernah digunakan dalam transaksi!');
        window.location.href = 'dashboard_admin.php';
      </script>
    ";
    exit();
  }

  $ambil_foto = mysqli_query($conn, "SELECT foto FROM kasir_produk WHERE id_produk = $id_produk LIMIT 1");
  $foto = '';
  if ($ambil_foto && mysqli_num_rows($ambil_foto) > 0) {
    $data = mysqli_fetch_assoc($ambil_foto);
    $foto = $data['foto'];
  }

  $hapus = mysqli_query($conn, "DELETE FROM kasir_produk WHERE id_produk = $id_produk");

  if ($hapus) {
    if (!empty($foto) && file_exists('../assets/img/' . $foto)) {
      unlink('../assets/img/' . $foto);
    }

    echo "
      <script>
        alert('Produk berhasil dihapus!');
        window.location.href = 'dashboard_admin.php';
      </script>
    ";
  } else {
    echo "
      <script>
        alert('Gagal menghapus produk: " . mysqli_error($conn) . "');
        window.location.href = 'dashboard_admin.php';
      </script>
    ";
  }
} else {
  header('Location: dashboard_admin.php');
  exit();
}
