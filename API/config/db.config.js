const mysql = require('mysql2/promise');

const db = mysql.createPool({
  host: 'localhost',
  user: 'root',
  password: '',
  database: 'zhafran_xiipplg1_ujianonline'
});

module.exports = db;