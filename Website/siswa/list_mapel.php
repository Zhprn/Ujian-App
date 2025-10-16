<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$siswa_id = $_SESSION['id'];
$mapel = mysqli_query($conn, "SELECT * FROM mapel ORDER BY nama_mapel ASC");

/* Helper fungsi untuk format durasi menit ke jam:menit */
function formatDurasi($menit) {
    $jam = floor($menit / 60);
    $sisaMenit = $menit % 60;
    if ($jam > 0) {
        return $jam . " jam " . $sisaMenit . " menit";
    }
    return $sisaMenit . " menit";
}

$now = date('Y-m-d H:i:s');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Pilih Mapel - Ujian Mapel</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: white;
      font-family: 'Segoe UI', sans-serif;
    }

    .navbar {
      background-color: #ffffff;
      border-bottom: 1px solid #d1d7e0;
      box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }
    .navbar .navbar-brand {
      display: flex;
      align-items: center;
      font-weight: 600;
      color: #2c3e50;
    }
    .navbar .navbar-brand img {
      height: 35px;
      margin-right: 8px;
    }
    .navbar a.btn {
      font-size: 0.85rem;
      padding: 6px 12px;
      color: #fff;
      background-color: #3a86ff;
      border-radius: 6px;
      transition: all 0.2s ease;
    }
    .navbar a.btn:hover {
      background-color: #265df2;
    }

    .header-section {
      text-align: center;
      padding: 45px 20px 30px;
      background: linear-gradient(135deg, #e0f2ff, #f7fbff);
      color: #2c3e50;
      border-radius: 0 0 20px 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .header-section img {
      width: 90px;
      height: auto;
      margin-bottom: 15px;
    }
    .header-section h4 {
      font-weight: 700;
      margin-bottom: 5px;
      color: #1e3a8a;
    }
    .header-section p {
      color: #4b5563;
      font-size: 1rem;
    }

    .card {
      border: none;
      border-radius: 12px;
      background: #ffffff;
      box-shadow: 0 3px 10px rgba(0,0,0,0.06);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.1);
    }
    .card-title {
      font-weight: 600;
      font-size: 1.05rem;
      color: #1e40af;
    }
    .card-body p {
      color: #6b7280;
      font-size: 0.9rem;
    }

    .btn-primary {
      background-color: #3a86ff;
      border: none;
      font-weight: 500;
      border-radius: 8px;
    }
    .btn-primary:hover {
      background-color: #265df2;
    }
    .btn-secondary {
      background-color: #9ca3af;
      border: none;
      font-weight: 500;
      border-radius: 8px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="../assets/SMK 2 Logo.png" alt="Logo">
      Ujian Online
    </a>
    <div class="ms-auto">
      <a class="btn btn-primary btn-sm" href="../logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="header-section">
  <img src="../assets/SMK 2 Logo.png" alt="Logo SMKN 2 Padang">
  <p>di Website Ujian Online SMKN 2 Padang</p>
</div>

<div class="container py-5">
  <h5 class="mb-4 fw-bold text-primary">📚 Pilih Mata Pelajaran</h5>
  <div class="row g-4">
    <?php while($m = mysqli_fetch_assoc($mapel)): ?>
      <?php
      $cek = mysqli_query($conn, "SELECT id FROM nilai WHERE siswa_id = '$siswa_id' AND mapel_id = '{$m['id']}' LIMIT 1");
      $sudah_dikerjakan = mysqli_num_rows($cek) > 0;

      $jadwal_mulai = $m['jadwal_mulai'];
      $jadwal_selesai = $m['jadwal_selesai'];

      $status = '';
      $btn = '';

      if ($sudah_dikerjakan) {
          $status = '<span class="text-success">✅ Sudah Dikerjakan</span>';
          $btn = '<button class="btn btn-secondary mt-auto" disabled>✅ Sudah Dikerjakan</button>';
      } elseif ($jadwal_mulai && $now < $jadwal_mulai) {
          $status = '<span class="text-warning">⏳ Ujian Belum Dimulai</span>';
          $btn = '<button class="btn btn-secondary mt-auto" disabled>⏳ Belum Dimulai</button>';
      } elseif ($jadwal_selesai && $now > $jadwal_selesai) {
          $status = '<span class="text-danger">❌ Waktu Ujian Telah Habis</span>';
          $btn = '<button class="btn btn-secondary mt-auto" disabled>❌ Waktu Habis</button>';
      } else {
          $status = '<span class="text-primary">🚀 Siap Dikerjakan</span>';
          $btn = '<button class="btn btn-primary mt-auto" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modalUjian"
                    data-id="'.$m['id'].'"
                    data-nama="'.htmlspecialchars($m['nama_mapel']).'"
                    data-durasi="'.formatDurasi((int)$m['durasi']).'"
                    data-token="'.htmlspecialchars($m['token']).'">
                    🚀 Mulai Ujian</button>';
      }
      ?>
      <div class="col-sm-6 col-lg-4">
        <div class="card h-100">
          <div class="card-body d-flex flex-column">
            <h6 class="card-title mb-2"><?= htmlspecialchars($m['nama_mapel']) ?></h6>
            <p><b>Durasi:</b> <?= formatDurasi((int)$m['durasi']) ?></p>
            <p><b>Mulai:</b> <?= $jadwal_mulai ? date('d/m/Y H:i', strtotime($jadwal_mulai)) : '-' ?></p>
            <p><b>Selesai:</b> <?= $jadwal_selesai ? date('d/m/Y H:i', strtotime($jadwal_selesai)) : '-' ?></p>
            <p><b>Status:</b> <?= $status ?></p>
            <?= $btn ?>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Modal Konfirmasi Ujian -->
<div class="modal fade" id="modalUjian" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Mulai Ujian</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><b>Nama Mapel:</b> <span id="modalNama"></span></p>
        <p><b>Durasi:</b> <span id="modalDurasi"></span></p>
        <p><b>Token:</b> <span class="text-primary fw-bold" id="modalToken"></span></p>
        <input type="hidden" id="modalMapelId">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" id="btnMulai" class="btn btn-primary">🚀 Mulai Ujian</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const modalUjian = document.getElementById('modalUjian');
modalUjian.addEventListener('show.bs.modal', event => {
  const button = event.relatedTarget;
  const id = button.getAttribute('data-id');
  const nama = button.getAttribute('data-nama');
  const durasi = button.getAttribute('data-durasi');
  const token = button.getAttribute('data-token');

  document.getElementById('modalNama').textContent = nama;
  document.getElementById('modalDurasi').textContent = durasi;
  document.getElementById('modalToken').textContent = token;
  document.getElementById('modalMapelId').value = id;
});

document.getElementById('btnMulai').addEventListener('click', () => {
  const idMapel = document.getElementById('modalMapelId').value;
  window.location.href = "ujian.php?mapel_id=" + idMapel;
});
</script>
</body>
</html>
