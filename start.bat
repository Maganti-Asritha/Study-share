@echo off
setlocal

cd /d "%~dp0"

set "HOST=localhost"
set "PORT=8000"
set "URL=http://%HOST%:%PORT%"

REM Database settings used by config/database.php
set "DB_HOST=localhost"
set "DB_USER=root"
set "DB_PASS="
set "DB_NAME=studyshare"

where php >nul 2>&1
if %errorlevel%==0 (
    set "PHP_CMD=php"
) else (
    set "PHP_CMD="
    for /d %%D in ("%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.*") do (
        if exist "%%~fD\php.exe" set "PHP_CMD=%%~fD\php.exe"
    )
    if not defined PHP_CMD (
        echo PHP was not found.
        echo Install PHP first, then run this file again.
        pause
        exit /b 1
    )
)

echo Starting StudyShare on %URL%
start "" "%URL%"
"%PHP_CMD%" -S %HOST%:%PORT%
