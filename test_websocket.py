import asyncio
import websockets
import json

async def test_websocket():
    uri = "ws://localhost:8766"
    try:
        async with websockets.connect(uri) as websocket:
            # Send start monitoring message
            await websocket.send(json.dumps({"type": "start_monitoring"}))
            
            # Wait for response
            response = await websocket.recv()
            print(f"Received: {response}")
            
            # Send a test audio chunk
            await websocket.send(json.dumps({
                "type": "audio_chunk",
                "audio_data": [0] * 1024  # Dummy audio data
            }))
            
            # Wait for detection result
            result = await websocket.recv()
            print(f"Detection result: {result}")
            
    except Exception as e:
        print(f"Error: {e}")

if __name__ == "__main__":
    asyncio.run(test_websocket())