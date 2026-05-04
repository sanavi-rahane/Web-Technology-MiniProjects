package com.example.security.controller;

import com.example.security.model.User;
import com.example.security.repository.UserRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/auth")
public class AuthController {

    @Autowired private UserRepository userRepository;
    @Autowired private PasswordEncoder passwordEncoder;

    // Task 2: Store encrypted password
    @PostMapping("/register")
    public String register(@RequestBody User user) {
        // Password ko encrypt karna
        user.setPassword(passwordEncoder.encode(user.getPassword()));
        userRepository.save(user);
        return "User registered successfully with encrypted password!";
    }

    // Task 3 & 4: Authenticate and Verify password during login
    @PostMapping("/login")
    public String login(@RequestBody User loginRequest) {
        User user = userRepository.findByUsername(loginRequest.getUsername());

        if (user != null) {
            // Task 4: BCrypt's matches method matches plain text with hashed password
            if (passwordEncoder.matches(loginRequest.getPassword(), user.getPassword())) {
                return "Authentication Successful! ✅"; // Task 5
            }
        }
        return "Authentication Failed! ❌ Invalid credentials."; // Task 5
    }
}