<?php
session_start();
include('../config/Koneksi.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($koneksi, "SELECT * FROM product WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit;
}
$produk = mysqli_fetch_assoc($result);

$success = "";
$error   = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login/login.php");
        exit;
    }

    $qty      = (int)$_POST['qty'];
    $user_id  = $_SESSION['user_id'];
    $prod_id  = $produk['id'];

    if ($qty < 1) {
        $error = "Jumlah minimal 1!";
    } else {
        $ins = mysqli_prepare($koneksi, "INSERT INTO `order` (user_id, product_id, qty) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($ins, "iii", $user_id, $prod_id, $qty);
        if (mysqli_stmt_execute($ins)) {
            $success = "Pesanan berhasil dibuat! Qty: $qty unit.";
        } else {
            $error = "Gagal membuat pesanan!";
        }
        mysqli_stmt_close($ins);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($produk['nama_produk']) ?> — TechTarStore</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
  <div class="navbar-inner">
    <a href="../index.php" class="navbar-brand">TechTar<span>Store</span></a>
    <ul class="navbar-nav">
      <li><a href="../index.php">Home</a></li>
      <li><a href="index.php">Produk</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <?php if ($_SESSION['role'] === 'admin'): ?>
          <li><a href="../admin/index.php">Dashboard</a></li>
        <?php endif; ?>
        <li><a href="../login/logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="../login/login.php">Login</a></li>
        <li><a href="../login/register.php" class="btn-nav-accent">Register</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>


<div style="background:#fff; border-bottom:1px solid #e5e7eb; padding:0.75rem 2rem;">
  <div style="max-width:1000px; margin:0 auto; font-size:0.85rem; color:#6b7280;">
    <a href="../index.php" style="color:#6b7280; text-decoration:none;">Home</a> &rsaquo;
    <a href="index.php" style="color:#6b7280; text-decoration:none;">Produk</a> &rsaquo;
    <span style="color:#1a1a2e;"><?= htmlspecialchars($produk['nama_produk']) ?></span>
  </div>
</div>

<div class="product-detail">
  
  <div class="product-detail-img">
    <?php if ($produk['gambar'] && file_exists('../assets/images/' . $produk['gambar'])): ?>
      <img src="../assets/images/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
    <?php else: ?>
      <i class="fas fa-laptop" style="font-size:5rem; color:#9ca3af;"></i>
    <?php endif; ?>
  </div>

  
  <div class="product-detail-info">
    <h1><?= htmlspecialchars($produk['nama_produk']) ?></h1>
    <div class="product-detail-price format-rupiah"><?= $produk['harga'] ?></div>

    <p><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>

    <?php if ($success): ?>
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?= $error ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
      <form method="POST">
        <div class="qty-input">
          <label>Jumlah:</label>
          <button type="button" id="qty-minus" class="btn btn-sm" style="padding:0.4rem 0.75rem;">−</button>
          <input type="number" id="qty" name="qty" value="1" min="1" max="99">
          <button type="button" id="qty-plus" class="btn btn-sm" style="padding:0.4rem 0.75rem;">+</button>
        </div>
        <button type="submit" name="order" class="btn btn-primary" style="width:100%;">
          <i class="fas fa-shopping-cart"></i> Pesan Sekarang
        </button>
      </form>
    <?php else: ?>
      <div class="alert alert-info">
        <a href="../login/login.php" style="color:#1d4ed8; font-weight:600;">Login</a> untuk memesan produk ini.
      </div>
    <?php endif; ?>

    <a href="index.php" style="display:block; text-align:center; margin-top:1rem; color:#6b7280; font-size:0.9rem;">
      ← Kembali ke Produk
    </a>
  </div>
</div>

<footer>
  <p>&copy; 2026 <strong>TechTarStore</strong> — Semua Web milik Allah</p>
</footer>

<script src="../assets/js/script.js"></script>
</body>
</html>
