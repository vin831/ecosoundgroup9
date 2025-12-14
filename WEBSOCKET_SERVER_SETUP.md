# WebSocket Server Setup Guide

## Prerequisites
1. Python 3.7 or higher
2. Required Python packages:
   - websockets
   - numpy

## Installation

1. Install the required Python packages:
   ```bash
   pip install websockets numpy
   ```

## Running the WebSocket Server

### Option 1: Using the Batch File (Windows)
1. Double-click on `start_websocket_server.bat` in the project root directory
2. The server should start and display "Starting WebSocket server on port 8765"
3. Keep the terminal window open while using the application

### Option 2: Manual Start
1. Open a terminal/command prompt
2. Navigate to the project directory:
   ```bash
   cd c:\xamppp\htdocs\Ecosound\ai_model
   ```
3. Run the WebSocket server:
   ```bash
   python websocket_server.py
   ```

## Verifying the Server is Running

1. After starting the server, you should see:
   ```
   Starting WebSocket server on port 8765
   WebSocket server started successfully
   ```

2. In your browser's developer console (F12), when you navigate to the Enhanced Monitoring tab, you should see:
   - "Connected to WebSocket server" message
   - The connection status indicator should turn green

## Troubleshooting

### Common Issues:

1. **Port already in use**:
   - Error: "OSError: [Errno 98] Address already in use" or similar
   - Solution: Change the port in [websocket_server.py](file:///c%3A/xamppp/htdocs/Ecosound/ai_model/websocket_server.py) and update the frontend accordingly

2. **Module not found**:
   - Error: "ModuleNotFoundError: No module named 'websockets'"
   - Solution: Install the required packages with `pip install websockets numpy`

3. **Connection refused**:
   - Error: "WebSocket connection to 'ws://localhost:8765/' failed: Error in connection establishment: net::ERR_CONNECTION_REFUSED"
   - Solution: 
     - Make sure the WebSocket server is running
     - Check that the server is listening on port 8765
     - Verify firewall settings aren't blocking the connection

4. **Permission denied**:
   - Error: "PermissionError: [Errno 13] Permission denied"
   - Solution: Run the command prompt as Administrator on Windows

## Stopping the Server

To stop the WebSocket server, press `Ctrl+C` in the terminal where it's running.