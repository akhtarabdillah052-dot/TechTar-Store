<?php
session_start();
include('config/Koneksi.php');


$query = mysqli_query($koneksi, "SELECT * FROM product ORDER BY id DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechTarStore — Toko Elektronik Terpercaya</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>


<nav class="navbar">
  <div class="navbar-inner">
    <a href="index.php" class="navbar-brand">TechTar<span>Store</span></a>
    <ul class="navbar-nav">
      <li><a href="index.php" class="active">Home</a></li>
      <li><a href="produk/index.php">Produk</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <?php if ($_SESSION['role'] === 'admin'): ?>
          <li><a href="admin/index.php">Dashboard</a></li>
        <?php endif; ?>
        <li><a href="login/logout.php">Logout (<?= htmlspecialchars($_SESSION['nama']) ?>)</a></li>
      <?php else: ?>
        <li><a href="login/login.php">Login</a></li>
        <li><a href="login/register.php" class="btn-nav-accent">Register</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>


<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">🔥 Promo Spesial Hari Ini</div>
    <h1>Teknologi Terbaik,<br><span>Harga Terjangkau</span></h1>
    <p>Temukan ribuan produk elektronik berkualitas tinggi dari brand ternama dunia. Garansi resmi, pengiriman cepat ke seluruh Indonesia.</p>
    <div class="hero-btns">
      <a href="produk/index.php" class="btn btn-primary">Belanja Sekarang</a>
      <a href="#produk" class="btn btn-outline">Lihat Produk</a>
    </div>
  </div>
</section>


<div style="background:#fff; border-bottom: 1px solid #e5e7eb;">
  <div class="section" style="padding: 2rem 2rem;">
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:2rem; text-align:center;">
      <div>
        <div style="font-size:1.8rem; font-weight:800; color:#1a1a2e; font-family:'Syne',sans-serif;">500+</div>
        <div style="color:#6b7280; font-size:0.9rem;">Produk Tersedia</div>
      </div>
      <div>
        <div style="font-size:1.8rem; font-weight:800; color:#1a1a2e; font-family:'Syne',sans-serif;">10K+</div>
        <div style="color:#6b7280; font-size:0.9rem;">Pelanggan Puas</div>
      </div>
      <div>
        <div style="font-size:1.8rem; font-weight:800; color:#1a1a2e; font-family:'Syne',sans-serif;">24/7</div>
        <div style="color:#6b7280; font-size:0.9rem;">Customer Support</div>
      </div>
      <div>
        <div style="font-size:1.8rem; font-weight:800; color:#1a1a2e; font-family:'Syne',sans-serif;">100%</div>
        <div style="color:#6b7280; font-size:0.9rem;">Garansi Resmi</div>
      </div>
    </div>
  </div>
</div>


<div id="produk" class="section">
  <div class="section-title">
    <div class="label">Produk Unggulan</div>
    <h2>Pilihan Terlaris</h2>
    <p>Produk elektronik berkualitas tinggi pilihan para ahli</p>
  </div>

  <div class="product-grid">
    <?php while ($produk = mysqli_fetch_assoc($query)): ?>
    <div class="product-card" style="display:block; text-decoration:none; cursor:pointer;" onclick="location.href='produk/detail.php?id=<?= $produk['id'] ?>'">
      <div class="product-card-img">
        <?php if ($produk['gambar'] && file_exists('assets/images/' . $produk['gambar'])): ?>
          <img src="assets/images/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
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
        <a href="produk/detail.php?id=<?= $produk['id'] ?>" class="btn btn-primary btn-sm" style="flex:1; text-align:center;">
          <i class="fas fa-eye"></i> Detail
        </a>
      </div>
    </div>
    <?php endwhile; ?>
  </div>

  <div style="text-align:center; margin-top:2.5rem;">
    <a href="produk/index.php" class="btn btn-primary">Lihat Semua Produk &rarr;</a>
  </div>
</div>


<footer>
  <p>&copy; 2026 <strong>TechTarStore</strong> — Semua Web milik Allah</p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
