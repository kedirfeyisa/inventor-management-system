@echo off
echo ========================================
echo Inventory Management System - Setup
echo ========================================
echo.

echo Step 1: Installing Composer Dependencies...
call composer install
if %errorlevel% neq 0 (
    echo Error: Composer install failed!
    pause
    exit /b 1
)
echo.

echo Step 2: Generating Application Key...
call php artisan key:generate
echo.

echo Step 3: Running Database Migrations...
call php artisan migrate
if %errorlevel% neq 0 (
    echo.
    echo Error: Migration failed!
    echo Please ensure:
    echo 1. MySQL is running in XAMPP
    echo 2. Database 'inventory_system' exists
    echo 3. Database credentials in .env are correct
    echo.
    pause
    exit /b 1
)
echo.

echo Step 4: Would you like to seed sample data? (Y/N)
set /p seed="Enter choice: "
if /i "%seed%"=="Y" (
    call php artisan db:seed
    echo Sample data added successfully!
)
echo.

echo ========================================
echo Installation Complete!
echo ========================================
echo.
echo To start the application, run:
echo php artisan serve
echo.
echo Then visit: http://localhost:8000
echo.
pause
