# Étape 16 : Dockerfile multi-stage pour Spring Boot (image finale < 100 Mo)
# ---------- Build stage ----------
FROM eclipse-temurin:21-jdk-alpine AS build
WORKDIR /app
# Wrapper Maven + pom.xml d'abord : la couche des dépendances reste en cache tant que pom.xml ne change pas
COPY mvnw .
COPY .mvn .mvn
COPY pom.xml .
RUN ./mvnw dependency:go-offline -B
# Sources ensuite, puis construction du jar (tests exécutés à part avec ./mvnw test)
COPY src src
RUN ./mvnw package -DskipTests
# ---------- Runtime stage ----------
# Seul le JRE est conservé : pas de JDK, pas de Maven, pas de sources
FROM eclipse-temurin:21-jre-alpine
WORKDIR /app
COPY --from=build /app/target/product-api-spring-1.0.jar app.jar
EXPOSE 8080
ENTRYPOINT ["java","-jar","/app/app.jar"]
