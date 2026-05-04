package com.example.demo.controller;

import com.example.demo.model.Product;
import com.example.demo.repository.ProductRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/products")
public class ProductController {

    @Autowired
    private ProductRepository repository;

    // Task 6: Perform basic CRUD operations
    
    @GetMapping
    public List<Product> getAll() {
        return repository.findAll();
    }

    @PostMapping
    public Product create(@RequestBody Product product) {
        return repository.save(product);
    }

    @PutMapping("/{id}")
    public Product update(@PathVariable String id, @RequestBody Product details) {
        return repository.findById(id).map(p -> {
            p.setName(details.getName());
            p.setPrice(details.getPrice());
            p.setQuantity(details.getQuantity());
            return repository.save(p);
        }).orElse(null);
    }

    @DeleteMapping("/{id}")
    public String delete(@PathVariable String id) {
        repository.deleteById(id);
        return "Product deleted!";
    }
}