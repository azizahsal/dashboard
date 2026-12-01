@echo off
cd /d "C:\xampp\htdocs\DashboardDic\dashboard-Dic"
:loop
"C:\xampp\php\php.exe" artisan schedule:work >> "storage\logs\scheduler-work.log" 2>&1
timeout /t 5 /nobreak >nul
goto loop
