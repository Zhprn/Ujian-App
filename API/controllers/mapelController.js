const db = require('../config/db.config');

const getMapelList = async (req, res) => {
  try {
    const [rows] = await db.execute('SELECT id, nama_mapel, durasi, jadwal_mulai, jadwal_selesai FROM mapel');
    res.status(200).json({ success: true, message: 'Data mata pelajaran berhasil ditemukan.', data: rows });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Terjadi kesalahan server.', error: error.message });
  }
};

const getMapelDetail = async (req, res) => {
  const { id } = req.params;
  try {
    const [rows] = await db.execute('SELECT id, nama_mapel, durasi, token FROM mapel WHERE id = ?', [id]);
    const mapel = rows[0];

    if (!mapel) {
      return res.status(404).json({ success: false, message: 'Mata pelajaran tidak ditemukan.' });
    }

    res.status(200).json({ success: true, message: 'Detail mata pelajaran berhasil ditemukan.', data: mapel });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Terjadi kesalahan server.', error: error.message });
  }
};

const startUjian = async (req, res) => {
  const { mapel_id, token } = req.body;
  try {
    const [mapelRows] = await db.execute('SELECT token FROM mapel WHERE id = ?', [mapel_id]);
    const mapel = mapelRows[0];

    if (!mapel || mapel.token !== token) {
      return res.status(401).json({ success: false, message: 'Token tidak valid atau salah.' });
    }

    const [soalRows] = await db.execute('SELECT id, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d FROM soal WHERE mapel_id = ? ORDER BY RAND()', [mapel_id]);

    res.status(200).json({ success: true, message: 'Ujian berhasil dimulai. Soal berhasil dimuat.', data: soalRows });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Terjadi kesalahan server.', error: error.message });
  }
};

const submitUjian = async (req, res) => {
  const { siswa_id, mapel_id, jawaban } = req.body;

  if (!jawaban || !Array.isArray(jawaban) || jawaban.length === 0) {
    return res.status(400).json({ success: false, message: 'Data jawaban tidak valid.' });
  }

  try {
    const [soalRows] = await db.execute('SELECT id, jawaban FROM soal WHERE mapel_id = ?', [mapel_id]);
    const jawabanBenar = {};
    soalRows.forEach(soal => {
      jawabanBenar[soal.id] = soal.jawaban;
    });

    let benar = 0;
    let salah = 0;
    let kosong = 0;

    jawaban.forEach(jawab => {
      if (!jawab.jawaban_siswa) {
        kosong++;
      } else if (jawab.jawaban_siswa.toLowerCase() === jawabanBenar[jawab.soal_id]) {
        benar++;
      } else {
        salah++;
      }
    });

    // Hitung skor berdasarkan jumlah jawaban benar
    const totalSoal = soalRows.length;
    const skor = (benar / totalSoal) * 100;

    // Simpan nilai ke tabel 'nilai'
    await db.execute(
      'INSERT INTO nilai (siswa_id, mapel_id, skor, benar, salah, kosong) VALUES (?, ?, ?, ?, ?, ?)',
      [siswa_id, mapel_id, skor.toFixed(2), benar, salah, kosong]
    );

    res.status(200).json({
      success: true,
      message: 'Ujian berhasil diselesaikan.',
      data: {
        skor: parseFloat(skor.toFixed(2)),
        benar,
        salah,
        kosong
      }
    });

  } catch (error) {
    res.status(500).json({ success: false, message: 'Terjadi kesalahan server.', error: error.message });
  }
};

module.exports = {
  getMapelList,
  getMapelDetail,
  startUjian,
  submitUjian
};