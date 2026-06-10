# Publish VIN Decoder PHP SDK to GitHub
# Prerequisites: gh auth login (run once)

param(
    [string]$Owner = "JoxMarkes",
    [string]$Repo = "vindecodervehicle-php-sdk"
)

$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent $PSScriptRoot
Set-Location $Root

Write-Host "Checking GitHub authentication..." -ForegroundColor Cyan
gh auth status | Out-Null

Write-Host "Creating public repository $Owner/$Repo (if it does not exist)..." -ForegroundColor Cyan
gh repo create "$Owner/$Repo" --public --source . --remote origin --description "Official PHP SDK for VIN Decoder Vehicle API" --push 2>$null
if ($LASTEXITCODE -ne 0) {
    Write-Host "Repository may already exist. Adding remote and pushing..." -ForegroundColor Yellow
    git remote remove origin 2>$null
    git remote add origin "https://github.com/$Owner/$Repo.git"
    git push -u origin main
    git push origin v1.0.0
}

Write-Host "Setting repository topics..." -ForegroundColor Cyan
gh repo edit "$Owner/$Repo" `
    --homepage "https://vindecodervehicle.com" `
    --add-topic "php" `
    --add-topic "sdk" `
    --add-topic "vin-decoder" `
    --add-topic "automotive" `
    --add-topic "api-client" `
    --add-topic "composer" `
    --add-topic "vehicle-data"

Write-Host "Creating GitHub Release v1.0.0..." -ForegroundColor Cyan
gh release create v1.0.0 `
    --repo "$Owner/$Repo" `
    --title "v1.0.0 - Initial Release" `
    --notes "First official release of the VIN Decoder Vehicle PHP SDK.

## Install
\`\`\`bash
composer require vindecodervehicle/php-sdk
\`\`\`

## Features
- VIN decoding (single and all matches)
- Vehicle lookup by carId
- Fluid capacities, OEM parts, repair times
- Catalog: brands, models, variants
- Engine details by VIN" 2>$null

Write-Host ""
Write-Host "Done! Repository: https://github.com/$Owner/$Repo" -ForegroundColor Green
Write-Host "Next step: register at https://packagist.org/packages/submit" -ForegroundColor Yellow