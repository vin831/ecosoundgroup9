#!/usr/bin/env python3
"""
EcoSound AI Monitor - Server Starter

This script starts both the WebSocket server and HTTP API for the real-time 
illegal activity sound detection system.
"""

import subprocess
import sys
import os
import signal
import time

def main():
    """Start both WebSocket server and HTTP API."""
    print("Starting EcoSound AI Monitor servers...")
    
    # Get the directory of this script
    script_dir = os.path.dirname(os.path.abspath(__file__))
    
    # Start WebSocket server
    websocket_script = os.path.join(script_dir, "websocket_server.py")
    print(f"Starting WebSocket server: {websocket_script}")
    websocket_process = subprocess.Popen([sys.executable, websocket_script])
    
    # Wait a moment for WebSocket server to start
    time.sleep(2)
    
    # Start HTTP API
    http_api_script = os.path.join(script_dir, "http_api.py")
    print(f"Starting HTTP API: {http_api_script}")
    http_api_process = subprocess.Popen([sys.executable, http_api_script])
    
    print("\nServers started successfully!")
    print("WebSocket server running on ws://localhost:8765")
    print("HTTP API running on http://localhost:8767")
    print("\nPress Ctrl+C to stop both servers")
    
    try:
        # Wait for both processes
        websocket_process.wait()
        http_api_process.wait()
    except KeyboardInterrupt:
        print("\n\nStopping servers...")
        websocket_process.terminate()
        http_api_process.terminate()
        
        # Wait for graceful shutdown
        try:
            websocket_process.wait(timeout=5)
            http_api_process.wait(timeout=5)
        except subprocess.TimeoutExpired:
            # Force kill if graceful shutdown fails
            websocket_process.kill()
            http_api_process.kill()
        
        print("Servers stopped.")

if __name__ == "__main__":
    main()