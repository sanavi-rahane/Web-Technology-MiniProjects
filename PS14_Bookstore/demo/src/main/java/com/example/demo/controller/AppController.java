package com.example.demo.controller;

import com.example.demo.model.Book;
import com.example.demo.model.User;
import com.example.demo.repository.BookRepository;
import com.example.demo.repository.UserRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.*;

@Controller
public class AppController {
    @Autowired private BookRepository bookRepo;
    @Autowired private UserRepository userRepo;

    @GetMapping("/") public String home() { return "index"; }
    @GetMapping("/login") public String loginPage() { return "login"; }
    @GetMapping("/register") public String registerPage() { return "register"; }

    @PostMapping("/register")
    public String registerUser(User user) {
        userRepo.save(user);
        return "redirect:/login";
    }

    @GetMapping("/catalog")
    public String catalog(Model model) {
        model.addAttribute("books", bookRepo.findAll());
        return "catalog";
    }
}