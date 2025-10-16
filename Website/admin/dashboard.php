<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php"); exit;
}
require_once "../config/db.php";

// Ambil jumlah Mapel
$jumlah_mapel = $conn->query("SELECT COUNT(*) AS total FROM mapel")->fetch_assoc()['total'] ?? 0;

// Ambil jumlah Siswa
$jumlah_siswa = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='siswa'")->fetch_assoc()['total'] ?? 0;

// Ambil jumlah Soal
$jumlah_soal = $conn->query("SELECT COUNT(*) AS total FROM soal")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - Ujian Online</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom Modern Style -->
  <style>
    body {
      background-color: #f5f7fa;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .navbar {
      background: linear-gradient(90deg, #2563eb, #1d4ed8);
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .navbar-brand {
      font-weight: 600;
      font-size: 1.3rem;
    }
    .stat-card {
      border: none;
      border-radius: 16px;
      background: white;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      transition: transform 0.2s ease-in-out;
    }
    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .stat-icon {
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: white;
      border-radius: 12px;
      margin-bottom: 10px;
    }
    .bg-blue { background: linear-gradient(135deg, #2563eb, #1e40af); }
    .bg-green { background: linear-gradient(135deg, #16a34a, #15803d); }
    .bg-purple { background: linear-gradient(135deg, #7c3aed, #5b21b6); }
    .menu-card {
      border: none;
      border-radius: 16px;
      background: white;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      transition: all 0.2s ease-in-out;
    }
    .menu-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .btn-primary {
      background-color: #2563eb;
      border: none;
      border-radius: 10px;
      font-weight: 500;
    }
    .btn-primary:hover {
      background-color: #1d4ed8;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-dark">
  <div class="container">
    <span class="navbar-brand">📊 Admin Panel</span>
    <div class="d-flex align-items-center gap-3">
      <span class="text-light small">👋 Halo</span>
      <a href="../logout.php" class="btn btn-danger btn-sm px-3" style="border-radius:10px;">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <h2 class="mb-4 fw-bold">Dashboard</h2>

  <!-- Statistik -->
  <div class="row g-4 mb-4">
    <div class="col-md-4 col-sm-6">
      <div class="stat-card">
        <div class="stat-icon bg-blue">📚</div>
        <h6 class="text-muted">Jumlah Mapel</h6>
        <h3 class="fw-bold"><?= $jumlah_mapel ?></h3>
      </div>
    </div>
    <div class="col-md-4 col-sm-6">
      <div class="stat-card">
        <div class="stat-icon bg-green">👨‍🎓</div>
        <h6 class="text-muted">Jumlah Siswa</h6>
        <h3 class="fw-bold"><?= $jumlah_siswa ?></h3>
      </div>
    </div>
    <div class="col-md-4 col-sm-6">
      <div class="stat-card">
        <div class="stat-icon bg-purple">📝</div>
        <h6 class="text-muted">Jumlah Soal</h6>
        <h3 class="fw-bold"><?= $jumlah_soal ?></h3>
      </div>
    </div>
  </div>

  <!-- Menu -->
  <div class="row g-4">
    <div class="col-md-3 col-sm-6">
      <div class="menu-card h-100">
        <h5>📚 Kelola Mapel</h5>
        <p class="text-muted">Tambah, ubah, dan hapus mapel.</p>
        <a href="manage_mapel.php" class="btn btn-primary w-100">Buka</a>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="menu-card h-100">
        <h5>📝 Kelola Soal</h5>
        <p class="text-muted">Tambah, ubah, dan hapus bank soal.</p>
        <a href="manage_soal.php" class="btn btn-primary w-100">Buka</a>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="menu-card h-100">
        <h5>👨‍🎓 Kelola Siswa</h5>
        <p class="text-muted">Tambah, ubah, dan hapus akun siswa.</p>
        <a href="manage_siswa.php" class="btn btn-primary w-100">Buka</a>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="menu-card h-100">
        <h5>📈 Hasil Nilai</h5>
        <p class="text-muted">Lihat riwayat nilai siswa.</p>
        <a href="hasil_nilai.php" class="btn btn-primary w-100">Buka</a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
