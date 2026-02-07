@echo off
echo Starting Docker Containers...
docker compose up -d --build

echo Waiting for containers to initialize (waiting 10s)...
timeout /t 10

echo Installing Laravel Dependencies (if not already installed)...
docker compose exec app composer install --no-interaction

echo Generating Application Key...
docker compose exec app php artisan key:generate

echo Running Migrations and Seeders...
docker compose exec app php artisan migrate:fresh --seed

echo.
echo Environment is Ready!
echo API URL: http://localhost:8080/api/pacientes (Requires Auth)
echo Login: POST http://localhost:8080/api/login (admin@salud.com / 1234567890)
pause
