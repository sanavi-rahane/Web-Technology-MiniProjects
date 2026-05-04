package com.example.demo.repository;

import com.example.demo.model.Product;
import org.springframework.data.mongodb.repository.MongoRepository;

// Task 3: Create MongoRepository interface
public interface ProductRepository extends MongoRepository<Product, String> {
}