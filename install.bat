@echo off
REM Script d'installation SocialCorev2 pour Windows
REM Usage: install.bat [target_directory] [auth_system]

setlocal enabledelayedexpansion

REM Configuration par défaut
set "SOURCE_DIR=%~dp0"
set "TARGET_DIR=%cd%"
set "AUTH_SYSTEM=web"

REM Traitement des arguments
if not "%1"=="" set "TARGET_DIR=%1"
if not "%2"=="" set "AUTH_SYSTEM=%2"

echo.
echo ╔══════════════════════════════════════════════════════════════╗
echo ║                    SocialCorev2 Installer                    ║
echo ║                        Version Windows                       ║
echo ╚══════════════════════════════════════════════════════════════╝
echo.

REM Vérification de PHP
php --version >nul 2>&1
if errorlevel 1 (
    echo ❌ PHP n'est pas installé ou accessible
    pause
    exit /b 1
)

REM Vérification de Composer
composer --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Composer n'est pas installé ou accessible
    pause
    exit /b 1
)

REM Vérification du projet Laravel
if not exist "%TARGET_DIR%\artisan" (
    echo ❌ Le répertoire cible n'est pas un projet Laravel valide
    echo Répertoire: %TARGET_DIR%
    pause
    exit /b 1
)

echo ✅ Environnement validé
echo 📁 Répertoire source: %SOURCE_DIR%
echo 📁 Répertoire cible: %TARGET_DIR%
echo 🔐 Système d'auth: %AUTH_SYSTEM%
echo.

REM Exécution de l'installateur PHP
echo 🔄 Lancement de l'installation...
php "%SOURCE_DIR%install.php" --source="%SOURCE_DIR%" --target="%TARGET_DIR%" --auth-system=%AUTH_SYSTEM%

if errorlevel 1 (
    echo.
    echo ❌ Erreur lors de l'installation
    pause
    exit /b 1
)

echo.
echo ✅ Installation terminée avec succès !
echo.
echo Prochaines étapes:
echo 1. Vérifiez la configuration dans config/socialcore.php
echo 2. Consultez la documentation dans packages/SocialCorev2/docs/
echo 3. Testez les fonctionnalités avec l'API
echo.
pause