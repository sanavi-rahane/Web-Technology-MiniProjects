package com.example.demo.model;
import jakarta.persistence.*;

@Entity
@Table(name="users")
public class User {
    @Id @GeneratedValue(strategy = GenerationType.IDENTITY)
    public Long id;
    public String username;
    public String password;
}



// mysql -u root -p
// CREATE DATABASE bookstore_db;
// USE bookstore_db;

// -- Books table mein sample data daal dein taaki catalog khali na dikhe
// CREATE TABLE books (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     title VARCHAR(255),
//     author VARCHAR(255),
//     price DOUBLE
// );

// INSERT INTO books (title, author, price) VALUES ('Java Programming', 'Herbert Schildt', 500.0);
// INSERT INTO books (title, author, price) VALUES ('Spring Boot Pro', 'Craig Walls', 750.0);