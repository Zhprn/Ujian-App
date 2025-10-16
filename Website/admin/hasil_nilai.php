<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require '../config/db.php';

// Ambil parameter filter
$search = $_GET['search'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';

// Query dengan filter
$query = "SELECT nilai.*, users.username, mapel.nama
          FROM nilai
          LEFT JOIN users ON nilai.user_id = users.id
          LEFT JOIN mapel ON nilai.mapel_id = mapel.id
          WHERE 1=1";

$params = [];
$types = "";

// Filter search nama siswa
if($search !== ''){
    $query .= " AND users.username LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

// Filter tanggal tunggal
if($tanggal !== ''){
    $query .= " AND DATE(nilai.tanggal) = ?";
    $params[] = $tanggal;
    $types .= "s";
}

$query .= " ORDER BY nilai.tanggal DESC";

// Prepare statement
$stmt = $conn->prepare($query);
if(count($params) > 0){
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Nilai Siswa</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; }
.navbar { background: linear-gradient(90deg, #2563eb, #1d4ed8); box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.navbar-brand { font-weight: 600; font-size: 1.2rem; color:white; }
.navbar .btn-logout { font-size: 0.85rem; padding: 6px 12px; border-radius:6px; }
.table-container { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 20px; overflow-x: auto; margin-top:20px; }
table { width: 100%; border-collapse: collapse; font-size: 14px; color: #495057; min-width: 700px; }
table thead th { background-color: #f1f3f5; color: #6c757d; font-weight: 600; padding: 12px 15px; text-align: left; }
table tbody tr { background-color: #fff; transition: background-color 0.3s; }
table tbody tr:nth-child(even) { background-color: #f8f9fa; }
table tbody tr:hover { background-color: #e9ecef; }
td, th { padding: 12px 15px; }
.actions-btn { padding: 4px 10px; font-size: 12px; border-radius: 4px; border: 1px solid #6c757d; background-color: white; cursor: pointer; }
.actions-dropdown { position: absolute; top: 100%; right: 0; background-color: white; box-shadow: 0 2px 8px rgba(0,0,0,0.15); border-radius: 6px; margin-top: 4px; list-style: none; padding: 0; min-width: 100px; z-index: 1000; }
.actions-dropdown li button { width: 100%; padding: 6px 12px; text-align: left; background: none; border: none; cursor: pointer; }
.actions-dropdown li button.delete { color: red; }
.filter-container { margin-bottom: 16px; display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
.filter-container input { padding: 8px 12px; border-radius: 6px; border: 1px solid #ced4da; min-width: 180px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">📊 Admin Panel</a>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="text-white small">👋 Halo, <?= htmlspecialchars($_SESSION['nama']) ?></span>
            <a href="../logout.php" class="btn btn-danger btn-logout">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <h2 class="mb-3">📊 Hasil Nilai Siswa</h2>

    <!-- Filter & Search -->
    <form method="GET" class="filter-container">
        <input type="text" name="search" placeholder="Cari nama siswa..." value="<?= htmlspecialchars($search) ?>">
        <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>">
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        <a href="hasil_nilai.php" class="btn btn-secondary btn-sm">Reset</a>
    </form>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Mata Pelajaran</th>
                    <th>Nilai</th>
                    <th>Tanggal</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if ($result->num_rows === 0) {
                    echo '<tr><td colspan="6" style="text-align:center;">Tidak ada data.</td></tr>';
                } else {
                    while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $no ?></td>
                    <td style="font-weight:600;"><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td style="color:#0d6efd;font-weight:600;"><?= htmlspecialchars($row['skor']) ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                    <td style="text-align:center; position:relative;">
                        <div style="position:relative; display:inline-block;">
                            <button class="actions-btn" onclick="toggleDropdown(<?= $row['id'] ?>)">Actions ▼</button>
                            <ul class="actions-dropdown" id="dropdown-<?= $row['id'] ?>" style="display:none;">
                                <li><button onclick="editNilai(<?= $row['id'] ?>)">Edit</button></li>
                                <li><button class="delete" onclick="deleteNilai(<?= $row['id'] ?>)">Delete</button></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php $no++; endwhile; } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleDropdown(id) {
    const dropdown = document.getElementById('dropdown-' + id);
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}
function editNilai(id) { alert('Edit nilai ID ' + id); }
function deleteNilai(id) { if(confirm('Hapus nilai ID ' + id + '?')) alert('Deleted!'); }
</script>

</body>
</html>