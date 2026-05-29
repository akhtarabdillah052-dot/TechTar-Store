<?php
include('auth_check.php');
include('../config/Koneksi.php');

$total_produk  = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM product"))[0];
$total_user    = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM user WHERE role='customer'"))[0];
$total_order   = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM `order`"))[0];
$total_revenue = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COALESCE(SUM(p.harga * o.qty),0) FROM `order` o JOIN product p ON o.product_id=p.id"))[0];

$orders = mysqli_query($koneksi, "
    SELECT o.id, u.nama AS user_nama, p.nama_produk, o.qty, p.harga, (o.qty * p.harga) AS subtotal
    FROM `order` o
    JOIN user u ON o.user_id = u.id
    JOIN product p ON o.product_id = p.id
    ORDER BY o.id DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin — TechStore</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
  <div class="navbar-inner">
    <a href="../index.php" class="navbar-brand">Tech<span>Store</span></a>
    <ul class="navbar-nav">
      <li><a href="../index.php">Toko</a></li>
      <li><a href="index.php" class="active">Dashboard</a></li>
      <li><a href="../login/logout.php">Logout (<?= htmlspecialchars($_SESSION['nama']) ?>)</a></li>
    </ul>
  </div>
</nav>

<div class="dashboard-layout">
  
  <aside class="sidebar">
    <div class="sidebar-title">Menu Admin</div>
    <a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="produk.php"><i class="fas fa-box"></i> Kelola Produk</a>
    <a href="user.php"><i class="fas fa-users"></i> Kelola User</a>
    <a href="order.php"><i class="fas fa-shopping-bag"></i> Kelola Order</a>
    <div class="sidebar-title" style="margin-top:1.5rem;">Akun</div>
    <a href="../login/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </aside>

  
  <main class="dashboard-main">
    <h2 style="font-family:'Syne',sans-serif; font-size:1.5rem; font-weight:800; margin-bottom:1.5rem;">
      Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?> 👋
    </h2>

    
    <div class="stats-grid">
      <div class="stat-card">
        <div class="label"><i class="fas fa-box"></i> Total Produk</div>
        <div class="value"><?= $total_produk ?></div>
        <div class="sub">Aktif di toko</div>
      </div>
      <div class="stat-card">
        <div class="label"><i class="fas fa-users"></i> Total Customer</div>
        <div class="value"><?= $total_user ?></div>
        <div class="sub">Pengguna terdaftar</div>
      </div>
      <div class="stat-card">
        <div class="label"><i class="fas fa-shopping-bag"></i> Total Order</div>
        <div class="value"><?= $total_order ?></div>
        <div class="sub">Semua pesanan</div>
      </div>
      <div class="stat-card">
        <div class="label"><i class="fas fa-money-bill"></i> Total Revenue</div>
        <div class="value" style="font-size:1.3rem;" class="format-rupiah">
          Rp <?= number_format($total_revenue, 0, ',', '.') ?>
        </div>
        <div class="sub">Estimasi pendapatan</div>
      </div>
    </div>

    
    <div class="table-wrapper">
      <div class="table-header">
        <h3><i class="fas fa-clock"></i> Order Terbaru</h3>
        <a href="order.php" class="btn btn-primary btn-sm">Lihat Semua</a>
      </div>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Produk</th>
            <th>Qty</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($orders)): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['user_nama']) ?></td>
            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td><?= $row['qty'] ?></td>
            <td>Rp <?= number_format($row['subtotal'], 0, ',', '.') ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
