@echo off
chcp 65001 >nul
echo ================================================
echo   Installation automatique de Docker Desktop
echo   pour Mon Miam Miam
echo ================================================
echo.

REM Verifier si Docker est deja installe
where docker >nul 2>nul
if %errorlevel% equ 0 (
    echo [OK] Docker est deja installe !
    docker --version
    docker-compose --version
    echo.
    echo Vous pouvez maintenant executer docker-start.bat
    echo.
    pause
    exit /b 0
)

echo [INFO] Docker n'est pas installe sur cette machine.
echo.
echo Ce script va :
echo   1. Telecharger Docker Desktop pour Windows
echo   2. Lancer l'installateur
echo   3. Vous guider dans le processus d'installation
echo.
echo IMPORTANT: Vous devez avoir les droits administrateur.
echo.
set /p confirm="Voulez-vous continuer ? (O/N): "
if /i not "%confirm%"=="O" (
    echo Installation annulee.
    pause
    exit /b 0
)

echo.
echo [INFO] Creation du dossier de telechargement...
if not exist "%USERPROFILE%\Downloads\Docker" mkdir "%USERPROFILE%\Downloads\Docker"
set DOWNLOAD_DIR=%USERPROFILE%\Downloads\Docker
set INSTALLER=%DOWNLOAD_DIR%\DockerDesktopInstaller.exe

echo.
echo [INFO] Telechargement de Docker Desktop...
echo        Cela peut prendre quelques minutes selon votre connexion...
echo.
echo URL: https://desktop.docker.com/win/main/amd64/Docker%%20Desktop%%20Installer.exe
echo.

REM Telecharger Docker Desktop avec PowerShell
powershell -Command "& {[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -Uri 'https://desktop.docker.com/win/main/amd64/Docker%20Desktop%20Installer.exe' -OutFile '%INSTALLER%'}"

if not exist "%INSTALLER%" (
    echo [ERREUR] Echec du telechargement de Docker Desktop.
    echo.
    echo Vous pouvez telecharger manuellement Docker Desktop depuis:
    echo https://www.docker.com/products/docker-desktop
    echo.
    echo Ensuite, executez l'installateur et revenez executer docker-start.bat
    echo.
    pause
    exit /b 1
)

echo [OK] Telechargement termine !
echo.
echo [INFO] Lancement de l'installateur Docker Desktop...
echo        Suivez les instructions a l'ecran.
echo        IMPORTANT: Cochez "Use WSL 2 instead of Hyper-V" si propose.
echo.

REM Lancer l'installateur en tant qu'administrateur
powershell -Command "Start-Process -FilePath '%INSTALLER%' -Verb RunAs"

echo.
echo [INFO] Installation en cours...
echo        Veuillez:
echo        1. Suivre les instructions de l'installateur
echo        2. Redemarrer votre ordinateur si demande
echo        3. Demarrer Docker Desktop apres le redemarrage
echo        4. Executer docker-start.bat une fois Docker Desktop demarre
echo.
echo Une fois l'installation terminee, vous devrez:
echo   - Redemarrer votre PC (si demande)
echo   - Ouvrir Docker Desktop et attendre qu'il demarre
echo   - Executer docker-start.bat pour lancer l'application
echo.
pause

