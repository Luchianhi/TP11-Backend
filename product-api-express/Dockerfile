# Étape 17 : Dockerfile optimisé pour Express.js (node:alpine, multi-stage)
FROM node:20-alpine AS builder
WORKDIR /app
COPY package*.json ./
# Dépendances de production uniquement (mocha, supertest, newman exclus)
RUN npm ci --only=production
COPY . .
RUN npm run build   # si vous avez un step de build (babel, typescript)
FROM node:20-alpine
WORKDIR /app
COPY --from=builder /app .
EXPOSE 3000
# Monitoring (facultatif, étape 17). curl n'est pas présent dans node:alpine : wget (busybox) le remplace.
HEALTHCHECK --interval=15s --timeout=3s --retries=3 CMD wget -qO- http://localhost:3000/health || exit 1
CMD ["node","src/index.js"]
