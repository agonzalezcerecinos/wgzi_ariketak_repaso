@echo off

start "" "C:\MAMP\MAMP.exe"

start /b npm run dev

start /b php artisan serve

echo Esperando a que Laravel arranque...

:esperar
timeout /t 2 /nobreak >nul

curl -s -o nul http://127.0.0.1:8000

if errorlevel 1 goto esperar

echo Laravel esta funcionando. Abriendo la web...

start http://127.0.0.1:8000

exit