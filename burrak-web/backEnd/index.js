const express = require('express');
const db = require('./db');

const app = express();
const PORT = 3000;

app.get('/', (req, res) => {
  res.send('Burrak backend is alive');
});

app.get('/test-db', async (req, res) => {
  try {
    const [rows] = await db.query('SHOW TABLES');
    res.json(rows);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

app.get('/add-test-user', async (req, res) => {
  try {
    await db.query(
      'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)',
      ['Test User', 'test@example.com', 'fakehash123']
    );
    res.send('User added!');
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

app.listen(PORT, () => {
  console.log(`Server running on http://localhost:${PORT}`);
});     