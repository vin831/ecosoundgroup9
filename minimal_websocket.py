import asyncio
import websockets

async def echo(websocket, path):
    async for message in websocket:
        await websocket.send(message)

async def main():
    async with websockets.serve(echo, "127.0.0.1", 8766):
        await asyncio.Future()  # run forever

if __name__ == "__main__":
    asyncio.run(main())