@echo off
echo ========================================
echo  Pushing to GitHub
echo ========================================
echo.

cd /d "%~dp0"

echo Step 1: Removing nested git repository...
if exist "frontend\.git" (
    rmdir /s /q "frontend\.git"
    echo Frontend .git removed
)

echo.
echo Step 2: Cleaning git cache...
git rm -r --cached . 2>nul

echo.
echo Step 3: Adding all files...
git add .

echo.
echo Step 4: Committing changes...
git commit -m "Complete Inventory Management System with Laravel Backend and Next.js Frontend"

echo.
echo Step 5: Setting branch to main...
git branch -M main

echo.
echo Step 6: Pushing to GitHub...
git push -u origin main --force

echo.
echo ========================================
echo  Done! Check your GitHub repository
echo ========================================
echo.
pause
