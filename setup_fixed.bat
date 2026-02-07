@echo off
echo === Laravel Environment Final Fix and Setup ===

echo [1/5] Rebuilding Docker Containers (Adding Composer to Image)...
docker compose up -d --build

echo [2/5] Waiting for containers to stabilize (15s)...
timeout /t 15

echo [3/5] Checking and Installing Laravel Core (Preserving Custom Files)...
REM This command creates a temp project and copies ONLY missing files (cp -n) to root
docker compose exec app sh -c "if [ ! -f artisan ]; then echo 'Installing Laravel...'; composer create-project laravel/laravel temp_proj --prefer-dist --no-interaction; echo 'Copying files (no overwrite)...'; cp -rn temp_proj/. .; cp -rn temp_proj/.env.example .env; rm -rf temp_proj; else echo 'Laravel already installed.'; fi"

echo [4/5] Install Dependencies...
docker compose exec app composer install

echo [5/5] Finalizing Setup (Key, Migrations, Seeds)...
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed

echo.
echo =======================================
echo     Setup Completed Successfully!
echo =======================================
echo API URL: http://localhost:8080/api/pacientes
pause
