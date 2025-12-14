import asyncio
import websockets
import json
import numpy as np
from datetime import datetime
import sys

# Sound classes for classification
SOUND_CLASSES = [
    "Chainsaw",
    "Truck",
    "Axe Chopping",
    "Explosion",
    "Birds",
    "Wind",
    "Insects",
    "Normal"
]

def get_severity(sound_type):
    """Determine the severity level of a detected sound."""
    high_risk = ["Chainsaw", "Explosion", "Gunshot"]
    medium_risk = ["Truck", "Axe Chopping"]
    
    if sound_type in high_risk:
        return "high"
    elif sound_type in medium_risk:
        return "medium"
    else:
        return "low"

async def process_audio_chunk(audio_data):
    """
    Process an audio chunk and return classification results.
    
    In a real implementation, this would call your actual AI model.
    For this example, we'll simulate the process.
    """
    # Simulate processing time
    await asyncio.sleep(0.5)
    
    # Simulate classification results
    detected_sound = np.random.choice(SOUND_CLASSES, p=[0.1, 0.15, 0.1, 0.05, 0.2, 0.2, 0.15, 0.05])
    
    # Generate confidence score
    confidence = np.random.uniform(0.7, 0.99)
    
    # Adjust confidence for dangerous sounds
    if detected_sound in ["Chainsaw", "Explosion"]:
        confidence = np.random.uniform(0.85, 0.99)
    
    # Create result
    result = {
        "sound_detected": detected_sound,
        "confidence": float(confidence),
        "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
        "severity": get_severity(detected_sound)
    }
    
    return result

async def handle_client(websocket):
    """Handle a WebSocket client connection."""
    print(f"Client connected from {websocket.remote_address}")
    
    try:
        async for message in websocket:
            try:
                # Parse the incoming message
                data = json.loads(message)
                
                if data.get("type") == "start_monitoring":
                    print("Starting real-time monitoring")
                    await websocket.send(json.dumps({"status": "monitoring_started"}))
                    
                elif data.get("type") == "audio_chunk":
                    # Process the audio chunk
                    result = await process_audio_chunk(data.get("audio_data"))
                    await websocket.send(json.dumps(result))
                    
                elif data.get("type") == "stop_monitoring":
                    print("Stopping real-time monitoring")
                    await websocket.send(json.dumps({"status": "monitoring_stopped"}))
                    
                else:
                    await websocket.send(json.dumps({"error": "Unknown message type"}))
                    
            except json.JSONDecodeError as e:
                print(f"JSON decode error: {e}")
                await websocket.send(json.dumps({"error": "Invalid JSON"}))
                
    except websockets.exceptions.ConnectionClosed:
        print("Client disconnected")
    except Exception as e:
        print(f"Error handling client: {e}")
        import traceback
        traceback.print_exc()
        await websocket.send(json.dumps({"error": str(e)}))

start_server = websockets.serve(handle_client, "127.0.0.1", 8766)

print("Starting WebSocket server on port 8766")
asyncio.get_event_loop().run_until_complete(start_server)
print("WebSocket server started successfully")
asyncio.get_event_loop().run_forever()