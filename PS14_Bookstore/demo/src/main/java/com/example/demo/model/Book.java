package com.example.demo.model;
import jakarta.persistence.*;

@Entity
@Table(name="books")
public class Book {
    @Id @GeneratedValue(strategy = GenerationType.IDENTITY)
    public Long id;
    public String title;
    public String author;
    public Double price;
}