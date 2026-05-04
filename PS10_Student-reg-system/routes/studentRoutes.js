const express = require('express');
const router = express.Router();
const db = require('../db');

// INSERT student
router.post('/', (req, res) => {
    const { name, email, course } = req.body;

    const sql = 'INSERT INTO students (name, email, course) VALUES (?, ?, ?)';

    db.query(sql, [name, email, course], (err, result) => {
        if (err) {
            return res.status(500).send(err);
        }
        res.send('Student added successfully');
    });
});

// GET all students
router.get('/', (req, res) => {
    const sql = 'SELECT * FROM students';

    db.query(sql, (err, results) => {
        if (err) {
            return res.status(500).send(err);
        }
        res.json(results);
    });
});

module.exports = router;