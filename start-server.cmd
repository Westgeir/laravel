@echo off
set "PROJECT_LINK=%USERPROFILE%\Laravelnews"
if not exist "%PROJECT_LINK%" (
    mklink /J "%PROJECT_LINK%" "%~dp0" >nul
)
cd /d "%PROJECT_LINK%"
tools\bin\php.cmd artisan serve --host=127.0.0.1 --port=8000
