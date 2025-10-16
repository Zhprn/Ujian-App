const jwt = require('jsonwebtoken');

const verifyToken = (req, res, next) => {
  const authHeader = req.headers['authorization'];
  const token = authHeader && authHeader.split(' ')[1];

  if (!token) {
    return res.status(401).json({ success: false, message: 'Akses ditolak. Token tidak ditemukan.' });
  }

  try {
    const decoded = jwt.verify(token, 'AOKDAW9123KASD');
    req.user = decoded;
    next();
  } catch (error) {
    res.status(403).json({ success: false, message: 'Token tidak valid.' });
  }
};

module.exports = verifyToken;