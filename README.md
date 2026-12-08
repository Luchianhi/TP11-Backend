# LAB 11 – Documentation, tests et conteneurisation des API REST avec OpenAPI, Postman et Docker

Module : *Développement Backend avec Java, Node.js et PHP* – Master IAIDDWM, semestre 2.

Le dépôt contient les trois API produit (Spring Boot, Express.js, Laravel) documentées avec OpenAPI, les collections Postman exécutées avec Newman, les tests unitaires, les Dockerfiles et l'orchestration Docker Compose. Ce README décrit, étape par étape, le processus de **build**, de **test** et de **déploiement**.

Les 22 étapes du lab sont reprises dans leur ordre. Pour chacune :

- **Consigne du lab** : le texte et le code de l'étape, tels qu'ils figurent dans l'énoncé ;
- **Réalisation** : les fichiers du projet, les commandes et le résultat obtenu ;
- **Captures** : les captures d'écran de l'exécution ;
- **Note** (si besoin) : un correctif nécessaire pour que le code du lab fonctionne. Il est aussi marqué `[correctif]` ou `[ajout]` dans les fichiers.

---

## Sommaire

- [Arborescence du dossier](#arborescence-du-dossier)
- [Ports et URL de référence](#ports-et-url-de-référence)
- [Partie 0 – Préparation et introduction (étapes 0 et 1)](#partie-0--préparation-et-introduction-étapes-0-et-1)
- [Partie 1 – API Spring Boot documentée avec Springdoc (étapes 2 à 6)](#partie-1--api-spring-boot-documentée-avec-springdoc-étapes-2-à-6)
- [Partie 2 – API Express.js documentée avec Swagger (étapes 7 à 9)](#partie-2--api-expressjs-documentée-avec-swagger-étapes-7-à-9)
- [Partie 3 – API Laravel documentée avec L5-Swagger (étapes 10 et 11)](#partie-3--api-laravel-documentée-avec-l5-swagger-étapes-10-et-11)
- [Partie 4 – Tests fonctionnels avec Postman et Newman (étapes 12 à 14)](#partie-4--tests-fonctionnels-avec-postman-et-newman-étapes-12-à-14)
- [Partie 5 – Tests unitaires (étape 15)](#partie-5--tests-unitaires-étape-15)
- [Partie 6 – Dockerfiles des trois API (étapes 16 à 18)](#partie-6--dockerfiles-des-trois-api-étapes-16-à-18)
- [Partie 7 – Orchestration Docker Compose (étapes 19 et 20)](#partie-7--orchestration-docker-compose-étapes-19-et-20)
- [Partie 8 – Exercices, livrables et grille d'évaluation (étape 21)](#partie-8--exercices-livrables-et-grille-dévaluation-étape-21)
- [Partie 9 – Résumé et conclusion (étape 22)](#partie-9--résumé-et-conclusion-étape-22)

---

## Arborescence du dossier

```
lab11/
├── README.md                        <- ce guide
├── docker-compose.yml               <- étape 19 (3 API + MySQL)
├── package.json                     <- scripts Newman pour les 3 API (étape 14)
├── .env.example                     <- API_KEY pour docker-compose (exercice 2)
├── .gitignore                       <- exclut secrets (.env), dépendances et fichiers générés
├── postman/                         <- étapes 12 à 14
│   ├── Product_API_Spring.postman_collection.json
│   ├── Product_API_Express.postman_collection.json
│   ├── Product_API_Laravel.postman_collection.json
│   ├── dev.postman_environment.json            (Spring, http://localhost:8080)
│   ├── dev-express.postman_environment.json    (Express, http://localhost:3000)
│   └── dev-laravel.postman_environment.json    (Laravel, http://localhost:8000)
├── docs/
│   └── captures/                    <- captures d'écran des étapes
├── product-api-spring/              <- étapes 2 à 6, 15, 16
│   ├── pom.xml, mvnw, mvnw.cmd, .mvn/wrapper/, .env.example
│   ├── Dockerfile
│   ├── docs/spring-openapi.yaml
│   └── src/main/java/com/example/product/
│       ├── ProductApiApplication.java
│       ├── controller/ProductController.java
│       ├── config/OpenApiConfig.java, ApiKeyFilter.java, DataInitializer.java
│       ├── dto/ProductDto.java, PriceUpdateDto.java
│       ├── exception/ApiExceptionHandler.java, ProductNotFoundException.java
│       ├── model/Product.java
│       └── repository/ProductRepository.java
├── product-api-express/             <- étapes 7 à 9, 15, 17
│   ├── app.js, swagger.js, db.js, src/index.js
│   ├── routes/products.js, middleware/apiKey.js
│   ├── docs/express-openapi.yaml
│   ├── test/products.test.js
│   └── Dockerfile
└── product-api-laravel/             <- étapes 10, 11, 15, 18
    ├── app/Http/Controllers/ProductController.php
    ├── app/Http/Middleware/ApiKey.php, app/Models/Product.php
    ├── config/l5-swagger.php
    ├── database/migrations/…_create_products_table.php
    ├── tests/Feature/ProductApiTest.php
    ├── docs/laravel-openapi.yaml
    ├── Dockerfile, Dockerfile.optimized, docker/nginx.conf
    └── …                            (squelette Laravel 12)
```

## Ports et URL de référence

| API | Local | Swagger UI (local) | Spec OpenAPI (local) | Docker Compose |
| --- | --- | --- | --- | --- |
| Spring Boot | http://localhost:8080/api/products | http://localhost:8080/swagger-ui.html | http://localhost:8080/v3/api-docs | http://localhost:8081 |
| Express.js | http://localhost:3000/api/products | http://localhost:3000/api-docs | http://localhost:3000/api-docs.json | http://localhost:8082 |
| Laravel | http://localhost:8000/api/products | http://localhost:8000/docs | http://localhost:8000/docs/swagger.json | http://localhost:8083 |
| MySQL 8 | localhost:3306 (base `products`) | – | – | localhost:3306 (root / secret) |

Les trois API exposent les mêmes routes :

| Méthode | Route | Rôle | Codes |
| --- | --- | --- | --- |
| GET | `/api/products` | liste des produits | 200 |
| POST | `/api/products` | création | 201, 400 |
| GET | `/api/products/{id}` | détail | 200, 404 |
| PUT | `/api/products/{id}` | modification | 200, 400, 404 |
| PATCH | `/api/products/{id}/price` | mise à jour du prix (exercice 1) | 200, 400, 404 |
| DELETE | `/api/products/{id}` | suppression | 204, 404 |

---

## Partie 0 – Préparation et introduction (étapes 0 et 1)

### Étape 0 – Préparation de l'environnement

Cette étape prépare le poste avant de suivre le lab. Elle met en place les prérequis listés à l'étape 1.

**1. Vérifier les outils** (PowerShell) :

```powershell
java -version          # JDK 21
node -v                # >= 18
npm -v
php -v                 # 8.2 ou plus
composer -V
mysql --version        # MySQL 8 (ou via Docker)
docker --version       # >= 24
docker compose version
```

Postman (version 10 ou plus) s'installe depuis https://www.postman.com/downloads/. Newman s'installe à l'étape 14.

**2. Créer la base MySQL commune** (pour l'exécution locale, hors Docker) :

```sql
CREATE DATABASE products CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Les trois API partagent la table `products` (colonnes `id`, `name`, `price`). Chacune la crée si elle n'existe pas et insère trois produits de démonstration si elle est vide.

> **Identifiants MySQL.** Chaque API lit le mot de passe dans son propre fichier `.env` (copie de `.env.example`), jamais publié sur GitHub : `product-api-spring/.env` (`DB_PASSWORD`), `product-api-express/.env` (`DB_PASSWORD`) et `product-api-laravel/.env` (`DB_PASSWORD`).

**3. Installer les dépendances des trois projets :**

```powershell
cd lab11\product-api-spring
copy .env.example .env             # renseigner DB_PASSWORD
.\mvnw.cmd -v                      # télécharge Maven 3.9.9 au premier lancement

cd ..\product-api-express
copy .env.example .env             # renseigner DB_PASSWORD
npm install

cd ..\product-api-laravel
composer install                   # Laravel 12 ; crée vendor/ et composer.lock (requis par le Dockerfile, étape 18)
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
```

**4. Lien avec le LAB 10.** Le LAB 10 portait sur la sécurisation d'une API e-commerce Laravel avec Sanctum. Le LAB 11 repart d'une API *produit* plus simple, déclinée en trois technologies. Le projet `product-api-laravel` utilise **Laravel 12**, et non Laravel 10 comme au LAB 10 : toutes les versions de Laravel 10 font l'objet d'avis de sécurité, et Composer refuse désormais de les installer.

**Captures**

![Versions des outils installés](docs/captures/00_versions_outils.png)

![Base MySQL « products » créée](docs/captures/01_base_mysql_products.png)

![Installation des dépendances Laravel 12](docs/captures/02_laravel_composer_install.png)

### Étape 1 – Introduction et prérequis

**Consigne du lab**

> **Objectifs d'apprentissage**
> - Documenter les API REST avec OpenAPI 3.x.
> - Écrire des tests fonctionnels avec Postman et Newman.
> - Conteneuriser chaque backend avec Docker.
> - Orchestrer le tout avec Docker Compose.
>
> **Prérequis techniques**
> - JDK 21 installé.
> - Node.js >=18 et npm.
> - PHP 8.2 et Composer.
> - MySQL 8.
> - Docker >=24 et Docker Compose.
> - Postman >=10.
>
> **Ce que vous allez apprendre**
> Vous partirez d'une implémentation existante d'une API produit sous Spring Boot, Express.js et Laravel. Vous y ajouterez une description OpenAPI, générerez une UI Swagger, créerez des collections Postman, automatiserez les tests et packagerez chaque service dans une image Docker optimisée. Enfin, vous orchestrerez le tout avec Docker-Compose et analyserez les métriques de déploiement.

**Réalisation.** Les prérequis sont vérifiés à l'étape 0. Le dossier `lab11/` fournit l'implémentation des trois API produit, sur laquelle s'appuient les étapes suivantes.

---

## Partie 1 – API Spring Boot documentée avec Springdoc (étapes 2 à 6)

Les étapes 2 à 6 portent toutes sur le projet `product-api-spring`. On part de l'API existante (étape 2), on y ajoute Springdoc (étape 3), on personnalise le spec (étape 4), on documente chaque endpoint (étape 5), puis on vérifie le résultat dans Swagger UI (étape 6).

### Étape 2 – API produit Spring Boot – rappel du projet

**Consigne du lab**

> **Structure du projet**
> Le projet `product-api-spring` suit la convention Maven avec les packages `com.example.product`. Les entités `Product`, le repository JPA et le contrôleur REST sont déjà fonctionnels.
>
> **Exemple de classe contrôleur**

```java
@RestController
@RequestMapping("/api/products")
public class ProductController {
    @Autowired
    private ProductRepository repo;
    @GetMapping
    public List<Product> getAll() {return repo.findAll();}
    @PostMapping
    public Product create(@RequestBody Product p) {return repo.save(p);}
}
```

> Vérifiez que l'application démarre avec `./mvnw spring-boot:run` et que `http://localhost:8080/api/products` renvoie la liste JSON.

**Réalisation**

| Élément | Fichier |
| --- | --- |
| Entité `Product` (table `products`) | `src/main/java/com/example/product/model/Product.java` |
| Repository JPA | `src/main/java/com/example/product/repository/ProductRepository.java` |
| Contrôleur REST | `src/main/java/com/example/product/controller/ProductController.java` |
| Données de démonstration | `src/main/java/com/example/product/config/DataInitializer.java` |
| Configuration MySQL | `src/main/resources/application.properties` (identifiants lus dans `.env` via `spring.config.import`) |

Le `pom.xml` déclare `artifactId=product-api-spring` et `version=1.0`. Le jar produit s'appelle donc `target/product-api-spring-1.0.jar`, le nom attendu par le Dockerfile de l'étape 16.

```powershell
cd product-api-spring
.\mvnw.cmd spring-boot:run          # Linux / macOS / Git Bash : ./mvnw spring-boot:run
```

Dans un second terminal :

```powershell
curl.exe http://localhost:8080/api/products
```

**Résultat attendu :**

```json
[{"id":1,"name":"Souris sans fil","price":29.9},{"id":2,"name":"Écran 27 pouces","price":249.0},{"id":3,"name":"Casque audio","price":89.5}]
```

> Le contrôleur livré est la version finale, obtenue après l'étape 5 et l'exercice 1 de l'étape 21. Les méthodes `getAll()` et `create()` du lab y sont conservées.

**Captures**

![Démarrage de l'API Spring Boot](docs/captures/03_spring_demarrage.png)

![GET /api/products (Spring)](docs/captures/04_spring_get_products.png)

### Étape 3 – Ajout de Springdoc OpenAPI à Spring Boot

**Consigne du lab**

> **Déclaration de dépendance**
> Ajoutez la dépendance suivante dans `pom.xml` :

```xml
<dependency>
    <groupId>org.springdoc</groupId>
    <artifactId>springdoc-openapi-starter-webmvc-ui</artifactId>
    <version>2.5.0</version>
</dependency>
```

> Springdoc génère automatiquement le fichier `openapi.json` et expose Swagger UI à `/swagger-ui.html`. Redémarrez l'application et ouvrez `http://localhost:8080/swagger-ui.html` pour visualiser la documentation.

**Réalisation.** La dépendance figure dans `product-api-spring/pom.xml`. Le projet utilise Spring Boot 3.3.5, compatible avec Springdoc 2.5.0 et le JDK 21. Les chemins sont fixés dans `application.properties` :

```properties
springdoc.api-docs.path=/v3/api-docs
springdoc.swagger-ui.path=/swagger-ui.html
```

```powershell
.\mvnw.cmd spring-boot:run
start http://localhost:8080/swagger-ui.html
```

**Résultat attendu :** Swagger UI s'ouvre et liste les endpoints de `/api/products`.

**Captures**

![Swagger UI de l'API Spring](docs/captures/05_spring_swagger_ui.png)

### Étape 4 – Configuration Swagger UI et génération du spec OpenAPI

**Consigne du lab**

> **Personnalisation du titre**

```java
@Configuration
public class OpenApiConfig {
    @Bean
    public OpenAPI customOpenAPI() {
        return new OpenAPI()
            .info(new Info().title("Product API – Spring Boot")
            .version("1.0")
            .description("Gestion des produits avec Spring Boot"));
    }
}
```

> Le spec complet est disponible à `http://localhost:8080/v3/api-docs`. Vous pouvez l'enregistrer sous `spring-openapi.yaml` pour le réutiliser dans les étapes suivantes.

**Réalisation**

- Classe : `src/main/java/com/example/product/config/OpenApiConfig.java`. Le titre, la version et la description sont ceux du lab. La déclaration du schéma de sécurité `bearerAuth` vient s'y ajouter à l'exercice 2 de l'étape 21.
- Spec enregistré : `product-api-spring/docs/spring-openapi.yaml`.

Pour régénérer le fichier YAML à partir de l'application en cours d'exécution :

```powershell
curl.exe http://localhost:8080/v3/api-docs.yaml -o docs/spring-openapi.yaml
```

**Résultat attendu :** `http://localhost:8080/v3/api-docs` renvoie un JSON dont `info.title` vaut `Product API – Spring Boot`.

**Captures**

![Spec OpenAPI généré par Springdoc](docs/captures/06_spring_api_docs.png)

### Étape 5 – Documentation détaillée des endpoints Spring Boot

**Consigne du lab**

> **Annotations OpenAPI**
> Enrichissez chaque méthode du contrôleur avec les annotations `@Operation` et `@ApiResponse` afin de décrire les paramètres, les réponses et les codes d'erreur.

```java
@Operation(summary="Créer un produit", description="Enregistre un nouveau produit dans la base.")
@ApiResponses({
    @ApiResponse(responseCode="201", description="Produit créé"),
    @ApiResponse(responseCode="400", description="Requête invalide")
})
@PostMapping
public ResponseEntity<Product> create(@Valid @RequestBody ProductDto dto) { ... }
```

> Regénérez la UI Swagger pour constater l'apparition des descriptions et des schémas JSON générés à partir des DTO.

**Réalisation**

- `ProductController.java` : chaque méthode porte `@Operation` et `@ApiResponses` (codes 200, 201, 204, 400 et 404 selon le cas). `create()` reçoit un `ProductDto` validé et renvoie `201 Created`.
- `dto/ProductDto.java` : `name` (`@NotBlank`) et `price` (`@NotNull`, `@Positive`). Il est publié dans le spec sous le nom `ProductInput`.
- `exception/ApiExceptionHandler.java` : renvoie les erreurs 400 et 404 au format JSON (`{"message": "...", "errors": {...}}`).

Code final de la méthode `create()` :

```java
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
```

**Résultat attendu :** après redémarrage, Swagger UI affiche les résumés, les descriptions et les schémas `Product` et `ProductInput`.

**Captures**

![Endpoint POST documenté (@Operation / @ApiResponses)](docs/captures/07_spring_post_documente.png)

![Schémas générés à partir des DTO](docs/captures/08_spring_schemas.png)

### Étape 6 – Vérification de la documentation via Swagger UI

**Consigne du lab**

> **Navigation dans Swagger UI**
> Accédez à `http://localhost:8080/swagger-ui.html`. Chaque endpoint doit afficher :
> - Le résumé et la description.
> - Les schémas d'entrée (`requestBody`) et de sortie (`responses`).
> - Les codes d'erreur possibles.
>
> Utilisez le bouton **Try it out** pour tester directement depuis le navigateur. Notez les réponses JSON et assurez-vous qu'elles correspondent aux modèles définis dans le code.

**Réalisation – vérifications à faire**

1. Ouvrir **POST /api/products**, puis cliquer sur **Try it out** et envoyer `{"name": "Clavier mécanique", "price": 79.99}`. On attend **201** et un objet `{id, name, price}`.
2. Renvoyer `{"name": ""}`. On attend **400**, avec `errors.name` et `errors.price`.
3. Ouvrir **GET /api/products/{id}** avec `id = 999`. On attend **404**, avec `{"message": "Produit 999 introuvable"}`.
4. Vérifier, dans la section *Schemas*, que `Product` et `ProductInput` correspondent aux classes Java.

**Captures**

![Try it out : création réussie](docs/captures/09_spring_try_it_out_201.png)

![Try it out : requête invalide](docs/captures/10_spring_try_it_out_400.png)

![Try it out : produit introuvable](docs/captures/11_spring_try_it_out_404.png)

---

## Partie 2 – API Express.js documentée avec Swagger (étapes 7 à 9)

Les étapes 7 à 9 portent sur `product-api-express`. On commence par documenter l'API avec swagger-jsdoc (étape 7), puis on rédige le spec complet dans un fichier YAML (étape 8), et enfin on expose directement ce fichier dans l'application (étape 9).

### Étape 7 – Documentation de l'API Express.js avec swagger-jsdoc & swagger-ui-express

**Consigne du lab**

> **Installation des paquets**

```bash
npm install swagger-jsdoc swagger-ui-express --save
```

> Créez le fichier `swagger.js` :

```javascript
const swaggerJSDoc = require('swagger-jsdoc');
const swaggerUi = require('swagger-ui-express');
const options = {
  definition: {openapi: '3.0.0', info: {title: 'Product API – Express', version: '1.0'}},
  apis: ['./routes/*.js']
};
const swaggerSpec = swaggerJSDoc(options);
module.exports = (app) => {
  app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(swaggerSpec));
};
```

> Intégrez ce module dans `app.js` et démarrez le serveur. L'UI sera disponible à `http://localhost:3000/api-docs`.

**Réalisation**

- Les paquets sont déclarés dans `product-api-express/package.json`. Un simple `npm install` les installe.
- `swagger.js` : le module du lab. Le tableau `apis` y est déjà complété par l'étape 8.
- `routes/products.js` : chaque route porte un bloc `@openapi`, lu par swagger-jsdoc.
- `app.js` : l'application Express, exportée sans démarrer de serveur, pour Supertest (étape 15).
- `src/index.js` : connexion à la base puis démarrage sur le port 3000. C'est la commande utilisée par le Dockerfile de l'étape 17.

Pour tester la version swagger-jsdoc des étapes 7 et 8 :

```powershell
cd product-api-express
$env:SWAGGER_SOURCE="jsdoc"; npm start
start http://localhost:3000/api-docs
```

Sans `SWAGGER_SOURCE`, l'application utilise l'intégration de l'étape 9 (voir plus bas).

**Captures**

![Installation des paquets Express](docs/captures/12_express_npm_install.png)

![Swagger UI générée par swagger-jsdoc](docs/captures/13_express_swagger_jsdoc.png)

### Étape 8 – Création du fichier swagger.yaml pour Express.js

**Consigne du lab**

> **Définition des chemins**
> Dans le répertoire `docs/`, créez `express-openapi.yaml` contenant :

```yaml
openapi: 3.0.0
info:
  title: Product API – Express
  version: 1.0
paths:
  /api/products:
    get:
      summary: Récupérer tous les produits
      responses:
        '200':
          description: Liste des produits
          content:
            application/json:
              schema:
                type: array
                items:
                  $ref: '#/components/schemas/Product'
    post:
      summary: Créer un produit
      requestBody:
        required: true
        content:
          application/json:
            schema:
              $ref: '#/components/schemas/ProductInput'
      responses:
        '201':
          description: Produit créé
components:
  schemas:
    Product:
      type: object
      properties:
        id: {type: integer}
        name: {type: string}
        price: {type: number}
    ProductInput:
      type: object
      required: [name,price]
      properties:
        name: {type: string}
        price: {type: number}
```

> Chargez ce fichier dans `swagger-jsdoc` en modifiant le tableau `apis` pour inclure `./docs/express-openapi.yaml`.

**Réalisation**

- `product-api-express/docs/express-openapi.yaml` reprend tout le contenu du lab, complété par les routes `GET/PUT/DELETE /api/products/{id}`, `PATCH /api/products/{id}/price` (exercice 1), les erreurs 400 et 404, et le schéma de sécurité `bearerAuth` (exercice 2).
- Dans `swagger.js`, le tableau devient `apis: ['./routes/*.js', './docs/express-openapi.yaml']`.

> **Notes**
> - `version: 1.0` est lu par YAML comme un **nombre**, alors qu'OpenAPI exige une chaîne. Le fichier livré écrit donc `version: '1.0'`. La valeur ne change pas, mais le spec passe la validation, contrôlée ici avec `@apidevtools/swagger-parser`.
> - swagger-jsdoc range les clés racine du YAML (`openapi`, `info`…) parmi les `paths`. `swagger.js` filtre ces clés pour ne garder que les chemins commençant par `/`. L'étape 9 évite ce problème en chargeant directement le fichier YAML.

**Captures**

![Fichier docs/express-openapi.yaml](docs/captures/14_express_openapi_yaml.png)

### Étape 9 – Intégration du spec OpenAPI dans l'application Express

**Consigne du lab**

> **Middleware d'exposition**

```javascript
const swaggerUi = require('swagger-ui-express');
const yaml = require('js-yaml');
const fs = require('fs');
const spec = yaml.load(fs.readFileSync('./docs/express-openapi.yaml', 'utf8'));
app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(spec));
```

> Redémarrez le serveur et vérifiez que chaque route possède les descriptions, paramètres et réponses définis dans le fichier YAML. Utilisez l'onglet **Try it out** pour valider le comportement.

**Réalisation.** Ce middleware se trouve dans `app.js` (dépendance `js-yaml`). Le spec brut est aussi servi sur `/api-docs.json`, ce qui facilite l'import dans Postman (étape 12).

```powershell
npm install
npm start                    # MySQL local, base products
# Sans MySQL :  $env:DB_DRIVER="memory"; npm start
start http://localhost:3000/api-docs
```

**Résultat attendu :** les six opérations apparaissent avec leurs descriptions, et **Try it out** sur `POST /api/products` renvoie 201.

> `db.js` propose deux pilotes : `mysql`, par défaut (variables `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`), et `memory`, utilisé par les tests.
>
> **Fichier `.env`.** Au démarrage, `src/index.js` lit automatiquement `product-api-express/.env` (`process.loadEnvFile`, Node ≥ 20.12). Copiez `.env.example` en `.env` et renseignez `DB_PASSWORD` (et `PORT` si le port 3000 est déjà pris) : vous n'avez plus besoin de redéfinir `$env:...` dans chaque nouveau terminal. Les variables du terminal ou de docker-compose restent prioritaires.

**Captures**

![Swagger UI chargée depuis le YAML](docs/captures/15_express_swagger_ui_yaml.png)

![Try it out sur l'API Express](docs/captures/16_express_try_it_out.png)

---

## Partie 3 – API Laravel documentée avec L5-Swagger (étapes 10 et 11)

Ces deux étapes portent sur `product-api-laravel` : installation et annotation (étape 10), puis génération du spec (étape 11).

### Étape 10 – Documentation de l'API Laravel avec L5-Swagger

**Consigne du lab**

> **Installation du package**

```bash
composer require "darkaonline/l5-swagger"
```

> Publiez la configuration :

```bash
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"
```

> Modifiez `config/l5-swagger.php` pour définir `title`, `version` et le chemin des contrôleurs. Ajoutez les annotations `@OA\Get`, `@OA\Post` dans les méthodes du contrôleur `ProductController`.

```php
/**
 * @OA\Get(
 *   path="/api/products",
 *   summary="Liste des produits",
 *   @OA\Response(response=200, description="Succès", @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Product")))
 * )
 */
public function index() { ... }
```

**Réalisation**

- `composer.json` déclare déjà `laravel/framework` ^12.0, `darkaonline/l5-swagger` ^9.0, `zircote/swagger-php` ^5.7 et `doctrine/annotations` ^2.0. Un `composer install` suffit donc. Si vous partez d'un projet vierge, utilisez la commande `composer require` du lab, en précisant la version : `composer require "darkaonline/l5-swagger:^9.0"`.

  > **Pourquoi L5-Swagger 9 et non la dernière version ?** L5-Swagger 10 impose swagger-php 6, qui ne lit plus les annotations écrites en docblock (`/** @OA\Get(...) */`) : il n'accepte que les attributs PHP 8 (`#[OA\Get(...)]`). La version 9 (swagger-php 5.7 + `doctrine/annotations`) prend en charge Laravel 12 et reste compatible avec les annotations de cette étape.
- `config/l5-swagger.php`, déjà publié et adapté :
  - `title` : `'Product API – Laravel'` (clé `documentations.default.api.title`, plus la constante `L5_SWAGGER_API_TITLE`) ;
  - `version` : constante `L5_SWAGGER_API_VERSION = '1.0'`, utilisée dans `@OA\Info` ;
  - chemin des contrôleurs : `annotations => [base_path('app')]` ;
  - Swagger UI sur `/api/documentation` (`/docs` y redirige), fichier `public/docs/swagger.json` (étape 11).
- `app/Http/Controllers/Controller.php` : `@OA\Info`, `@OA\Server`, `@OA\Tag`, et `@OA\SecurityScheme` pour l'exercice 2.
- `app/Models/Product.php` : schémas `Product`, `ProductInput`, `PriceUpdate` et `Error` (`@OA\Schema`).
- `app/Http/Controllers/ProductController.php` : `@OA\Get`, `@OA\Post`, `@OA\Put`, `@OA\Patch` et `@OA\Delete`. La méthode `index()` reprend l'annotation du lab.
- `routes/api.php` : les six routes.
- `bootstrap/app.php` (structure Laravel 11/12) : déclaration des routes `web` et `api`, du middleware `ApiKey` (exercice 2) et du rendu JSON des erreurs 404.

Les réponses sont des tableaux et objets JSON simples, sans enveloppe `data`, comme pour Spring et Express. Les erreurs de validation renvoient **400**, comme documenté.

**Captures**

![Publication de la configuration L5-Swagger](docs/captures/17_laravel_vendor_publish.png)

![Annotations @OA dans ProductController](docs/captures/18_laravel_annotations.png)

### Étape 11 – Génération du spec OpenAPI pour Laravel

**Consigne du lab**

> **Commande d'export**
> Exécutez la commande suivante pour générer le fichier `swagger.json` dans le répertoire `public/docs` :

```bash
php artisan l5-swagger:generate
```

> Ouvrez `http://localhost:8000/docs` pour visualiser Swagger UI. Vérifiez que les schémas `Product` et `ProductInput` sont correctement décrits, ainsi que les réponses d'erreur 400 et 404.

**Réalisation**

```powershell
cd product-api-laravel
php artisan l5-swagger:generate      # -> public/docs/swagger.json (+ copie swagger.yaml)
php artisan serve                    # http://localhost:8000
start http://localhost:8000/docs
```

Une copie YAML du spec est livrée dans `product-api-laravel/docs/laravel-openapi.yaml`.

> **Adresse de Swagger UI.** L5-Swagger sert Swagger UI sur **`/api/documentation`**, et `http://localhost:8000/docs` y redirige. Une route nommée `docs` entrerait en conflit avec le dossier `public/docs`, où est rangé `swagger.json` : sous `php artisan serve`, une requête vers `/docs` vise alors ce dossier et renvoie *404 Not Found* sans passer par Laravel. La redirection est assurée par `public/docs/index.php` (`php artisan serve`) et par la route `Route::redirect('/docs', '/api/documentation')` de `routes/web.php` (nginx, dans Docker). Le fichier JSON reste accessible sur `http://localhost:8000/docs/swagger.json`.

**Résultat attendu :** Swagger UI affiche les schémas `Product` et `ProductInput`, ainsi que les réponses 400 et 404 sur les routes concernées.

**Captures**

![Génération du spec Laravel](docs/captures/19_laravel_l5swagger_generate.png)

![Swagger UI de l'API Laravel](docs/captures/20_laravel_swagger_ui.png)

![Schémas et réponses 400 / 404 (Laravel)](docs/captures/21_laravel_schemas_erreurs.png)

---

## Partie 4 – Tests fonctionnels avec Postman et Newman (étapes 12 à 14)

Les collections Postman sont créées à partir des specs OpenAPI (étape 12), complétées par des scripts de test (étape 13), puis exécutées en ligne de commande avec Newman (étape 14). Elles se trouvent dans `postman/`.

### Étape 12 – Création de collections Postman à partir du spec OpenAPI

**Consigne du lab**

> **Import du spec**
> Dans Postman, choisissez **Import → Raw Text** et collez le contenu du fichier `openapi.yaml` (Spring, Express ou Laravel). Postman crée automatiquement une collection avec un dossier par tag.
>
> Renommez la collection `Product API – Spring` (ou Express/Laravel) et ajoutez un environnement `dev` contenant les variables `baseUrl` (ex. `http://localhost:8080`).
>
> **Exemple de requête**

```json
{
  "name": "Clavier mécanique",
  "price": 79.99
}
```

> Enregistrez la requête **Create Product** avec le corps JSON ci-dessus et associez-la à l'environnement `dev`.

**Réalisation**

1. **Import** : coller `product-api-spring/docs/spring-openapi.yaml`, `product-api-express/docs/express-openapi.yaml` ou `product-api-laravel/docs/laravel-openapi.yaml`. Postman crée un dossier **Products**, qui correspond au tag OpenAPI.
2. Collections prêtes à importer (**Import → File**) :

| Collection | Environnement | `baseUrl` |
| --- | --- | --- |
| `Product_API_Spring.postman_collection.json` (« Product API – Spring ») | `dev.postman_environment.json` (« dev ») | http://localhost:8080 |
| `Product_API_Express.postman_collection.json` | `dev-express.postman_environment.json` | http://localhost:3000 |
| `Product_API_Laravel.postman_collection.json` | `dev-laravel.postman_environment.json` | http://localhost:8000 |

3. Requêtes du dossier **Products** : `Get All Products`, `Create Product` (avec le corps JSON du lab), `Get Product By Id`, `Update Product`, `Update Product Price` (exercice 1), `Create Product - invalid` (400), `Delete Product` et `Get Deleted Product - 404`. Toutes utilisent `{{baseUrl}}`. L'id créé est mémorisé dans la variable de collection `productId`.

**Captures**

![Import du spec dans Postman](docs/captures/22_postman_import.png)

![Environnement « dev »](docs/captures/23_postman_environnement_dev.png)

![Requête Create Product](docs/captures/24_postman_create_product.png)

### Étape 13 – Ajout de tests de requêtes dans Postman (scripts)

**Consigne du lab**

> **Script de test JavaScript**
> Dans l'onglet **Tests** de chaque requête, ajoutez le script suivant pour vérifier le code HTTP et la présence du champ `id` :

```javascript
pm.test('Status code is 201', function () {pm.response.to.have.status(201);});
pm.test('Response contains id', function () {var json = pm.response.json(); pm.expect(json).to.have.property('id');});
```

> Pour les requêtes GET, testez que le tableau retourné n'est pas vide :

```javascript
pm.test('Array not empty', function () {var json = pm.response.json(); pm.expect(json.length).to.be.above(0);});
```

> Ces scripts seront exécutés automatiquement lors de l'exécution de la collection.

**Réalisation.** Les scripts du lab sont placés dans l'onglet **Tests** :

- **Create Product** : `Status code is 201` et `Response contains id`, plus l'enregistrement de `productId` ;
- **Get All Products** : `Status code is 200` et `Array not empty` ;
- les autres requêtes vérifient leur code (200, 400, 204 ou 404) et le contenu modifié.

Au total : 8 requêtes et 14 assertions par collection.

**Captures**

![Scripts de test (onglet Tests / Scripts)](docs/captures/25_postman_onglet_tests.png)

![Résultats des tests d'une requête](docs/captures/26_postman_test_results.png)

![Exécution de la collection (Runner)](docs/captures/27_postman_runner.png)

### Étape 14 – Exécution automatisée avec Newman

**Consigne du lab**

> **Installation de Newman**

```bash
npm install -g newman
```

> Exécutez la collection générée :

```bash
newman run Product_API_Spring.postman_collection.json -e dev.postman_environment.json --reporters cli,html --reporter-html-export report.html
```

> Le rapport HTML montre le nombre de tests réussis, les temps de réponse et les éventuelles erreurs. Intégrez cette commande dans un script `npm run test:api` pour faciliter les exécutions futures.

**Réalisation**

```powershell
npm install -g newman newman-reporter-html     # le reporter "html" s'installe à part depuis Newman 6

# L'API Spring doit être démarrée (étape 2)
cd lab11\postman
newman run Product_API_Spring.postman_collection.json -e dev.postman_environment.json --reporters "cli,html" --reporter-html-export report.html
```

Scripts `npm run test:api` :

| Où | Commande | Ce qui est exécuté |
| --- | --- | --- |
| `product-api-express/` | `npm run test:api` | collection Express → `reports/report-express.html` |
| `lab11/` (racine) | `npm install` puis `npm run test:api` | les 3 collections (les 3 API doivent tourner) |
| `lab11/` | `npm run test:api:spring` / `:express` / `:laravel` | une seule collection |
| `lab11/` | `npm run test:api:docker` | les 3 collections sur les ports Docker 8081, 8082 et 8083 |

**Résultat obtenu** (API Express) :

```
│              requests │   8 │   0 │
│          test-scripts │   8 │   0 │
│            assertions │  14 │   0 │
```

**Captures**

![Exécution avec Newman](docs/captures/28_newman_cli.png)

![Rapport HTML de Newman](docs/captures/29_newman_rapport_html.png)

![Script npm run test:api](docs/captures/30_npm_run_test_api.png)

---

## Partie 5 – Tests unitaires (étape 15)

### Étape 15 – Introduction aux tests unitaires avec Spring Boot, Express.js et Laravel

**Consigne du lab**

> **Spring Boot – JUnit & MockMvc**

```java
@SpringBootTest
@AutoConfigureMockMvc
class ProductControllerTest {
    @Autowired MockMvc mvc;
    @Test void shouldReturnAll() throws Exception {
        mvc.perform(get("/api/products"))
           .andExpect(status().isOk())
           .andExpect(jsonPath("$[0].id").exists());
    }
}
```

> **Express.js – Mocha & Supertest**

```javascript
const request = require('supertest');
const app = require('../app');
describe('GET /api/products', () => {
  it('responds with json', async () => {
    await request(app).get('/api/products').expect('Content-Type', /json/).expect(200);
  });
});
```

> **Laravel – PHPUnit**

```php
public function test_can_list_products()
{
    $response = $this->getJson('/api/products');
    $response->assertStatus(200)->assertJsonStructure(['*' => ['id','name','price']]);
}
```

> Ces tests unitaires complètent les tests fonctionnels Postman et garantissent la stabilité du code.

**Réalisation.** Chaque fichier contient le test du lab, suivi de tests complémentaires : création, 400, 404, PATCH du prix et clé d'API.

| API | Fichier | Base de test | Commande |
| --- | --- | --- | --- |
| Spring | `product-api-spring/src/test/java/com/example/product/ProductControllerTest.java` | H2 en mémoire (`src/test/resources/application.properties`) | `.\mvnw.cmd test` |
| Express | `product-api-express/test/products.test.js` | stockage mémoire (`test/setup.js`) | `npm test` |
| Laravel | `product-api-laravel/tests/Feature/ProductApiTest.php` (+ `tests/Unit/ProductModelTest.php`) | SQLite `:memory:` (`phpunit.xml`) | `php artisan test` |

Aucun serveur MySQL n'est nécessaire pour lancer les tests unitaires.

**Résultat obtenu (Express) :**

```
  GET /api/products
    ✔ responds with json
    ✔ returns a non-empty array
  …
  10 passing
```

> Le test Laravel utilise SQLite : l'extension PHP `pdo_sqlite` doit être activée (`extension=pdo_sqlite` dans `php.ini`).

**Captures**

![Tests JUnit / MockMvc](docs/captures/31_spring_mvnw_test.png)

![Tests Mocha / Supertest](docs/captures/32_express_npm_test.png)

![Tests PHPUnit](docs/captures/33_laravel_artisan_test.png)

---

## Partie 6 – Dockerfiles des trois API (étapes 16 à 18)

Chaque API reçoit un Dockerfile multi-stage placé à la racine de son projet. Chaque projet a aussi un `.dockerignore`, qui allège le contexte de build.

### Étape 16 – Création du Dockerfile pour Spring Boot (multi-stage)

**Consigne du lab**

> **Dockerfile complet**

```dockerfile
# ---------- Build stage ----------
FROM eclipse-temurin:21-jdk-alpine AS build
WORKDIR /app
COPY mvnw .
COPY .mvn .mvn
COPY pom.xml .
RUN ./mvnw dependency:go-offline -B
COPY src src
RUN ./mvnw package -DskipTests
# ---------- Runtime stage ----------
FROM eclipse-temurin:21-jre-alpine
WORKDIR /app
COPY --from=build /app/target/product-api-spring-1.0.jar app.jar
EXPOSE 8080
ENTRYPOINT ["java","-jar","/app/app.jar"]
```

> Ce Dockerfile utilise une construction multi-stage pour réduire la taille finale à moins de 100 Mo. Placez-le à la racine du projet Spring.

**Réalisation.** Le fichier `product-api-spring/Dockerfile` reprend ce contenu, avec des commentaires. Le wrapper `mvnw` utilise `wget` et `unzip`, présents dans l'image Alpine. Le fichier `.gitattributes` force des fins de ligne LF pour `mvnw` : avec des fins de ligne CRLF, on obtiendrait l'erreur `./mvnw: not found` pendant le build.

```powershell
cd product-api-spring
docker build -t product-api-spring .
docker images product-api-spring          # taille attendue < 100 Mo (JRE alpine + jar)
docker run --rm -p 8080:8080 -e SPRING_DATASOURCE_URL=jdbc:mysql://host.docker.internal:3306/products product-api-spring
```

**Captures**

![Build de l'image Spring](docs/captures/34_docker_build_spring.png)

### Étape 17 – Dockerfile pour Express.js (node:alpine)

**Consigne du lab**

> **Dockerfile optimisé**

```dockerfile
FROM node:20-alpine AS builder
WORKDIR /app
COPY package*.json ./
RUN npm ci --only=production
COPY . .
RUN npm run build   # si vous avez un step de build (babel, typescript)
FROM node:20-alpine
WORKDIR /app
COPY --from=builder /app .
EXPOSE 3000
CMD ["node","src/index.js"]
```

> Le conteneur expose le port 3000. Vous pouvez ajouter `HEALTHCHECK CMD curl -f http://localhost:3000/health || exit 1` pour le monitoring.

**Réalisation**

- `product-api-express/Dockerfile` reprend ce contenu.
- `package.json` contient un script `build`, qui ne fait rien puisque le projet est en JavaScript pur : sans lui, `npm run build` ferait échouer le build.
- `package-lock.json` est livré, car il est requis par `npm ci`.
- La route `GET /health` existe, et le HEALTHCHECK facultatif est ajouté.

> **Note.** `curl` n'est pas installé dans `node:20-alpine`. Le HEALTHCHECK du Dockerfile utilise donc `wget` (busybox), qui fait le même contrôle :
> `HEALTHCHECK --interval=15s --timeout=3s --retries=3 CMD wget -qO- http://localhost:3000/health || exit 1`

```powershell
cd product-api-express
docker build -t product-api-express .
docker run --rm -p 3000:3000 -e DB_DRIVER=memory product-api-express
```

**Captures**

![Build de l'image Express](docs/captures/35_docker_build_express.png)

### Étape 18 – Dockerfile pour Laravel (php-fpm + nginx)

**Consigne du lab**

> **Dockerfile multi-service**

```dockerfile
# ---------- PHP-FPM ----------
FROM php:8.2-fpm-alpine AS php
WORKDIR /var/www
RUN docker-php-ext-install pdo pdo_mysql
COPY composer.lock composer.json ./
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader
COPY . .
# ---------- NGINX ----------
FROM nginx:alpine AS nginx
COPY ./docker/nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=php /var/www /var/www
EXPOSE 80
CMD ["nginx", "-g", "daemon off;"]
```

> Le fichier `docker/nginx.conf` doit pointer `root /var/www/public;` et proxy-pass les requêtes PHP vers `php-fpm:9000`. Cette approche sépare le serveur web du processus PHP.

**Réalisation**

- `product-api-laravel/docker/nginx.conf` : `root /var/www/public;` et `fastcgi_pass php-fpm:9000;`.
- `product-api-laravel/Dockerfile` : la structure du lab, avec les deux stages `php` et `nginx`, plus quelques lignes `[correctif]`.

> **Correctifs nécessaires**, sans lesquels le build du lab échoue :
> 1. `apk add --no-cache unzip` : sans `unzip` ni l'extension `zip`, Composer ne peut pas extraire les paquets.
> 2. `composer install … --no-scripts` : à ce stade, `artisan` n'est pas encore copié, et le script `package:discover` échouerait (*Could not open input file: artisan*).
> 3. Après `COPY . .` : `composer dump-autoload`, `php artisan package:discover`, `php artisan l5-swagger:generate`, puis les droits `www-data` sur `storage/` et `bootstrap/cache`.
> 4. `composer.lock` doit exister : il est créé par `composer install` à l'étape 0.
>
> L'image finale (stage `nginx`) ne contient **que nginx**. Le processus PHP tourne dans un second conteneur, construit avec `target: php` : c'est le service `php-fpm` ajouté au compose (étape 19).

```powershell
cd product-api-laravel
docker build --target php   -t product-api-laravel-fpm .
docker build --target nginx -t product-api-laravel .
```

**Captures**

![Build de l'image Laravel](docs/captures/36_docker_build_laravel.png)

![Tailles des images](docs/captures/37_docker_images.png)

---

## Partie 7 – Orchestration Docker Compose (étapes 19 et 20)

### Étape 19 – Création du fichier docker-compose.yml orchestrant les trois API et MySQL

**Consigne du lab**

> **docker-compose.yml complet**

```yaml
version: '3.9'
services:
  mysql:
    image: mysql:8
    environment:
      MYSQL_ROOT_PASSWORD: secret
      MYSQL_DATABASE: products
    volumes:
      - mysql-data:/var/lib/mysql
    ports:
      - "3306:3306"
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      interval: 10s
      timeout: 5s
      retries: 3
  spring-api:
    build: ./product-api-spring
    environment:
      SPRING_DATASOURCE_URL: jdbc:mysql://mysql:3306/products
      SPRING_DATASOURCE_USERNAME: root
      SPRING_DATASOURCE_PASSWORD: secret
    ports:
      - "8081:8080"
    depends_on:
      mysql:
        condition: service_healthy
  express-api:
    build: ./product-api-express
    environment:
      DB_HOST: mysql
      DB_USER: root
      DB_PASSWORD: secret
      DB_NAME: products
    ports:
      - "8082:3000"
    depends_on:
      mysql:
        condition: service_healthy
  laravel-api:
    build: ./product-api-laravel
    environment:
      DB_HOST: mysql
      DB_DATABASE: products
      DB_USERNAME: root
      DB_PASSWORD: secret
    ports:
      - "8083:80"
    depends_on:
      mysql:
        condition: service_healthy
volumes:
  mysql-data:
```

> Chaque service possède son propre port d'exposition pour éviter les conflits. Les variables d'environnement assurent la connexion à la même base MySQL.

**Réalisation.** `lab11/docker-compose.yml` contient tout le texte du lab. Les compléments sont marqués `# [ajout]` :

| Ajout | Raison |
| --- | --- |
| service `php-fpm` (`target: php`, migrations + seed + `l5-swagger:generate`, puis `php-fpm`) | nginx (`laravel-api`) transmet le PHP à `php-fpm:9000` : sans ce service, il n'y a pas d'interpréteur PHP |
| `laravel-api.depends_on.php-fpm` | nginx refuse de démarrer si le nom `php-fpm` est inconnu |
| `restart: on-failure` | MySQL 8 peut se déclarer *healthy* pendant son initialisation, avant d'accepter les connexions TCP : l'API redémarre alors au lieu de rester arrêtée |
| `API_KEY: ${API_KEY:-}` | exercice 2 (vide par défaut) |

Les trois API utilisent la même table `products` de la même base : un produit créé avec une API est visible depuis les deux autres.

**Captures**

![Lancement de la stack](docs/captures/38_compose_up.png)

### Étape 20 – Lancement, healthchecks et diagnostics Docker

**Consigne du lab**

> **Commandes essentielles**
> - `docker compose up -d` – démarre tous les services en arrière-plan.
> - `docker compose ps` – affiche l'état des conteneurs.
> - `docker compose logs spring-api` – consulte les logs d'une API.
> - `docker compose exec mysql mysql -uroot -psecret -e "SHOW DATABASES;"` – accède à la base.
> - `docker compose down` – arrête et supprime les conteneurs.
>
> En cas d'échec, utilisez `docker compose logs` pour identifier les erreurs de connexion ou de migration. Les healthchecks définis dans le compose garantissent que les dépendances sont prêtes avant le démarrage des API.

**Réalisation** (depuis `lab11/`) :

```powershell
docker compose up -d --build            # 1er lancement : construit les 4 images
docker compose ps                       # mysql "healthy", les API "running"
docker compose logs spring-api
docker compose logs express-api php-fpm laravel-api
docker compose exec mysql mysql -uroot -psecret -e "SHOW DATABASES;"
docker compose exec mysql mysql -uroot -psecret products -e "SELECT * FROM products;"

curl.exe http://localhost:8081/api/products     # Spring
curl.exe http://localhost:8082/api/products     # Express
curl.exe http://localhost:8083/api/products     # Laravel

npm run test:api:docker                 # Newman sur les 3 API conteneurisées
docker stats --no-stream                # métriques CPU / mémoire par conteneur
docker images                           # tailles des images

docker compose down                     # arrêt (ajoutez -v pour supprimer aussi le volume MySQL)
```

Swagger UI dans Docker : http://localhost:8081/swagger-ui.html, http://localhost:8082/api-docs et http://localhost:8083/docs.

**Captures**

![État des conteneurs](docs/captures/39_compose_ps.png)

![Logs d'une API](docs/captures/40_compose_logs.png)

![Accès à la base dans le conteneur](docs/captures/41_mysql_show_databases.png)

![Les trois API conteneurisées répondent](docs/captures/42_curl_trois_api.png)

![Newman sur les API conteneurisées](docs/captures/43_newman_docker.png)

![Métriques des conteneurs](docs/captures/44_docker_stats.png)

---

## Partie 8 – Exercices, livrables et grille d'évaluation (étape 21)

### Étape 21 – Exercices, livrables et grille d'évaluation

**Consigne du lab**

> **Exercices d'application**
> 1. Modifier le spec OpenAPI de l'API Spring pour ajouter un endpoint `/api/products/{id}/price` qui met à jour le prix. Mettre à jour Swagger UI et les tests Postman.
> 2. Créer une variable d'environnement `API_KEY` dans Postman, l'ajouter comme header `Authorization: Bearer {{API_KEY}}` et sécuriser les trois API avec un middleware simple. Documenter ce mécanisme dans OpenAPI.
> 3. Optimiser le Dockerfile Laravel en réduisant la taille de l'image de `200 Mo` à `120 Mo` grâce à un multi-stage et à la suppression des fichiers de développement.
>
> **Livrables attendus**
> - Code source complet de chaque API (Git repo).
> - Fichiers `openapi.yaml` pour les trois backends.
> - Collections Postman exportées (`.postman_collection.json`) et environnement (`.postman_environment.json`).
> - Dockerfiles et `docker-compose.yml` commentés.
> - README décrivant le processus de build, test et déploiement.
>
> **Grille d'évaluation (20 points)**
> - Documentation OpenAPI (5 pts).
> - Tests Postman fonctionnels + Newman (4 pts).
> - Tests unitaires (3 pts).
> - Dockerfile correct et image optimisée (4 pts).
> - Docker-Compose fonctionnel et healthchecks (2 pts).
> - Qualité du README et des livrables (2 pts).

#### Exercice 1 – Endpoint `PATCH /api/products/{id}/price`

| Élément | Réalisation |
| --- | --- |
| Code Spring | `ProductController.updatePrice()`, annoté `@PatchMapping("/{id}/price")`, avec `dto/PriceUpdateDto.java` |
| Spec OpenAPI | Springdoc l'ajoute automatiquement. La copie `docs/spring-openapi.yaml` contient `/api/products/{id}/price` |
| Swagger UI | l'opération « Mettre à jour le prix » apparaît |
| Postman | requête **Update Product Price** (`{"price": 69.99}`), avec les tests `Status code is 200` et `Price updated` |
| Tests unitaires | `shouldUpdatePrice()` (JUnit) |
| Bonus | le même endpoint existe dans Express et dans Laravel, pour garder les trois collections identiques |

```powershell
curl.exe -X PATCH http://localhost:8080/api/products/1/price -H "Content-Type: application/json" -d '{\"price\":69.99}'
```

**Captures**

![Exercice 1 : PATCH /api/products/{id}/price](docs/captures/45_ex1_patch_price.png)

#### Exercice 2 – Clé d'API `Authorization: Bearer {{API_KEY}}`

| Élément | Spring | Express | Laravel |
| --- | --- | --- | --- |
| Middleware | `config/ApiKeyFilter.java` | `middleware/apiKey.js` | `app/Http/Middleware/ApiKey.php` (groupe `api`) |
| Activation | variable `API_KEY` (`app.api-key`) | variable `API_KEY` | `API_KEY` dans `.env` (`config('app.api_key')`) |
| OpenAPI | `bearerAuth` dans `OpenApiConfig` | `components.securitySchemes.bearerAuth` | `@OA\SecurityScheme` + `security={{"bearerAuth":{}}}` |

- Le contrôle ne s'applique qu'aux routes `/api/*` et seulement si `API_KEY` est définie. Sans clé, l'API reste ouverte, ce qui garde les étapes 2 à 20 utilisables telles quelles.
- **Postman** : chaque environnement contient la variable `API_KEY`, de type *secret*. Chaque collection utilise l'autorisation *Bearer Token* avec `{{API_KEY}}`, ce qui envoie le header `Authorization: Bearer {{API_KEY}}`.
- Réponse sans clé ou avec une clé erronée : `401 {"message": "Clé d'API manquante ou invalide"}`.

Essai (Express) :

```powershell
$env:API_KEY="ma-cle-secrete"; $env:DB_DRIVER="memory"; npm start
curl.exe -i http://localhost:3000/api/products                                          # 401
curl.exe -H "Authorization: Bearer ma-cle-secrete" http://localhost:3000/api/products   # 200
newman run ..\postman\Product_API_Express.postman_collection.json -e ..\postman\dev-express.postman_environment.json --env-var API_KEY=ma-cle-secrete
```

Dans Docker : créez `lab11/.env` avec `API_KEY=ma-cle-secrete`, puis lancez `docker compose up -d`. Les trois API utilisent alors la même clé.

**Captures**

![Exercice 2 : refus sans clé d'API](docs/captures/46_ex2_401_sans_cle.png)

![Exercice 2 : accès avec la clé](docs/captures/47_ex2_200_avec_cle.png)

![Exercice 2 : mécanisme documenté dans OpenAPI](docs/captures/48_ex2_swagger_authorize.png)

#### Exercice 3 – Dockerfile Laravel optimisé

Fichier : `product-api-laravel/Dockerfile.optimized`.

| Optimisation | Effet |
| --- | --- |
| Composer tourne dans un stage `composer:2` séparé | ni Composer, ni `unzip`, ni le cache Composer dans l'image finale |
| `--no-dev` + `--classmap-authoritative` | pas de PHPUnit, Faker ni Mockery ; autoload plus rapide |
| suppression de `tests/`, `docs/`, `docker/`, `phpunit.xml`, des fichiers `.git*`… et `.dockerignore` | moins de fichiers copiés |
| `docker-php-ext-install pdo_mysql` seul, puis nettoyage des sources PHP | moins de couches inutiles |
| l'image nginx ne reçoit que `public/` | image web minimale |

```powershell
cd product-api-laravel
docker build -t laravel-fpm:lab --target php .
docker build -t laravel-fpm:opt --target php -f Dockerfile.optimized .
docker images | Select-String laravel-fpm      # comparer les tailles (objectif ~120 Mo)
```

Pour utiliser la version optimisée dans le compose, ajoutez `dockerfile: Dockerfile.optimized` sous les clés `build` des services `laravel-api` et `php-fpm`.

**Captures**

![Exercice 3 : image Laravel optimisée](docs/captures/49_ex3_tailles_laravel.png)

#### Livrables

| Livrable attendu | Emplacement |
| --- | --- |
| Code source de chaque API | `product-api-spring/`, `product-api-express/`, `product-api-laravel/` (un dépôt Git chacun, ou un seul pour `lab11/`) |
| `openapi.yaml` des trois backends | `product-api-spring/docs/spring-openapi.yaml`, `product-api-express/docs/express-openapi.yaml`, `product-api-laravel/docs/laravel-openapi.yaml` |
| Collections et environnements Postman | `postman/*.postman_collection.json`, `postman/*.postman_environment.json` |
| Dockerfiles et `docker-compose.yml` commentés | `*/Dockerfile`, `product-api-laravel/Dockerfile.optimized`, `docker-compose.yml` |
| README (build, test, déploiement) | ce fichier |

Pour initialiser le dépôt Git :

```powershell
cd lab11
git init
git add .
git commit -m "LAB 11 : OpenAPI, Postman/Newman, tests unitaires et Docker"
```

---

## Partie 9 – Résumé et conclusion (étape 22)

### Étape 22 – Résumé et conclusion

**Consigne du lab**

> **Ce que nous avons appris**
> - Décrire des API REST avec OpenAPI 3.x et les exposer via Swagger UI pour Spring Boot, Express.js et Laravel.
> - Générer et automatiser des tests fonctionnels avec Postman, Newman et des scripts JavaScript.
> - Écrire des tests unitaires adaptés à chaque stack technologique.
> - Construire des images Docker optimisées grâce aux builds multi-stage et aux bonnes pratiques de sécurité.
> - Orchestrer plusieurs services backend et une base MySQL avec Docker-Compose, incluant healthchecks et variables d'environnement.
>
> **Prochaines étapes suggérées**
> - Intégrer un CI/CD (GitHub Actions, GitLab CI) pour automatiser le build Docker et l'exécution des tests.
> - Explorer les outils de monitoring (Prometheus, Grafana) pour mesurer les performances des conteneurs.
> - Passer au LAB 12 pour comparer les temps de démarrage, la consommation mémoire et la scalabilité des trois API.
>
> **Ressources complémentaires**
> - Documentation officielle Springdoc OpenAPI : https://springdoc.org
> - Swagger-jsdoc : https://github.com/Surnet/swagger-jsdoc
> - L5-Swagger pour Laravel : https://github.com/DarkaOnLine/L5-Swagger
> - Newman CLI : https://github.com/postmanlabs/newman
> - Docker Best Practices : https://docs.docker.com/develop/develop-images/dockerfile_best-practices/

**Bilan.** Les trois API exposent le même contrat REST, décrit par OpenAPI et consultable dans Swagger UI. Ce contrat est vérifié par les mêmes collections Postman (exécutées par Newman) et par des tests unitaires propres à chaque technologie. Chaque API est packagée dans une image multi-stage, et les trois sont orchestrées avec MySQL par Docker Compose. Les commandes `docker stats` et `docker images` de l'étape 20 fournissent les premières mesures (mémoire, taille des images), qui serviront de point de départ au LAB 12.
