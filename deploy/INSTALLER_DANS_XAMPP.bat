@echo off
title Joyeux Royale Nuptiale — Copie vers XAMPP htdocs
color 0B
cd /d "%~dp0\.."

if not exist "C:\xampp\htdocs" (
    echo [ERREUR] Le dossier C:\xampp\htdocs est introuvable.
    pause
    exit /b 1
)

echo Copie du site WordPress complet vers C:\xampp\htdocs\joyeux-royale-nuptiale ...
robocopy "%cd%\wordpress" "C:\xampp\htdocs\joyeux-royale-nuptiale" /E /NFL /NDL /NJH /NJS /nc /ns /np

echo.
echo [SUCCES] Le site a ete copie dans C:\xampp\htdocs\joyeux-royale-nuptiale
echo.
echo Etapes suivantes :
echo 1. Ouvrez le Panneau de Controle XAMPP et demarrez "Apache".
echo 2. Ouvrez votre navigateur sur : http://localhost/joyeux-royale-nuptiale/
echo    (Admin WordPress : http://localhost/joyeux-royale-nuptiale/wp-admin/)
echo.
pause
