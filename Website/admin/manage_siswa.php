<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php"); exit;
}

$mode = 'tambah';
$editData = ['username'=>'','nama'=>'','password'=>'','role'=>'siswa'];

// Hapus
if (isset($_GET['hapus'])) {
  $id = (int)$_GET['hapus'];
  mysqli_query($conn, "DELETE FROM users WHERE id=$id AND role='siswa'");
  header("Location: manage_siswa.php?msg=hapus_ok"); exit;
}

// Ambil data edit
if (isset($_GET['edit'])) {
  $mode = 'edit';
  $id = (int)$_GET['edit'];
  $q = mysqli_query($conn, "SELECT * FROM users WHERE id=$id AND role='siswa'");
  if ($q && mysqli_num_rows($q) === 1) {
    $editData = mysqli_fetch_assoc($q);
  } else {
    $mode = 'tambah';
  }
}

// Submit tambah/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
  $nama = mysqli_real_escape_string($conn, trim($_POST['nama'] ?? ''));
  $password = trim($_POST['password'] ?? '');

  if (isset($_POST['id']) && $_POST['id'] !== '') {
    // Update
    $id = (int)$_POST['id'];
    if ($password !== '') {
      $pass = mysqli_real_escape_string($conn, md5($password));
      $sql = "UPDATE users SET username='$username', nama='$nama', password='$pass' WHERE id=$id AND role='siswa'";
    } else {
      $sql = "UPDATE users SET username='$username', nama='$nama' WHERE id=$id AND role='siswa'";
    }
    mysqli_query($conn, $sql);
    header("Location: manage_siswa.php?msg=update_ok"); exit;
  } else {
    // Insert
    $pass = mysqli_real_escape_string($conn, md5($password === '' ? 'siswa123' : $password));
    $sql = "INSERT INTO users (username,password,nama,role) VALUES ('$username','$pass','$nama','siswa')";
    mysqli_query($conn, $sql);
    header("Location: manage_siswa.php?msg=tambah_ok"); exit;
  }
}

$list = mysqli_query($conn, "SELECT * FROM users WHERE role='siswa' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Siswa - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-primary bg-primary">
  <div class="container">
    <a class="navbar-brand text-white" href="dashboard.php">📊Admin Panel</a>
    <div class="d-flex gap-2">
      <a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
      <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row g-3">
    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3"><?= $mode === 'edit' ? 'Edit Siswa' : 'Tambah Siswa' ?></h5>
          <form method="post">
            <?php if ($mode === 'edit'): ?>
              <input type="hidden" name="id" value="<?= (int)$editData['id'] ?>">
            <?php endif; ?>

            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($editData['username']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($editData['nama']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password <?= $mode==='edit' ? '(isi jika ingin ganti)' : '' ?></label>
              <input type="password" name="password" class="form-control" <?= $mode==='edit' ? '' : 'required' ?>>
              <?php if ($mode!=='edit'): ?>
                <div class="form-text">Kosongkan untuk default: <code>siswa123</code></div>
              <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-primary"><?= $mode==='edit' ? 'Update' : 'Simpan' ?></button>
              <?php if ($mode==='edit'): ?>
                <a class="btn btn-secondary" href="manage_siswa.php">Batal</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="card-title mb-0">Daftar Siswa</h5>
            <?php if (isset($_GET['msg'])): ?>
              <span class="badge bg-success">Perubahan tersimpan</span>
            <?php endif; ?>
          </div>
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Username</th>
                  <th>Nama Lengkap</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($list)): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td>
                      <a class="btn btn-sm btn-warning" href="manage_siswa.php?edit=<?= (int)$row['id'] ?>">Edit</a>
                      <a class="btn btn-sm btn-danger" href="manage_siswa.php?hapus=<?= (int)$row['id'] ?>" onclick="return confirm('Hapus siswa ini?')">Hapus</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>

  </div>
</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
