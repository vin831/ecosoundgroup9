#!/usr/bin/env python3
"""
EcoSound AI Monitor - WebSocket Test Client

This script tests the WebSocket server for the real-time illegal activity 
sound detection system.
"""

import asyncio
import websockets
import json
import numpy as np

async def test_client():
    """Test client that connects to the WebSocket server."""
    uri = "ws://localhost:8765"
    
    try:
        async with websockets.connect(uri) as websocket:
            print(f"Connected to WebSocket server at {uri}")
            
            # Send start monitoring message
            start_msg = {"type": "start_monitoring"}
            await websocket.send(json.dumps(start_msg))
            print("Sent start monitoring message")
            
            # Wait for response
            response = await websocket.recv()
            print(f"Server response: {response}")
            
            # Send a few audio chunks
            for i in range(5):
                # Create mock audio data
                mock_audio = np.random.randint(0, 255, 1024).tolist()
                
                audio_msg = {
                    "type": "audio_chunk",
                    "audio_data": mock_audio
                }
                
                await websocket.send(json.dumps(audio_msg))
                print(f"Sent audio chunk {i+1}")
                
                # Wait for response
                response = await websocket.recv()
                print(f"Detection result: {response}")
                
                # Wait a bit before sending next chunk
                await asyncio.sleep(1)
            
            # Send stop monitoring message
            stop_msg = {"type": "stop_monitoring"}
            await websocket.send(json.dumps(stop_msg))
            print("Sent stop monitoring message")
            
            # Wait for response
            response = await websocket.recv()
            print(f"Server response: {response}")
            
    except Exception as e:
        print(f"Connection error: {e}")

if __name__ == "__main__":
    print("Testing EcoSound AI Monitor WebSocket server...")
    asyncio.run(test_client())