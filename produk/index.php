<?php
session_start();
include('../config/Koneksi.php');

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM product WHERE nama_produk LIKE ? OR deskripsi LIKE ? ORDER BY id DESC");
    $like = "%$search%";
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM product ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produk — TechTarStore</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
  <div class="navbar-inner">
    <a href="../index.php" class="navbar-brand">TechTar<span>Store</span></a>
    <ul class="navbar-nav">
      <li><a href="../index.php">Home</a></li>
      <li><a href="index.php" class="active">Produk</a></li>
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


<div style="background: var(--primary); padding: 3rem 2rem; text-align:center;">
  <h1 style="font-family:'Syne',sans-serif; color:#fff; font-size:2rem; font-weight:800; margin-bottom:1rem;">Semua Produk</h1>
  <form method="GET" style="max-width:400px; margin:0 auto; display:flex; gap:0.5rem;">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
           placeholder="Cari produk..." 
           style="flex:1; padding:0.75rem 1rem; border-radius:10px; border:none; font-size:0.95rem;">
    <button type="submit" class="btn btn-primary" style="border:none;">
      <i class="fas fa-search"></i>
    </button>
  </form>
</div>

<div class="section">
  <?php if ($search): ?>
    <p style="margin-bottom:1.5rem; color:#6b7280;">
      Hasil pencarian untuk: <strong>"<?= htmlspecialchars($search) ?>"</strong>
      — <a href="index.php" style="color:#e94560;">Hapus filter</a>
    </p>
  <?php endif; ?>

  <?php $total = mysqli_num_rows($query); ?>
  
  <?php if ($total === 0): ?>
    <div style="text-align:center; padding:4rem; color:#6b7280;">
      <i class="fas fa-box-open" style="font-size:3rem; margin-bottom:1rem; display:block;"></i>
      <p>Produk tidak ditemukan.</p>
      <a href="index.php" class="btn btn-primary" style="margin-top:1rem;">Lihat Semua</a>
    </div>
  <?php else: ?>
    <div class="product-grid">
      <?php while ($produk = mysqli_fetch_assoc($query)): ?>
      <div class="product-card" onclick="location.href='detail.php?id=<?= $produk['id'] ?>'">
        <div class="product-card-img">
          <?php if ($produk['gambar'] && file_exists('../assets/images/' . $produk['gambar'])): ?>
            <img src="../assets/images/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
          <?php else: ?>
            <i class="fas fa-laptop" style="font-size:3rem; color:#9ca3af;"></i>
          <?php endif; ?>
        </div>
        <div class="product-card-body">
          <h3><?= htmlspecialchars($produk['nama_produk']) ?></h3>
          <p><?= htmlspecialchars(substr($produk['deskripsi'], 0, 80)) ?>...</p>
          <div class="product-price format-rupiah"><?= $produk['harga'] ?></div>
        </div>
        <div class="product-card-footer">
          <a href="detail.php?id=<?= $produk['id'] ?>" class="btn btn-primary btn-sm" style="flex:1; text-align:center;">
            <i class="fas fa-eye"></i> Detail
          </a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>

<footer>
  <p>&copy; 2026 <strong>TechTarStore</strong> — Semua Web milik Allah</p>
</footer>

<script src="../assets/js/script.js"></script>
</body>
</html>
