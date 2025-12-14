import asyncio
import websockets
import json

async def handle_client(websocket, path):
    print(f"Client connected from {websocket.remote_address}")
    try:
        async for message in websocket:
            print(f"Received: {message}")
            # Echo the message back
            await websocket.send(message)
    except websockets.exceptions.ConnectionClosed:
        print("Client disconnected")

async def main():
    server = await websockets.serve(handle_client, "127.0.0.1", 8766)
    print("WebSocket server started successfully on port 8766")
    await server.wait_closed()

if __name__ == "__main__":
    asyncio.run(main())