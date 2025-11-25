# PowerShell script to modernize all CRUD pages
# This script replaces old header includes with modern layout

$projectPath = "c:\xampp\htdocs\smartbudget-php"

# List of all CRUD pages to modernize
$pages = @(
    "app\views\accounts\edit.php",
    "app\views\transactions\create.php",
    "app\views\transactions\edit.php",
    "app\views\goals\create.php",
    "app\views\goals\edit.php",
    "app\views\goals\add_progress.php",
    "app\views\community\create.php",
    "app\views\community\edit.php"
)

Write-Host "Modernizing CRUD pages..." -ForegroundColor Cyan

foreach ($page in $pages) {
    $fullPath = Join-Path $projectPath $page
    
    if (Test-Path $fullPath) {
        Write-Host "Processing: $page" -ForegroundColor Yellow
        
        # Read the file content
        $content = Get-Content $fullPath -Raw
        
        # Replace old header include with modern layout pattern
        # This is a simple replacement - for complex pages, manual editing may be needed
        $content = $content -replace 'include __DIR__ \. ''\/\.\.\/partials\/header\.php'';', 'include __DIR__ . ''/../partials/header_modern.php'';'
        
        # Add modern CSS link if not present
        if ($content -notmatch 'dashboard\.css') {
            $content = $content -replace '(<link.*?font-awesome.*?>)', '$1`r`n    <link href="app/public/assets/css/dashboard.css" rel="stylesheet">'
        }
        
        # Save the modified content
        Set-Content -Path $fullPath -Value $content -NoNewline
        
        Write-Host "  ✓ Updated" -ForegroundColor Green
    } else {
        Write-Host "  ✗ File not found: $page" -ForegroundColor Red
    }
}

Write-Host "`nAll CRUD pages have been updated!" -ForegroundColor Green
Write-Host "Note: Some pages may need manual adjustments for full modern design." -ForegroundColor Yellow
