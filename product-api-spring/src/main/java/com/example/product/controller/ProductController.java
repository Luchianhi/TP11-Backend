package com.example.product.controller;

import com.example.product.dto.PriceUpdateDto;
import com.example.product.dto.ProductDto;
import com.example.product.exception.ProductNotFoundException;
import com.example.product.model.Product;
import com.example.product.repository.ProductRepository;
import io.swagger.v3.oas.annotations.Operation;
import io.swagger.v3.oas.annotations.Parameter;
import io.swagger.v3.oas.annotations.media.ArraySchema;
import io.swagger.v3.oas.annotations.media.Content;
import io.swagger.v3.oas.annotations.media.Schema;
import io.swagger.v3.oas.annotations.responses.ApiResponse;
import io.swagger.v3.oas.annotations.responses.ApiResponses;
import io.swagger.v3.oas.annotations.tags.Tag;
import jakarta.validation.Valid;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.DeleteMapping;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PatchMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import java.util.List;

/**
 * Contrôleur REST des produits.
 *  - Étape 2 : getAll() et create() (version de départ du lab).
 *  - Étape 5 : annotations @Operation / @ApiResponses sur chaque méthode, création à partir d'un DTO validé.
 *  - Étape 21 (exercice 1) : PATCH /api/products/{id}/price.
 */
@RestController
@RequestMapping("/api/products")
@Tag(name = "Products", description = "Gestion des produits")
public class ProductController {

    @Autowired
    private ProductRepository repo;

    @Operation(summary = "Récupérer tous les produits", description = "Retourne la liste complète des produits.")
    @ApiResponses({
            @ApiResponse(responseCode = "200", description = "Liste des produits",
                    content = @Content(array = @ArraySchema(schema = @Schema(implementation = Product.class))))
    })
    @GetMapping
    public List<Product> getAll() {
        return repo.findAll();
    }

    @Operation(summary = "Récupérer un produit", description = "Retourne le produit correspondant à l'identifiant.")
    @ApiResponses({
            @ApiResponse(responseCode = "200", description = "Produit trouvé",
                    content = @Content(schema = @Schema(implementation = Product.class))),
            @ApiResponse(responseCode = "404", description = "Produit introuvable", content = @Content)
    })
    @GetMapping("/{id}")
    public Product getById(@Parameter(description = "Identifiant du produit", example = "1") @PathVariable Long id) {
        return repo.findById(id).orElseThrow(() -> new ProductNotFoundException(id));
    }

    @Operation(summary = "Créer un produit", description = "Enregistre un nouveau produit dans la base.")
    @ApiResponses({
            @ApiResponse(responseCode = "201", description = "Produit créé",
                    content = @Content(schema = @Schema(implementation = Product.class))),
            @ApiResponse(responseCode = "400", description = "Requête invalide", content = @Content)
    })
    @PostMapping
    public ResponseEntity<Product> create(@Valid @RequestBody ProductDto dto) {
        Product saved = repo.save(new Product(dto.getName(), dto.getPrice()));
        return ResponseEntity.status(HttpStatus.CREATED).body(saved);
    }

    @Operation(summary = "Modifier un produit", description = "Remplace le nom et le prix d'un produit existant.")
    @ApiResponses({
            @ApiResponse(responseCode = "200", description = "Produit modifié",
                    content = @Content(schema = @Schema(implementation = Product.class))),
            @ApiResponse(responseCode = "400", description = "Requête invalide", content = @Content),
            @ApiResponse(responseCode = "404", description = "Produit introuvable", content = @Content)
    })
    @PutMapping("/{id}")
    public Product update(@PathVariable Long id, @Valid @RequestBody ProductDto dto) {
        Product product = repo.findById(id).orElseThrow(() -> new ProductNotFoundException(id));
        product.setName(dto.getName());
        product.setPrice(dto.getPrice());
        return repo.save(product);
    }

    @Operation(summary = "Mettre à jour le prix", description = "Modifie uniquement le prix d'un produit (exercice 1).")
    @ApiResponses({
            @ApiResponse(responseCode = "200", description = "Prix mis à jour",
                    content = @Content(schema = @Schema(implementation = Product.class))),
            @ApiResponse(responseCode = "400", description = "Requête invalide", content = @Content),
            @ApiResponse(responseCode = "404", description = "Produit introuvable", content = @Content)
    })
    @PatchMapping("/{id}/price")
    public Product updatePrice(@PathVariable Long id, @Valid @RequestBody PriceUpdateDto dto) {
        Product product = repo.findById(id).orElseThrow(() -> new ProductNotFoundException(id));
        product.setPrice(dto.getPrice());
        return repo.save(product);
    }

    @Operation(summary = "Supprimer un produit", description = "Supprime définitivement un produit.")
    @ApiResponses({
            @ApiResponse(responseCode = "204", description = "Produit supprimé", content = @Content),
            @ApiResponse(responseCode = "404", description = "Produit introuvable", content = @Content)
    })
    @DeleteMapping("/{id}")
    public ResponseEntity<Void> delete(@PathVariable Long id) {
        if (!repo.existsById(id)) {
            throw new ProductNotFoundException(id);
        }
        repo.deleteById(id);
        return ResponseEntity.noContent().build();
    }
}
