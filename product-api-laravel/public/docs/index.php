<?php

// Étape 11 : public/docs contient swagger.json (généré par php artisan l5-swagger:generate).
// Sous "php artisan serve", une requête vers /docs vise ce dossier et ne passe pas par Laravel :
// ce fichier redirige donc vers Swagger UI, servie par L5-Swagger sur /api/documentation.
header('Location: /api/documentation', true, 302);
exit;
