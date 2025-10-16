<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role']!=='admin') { header("Location: ../login.php"); exit; }

$mapel_id = isset($_GET['mapel_id']) ? (int)$_GET['mapel_id'] : 0;
if ($mapel_id===0) {
  // Jika tidak ada mapel dipilih, ambil mapel pertama bila ada
  $first = mysqli_query($conn, "SELECT id FROM mapel ORDER BY id ASC LIMIT 1");
  if ($first && mysqli_num_rows($first)===1) {
    $mapel_id = (int)mysqli_fetch_assoc($first)['id'];
    header("Location: manage_soal.php?mapel_id=$mapel_id"); exit;
  }
}

$mapelList = mysqli_query($conn, "SELECT * FROM mapel ORDER BY nama ASC");

$mode='tambah';
$data=['pertanyaan'=>'','opsi_a'=>'','opsi_b'=>'','opsi_c'=>'','opsi_d'=>'','jawaban'=>'a'];

if (isset($_GET['hapus'])) {
  $id=(int)$_GET['hapus'];
  mysqli_query($conn, "DELETE FROM soal WHERE id=$id");
  header("Location: manage_soal.php?mapel_id=$mapel_id&msg=deleted"); exit;
}

if (isset($_GET['edit'])) {
  $id=(int)$_GET['edit'];
  $q=mysqli_query($conn,"SELECT * FROM soal WHERE id=$id");
  if ($q && mysqli_num_rows($q)===1) { $mode='edit'; $data=mysqli_fetch_assoc($q); $mapel_id=(int)$data['mapel_id']; }
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $pid = (int)($_POST['mapel_id']??0);
  $pert = mysqli_real_escape_string($conn, trim($_POST['pertanyaan']??''));
  $a = mysqli_real_escape_string($conn, trim($_POST['opsi_a']??''));
  $b = mysqli_real_escape_string($conn, trim($_POST['opsi_b']??''));
  $c = mysqli_real_escape_string($conn, trim($_POST['opsi_c']??''));
  $d = mysqli_real_escape_string($conn, trim($_POST['opsi_d']??''));
  $j = mysqli_real_escape_string($conn, $_POST['jawaban']??'a');

  if (isset($_POST['id']) && $_POST['id']!=='') {
    $id=(int)$_POST['id'];
    $sql="UPDATE soal SET mapel_id=$pid, pertanyaan='$pert', opsi_a='$a', opsi_b='$b', opsi_c='$c', opsi_d='$d', jawaban='$j' WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: manage_soal.php?mapel_id=$pid&msg=updated"); exit;
  } else {
    $sql="INSERT INTO soal(mapel_id,pertanyaan,opsi_a,opsi_b,opsi_c,opsi_d,jawaban) VALUES($pid,'$pert','$a','$b','$c','$d','$j')";
    mysqli_query($conn, $sql);
    header("Location: manage_soal.php?mapel_id=$pid&msg=created"); exit;
  }
}

$list = mysqli_query($conn, "SELECT * FROM soal WHERE mapel_id=$mapel_id ORDER BY id ASC");
$mapelNama = '';
if ($mapel_id) {
  $nm = mysqli_query($conn,"SELECT nama FROM mapel WHERE id=$mapel_id");
  $mapelNama = ($nm && mysqli_num_rows($nm)===1) ? mysqli_fetch_assoc($nm)['nama'] : '';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kelola Soal - Admin</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-primary bg-primary">
  <div class="container">
    <a class="navbar-brand" href="manage_mapel.php">📊 Admin Panel</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-light btn-sm" href="manage_mapel.php">Kelola Mapel</a>
      <a class="btn btn-danger btn-sm" href="../logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php if(isset($_GET['msg'])): ?><div class="alert alert-success py-2">Perubahan tersimpan.</div><?php endif; ?>

  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <form method="get" class="row g-2">
        <input type="hidden" name="page" value="manage_soal">
        <div class="col-md-6">
          <label class="form-label">Pilih Mapel</label>
          <select name="mapel_id" class="form-select" onchange="this.form.submit()">
            <?php while($m=mysqli_fetch_assoc($mapelList)): ?>
              <option value="<?= (int)$m['id'] ?>" <?= $m['id']==$mapel_id?'selected':'' ?>><?= htmlspecialchars($m['nama']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-6 d-flex align-items-end">
          <a class="btn btn-primary" href="manage_soal.php?mapel_id=<?= (int)$mapel_id ?>">Muat</a>
        </div>
      </form>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3"><?= $mode==='edit'?'Edit Soal':'Tambah Soal' ?> (<?= htmlspecialchars($mapelNama) ?>)</h5>
          <form method="post">
            <input type="hidden" name="mapel_id" value="<?= (int)$mapel_id ?>">
            <?php if($mode==='edit'): ?><input type="hidden" name="id" value="<?= (int)$data['id'] ?>"><?php endif; ?>
            <div class="mb-3">
              <label class="form-label">Pertanyaan</label>
              <textarea name="pertanyaan" class="form-control" rows="3" required><?= htmlspecialchars($data['pertanyaan']) ?></textarea>
            </div>
            <div class="row g-2">
              <div class="col-6">
                <label class="form-label">Opsi A</label>
                <input name="opsi_a" class="form-control" value="<?= htmlspecialchars($data['opsi_a']) ?>" required>
              </div>
              <div class="col-6">
                <label class="form-label">Opsi B</label>
                <input name="opsi_b" class="form-control" value="<?= htmlspecialchars($data['opsi_b']) ?>" required>
              </div>
              <div class="col-6">
                <label class="form-label mt-2">Opsi C</label>
                <input name="opsi_c" class="form-control" value="<?= htmlspecialchars($data['opsi_c']) ?>" required>
              </div>
              <div class="col-6">
                <label class="form-label mt-2">Opsi D</label>
                <input name="opsi_d" class="form-control" value="<?= htmlspecialchars($data['opsi_d']) ?>" required>
              </div>
            </div>
            <div class="mt-3">
              <label class="form-label">Jawaban Benar</label>
              <select name="jawaban" class="form-select" required>
                <?php foreach(['a','b','c','d'] as $j): ?>
                  <option value="<?= $j ?>" <?= $data['jawaban']===$j?'selected':'' ?>><?= strtoupper($j) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mt-3 d-flex gap-2">
              <button class="btn btn-primary"><?= $mode==='edit'?'Update':'Simpan' ?></button>
              <?php if($mode==='edit'): ?><a class="btn btn-secondary" href="manage_soal.php?mapel_id=<?= (int)$mapel_id ?>">Batal</a><?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3">Daftar Soal (<?= htmlspecialchars($mapelNama) ?>)</h5>
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead><tr><th>#</th><th>Pertanyaan</th><th>Jawaban</th><th>Aksi</th></tr></thead>
              <tbody>
                <?php $no=1; while($r=mysqli_fetch_assoc($list)): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td style="max-width:280px"><?= htmlspecialchars($r['pertanyaan']) ?></td>
                  <td class="text-center"><span class="badge bg-primary"><?= strtoupper($r['jawaban']) ?></span></td>
                  <td>
                    <a class="btn btn-sm btn-warning" href="manage_soal.php?mapel_id=<?= (int)$mapel_id ?>&edit=<?= (int)$r['id'] ?>">Edit</a>
                    <a class="btn btn-sm btn-danger" href="manage_soal.php?mapel_id=<?= (int)$mapel_id ?>&hapus=<?= (int)$r['id'] ?>" onclick="return confirm('Hapus soal ini?')">Hapus</a>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <small class="text-muted">Pastikan setiap mapel memiliki cukup soal untuk ujian.</small>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
