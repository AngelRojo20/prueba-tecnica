@echo off

echo === Bootstrapping Laravel Application ===

IF NOT EXIST "public\index.php" (
    echo [INFO] Standard Laravel structure not found. Attempting to install via Docker...
    docker run --rm -v %cd%:/var/www/html -w /var/www/html composer create-project --prefer-dist laravel/laravel . --force
) ELSE (
    echo [INFO] Laravel structure detected. Skipping create-project.
)

echo.
echo [INFO] Building and Starting Containers...
docker compose up -d --build

echo.
echo [INFO] Installing Dependencies...
docker compose exec app composer install

echo.
echo [INFO] Waiting for Database access (10s)...
timeout /t 10

echo.
echo [INFO] Running Migrations and Seeds...
docker compose exec app php artisan migrate:fresh --seed || echo [WARN] Migration failed. Check DB logs.

echo.
echo [INFO] Setup Complete!
echo API Route: http://localhost:8080/api/pacientes
echo Credentials: admin@salud.com / 1234567890
pause
