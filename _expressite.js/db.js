const mysql = require('mysql2');

const conn = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'minisite',
    port: 3307
});

conn.connect((err) => {
    if(err) {
        console.log('Database connection failed:', err);
        return;
    }
    console.log('Database connected!');
});

module.exports = conn;