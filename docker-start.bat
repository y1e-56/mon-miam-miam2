@echo off
chcp 65001 >nul
echo ================================================
echo   Demarrage de Mon Miam Miam avec Docker
echo ================================================
echo.

REM Verifier si Docker est installe
where docker >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERREUR] Docker n'est pas installe.
    echo.
    echo Option 1: Installation automatique
    echo   Executez: install-docker.bat
    echo.
    echo Option 2: Installation manuelle
    echo   1. Telechargez Docker Desktop depuis:
    echo      https://www.docker.com/products/docker-desktop
    echo   2. Installez-le et redemarrez votre PC
    echo   3. Demarrez Docker Desktop
    echo   4. Reexecutez ce script (docker-start.bat)
    echo.
    echo Pour plus de details, voir: INSTALL_DOCKER.md
    echo.
    set /p install="Voulez-vous installer Docker maintenant ? (O/N): "
    if /i "%install%"=="O" (
        call install-docker.bat
        exit /b 0
    )
    pause
    exit /b 1
)

REM Verifier si Docker Compose est installe
where docker-compose >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERREUR] Docker Compose n'est pas installe.
    echo.
    pause
    exit /b 1
)

REM Creer le fichier .env s'il n'existe pas
if not exist .env (
    echo [INFO] Creation du fichier .env depuis .env.example...
    copy .env.example .env >nul
    echo [OK] Fichier .env cree
) else (
    echo [OK] Fichier .env existe deja
)

REM Construire et demarrer les conteneurs
echo.
echo [INFO] Construction et demarrage des conteneurs Docker...
echo        Cela peut prendre quelques minutes lors de la premiere execution...
docker-compose up -d --build

if %errorlevel% neq 0 (
    echo [ERREUR] Echec du demarrage des conteneurs Docker.
    echo.
    pause
    exit /b 1
)

REM Attendre que PostgreSQL soit pret
echo.
echo [INFO] Attente que PostgreSQL soit pret...
timeout /t 5 /nobreak >nul

REM Executer les migrations
echo.
echo [INFO] Execution des migrations de la base de donnees...
docker-compose exec -T backend php artisan migrate --force

if %errorlevel% neq 0 (
    echo [ATTENTION] Certaines migrations peuvent avoir echoue.
)

REM Generer la cle d'application si necessaire
echo.
echo [INFO] Verification de la cle d'application...
docker-compose exec -T backend php artisan key:generate --force >nul 2>nul

REM Afficher le statut
echo.
echo ================================================
echo   Application demarree avec succes !
echo ================================================
echo.
echo Acces a l'application :
echo   - Frontend: http://localhost:5173
echo   - Backend:  http://localhost:8000/api
echo.
echo Commandes utiles :
echo   - Voir les logs:    docker-compose logs -f
echo   - Arreter:          docker-compose down
echo   - Redemarrer:       docker-compose restart
echo   - Commandes Laravel: docker-compose exec backend php artisan [commande]
echo.
pause

