param(
    [string]$DbUser = "root",
    [string]$DbPass = "",
    [string]$MysqlPath = "C:\xampp\mysql\bin\mysql.exe"
)

$ErrorActionPreference = 'Stop'

function Write-Info($msg){ Write-Host "[INFO] $msg" -ForegroundColor Cyan }
function Write-Ok($msg){ Write-Host "[OK]   $msg" -ForegroundColor Green }
function Write-Warn($msg){ Write-Host "[WARN] $msg" -ForegroundColor Yellow }
function Write-Err($msg){ Write-Host "[ERR]  $msg" -ForegroundColor Red }

$projectDir = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $projectDir
Write-Info "Project dir: $projectDir"

# 1) Import DB
$dbSql = Join-Path $projectDir 'database.sql'
if (-not (Test-Path $dbSql)) { Write-Err "database.sql non trovato: $dbSql"; exit 1 }
if (-not (Test-Path $MysqlPath)) { Write-Warn "MySQL non trovato a $MysqlPath. Modifica il parametro -MysqlPath se necessario." }
else {
    Write-Info "Import database corsi_agora da $dbSql"
    if ([string]::IsNullOrWhiteSpace($DbPass)) {
        $cmd = "\"$MysqlPath\" -u $DbUser < \"$dbSql\""
    } else {
        $cmd = "\"$MysqlPath\" -u $DbUser -p$DbPass < \"$dbSql\""
    }
    cmd /c $cmd
    Write-Ok "Import database completato (se non ci sono stati errori in console)."
}

# 2) Tailwind build locale (opzionale)
Write-Info "Verifica Node.js"
$node = Get-Command node -ErrorAction SilentlyContinue
if (-not $node) {
    Write-Warn "Node.js non trovato nel PATH. Salto build Tailwind. Le pagine useranno il CDN come fallback."
} else {
    Write-Info "Node.js trovato: $($node.Path)"
    # Inizializza npm se manca package.json
    if (-not (Test-Path (Join-Path $projectDir 'package.json'))) {
        Write-Info "npm init -y"
        cmd /c npm init -y | Out-Null
    }
    Write-Info "Installo dipendenze Tailwind"
    cmd /c npm i -D tailwindcss postcss autoprefixer | Out-Null
    if (-not (Test-Path (Join-Path $projectDir 'tailwind.config.js'))) {
        Write-Info "Inizializzo tailwind.config.js e postcss.config.js"
        cmd /c npx tailwindcss init -p | Out-Null
        # Config content predefinito
        $twCfg = @'
module.exports = {
  content: [
    "./**/*.php",
    "./**/*.html",
    "./**/*.js"
  ],
  theme: { extend: {} },
  plugins: [],
}
'@
        Set-Content -Path (Join-Path $projectDir 'tailwind.config.js') -Value $twCfg -Encoding UTF8
    }
    $inputCss = Join-Path $projectDir 'assets/tailwind.css'
    if (-not (Test-Path $inputCss)) { New-Item -ItemType File -Path $inputCss -Force | Out-Null; Set-Content $inputCss "@tailwind base;`n@tailwind components;`n@tailwind utilities;" }
    $outCss = Join-Path $projectDir 'assets/app.css'
    Write-Info "Compilo Tailwind in assets/app.css"
    cmd /c "npx tailwindcss -i assets/tailwind.css -o assets/app.css --minify" | Out-Null
    if (Test-Path $outCss) { Write-Ok "Build CSS completata: assets/app.css" } else { Write-Warn "Compilazione CSS non riuscita" }
}

Write-Ok "Setup completato. Avvia Apache+MySQL in XAMPP e apri http://localhost/gestionale/"


