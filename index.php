<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/index.css">
</head>

<body>
  <div class="login-container">
    <h2 class="login-title">Login Kasir</h2>

    <?php
    if (isset($_GET['pesan']) && $_GET['pesan'] == "gagal") {
      echo "<div class='error'>Username atau Password salah!</div>";
    } elseif (isset($_GET['pesan']) && $_GET['pesan'] == "belum_login") {
      echo "<div class='error'>Silakan login terlebih dahulu!</div>";
    }
    ?>

    <form action="function/auth/proses_login.php" method="POST">
      <div class="form-group">
        <label for="username">Username</label>
        <div class="input-wrapper">
          <i class="fas fa-user"></i>
          <input type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrapper">
          <i class="fas fa-lock"></i>
          <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
      </div>
      <button type="submit" class="btn">
        <i class="fas fa-sign-in-alt"></i> Login
      </button>
    </form>
  </div>
</body>

</html>