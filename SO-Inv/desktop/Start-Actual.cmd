@echo off
setlocal
cd /d "%~dp0.." || exit /b 1
"%SystemRoot%\System32\WindowsPowerShell\v1.0\powershell.exe" -NoProfile -NonInteractive -ExecutionPolicy RemoteSigned -File "%~dp0Start-Actual.ps1"
if errorlevel 1 (
    echo Actual data unavailable. Check the verified development company and dedicated MySQL on 3307. No mock fallback.
    pause
    exit /b 1
)
