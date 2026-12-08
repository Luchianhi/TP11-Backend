package com.example.product.config;

import io.swagger.v3.oas.models.Components;
import io.swagger.v3.oas.models.OpenAPI;
import io.swagger.v3.oas.models.info.Info;
import io.swagger.v3.oas.models.security.SecurityRequirement;
import io.swagger.v3.oas.models.security.SecurityScheme;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;

/**
 * Étape 4 : personnalisation du titre, de la version et de la description du spec OpenAPI.
 * Étape 21 (exercice 2) : déclaration du schéma de sécurité "bearerAuth" (Authorization: Bearer {{API_KEY}}).
 */
@Configuration
public class OpenApiConfig {

    @Bean
    public OpenAPI customOpenAPI() {
        return new OpenAPI()
                .info(new Info().title("Product API – Spring Boot")
                        .version("1.0")
                        .description("Gestion des produits avec Spring Boot"))
                // Exercice 2 : clé d'API envoyée dans le header Authorization
                .components(new Components().addSecuritySchemes("bearerAuth",
                        new SecurityScheme()
                                .type(SecurityScheme.Type.HTTP)
                                .scheme("bearer")
                                .description("Clé d'API (variable API_KEY). Contrôle actif seulement si app.api-key est renseignée.")))
                .addSecurityItem(new SecurityRequirement().addList("bearerAuth"));
    }
}
