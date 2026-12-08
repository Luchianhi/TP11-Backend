package com.example.product.config;

import com.example.product.model.Product;
import com.example.product.repository.ProductRepository;
import org.springframework.boot.CommandLineRunner;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;

import java.util.List;

/**
 * Insère trois produits si la table est vide, pour que GET /api/products renvoie
 * une liste non vide (test Postman "Array not empty", test MockMvc "$[0].id").
 */
@Configuration
public class DataInitializer {

    @Bean
    CommandLineRunner seedProducts(ProductRepository repo) {
        return args -> {
            if (repo.count() == 0) {
                repo.saveAll(List.of(
                        new Product("Souris sans fil", 29.90),
                        new Product("Écran 27 pouces", 249.00),
                        new Product("Casque audio", 89.50)));
            }
        };
    }
}
