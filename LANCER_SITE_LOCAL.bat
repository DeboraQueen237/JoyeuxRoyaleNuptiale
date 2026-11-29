@echo off
title Joyeux Royale Nuptiale — Serveur WordPress Local
color 0E
cd /d "%~dp0"

set "PHP_BIN=C:\xampp\php\php.exe"
if not exist "%PHP_BIN%" (
    set "PHP_BIN=C:\php\php.exe"
)
if not exist "%PHP_BIN%" (
    set "PHP_BIN=php"
)

echo ====================================================================
echo   JOYEUX ROYALE NUPTIALE - Lancement du site WordPress en local
echo ====================================================================
echo.
echo   Site public     : http://127.0.0.1:8080/
echo   Administration  : http://127.0.0.1:8080/wp-admin/
echo.
echo   Ne fermez pas cette fenetre tant que vous naviguez sur le site.
echo   Appuyez sur Ctrl+C puis O pour arreter le serveur.
echo ====================================================================
echo.

start "" "http://127.0.0.1:8080/"
"%PHP_BIN%" -S 127.0.0.1:8080 -t "%~dp0wordpress" "%~dp0wordpress\router.php"
pause
