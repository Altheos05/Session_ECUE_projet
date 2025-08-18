#!/bin/sh
set -e

# En production, les migrations sont exécutées comme une étape de la commande de démarrage.

# Exécuter les migrations Phinx pour l'environnement de production
echo "Running database migrations for production..."
vendor/bin/phinx migrate -e production

# Exécuter la commande par défaut (démarrer Apache)
echo "Starting Apache..."
exec "$@"
