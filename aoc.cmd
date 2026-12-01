@echo off
if [%1]==[] goto help
if [%1]==[help] goto help
if [%1]==[run] goto run
if [%1]==[new] goto new
if [%1]==[day] goto day

echo Unknown command. Use [1maoc help[0m to get list of available commands.
goto end

:new
cls
echo [38;5;159m
echo          .      .
echo          _\/  \/_
echo           _\/\/_
echo       _\_\_\/\/_/_/_
echo        / /_/\/\_\ \
echo           _/\/\_
echo           /\  /\
echo          '      '
echo.
echo [38;5;154m    Advent of Code 2026[0m
echo automation script by [1mJuRoot[0m
echo.
echo.
cd .common
php new.php
cd ..
goto end

:run
cls
rem wmic bol z Windows 11 odstraneny, datum berieme cez PowerShell
for /f %%x in ('powershell -NoProfile -Command "Get-Date -Format dd"') do set today=day%%x
echo Running [38;5;154mAoC[0m script from: [1m%today%[0m
echo.
echo.
cd %today%
php script.php
echo.
cd ..
goto end

:day
cls
if [%2]==[] goto help
set requestedday=%2
if "%requestedday:~1%"=="" set requestedday=0%requestedday%
set requestedday=day%requestedday%
if not exist %requestedday%\script.php (
    echo Script [1m%requestedday%\script.php[0m does not exist.
    goto end
)
echo Running [38;5;154mAoC[0m script from: [1m%requestedday%[0m
echo.
echo.
cd %requestedday%
php script.php
echo.
cd ..
goto end

:help
echo [38;5;159m
echo          .      .
echo          _\/  \/_
echo           _\/\/_
echo       _\_\_\/\/_/_/_
echo        / /_/\/\_\ \
echo           _/\/\_
echo           /\  /\
echo          '      '
echo.
echo [38;5;154m    Advent of Code 2026[0m
echo automation script by [1mJuRoot[0m
echo.
echo.
echo Usage: [1m aoc ^<command^> ^(^<param^>^)[0m
echo.
echo Available commands:
echo    [1mnew[0m       creates structure for new daily puzzle if available
echo    [1mrun[0m       executes current day script
echo    [1mday ##[0m    executes day ## script
echo    [1mhelp[0m      displays list of commands (this one)
echo.
echo.

:end
