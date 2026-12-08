package com.example.product.dto;

import io.swagger.v3.oas.annotations.media.Schema;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Positive;

/**
 * Corps de requête pour créer / remplacer un produit (étape 5 : "schémas JSON générés à partir des DTO").
 * Correspond au schéma ProductInput des API Express et Laravel.
 */
@Schema(name = "ProductInput", description = "Données nécessaires pour créer un produit")
public class ProductDto {

    @NotBlank(message = "name est obligatoire")
    @Schema(description = "Nom du produit", example = "Clavier mécanique", requiredMode = Schema.RequiredMode.REQUIRED)
    private String name;

    @NotNull(message = "price est obligatoire")
    @Positive(message = "price doit être strictement positif")
    @Schema(description = "Prix en euros", example = "79.99", requiredMode = Schema.RequiredMode.REQUIRED)
    private Double price;

    public ProductDto() {
    }

    public ProductDto(String name, Double price) {
        this.name = name;
        this.price = price;
    }

    public String getName() {
        return name;
    }

    public void setName(String name) {
        this.name = name;
    }

    public Double getPrice() {
        return price;
    }

    public void setPrice(Double price) {
        this.price = price;
    }
}
