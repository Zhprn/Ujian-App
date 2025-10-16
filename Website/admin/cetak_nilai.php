<?php
require_once '../vendor/tecnickcom/tcpdf/tcpdf.php';
require '../config/db.php';

// Ambil data nilai
$query = "
    SELECT nilai.*, users.username, mapel.nama
    FROM nilai 
    LEFT JOIN users ON nilai.user_id = users.id
    LEFT JOIN mapel ON nilai.mapel_id = mapel.id
";
$result = $conn->query($query);

// Buat class PDF custom
class MYPDF extends TCPDF {
    public function Header() {
        if (file_exists('../assets/logo.png')) {
            $this->Image('../assets/logo.png', 15, 8, 20);
        }
        $this->SetFont('helvetica', 'B', 16);
        $this->Cell(0, 15, 'LAPORAN NILAI SISWA', 0, false, 'C');
        $this->Ln(10);
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 0, 'SMKN 2 Padang', 0, false, 'C');
        $this->Ln(10);
    }
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C');
    }
}

$pdf = new MYPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('SMKN 2 Padang');
$pdf->SetTitle('Laporan Nilai Siswa');
$pdf->SetSubject('Laporan Nilai');
$pdf->SetMargins(15, 30, 15);
$pdf->SetAutoPageBreak(TRUE, 20);
$pdf->AddPage();

$tbl = '<table border="1" cellpadding="6">
    <thead>
        <tr style="background-color:#4B6584;color:white;text-align:center;">
            <th width="10%">No</th>
            <th width="35%">Nama Siswa</th>
            <th width="30%">Mata Pelajaran</th>
            <th width="10%">Nilai</th>
            <th width="15%">Tanggal</th>
        </tr>
    </thead>
    <tbody>';

$no = 1;
while ($row = $result->fetch_assoc()) {
    $tbl .= '<tr>
        <td align="center">' . $no++ . '</td>
        <td>' . htmlspecialchars($row['username']) . '</td>
        <td>' . htmlspecialchars($row['nama']) . '</td>
        <td align="center">' . htmlspecialchars($row['skor']) . '</td>
        <td align="center">' . date('d-m-Y', strtotime($row['tanggal'])) . '</td>
    </tr>';
}

$tbl .= '</tbody></table>';

$pdf->writeHTML($tbl, true, false, false, false, '');
$pdf->Output('laporan_nilai.pdf', 'I');
