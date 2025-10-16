<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role']!=='siswa') { 
    header("Location: ../login.php"); 
    exit; 
}

$mapel_id = isset($_GET['mapel_id']) ? (int)$_GET['mapel_id'] : 0;
if ($mapel_id<=0) { header("Location: list_mapel.php"); exit; }

$mapel = mysqli_query($conn, "SELECT * FROM mapel WHERE id=$mapel_id");
if (!$mapel || mysqli_num_rows($mapel)!==1) { header("Location: list_mapel.php"); exit; }
$mapelRow = mysqli_fetch_assoc($mapel);

// Ambil semua soal mapel
$soalQ = mysqli_query($conn, "SELECT * FROM soal WHERE mapel_id=$mapel_id ORDER BY id ASC");
$soals = [];
while($s=mysqli_fetch_assoc($soalQ)){ $soals[]=$s; }
$total = count($soals);
if ($total===0) {
  die("<!doctype html><html><body><div style='padding:20px;font-family:system-ui'>Belum ada soal pada mapel ini. <a href='list_mapel.php'>Kembali</a></div></body></html>");
}

// Durasi dari database (dalam menit), ubah ke detik
$duration = ((int)$mapelRow['durasi']) * 60; 
if ($duration <= 0) {
    $duration = 3600; // fallback default 1 jam
}

$sessionKey = "ujian_{$mapel_id}_start";
$ansKey     = "ujian_{$mapel_id}_answers"; // [soal_id => 'a'..'d']
$flagKey    = "ujian_{$mapel_id}_flags";   // [soal_id => 0/1]

// Mulai waktu sekali di awal
if (!isset($_SESSION[$sessionKey])) { 
    $_SESSION[$sessionKey] = time(); 
}
$elapsed = time() - (int)$_SESSION[$sessionKey];
$remain  = max(0, $duration - $elapsed);

// Auto-submit bila habis (server-side safety)
if ($remain===0) {
  header("Location: submit_ujian.php?mapel_id=".$mapel_id);
  exit;
}

// State jawaban/flag disimpan di session
if (!isset($_SESSION[$ansKey]))  $_SESSION[$ansKey] = [];
if (!isset($_SESSION[$flagKey])) $_SESSION[$flagKey] = [];
$answers = &$_SESSION[$ansKey];
$flags   = &$_SESSION[$flagKey];

// Handler simpan
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_current'])) {
  $sid = (int)($_POST['soal_id']??0);
  $jaw = $_POST['jawaban'] ?? '';
  $rag = isset($_POST['ragu']) ? 1 : 0;

  if ($sid>0) {
    if (in_array($jaw, ['a','b','c','d'])) $answers[$sid] = $jaw; else unset($answers[$sid]);
    $flags[$sid] = $rag ? 1 : 0;
  }

  $go = isset($_POST['goq']) ? (int)$_POST['goq'] : 1;
  if ($go<1) $go=1; if ($go>$total) $go=$total;

  header("Location: ujian.php?mapel_id=$mapel_id&q=$go"); exit;
}

// hitung nomor aktif
$q = isset($_GET['q']) ? (int)$_GET['q'] : 1;
if ($q<1) $q=1; if ($q>$total) $q=$total;
$aktif = $soals[$q-1];
$aktif_id = (int)$aktif['id'];

