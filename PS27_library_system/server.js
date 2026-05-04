const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');

const app = express();
app.use(express.json());
app.use(cors());

// MySQL Connection
const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '@sdr2005#sanaviot7', // Apna password check kar lena
    database: 'library_db'
});

db.connect(err => {
    if (err) throw err;
    console.log("MySQL Connected!");
});

// 1. Add Book (POST)
app.post('/add-book', (req, res) => {
    const { title, author, year } = req.body;
    const sql = "INSERT INTO books (title, author, year) VALUES (?, ?, ?)";
    db.query(sql, [title, author, year], (err, result) => {
        if (err) return res.status(500).send(err);
        res.send("Book added successfully!");
    });
});

// 2. View All Books (GET)
app.get('/books', (req, res) => {
    db.query("SELECT * FROM books", (err, results) => {
        if (err) return res.status(500).send(err);
        res.json(results);
    });
});

app.listen(3000, () => console.log("Server running on port 3000"));