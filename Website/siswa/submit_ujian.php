<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role']!=='siswa') { header("Location: ../login.php"); exit; }

$mapel_id = isset($_GET['mapel_id']) ? (int)$_GET['mapel_id'] : (int)($_POST['mapel_id'] ?? 0);
if ($mapel_id<=0) { header("Location: list_mapel.php"); exit; }

$sessionKey = "ujian_{$mapel_id}_start";
$ansKey     = "ujian_{$mapel_id}_answers";
$flagKey    = "ujian_{$mapel_id}_flags";
$duration   = 105*60;

if (!isset($_SESSION[$sessionKey])) { $_SESSION[$sessionKey]=time(); } // fallback
$elapsed = time() - (int)$_SESSION[$sessionKey];
$benar_pakai = min($elapsed, $duration);

$user_id = (int)$_SESSION['id'];

// Ambil kunci jawaban mapel ini
$kunciQ = mysqli_query($conn, "SELECT id, jawaban FROM soal WHERE mapel_id=$mapel_id ORDER BY id ASC");
$kunci = []; while($r=mysqli_fetch_assoc($kunciQ)){ $kunci[(int)$r['id']] = $r['jawaban']; }
$total = count($kunci);

$answers = $_SESSION[$ansKey] ?? [];
$benar=0;
foreach ($kunci as $sid=>$kj) {
  if (isset($answers[$sid]) && $answers[$sid]===$kj) $benar++;
}
$skor = $total>0 ? round($benar*100/$total) : 0;

// Simpan nilai
mysqli_query($conn, "INSERT INTO nilai(siswa_id,mapel_id,skor,benar) VALUES ($user_id,$mapel_id,$skor,$benar_pakai)");

// Bersihkan sesi ujian mapel ini
unset($_SESSION[$sessionKey], $_SESSION[$ansKey], $_SESSION[$flagKey]);

// Tampilkan hasil ringkas
$mapel = mysqli_query($conn, "SELECT nama FROM mapel WHERE id=$mapel_id");
$mapelNama = ($mapel && mysqli_num_rows($mapel)===1) ? mysqli_fetch_assoc($mapel)['nama'] : 'Mapel';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Hasil Ujian - <?= htmlspecialchars($mapelNama) ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand" href="list_mapel.php">Ujian Mapel</a>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-muted small"><?= htmlspecialchars($_SESSION['nama']??'') ?> (Siswa)</span>
      <a class="btn btn-outline-danger btn-sm" href="../logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="mb-3">Hasil Ujian - <?= htmlspecialchars($mapelNama) ?></h5>
      <p class="mb-1">Skor Anda: <span class="badge bg-primary"><?= (int)$skor ?></span></p>
      <p class="mb-1">Benar: <strong><?= (int)$benar ?></strong> dari <strong><?= (int)$total ?></strong> soal.</p>
      <p class="mb-3">benar: <strong><?= gmdate('H:i:s', $benar_pakai) ?></strong></p>
      <a class="btn btn-primary" href="list_mapel.php">Kembali ke Daftar Mapel</a>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    