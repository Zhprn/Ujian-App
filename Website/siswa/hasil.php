<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
  header("Location: ../login.php"); exit;
}

$skor  = $_SESSION['last_skor']  ?? null;
$total = $_SESSION['last_total'] ?? null;
$benar = $_SESSION['last_benar'] ?? null;

// Ambil riwayat nilai siswa
$user_id = (int)$_SESSION['id'];
$riwayat = mysqli_query($conn, "SELECT skor, tanggal FROM nilai WHERE user_id=$user_id ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Ujian - Ujian Online</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand" href="soal.php">Ujian Online</a>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-muted small">Halo, <?= htmlspecialchars($_SESSION['nama']) ?> (Siswa)</span>
      <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row gy-3">
    <?php if ($skor !== null): ?>
    <div class="col-12">
      <div class="alert alert-success">
        <strong>Berhasil!</strong> Nilai kamu: <span class="badge bg-primary"><?= (int)$skor ?></span>
        (<?= (int)$benar ?>/<?= (int)$total ?> benar).
      </div>
    </div>
    <?php endif; ?>

    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="mb-3">Riwayat Nilai Saya</h5>
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Skor</th>
                  <th>Tanggal</th>
                </tr>
              </thead>
              <tbody>
              <?php $no=1; while($r=mysqli_fetch_assoc($riwayat)): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><span class="badge bg-primary"><?= (int)$r['skor'] ?></span></td>
                  <td><?= htmlspecialchars($r['tanggal']) ?></td>
                </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <a href="soal.php" class="btn btn-primary">Kerjakan Lagi</a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
