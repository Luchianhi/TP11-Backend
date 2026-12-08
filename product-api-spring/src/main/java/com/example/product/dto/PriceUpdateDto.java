package com.example.product.dto;

import io.swagger.v3.oas.annotations.media.Schema;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Positive;

/** Corps de PATCH /api/products/{id}/price (exercice 1 de l'étape 21). */
@Schema(name = "PriceUpdate", description = "Nouveau prix du produit")
public class PriceUpdateDto {

    @NotNull(message = "price est obligatoire")
    @Positive(message = "price doit être strictement positif")
    @Schema(description = "Nouveau prix en euros", example = "69.99", requiredMode = Schema.RequiredMode.REQUIRED)
    private Double price;

    public Double getPrice() {
        return price;
    }

    public void setPrice(Double price) {
        this.price = price;
    }
}
