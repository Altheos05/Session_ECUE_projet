# Test des endpoints API

# 1. Login pour obtenir un token
Write-Host "1. Test du login..." -ForegroundColor Yellow
$loginBody = @{
    email = "admin@ecue.ci"
    password = "password"
} | ConvertTo-Json

# Afficher le body pour debug
Write-Host "Body de la requête: $loginBody" -ForegroundColor Gray

$loginResponse = Invoke-RestMethod -Uri "http://localhost:8000/api/auth/login" `
    -Method POST `
    -Body $loginBody `
    -ContentType "application/json"

if ($loginResponse.success) {
    $token = $loginResponse.data.token
    Write-Host "Login réussi! Token obtenu." -ForegroundColor Green
    
    # 2. Test de l'endpoint /dashboard/stats
    Write-Host "`n2. Test de /dashboard/stats..." -ForegroundColor Yellow
    $headers = @{
        "Authorization" = "Bearer $token"
    }
    
    try {
        $statsResponse = Invoke-RestMethod -Uri "http://localhost:8000/api/dashboard/stats" `
            -Method GET `
            -Headers $headers
        
        Write-Host "Réponse de /dashboard/stats:" -ForegroundColor Green
        $statsResponse | ConvertTo-Json -Depth 10
    } catch {
        Write-Host "Erreur lors de l'appel à /dashboard/stats:" -ForegroundColor Red
        Write-Host $_.Exception.Message
        if ($_.Exception.Response) {
            $reader = [System.IO.StreamReader]::new($_.Exception.Response.GetResponseStream())
            $responseBody = $reader.ReadToEnd()
            Write-Host "Corps de la réponse: $responseBody"
        }
    }
    
    # 3. Test de l'endpoint /users
    Write-Host "`n3. Test de /users..." -ForegroundColor Yellow
    try {
        $usersResponse = Invoke-RestMethod -Uri "http://localhost:8000/api/users" `
            -Method GET `
            -Headers $headers
        
        Write-Host "Réponse de /users:" -ForegroundColor Green
        $usersResponse | ConvertTo-Json -Depth 10
    } catch {
        Write-Host "Erreur lors de l'appel à /users:" -ForegroundColor Red
        Write-Host $_.Exception.Message
    }
    
    # 4. Test de l'endpoint /users/operations-history
    Write-Host "`n4. Test de /users/operations-history..." -ForegroundColor Yellow
    try {
        $historyResponse = Invoke-RestMethod -Uri "http://localhost:8000/api/users/operations-history" `
            -Method GET `
            -Headers $headers
        
        Write-Host "Réponse de /users/operations-history:" -ForegroundColor Green
        $historyResponse | ConvertTo-Json -Depth 10
    } catch {
        Write-Host "Erreur lors de l'appel à /users/operations-history:" -ForegroundColor Red
        Write-Host $_.Exception.Message
    }
    
} else {
    Write-Host "Échec du login!" -ForegroundColor Red
    $loginResponse | ConvertTo-Json
}
