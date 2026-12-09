@echo off
cd /d "%~dp0"
where pythonw >nul 2>nul
if %errorlevel%==0 (
    start "" pythonw "%~dp0agente_local.py" --minimized
) else (
    start "" python "%~dp0agente_local.py" --minimized
)
