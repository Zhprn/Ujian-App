<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role']!=='admin') { 
  header("Location: ../login.php"); 
  exit; 
}

// fungsi konversi menit ke jam:menit
function menitToJam($menit) {
  $jam = floor($menit / 60);
  $mnt = $menit % 60;
  return sprintf("%02d:%02d", $jam, $mnt);
}

$mode='tambah';
$data=[
  'id'=>'',
  'nama_mapel'=>'',
  'durasi'=>'',
  'jadwal_mulai'=>'',
  'jadwal_selesai'=>'',
  'token'=>''
];

if (isset($_GET['hapus'])) {
  $id=(int)$_GET['hapus'];
  mysqli_query($conn, "DELETE FROM mapel WHERE id=$id");
  header("Location: manage_mapel.php?msg=deleted"); exit;
}

if (isset($_GET['edit'])) {
  $id=(int)$_GET['edit'];
  $q=mysqli_query($conn,"SELECT * FROM mapel WHERE id=$id");
  if ($q && mysqli_num_rows($q)===1) {
    $mode='edit'; 
    $data=mysqli_fetch_assoc($q);
  }
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $nama_mapel = mysqli_real_escape_string($conn, trim($_POST['nama_mapel']??''));
  $durasi = (int)($_POST['durasi'] ?? 0);
  $jadwal_mulai = mysqli_real_escape_string($conn, $_POST['jadwal_mulai'] ?? null);
  $jadwal_selesai = mysqli_real_escape_string($conn, $_POST['jadwal_selesai'] ?? null);
  $token = strtoupper(trim($_POST['token'] ?? ''));

  // validasi token harus tepat 5 karakter
  if (strlen($token) !== 5) {
    echo "<script>alert('Token harus tepat 5 karakter!');window.location='manage_mapel.php';</script>";
    exit;
  }

  if (isset($_POST['id']) && $_POST['id']!=='') {
    $id=(int)$_POST['id'];
    mysqli_query($conn, 
      "UPDATE mapel 
       SET nama_mapel='$nama_mapel', durasi=$durasi, token='$token',
           jadwal_mulai=" . ($jadwal_mulai ? "'$jadwal_mulai'" : "NULL") . ", 
           jadwal_selesai=" . ($jadwal_selesai ? "'$jadwal_selesai'" : "NULL") . " 
       WHERE id=$id");
    header("Location: manage_mapel.php?msg=updated"); exit;
  } else {
    mysqli_query($conn, 
      "INSERT INTO mapel(nama_mapel,durasi,token,jadwal_mulai,jadwal_selesai) 
       VALUES('$nama_mapel',$durasi,'$token'," . 
       ($jadwal_mulai ? "'$jadwal_mulai'" : "NULL") . "," . 
       ($jadwal_selesai ? "'$jadwal_selesai'" : "NULL") . ")");
    header("Location: manage_mapel.php?msg=created"); exit;
  }
}

$list=mysqli_query($conn, "SELECT * FROM mapel ORDER BY id DESC");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kelola Mapel - Admin</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-primary bg-primary">
  <div class="container">
    <a class="navbar-brand text-white" href="manage_mapel.php">📊 Admin Panel</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-light btn-sm" href="manage_soal.php">Kelola Soal</a>
      <a class="btn btn-danger btn-sm" href="../logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success py-2 mb-3">Perubahan tersimpan.</div>
  <?php endif; ?>

  <div class="row g-3">
    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3"><?= $mode==='edit'?'Edit Mapel':'Tambah Mapel' ?></h5>
          <form method="post">
            <?php if($mode==='edit'): ?>
              <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">
            <?php endif; ?>
            <div class="mb-3">
              <label class="form-label">Nama Mapel</label>
              <input class="form-control" name="nama_mapel" value="<?= htmlspecialchars($data['nama_mapel']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Durasi (menit)</label>
              <input type="number" min="1" class="form-control" name="durasi" value="<?= htmlspecialchars($data['durasi']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Token (5 karakter)</label>
              <input class="form-control" name="token" maxlength="5" minlength="5" value="<?= htmlspecialchars($data['token']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Jadwal Mulai</label>
              <input type="datetime-local" class="form-control" name="jadwal_mulai" 
                     value="<?= $data['jadwal_mulai'] ? date('Y-m-d\TH:i', strtotime($data['jadwal_mulai'])) : '' ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Jadwal Selesai</label>
              <input type="datetime-local" class="form-control" name="jadwal_selesai" 
                     value="<?= $data['jadwal_selesai'] ? date('Y-m-d\TH:i', strtotime($data['jadwal_selesai'])) : '' ?>">
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-primary"><?= $mode==='edit'?'Update':'Simpan' ?></button>
              <?php if($mode==='edit'): ?><a class="btn btn-secondary" href="manage_mapel.php">Batal</a><?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Daftar Mapel</h5>
          </div>
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nama Mapel</th>
                  <th>Durasi</th>
                  <th>Durasi (Jam:Menit)</th>
                  <th>Token</th>
                  <th>Jadwal</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no=1; while($r=mysqli_fetch_assoc($list)): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($r['nama_mapel']) ?></td>
                  <td><?= htmlspecialchars($r['durasi'] ?? '-') ?> menit</td>
                  <td><?= $r['durasi'] ? menitToJam($r['durasi']) : '-' ?></td>
                  <td><span class="badge bg-dark"><?= htmlspecialchars($r['token']) ?></span></td>
                  <td>
                    <small>
                      Mulai: <?= $r['jadwal_mulai'] ? date('d/m/Y H:i', strtotime($r['jadwal_mulai'])) : '-' ?><br>
                      Selesai: <?= $r['jadwal_selesai'] ? date('d/m/Y H:i', strtotime($r['jadwal_selesai'])) : '-' ?>
                    </small>
                  </td>
                  <td>
                    <a class="btn btn-sm btn-warning" href="manage_mapel.php?edit=<?= (int)$r['id'] ?>">Edit</a>
                    <a class="btn btn-sm btn-danger" href="manage_mapel.php?hapus=<?= (int)$r['id'] ?>" onclick="return confirm('Hapus mapel ini? Semua soal terkait akan terhapus.')">Hapus</a>
                    <a class="btn btn-sm btn-primary" href="manage_soal.php?mapel_id=<?= (int)$r['id'] ?>">Kelola Soal</a>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <small class="text-muted">Klik “Kelola Soal” untuk menambah soal dalam mapel.</small>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
