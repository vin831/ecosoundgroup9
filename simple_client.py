import asyncio
import websockets
import json

async def test_client():
    uri = "ws://127.0.0.1:8766"
    try:
        async with websockets.connect(uri) as websocket:
            # Send a simple message
            await websocket.send(json.dumps({"type": "start_monitoring"}))
            response = await websocket.recv()
            print(f"Received: {response}")
    except Exception as e:
        print(f"Error: {e}")

if __name__ == "__main__":
    asyncio.run(test_client())