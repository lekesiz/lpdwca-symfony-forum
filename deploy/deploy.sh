#!/bin/bash
# Script de déploiement pour alwaysdata
# Usage: ./deploy.sh

set -e

echo "=== Déploiement Forum Symfony - alwaysdata ==="

echo "[1/5] Installation des dépendances Composer (production)..."
composer install --no-dev --optimize-autoloader

echo "[2/5] Copie de .env.local depuis le serveur..."
# .env.local doit déjà exister sur alwaysdata avec DATABASE_URL configurée

echo "[3/5] Nettoyage du cache..."
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod

echo "[4/5] Application des migrations..."
php bin/console doctrine:migrations:migrate --no-interaction --env=prod

echo "[5/5] Configuration des permissions..."
chmod -R 755 var/cache var/log

echo "Déploiement terminé!"
echo "Forum accessible à : https://VOTRE_USERNAME.alwaysdata.net/"
