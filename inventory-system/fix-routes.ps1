# PowerShell script to fix all route references

Write-Host "Fixing all route references..." -ForegroundColor Green

# Define replacements
$replacements = @{
    "route('products." = "route('admin.products."
    "route('categories." = "route('admin.categories."
    "route('suppliers." = "route('admin.suppliers."
    "route('stock-movements." = "route('admin.stock-movements."
}

# Get all blade files
$files = Get-ChildItem -Path "resources/views" -Filter "*.blade.php" -Recurse

foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    $modified = $false
    
    foreach ($old in $replacements.Keys) {
        $new = $replacements[$old]
        if ($content -match [regex]::Escape($old)) {
            $content = $content -replace [regex]::Escape($old), $new
            $modified = $true
        }
    }
    
    if ($modified) {
        Set-Content -Path $file.FullName -Value $content -NoNewline
        Write-Host "Fixed: $($file.Name)" -ForegroundColor Yellow
    }
}

Write-Host "`nAll routes fixed!" -ForegroundColor Green
Write-Host "Clearing Laravel cache..." -ForegroundColor Cyan
php artisan route:clear
php artisan cache:clear
Write-Host "Done!" -ForegroundColor Green
