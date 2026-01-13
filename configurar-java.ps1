# Script para detectar y configurar Java automáticamente
Write-Host "=== CONFIGURANDO JAVA PARA LIFERAY ===" -ForegroundColor Green

# Buscar Java instalado
Write-Host "Buscando Java instalado..." -ForegroundColor Yellow

$foundJava = $false
$possiblePaths = @(
    "C:\Program Files\Java\jdk-17",
    "C:\Program Files\Java\jdk-11", 
    "C:\Program Files\Java\jdk1.8.0_*",
    "C:\Program Files (x86)\Java\jdk-17",
    "C:\Program Files (x86)\Java\jdk-11",
    "C:\Program Files (x86)\Java\jdk1.8.0_*",
    "C:\java\jdk*"
)

foreach ($path in $possiblePaths) {
    $matchingPaths = Get-ChildItem -Path (Split-Path $path -Parent) -Directory -Filter (Split-Path $path -Leaf) -ErrorAction SilentlyContinue
    foreach ($match in $matchingPaths) {
        $javaExe = "$($match.FullName)\bin\java.exe"
        if (Test-Path $javaExe) {
            $foundJava = $true
            $env:JAVA_HOME = $match.FullName
            $env:PATH = "$env:JAVA_HOME\bin;$env:PATH"
            
            Write-Host "✅ Java encontrado: $($match.FullName)" -ForegroundColor Green
            
            # Mostrar versión
            $version = & "$env:JAVA_HOME\bin\java.exe" -version 2>&1 | Select-String "version"
            Write-Host "   Versión: $version" -ForegroundColor Gray
            
            break
        }
    }
    if ($foundJava) { break }
}

if (-not $foundJava) {
    Write-Host "❌ Java NO encontrado" -ForegroundColor Red
    Write-Host "`nSOLUCIONES:" -ForegroundColor Yellow
    Write-Host "1. Instala Java desde: https://adoptium.net/" -ForegroundColor White
    Write-Host "2. Recomendado: Java 11 LTS" -ForegroundColor White
    Write-Host "3. Durante instalación, anota la ruta" -ForegroundColor White
    exit 1
}

# Verificar configuración
Write-Host "`nVerificando configuración..." -ForegroundColor Yellow
Write-Host "JAVA_HOME: $env:JAVA_HONE" -ForegroundColor Cyan
Write-Host "Java version: " -NoNewline
java -version 2>&1 | Select-String "version" | ForEach-Object { Write-Host $_ -ForegroundColor Green }

# Probar con Liferay
Write-Host "`nProbando con Liferay..." -ForegroundColor Yellow
$liferayPath = "C:\xampp\htdocs\prueba-tecnica\liferay"

if (Test-Path $liferayPath) {
    $tomcatFolder = Get-ChildItem -Path $liferayPath -Directory | Where-Object {$_.Name -like "tomcat-*"} | Select-Object -First 1
    
    if ($tomcatFolder) {
        Write-Host "✅ Liferay encontrado en: $liferayPath" -ForegroundColor Green
        Write-Host "   Tomcat: $($tomcatFolder.Name)" -ForegroundColor Gray
        
        # Probar archivo startup
        $startupBat = "$($tomcatFolder.FullName)\bin\startup.bat"
        if (Test-Path $startupBat) {
            Write-Host "✅ startup.bat encontrado" -ForegroundColor Green
            
            # Crear script de inicio con Java configurado
            $startupScript = @"
@echo off
set JAVA_HOME=$env:JAVA_HOME
set PATH=%JAVA_HOME%\bin;%PATH%
cd /d "$($tomcatFolder.FullName)\bin"
call startup.bat
"@
            
            $startupScript | Out-File "$liferayPath\iniciar-liferay-con-java.bat" -Encoding ASCII
            Write-Host "`n✅ Script creado: iniciar-liferay-con-java.bat" -ForegroundColor Green
            Write-Host "   Ejecuta este archivo para iniciar Liferay" -ForegroundColor White
        }
    }
}

Write-Host "`n=== CONFIGURACIÓN COMPLETADA ===" -ForegroundColor Green
Write-Host "`nPara iniciar Liferay:" -ForegroundColor Cyan
Write-Host "1. Abre C:\xampp\htdocs\prueba-tecnica\liferay\" -ForegroundColor White
Write-Host "2. Ejecuta: iniciar-liferay-con-java.bat" -ForegroundColor White
Write-Host "3. Espera 5-15 minutos la primera vez" -ForegroundColor White
Write-Host "4. Accede a: http://localhost:8181" -ForegroundColor White

pause