// util status button navigator
function statusBtn($sid, $answers, $flags) {
  if (!empty($flags[$sid])) return 'warning';      // ragu -> kuning
  if (!empty($answers[$sid])) return 'success';    // sudah dijawab -> hijau
  return 'outline-secondary';                      // kosong -> putih
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Ujian - <?= htmlspecialchars($mapelRow['nama_mapel']) ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .number-grid{gap:.5rem; flex-wrap:wrap}
    .sticky-topbar{position:sticky; top:0; z-index:1020; background:#fff; border-bottom:1px solid #e9ecef}
  </style>
</head>
<body>
<nav class="navbar bg-body-tertiary sticky-topbar">
  <div class="container">
    <a class="navbar-brand" href="list_mapel.php"><?= htmlspecialchars($mapelRow['nama_mapel']) ?></a>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="badge bg-dark" id="timer">00:00</span>
      </div>
  </div>
</nav>

<div class="container py-3">
  <!-- Navigator nomor -->
  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <div class="d-flex number-grid">
        <?php for($i=1;$i<=$total;$i++):
          $sid=(int)$soals[$i-1]['id'];
          $style = statusBtn($sid,$answers,$flags); ?>
          <button
            type="button"
            class="btn btn-<?= $style ?> btn-sm <?= $i===$q?'border border-2':'' ?>"
            onclick="goToQuestion(<?= $i ?>)"><?= $i ?></button>
        <?php endfor; ?>
      </div>
    </div>
  </div>

  <!-- Soal aktif -->
  <div class="card shadow-sm">
    <div class="card-body">
      <form method="post" id="formSoal">
        <input type="hidden" name="save_current" value="1">
        <input type="hidden" name="soal_id" value="<?= $aktif_id ?>">
        <input type="hidden" id="goq" name="goq" value="<?= $q ?>">

        <p class="mb-2"><strong><?= $q ?>.</strong> <?= htmlspecialchars($aktif['pertanyaan']) ?></p>
        <?php foreach(['a','b','c','d'] as $opt): ?>
          <div class="form-check">
            <input class="form-check-input" type="radio" id="opt<?= $opt ?>"
                   name="jawaban" value="<?= $opt ?>"
                   <?= (isset($answers[$aktif_id]) && $answers[$aktif_id]===$opt)?'checked':'' ?>>
            <label class="form-check-label" for="opt<?= $opt ?>">
              <?= htmlspecialchars($aktif['opsi_'.$opt]) ?>
            </label>
          </div>
        <?php endforeach; ?>

        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" id="ragu" name="ragu" value="1"
                 <?= !empty($flags[$aktif_id])?'checked':'' ?>>
          <label class="form-check-label" for="ragu">Tandai ragu-ragu</label>
        </div>

        <div class="d-flex gap-2 mt-3">
          <button type="button" class="btn btn-secondary" onclick="setGoAndSubmit(<?= max(1,$q-1) ?>)">Sebelumnya</button>
          <button type="button" class="btn btn-secondary" onclick="setGoAndSubmit(<?= min($total,$q+1) ?>)">Berikutnya</button>
          <button class="btn btn-primary">Simpan</button>
          <a class="btn btn-success ms-auto" href="submit_ujian.php?mapel_id=<?= $mapel_id ?>"
             onclick="return confirm('Kumpulkan sekarang?')">Kumpulkan</a>
        </div>
      </form>
    </div>
  </div>
</div>

<form id="autosubmit" method="post" action="submit_ujian.php" class="d-none">
  <input type="hidden" name="mapel_id" value="<?= $mapel_id ?>">
  <input type="hidden" name="force_submit" value="1">
</form>

<script>
  // Timer client-side (sinkron dengan server)
  let remain = <?= (int)$remain ?>; // detik
  const el = document.getElementById('timer');
  function tick(){
    if (remain <= 0) {
      document.getElementById('autosubmit').submit();
      return;
    }
    const h = Math.floor(remain/3600);
    const m = Math.floor((remain%3600)/60);
    const s = remain%60;
    el.textContent = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
    remain--;
    setTimeout(tick, 1000);
  }
  tick();

  // Helper: set target nomor & submit (auto-save)
  function setGoAndSubmit(nomor){
    document.getElementById('goq').value = nomor;
    document.getElementById('formSoal').submit();
  }
  function goToQuestion(nomor){
    setGoAndSubmit(nomor);
  }

  // Auto-save saat pilih jawaban / toggle ragu
  const form = document.getElementById('formSoal');
  document.querySelectorAll('input[name="jawaban"]').forEach(r => {
    r.addEventListener('change', () => { document.getElementById('goq').value = <?= $q ?>; form.submit(); });
  });
  document.getElementById('ragu').addEventListener('change', () => {
    document.getElementById('goq').value = <?= $q ?>; form.submit();
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
