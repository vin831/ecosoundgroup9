@echo off
echo Starting EcoSound WebSocket Server...
echo ==================================
cd /d "C:\xamppp\htdocs\Ecosound\ai_model"
python websocket_server.py
pause