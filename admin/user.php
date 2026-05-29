<?php
include('auth_check.php');
include('../config/Koneksi.php');

$success = "";
$error   = "";


if (isset($_POST['tambah'])) {
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];

    $cek  = mysqli_prepare($koneksi, "SELECT id FROM user WHERE email=?");
    mysqli_stmt_bind_param($cek, "s", $email);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $hashed = md5($password);
        $stmt   = mysqli_prepare($koneksi, "INSERT INTO user (nama, email, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hashed, $role);
        if (mysqli_stmt_execute($stmt)) $success = "User berhasil ditambahkan!";
        else $error = "Gagal menambahkan user!";
    }
}


if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($id == $_SESSION['user_id']) {
        $error = "Tidak bisa menghapus akun sendiri!";
    } else {
        mysqli_query($koneksi, "DELETE FROM user WHERE id=$id");
        header("Location: user.php?msg=deleted");
        exit;
    }
}


$edit_data = null;
if (isset($_GET['edit'])) {
    $id       = (int)$_GET['edit'];
    $stmt     = mysqli_prepare($koneksi, "SELECT * FROM user WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}


if (isset($_POST['update'])) {
    $id   = (int)$_POST['id'];
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $role  = $_POST['role'];

    if (!empty($_POST['password'])) {
        $hashed = md5($_POST['password']);
        $stmt   = mysqli_prepare($koneksi, "UPDATE user SET nama=?, email=?, password=?, role=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $nama, $email, $hashed, $role, $id);
    } else {
        $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama=?, email=?, role=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $nama, $email, $role, $id);
    }

    if (mysqli_stmt_execute($stmt)) { $success = "User berhasil diupdate!"; $edit_data = null; }
    else $error = "Gagal mengupdate user!";
}

$user_list = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola User — Admin TechStore</title>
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
    <a href="user.php" class="active"><i class="fas fa-users"></i> Kelola User</a>
    <a href="order.php"><i class="fas fa-shopping-bag"></i> Kelola Order</a>
    <div class="sidebar-title" style="margin-top:1.5rem;">Akun</div>
    <a href="../login/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </aside>

  <main class="dashboard-main">
    <h2 style="font-family:'Syne',sans-serif; font-size:1.5rem; font-weight:800; margin-bottom:1.5rem;">
      <i class="fas fa-users"></i> Kelola User
    </h2>

    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
      <div class="alert alert-success">User berhasil dihapus!</div>
    <?php endif; ?>

    
    <div class="table-wrapper" style="margin-bottom:2rem; padding:1.5rem;">
      <h3 style="font-size:1rem; font-weight:700; margin-bottom:1.25rem;">
        <?= $edit_data ? '✏️ Edit User' : '➕ Tambah User Baru' ?>
      </h3>
      <form method="POST">
        <?php if ($edit_data): ?>
          <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
        <?php endif; ?>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required placeholder="Nama lengkap..."
                   value="<?= $edit_data ? htmlspecialchars($edit_data['nama']) : '' ?>">
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required placeholder="email@example.com"
                   value="<?= $edit_data ? htmlspecialchars($edit_data['email']) : '' ?>">
          </div>
          <div class="form-group">
            <label>Password <?= $edit_data ? '(kosongkan jika tidak diganti)' : '' ?></label>
            <input type="password" name="password" <?= $edit_data ? '' : 'required' ?> placeholder="Password...">
          </div>
          <div class="form-group">
            <label>Role</label>
            <select name="role">
              <option value="customer" <?= ($edit_data && $edit_data['role']==='customer') ? 'selected' : '' ?>>Customer</option>
              <option value="admin" <?= ($edit_data && $edit_data['role']==='admin') ? 'selected' : '' ?>>Admin</option>
            </select>
          </div>
        </div>
        <div style="display:flex; gap:0.75rem;">
          <?php if ($edit_data): ?>
            <button type="submit" name="update" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="user.php" class="btn btn-sm" style="border:1.5px solid #e5e7eb; color:#6b7280;">Batal</a>
          <?php else: ?>
            <button type="submit" name="tambah" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah User</button>
          <?php endif; ?>
        </div>
      </form>
    </div>

    
    <div class="table-wrapper">
      <div class="table-header">
        <h3><i class="fas fa-list"></i> Daftar User</h3>
        <input id="table-search" type="text" placeholder="Cari user..." style="padding:0.4rem 0.75rem; border:1.5px solid #e5e7eb; border-radius:8px; font-size:0.85rem;">
      </div>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($u = mysqli_fetch_assoc($user_list)): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><strong><?= htmlspecialchars($u['nama']) ?></strong></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
              <span style="display:inline-block; padding:3px 10px; border-radius:100px; font-size:0.78rem; font-weight:700;
                <?= $u['role'] === 'admin'
                    ? 'background:#fef3c7; color:#b45309;'
                    : 'background:#eff6ff; color:#1d4ed8;' ?>">
                <?= $u['role'] ?>
              </span>
            </td>
            <td>
              <a href="user.php?edit=<?= $u['id'] ?>" class="btn btn-sm" style="background:#eff6ff; color:#1d4ed8; border:none; margin-right:4px;">
                <i class="fas fa-edit"></i> Edit
              </a>
              <?php if ($u['id'] != $_SESSION['user_id']): ?>
              <a href="user.php?hapus=<?= $u['id'] ?>" class="btn btn-danger btn-sm btn-delete">
                <i class="fas fa-trash"></i>
              </a>
              <?php endif; ?>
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
