package com.example.demo.controller;
import com.example.demo.model.Order;
import com.example.demo.repository.OrderRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.web.bind.annotation.*;
import java.util.List;

@RestController
@RequestMapping("/api/orders")
public class OrderController {
    @Autowired private OrderRepository orderRepo;

    // 1. Create (POST)
    @PostMapping 
    public Order create(@RequestBody Order o) { return orderRepo.save(o); }

    // 2. View All (GET)
    @GetMapping 
    public List<Order> getAll() { return orderRepo.findAll(); }

    // 3. Update (PUT)
    @PutMapping("/{id}")
    public Order update(@PathVariable Long id, @RequestBody Order details) {
        Order o = orderRepo.findById(id).orElseThrow();
        o.setProductName(details.getProductName());
        o.setQuantity(details.getQuantity());
        o.setPrice(details.getPrice());
        return orderRepo.save(o);
    }
    
    // 4. Delete (DELETE)
    @DeleteMapping("/{id}")
    public String delete(@PathVariable Long id) {
        orderRepo.deleteById(id);
        return "Deleted ID: " + id;
    }
}


// CREATE DATABASE order_db;
// USE order_db;

// CREATE TABLE customer_orders (
//     id BIGINT AUTO_INCREMENT PRIMARY KEY,
//     product_name VARCHAR(255),
//     quantity INT,
//     price DOUBLE
// );





// Postman mein Test kaise karein? (Quick Guide)
// POST (Create):

// URL: http://localhost:8080/api/orders

// Body -> raw -> JSON select karein.

// Data: {"productName": "Keyboard", "quantity": 5, "price": 1200.0}

// GET (View):

// URL: http://localhost:8080/api/orders

// Sirf Send button dabayein, saare orders ki list mil jayegi.

// PUT (Update):

// URL: http://localhost:8080/api/orders/1 (ID dhyan se check karein).

// Body mein naya data bhejein.

// DELETE:

// URL: http://localhost:8080/api/orders/1