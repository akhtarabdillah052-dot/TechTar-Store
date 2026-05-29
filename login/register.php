<?php
session_start();
include('../config/Koneksi.php');

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $konfirm  = trim($_POST['konfirmasi']);

    if ($password !== $konfirm) {
        $error = "Password dan konfirmasi password tidak sama!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        
        $cek = mysqli_prepare($koneksi, "SELECT id FROM user WHERE email = ?");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            $hashed = md5($password);
            $insert = mysqli_prepare($koneksi, "INSERT INTO user (nama, email, password, role) VALUES (?, ?, ?, 'customer')");
            mysqli_stmt_bind_param($insert, "sss", $nama, $email, $hashed);

            if (mysqli_stmt_execute($insert)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Gagal mendaftar, coba lagi!";
            }
            mysqli_stmt_close($insert);
        }
        mysqli_stmt_close($cek);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — TechTarStore</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
  <div class="navbar-inner">
    <a href="../index.php" class="navbar-brand">TechTar<span>Store</span></a>
    <ul class="navbar-nav">
      <li><a href="../index.php">Home</a></li>
      <li><a href="../produk/index.php">Produk</a></li>
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php" class="btn-nav-accent active">Register</a></li>
    </ul>
  </div>
</nav>

<div class="form-wrapper">
  <h2>Buat Akun Baru ✨</h2>
  <p>Daftar dan mulai belanja di TechTarStore</p>

  <?php if ($error): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label for="nama"><i class="fas fa-user"></i> Nama Lengkap</label>
      <input type="text" id="nama" name="nama" placeholder="Nama lengkap kamu" required
             value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>">
    </div>
    <div class="form-group">
      <label for="email"><i class="fas fa-envelope"></i> Email</label>
      <input type="email" id="email" name="email" placeholder="email@example.com" required
             value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
    </div>
    <div class="form-group">
      <label for="password"><i class="fas fa-lock"></i> Password</label>
      <input type="password" id="password" name="password" placeholder="Min. 6 karakter" required>
    </div>
    <div class="form-group">
      <label for="konfirmasi"><i class="fas fa-lock"></i> Konfirmasi Password</label>
      <input type="password" id="konfirmasi" name="konfirmasi" placeholder="Ulangi password" required>
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%">
      <i class="fas fa-user-plus"></i> Daftar Sekarang
    </button>
  </form>

  <div class="form-divider">atau</div>

  <p style="text-align:center; font-size:0.9rem; color:#6b7280;">
    Sudah punya akun? <a href="login.php" style="color:#e94560; font-weight:600;">Login di sini</a>
  </p>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
