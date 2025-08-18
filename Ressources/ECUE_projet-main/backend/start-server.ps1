# Script pour démarrer le serveur PHP depuis le bon répertoire
Write-Host "Démarrage du serveur de développement PHP..." -ForegroundColor Green
Write-Host "URL: http://localhost:8000" -ForegroundColor Yellow
Write-Host "Appuyez sur Ctrl+C pour arrêter le serveur" -ForegroundColor Yellow
Write-Host ""

# Se déplacer dans le dossier public et démarrer le serveur
Set-Location -Path "public"
php -S localhost:8000
