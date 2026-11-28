@echo off
title Solex PrintGuard Agent Setup
echo ========================================================
echo  Solex PrintGuard Client Agent Installer
echo ========================================================
echo Installing Solex Print Tracking Agent on this computer...
echo.

set SCRIPT_DIR=%~dp0
set PS_SCRIPT=%SCRIPT_DIR%solex_print_agent.ps1

:: Create a scheduled task to launch silently at user logon
schtasks /create /tn "SolexPrintGuardAgent" /tr "powershell.exe -WindowStyle Hidden -ExecutionPolicy Bypass -File \"%PS_SCRIPT%\"" /sc onlogon /rl highest /f

echo.
echo [OK] Solex PrintGuard Agent installed successfully!
echo The agent will run silently in the background at every user login.
echo.
pause
