@echo off
setlocal
cd /d "%~dp0" || exit /b 1

rem Start the private MariaDB instance on this PC if it is not already listening.
set "CLINIC_INI=%LOCALAPPDATA%\ClinicLaravel\MariaDB\my.ini"
if exist "%CLINIC_INI%" (
    powershell.exe -NoProfile -NonInteractive -Command ^
        "$ErrorActionPreference='Stop';" ^
        "function Test-ClinicPort { [bool]([Net.NetworkInformation.IPGlobalProperties]::GetIPGlobalProperties().GetActiveTcpListeners() | Where-Object { $_.Port -eq 3306 }) };" ^
        "if (Test-ClinicPort) { exit 0 };" ^
        "$ini = $env:CLINIC_INI;" ^
        "$server = Start-Process -FilePath 'mariadbd.exe' -WorkingDirectory (Split-Path $ini) -ArgumentList ('--defaults-file=' + [char]34 + $ini + [char]34) -WindowStyle Hidden -PassThru;" ^
        "for ($i=0; $i -lt 60; $i++) { Start-Sleep -Milliseconds 250; if ($server.HasExited) { break }; if (Test-ClinicPort) { exit 0 } };" ^
        "throw 'MariaDB did not start. Check the log in the MariaDB data directory.'"
    if errorlevel 1 exit /b 1
)

rem Check the connection without modifying records or assigning roles.
php artisan migrate:status --no-interaction || exit /b 1
call node_modules\.bin\concurrently.cmd --kill-others --names web,scheduler,reminders ^
    "php artisan serve --host=127.0.0.1 --port=8000 --no-reload" ^
    "php artisan schedule:work --whisper" ^
    "php artisan queue:work --queue=reminders --sleep=3"
