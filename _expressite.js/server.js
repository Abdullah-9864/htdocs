const express = require('express');
const session = require('express-session');
const db = require('./db');

const app = express();
const path = require('path');
app.set('views', path.join(__dirname, 'views'));

// middleware
app.use(express.urlencoded({ extended: true }));
app.use(session({
    secret: 'secret123',
    resave: false,
    saveUninitialized: false
}));

// set view engine
app.set('view engine', 'ejs');

// ─── ROUTES ───

// home page
app.get('/', (req, res) => {
    res.render('index', { username: req.session.username });
});

// login page
app.get('/login', (req, res) => {
    res.render('login', { error: null });
});

// login form submission
app.post('/login', (req, res) => {
    const { username, password } = req.body;

    db.query(
        'SELECT * FROM users WHERE username = ? AND password = ?',
        [username, password],
        (err, results) => {
            if(results.length > 0) {
                req.session.username = username;
                res.redirect('/dashboard');
            } else {
                res.render('login', { error: 'Wrong username or password!' });
            }
        }
    );
});

// dashboard
app.get('/dashboard', (req, res) => {
    if(!req.session.username) {
        return res.redirect('/login');
    }
    db.query('SELECT * FROM users', (err, results) => {
        res.render('dashboard', {
            username: req.session.username,
            users: results
        });
    });
});

// logout
app.get('/logout', (req, res) => {
    req.session.destroy();
    res.redirect('/');
});

// start server
app.listen(3000, () => {
    console.log('Server running on http://localhost:3000');
});