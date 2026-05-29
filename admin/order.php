<?php
include('auth_check.php');
include('../config/Koneksi.php');


if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM `order` WHERE id=$id");
    header("Location: order.php?msg=deleted");
    exit;
}

$orders = mysqli_query($koneksi, "
    SELECT o.id, u.nama AS user_nama, u.email, p.nama_produk, p.harga, o.qty, (p.harga * o.qty) AS subtotal
    FROM `order` o
    JOIN user u ON o.user_id = u.id
    JOIN product p ON o.product_id = p.id
    ORDER BY o.id DESC
");

$total_revenue = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COALESCE(SUM(p.harga * o.qty),0) FROM `order` o JOIN product p ON o.product_id=p.id"
))[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Order — Admin TechTarStore</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
  <div class="navbar-inner">
    <a href="../index.php" class="navbar-brand">TechTar<span>Store</span></a>
    <ul class="navbar-nav">
      <li><a href="../index.php">Toko</a></li>
      <li><a href="index.php">Dashboard</a></li>
      <li><a href="../login/logout.php">Logout</a></li>
    </ul>
  </div>
</nav>

<div class="dashboard-layout">
  <aside class="sidebar">
    <div class="sidebar-title">Menu Admin</div>
    <a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="produk.php"><i class="fas fa-box"></i> Kelola Produk</a>
    <a href="user.php"><i class="fas fa-users"></i> Kelola User</a>
    <a href="order.php" class="active"><i class="fas fa-shopping-bag"></i> Kelola Order</a>
    <div class="sidebar-title" style="margin-top:1.5rem;">Akun</div>
    <a href="../login/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </aside>

  <main class="dashboard-main">
    <h2 style="font-family:'Syne',sans-serif; font-size:1.5rem; font-weight:800; margin-bottom:0.5rem;">
      <i class="fas fa-shopping-bag"></i> Kelola Order
    </h2>

    <div class="stat-card" style="margin-bottom:1.5rem; display:inline-block; min-width:250px;">
      <div class="label">Total Revenue dari semua order</div>
      <div class="value" style="font-size:1.5rem;">Rp <?= number_format($total_revenue, 0, ',', '.') ?></div>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
      <div class="alert alert-success">Order berhasil dihapus!</div>
    <?php endif; ?>

    <div class="table-wrapper">
      <div class="table-header">
        <h3><i class="fas fa-list"></i> Semua Order</h3>
        <input id="table-search" type="text" placeholder="Cari order..." style="padding:0.4rem 0.75rem; border:1.5px solid #e5e7eb; border-radius:8px; font-size:0.85rem;">
      </div>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga Satuan</th>
            <th>Subtotal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($o = mysqli_fetch_assoc($orders)): ?>
          <tr>
            <td><?= $o['id'] ?></td>
            <td><strong><?= htmlspecialchars($o['user_nama']) ?></strong></td>
            <td style="color:#6b7280; font-size:0.85rem;"><?= htmlspecialchars($o['email']) ?></td>
            <td><?= htmlspecialchars($o['nama_produk']) ?></td>
            <td><span style="font-weight:700; color:#1a1a2e;"><?= $o['qty'] ?>x</span></td>
            <td>Rp <?= number_format($o['harga'], 0, ',', '.') ?></td>
            <td><strong>Rp <?= number_format($o['subtotal'], 0, ',', '.') ?></strong></td>
            <td>
              <a href="order.php?hapus=<?= $o['id'] ?>" class="btn btn-danger btn-sm btn-delete">
                <i class="fas fa-trash"></i>
              </a>
            </td>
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
