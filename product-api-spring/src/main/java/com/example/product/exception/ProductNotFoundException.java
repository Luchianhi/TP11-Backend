package com.example.product.exception;

/** Levée quand un produit n'existe pas : traduite en 404 par ApiExceptionHandler. */
public class ProductNotFoundException extends RuntimeException {

    public ProductNotFoundException(Long id) {
        super("Produit " + id + " introuvable");
    }
}
