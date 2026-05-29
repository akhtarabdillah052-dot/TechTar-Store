<?php
include('auth_check.php');
include('../config/Koneksi.php');

$success = "";
$error   = "";


if (isset($_POST['tambah'])) {
    $nama     = trim($_POST['nama_produk']);
    $harga    = (int)$_POST['harga'];
    $deskripsi = trim($_POST['deskripsi']);
    $gambar   = '';

    if (!empty($_FILES['gambar']['name'])) {
        $ext    = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','webp'];
        if (!in_array(strtolower($ext), $allowed)) {
            $error = "Format gambar tidak valid (jpg/png/webp)!";
        } else {
            $gambar = time() . '_' . basename($_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/images/' . $gambar);
        }
    }

    if (!$error) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO product (nama_produk, harga, deskripsi, gambar) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "siss", $nama, $harga, $deskripsi, $gambar);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Produk berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan produk!";
        }
    }
}


if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    
    $p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar FROM product WHERE id=$id"));
    if ($p && $p['gambar'] && file_exists('../assets/images/' . $p['gambar'])) {
        unlink('../assets/images/' . $p['gambar']);
    }
    mysqli_query($koneksi, "DELETE FROM product WHERE id=$id");
    header("Location: produk.php?msg=deleted");
    exit;
}


$edit_data = null;
if (isset($_GET['edit'])) {
    $id        = (int)$_GET['edit'];
    $stmt      = mysqli_prepare($koneksi, "SELECT * FROM product WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}


if (isset($_POST['update'])) {
    $id       = (int)$_POST['id'];
    $nama     = trim($_POST['nama_produk']);
    $harga    = (int)$_POST['harga'];
    $deskripsi = trim($_POST['deskripsi']);

    $old      = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar FROM product WHERE id=$id"));
    $gambar   = $old['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        $ext     = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','webp'];
        if (in_array(strtolower($ext), $allowed)) {
            if ($gambar && file_exists('../assets/images/' . $gambar)) unlink('../assets/images/' . $gambar);
            $gambar = time() . '_' . basename($_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/images/' . $gambar);
        }
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE product SET nama_produk=?, harga=?, deskripsi=?, gambar=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sissi", $nama, $harga, $deskripsi, $gambar, $id);
    if (mysqli_stmt_execute($stmt)) {
        $success = "Produk berhasil diupdate!";
        $edit_data = null;
    } else {
        $error = "Gagal mengupdate produk!";
    }
}

$produk_list = mysqli_query($koneksi, "SELECT * FROM product ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Produk — Admin TechTarStore</title>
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
    <a href="produk.php" class="active"><i class="fas fa-box"></i> Kelola Produk</a>
    <a href="user.php"><i class="fas fa-users"></i> Kelola User</a>
    <a href="order.php"><i class="fas fa-shopping-bag"></i> Kelola Order</a>
    <div class="sidebar-title" style="margin-top:1.5rem;">Akun</div>
    <a href="../login/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </aside>

  <main class="dashboard-main">
    <h2 style="font-family:'Syne',sans-serif; font-size:1.5rem; font-weight:800; margin-bottom:1.5rem;">
      <i class="fas fa-box"></i> Kelola Produk
    </h2>

    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
      <div class="alert alert-success">Produk berhasil dihapus!</div>
    <?php endif; ?>

    
    <div class="table-wrapper" style="margin-bottom:2rem; padding:1.5rem;">
      <h3 style="font-size:1rem; font-weight:700; margin-bottom:1.25rem;">
        <?= $edit_data ? '✏️ Edit Produk' : '➕ Tambah Produk Baru' ?>
      </h3>
      <form method="POST" enctype="multipart/form-data">
        <?php if ($edit_data): ?>
          <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
        <?php endif; ?>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" required placeholder="Nama produk..."
                   value="<?= $edit_data ? htmlspecialchars($edit_data['nama_produk']) : '' ?>">
          </div>
          <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" required placeholder="Contoh: 1500000"
                   value="<?= $edit_data ? $edit_data['harga'] : '' ?>">
          </div>
        </div>
        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="deskripsi" required placeholder="Deskripsi produk..."><?= $edit_data ? htmlspecialchars($edit_data['deskripsi']) : '' ?></textarea>
        </div>
        <div class="form-group">
          <label>Gambar Produk</label>
          <input type="file" id="gambar" name="gambar" accept="image/*">
          <?php if ($edit_data && $edit_data['gambar']): ?>
            <small style="color:#6b7280;">Gambar saat ini: <?= htmlspecialchars($edit_data['gambar']) ?> (kosongkan jika tidak ingin mengganti)</small>
          <?php endif; ?>
          <img id="img-preview" src="" style="display:none; margin-top:0.5rem; max-height:120px; border-radius:8px;">
        </div>
        <div style="display:flex; gap:0.75rem;">
          <?php if ($edit_data): ?>
            <button type="submit" name="update" class="btn btn-primary">
              <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="produk.php" class="btn btn-sm" style="border:1.5px solid #e5e7eb; color:#6b7280;">Batal</a>
          <?php else: ?>
            <button type="submit" name="tambah" class="btn btn-primary">
              <i class="fas fa-plus"></i> Tambah Produk
            </button>
          <?php endif; ?>
        </div>
      </form>
    </div>

    
    <div class="table-wrapper">
      <div class="table-header">
        <h3><i class="fas fa-list"></i> Daftar Produk</h3>
        <input id="table-search" type="text" placeholder="Cari produk..." style="padding:0.4rem 0.75rem; border:1.5px solid #e5e7eb; border-radius:8px; font-size:0.85rem;">
      </div>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($p = mysqli_fetch_assoc($produk_list)): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td>
              <?php if ($p['gambar'] && file_exists('../assets/images/'.$p['gambar'])): ?>
                <img src="../assets/images/<?= htmlspecialchars($p['gambar']) ?>" style="width:50px; height:50px; object-fit:cover; border-radius:6px;">
              <?php else: ?>
                <div style="width:50px; height:50px; background:#f3f4f6; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#9ca3af; font-size:1.2rem;">
                  <i class="fas fa-image"></i>
                </div>
              <?php endif; ?>
            </td>
            <td><strong><?= htmlspecialchars($p['nama_produk']) ?></strong></td>
            <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
            <td style="max-width:200px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis; color:#6b7280;">
              <?= htmlspecialchars(substr($p['deskripsi'], 0, 60)) ?>...
            </td>
            <td>
              <a href="produk.php?edit=<?= $p['id'] ?>" class="btn btn-sm" style="background:#eff6ff; color:#1d4ed8; border:none; margin-right:4px;">
                <i class="fas fa-edit"></i> Edit
              </a>
              <a href="produk.php?hapus=<?= $p['id'] ?>" class="btn btn-danger btn-sm btn-delete">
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
