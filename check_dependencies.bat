@echo off
echo Checking EcoSound WebSocket Server Dependencies...
echo =================================================
cd /d "C:\xamppp\htdocs\Ecosound"
python check_dependencies.py
pause