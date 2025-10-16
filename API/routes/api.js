const express = require('express');
const router = express.Router();
const authController = require('../controllers/authController');
const mapelController = require('../controllers/mapelController');

// Semua rute sekarang bersifat publik
router.post('/login', authController.login);
router.get('/mapel', mapelController.getMapelList);
router.get('/mapel/:id', mapelController.getMapelDetail);
router.post('/ujian/start', mapelController.startUjian);
router.post('/ujian/submit', mapelController.submitUjian);

module.exports = router;