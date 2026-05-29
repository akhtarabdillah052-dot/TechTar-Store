<?php
session_start();
include('../config/Koneksi.php');


if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        
        if ($user['password'] === md5($password)) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        } else {
            $error = "Email atau password salah!";
        }
    } else {
        $error = "Akun tidak ditemukan!";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — TechTarStore</title>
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
      <li><a href="login.php" class="active">Login</a></li>
      <li><a href="register.php" class="btn-nav-accent">Register</a></li>
    </ul>
  </div>
</nav>

<div class="form-wrapper">
  <h2>Selamat Datang 👋</h2>
  <p>Masuk ke akun TechTarStore kamu</p>

  <?php if ($error): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if (isset($_GET['registered'])): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> Registrasi berhasil! Silakan login.</div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label for="email"><i class="fas fa-envelope"></i> Email</label>
      <input type="email" id="email" name="email" placeholder="email@example.com" required
             value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
    </div>
    <div class="form-group">
      <label for="password"><i class="fas fa-lock"></i> Password</label>
      <input type="password" id="password" name="password" placeholder="Masukkan password" required>
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%">
      <i class="fas fa-sign-in-alt"></i> Login
    </button>
  </form>

  <div class="form-divider">atau</div>

  <p style="text-align:center; font-size:0.9rem; color:#6b7280;">
    Belum punya akun? <a href="register.php" style="color:#e94560; font-weight:600;">Daftar sekarang</a>
  </p>

  <div class="alert alert-info" style="margin-top:1.5rem; font-size:0.8rem;">
    <strong>Demo:</strong> admin@toko.com / admin123
  </div>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
