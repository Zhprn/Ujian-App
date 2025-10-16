const db = require('../config/db.config');
const jwt = require('jsonwebtoken');
const md5 = require('md5');

const login = async (req, res) => {
  const { username, password } = req.body;

  try {
    const hashedPassword = md5(password);

    const [rows] = await db.execute('SELECT * FROM users WHERE username = ? AND password = ?', [username, hashedPassword]);
    const user = rows[0];

    if (!user) {
      return res.status(401).json({ success: false, message: 'Username atau password salah.' });
    }

    const token = jwt.sign({ id: user.id, username: user.username, role: user.role }, 'YOUR_SECRET_KEY', { expiresIn: '1h' });

    res.status(200).json({
      success: true,
      message: 'Login berhasil.',
      data: {
        id: user.id,
        nama: user.nama,
        nisn: user.nisn,
        kelas: user.kelas,
        token: token,
        role: user.role
      }
    });

  } catch (error) {
    res.status(500).json({ success: false, message: 'Terjadi kesalahan server.', error: error.message });
  }
};

module.exports = {
  login
};