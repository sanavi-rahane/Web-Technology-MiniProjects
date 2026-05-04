package com.example.inventory.controller;
import com.example.inventory.model.Product;
import com.example.inventory.repository.ProductRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.web.bind.annotation.*;
import java.util.List;

@RestController
@RequestMapping("/api/products")
public class ProductController {
    @Autowired
    private ProductRepository repository;

    @PostMapping
    public Product addProduct(@RequestBody Product product) {
        return repository.save(product);
    }

    @GetMapping
    public List<Product> getAll() {
        return repository.findAll();
    }

    @PutMapping("/{id}")
    public Product update(@PathVariable String id, @RequestBody Product details) {
        Product p = repository.findById(id).orElseThrow();
        p.setName(details.getName());
        p.setPrice(details.getPrice());
        p.setStock(details.getStock());
        return repository.save(p);
    }

    @DeleteMapping("/{id}")
    public String delete(@PathVariable String id) {
        repository.deleteById(id);
        return "Product deleted: " + id;
    }
}


// Operation,Method,URL,Request Body (JSON),Description
// Create,POST,http://localhost:8080/api/products,"{""name"": ""..."", ""price"": 0.0, ""stock"": 0}",Naya product database mein add karne ke liye.
// Read All,GET,http://localhost:8080/api/products,None,Saare available products ki list dekhne ke liye.
// Update,PUT,http://localhost:8080/api/products/{id},"{""name"": ""..."", ""price"": 0.0, ""stock"": 0}",Kisi specific product ki details ID ke through badalne ke liye.
// Delete,DELETE,http://localhost:8080/api/products/{id},None,ID use karke product ko database se permanent remove karne ke liye.