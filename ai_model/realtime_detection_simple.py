#!/usr/bin/env python3
"""
EcoSound AI Monitor - Simplified Real-Time Detection System

This is a simplified version for testing purposes that doesn't require TensorFlow.
"""

import asyncio
import websockets
import json
import numpy as np
from datetime import datetime
import sys
import os
from collections import deque

# Add the current directory to Python path
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

# Sound classes for classification - ONLY target illegal activity sounds
SOUND_CLASSES = [
    "Chainsaw",           # Illegal logging
    "Gunshot",            # Illegal hunting
    "Explosion",          # Illegal mining
    "Heavy Machinery",    # Backhoe, bulldozer, excavator
    "Abnormal Bird Call", # Rare or danger-alert bird sounds
    "Silence"             # No sound detected
]

# Confidence threshold
CONFIDENCE_THRESHOLD = 0.60

# Rolling window for stabilization
ROLLING_WINDOW_SIZE = 5

class SoundDetector:
    """
    Simplified sound detector for testing purposes.
    """
    
    def __init__(self):
        """
        Initialize the sound detector.
        """
        self.detection_history = deque(maxlen=ROLLING_WINDOW_SIZE)
    
    def detect_sound(self, audio_data):
        """
        Simulate sound detection from audio data.
        
        Args:
            audio_data (np.array): Audio data array
            
        Returns:
            dict: Detection result with sound type, confidence, and timestamp
        """
        # Check if audio is below threshold (silence detection)
        if np.max(np.abs(audio_data)) < 0.01:
            result = {
                "sound": "Silence",
                "confidence": 0.95,
                "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
            }
            self.detection_history.append(result)
            return result
        
        # Randomly select a sound class (weighted toward illegal activity sounds)
        weights = [0.2, 0.15, 0.15, 0.15, 0.15, 0.2]  # Higher probability for illegal sounds
        detected_sound = np.random.choice(SOUND_CLASSES, p=weights)
        
        # Generate a random confidence score within the specified threshold
        confidence = np.random.uniform(0.6, 0.95)
        
        # For dangerous sounds, ensure higher confidence
        if detected_sound in ["Chainsaw", "Explosion", "Gunshot"]:
            confidence = np.random.uniform(0.7, 0.95)
        
        result = {
            "sound": detected_sound,
            "confidence": float(confidence),
            "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        }
        
        # Add to detection history for stabilization
        self.detection_history.append(result)
        
        # Apply rolling window stabilization
        stabilized_result = self.stabilize_detection()
        
        return stabilized_result
    
    def stabilize_detection(self):
        """
        Apply rolling window stabilization to detection results.
        
        Returns:
            dict: Stabilized detection result
        """
        if len(self.detection_history) < ROLLING_WINDOW_SIZE:
            # Not enough history yet, return latest result
            return self.detection_history[-1] if self.detection_history else {
                "sound": "Silence",
                "confidence": 0.95,
                "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
            }
        
        # Count occurrences of each sound type in the window
        sound_counts = {}
        total_confidence = {}
        
        for result in self.detection_history:
            sound = result["sound"]
            confidence = result["confidence"]
            
            if sound not in sound_counts:
                sound_counts[sound] = 0
                total_confidence[sound] = 0
            
            sound_counts[sound] += 1
            total_confidence[sound] += confidence
        
        # Find the most frequent sound type
        most_frequent_sound = max(sound_counts, key=sound_counts.get)
        frequency = sound_counts[most_frequent_sound]
        
        # Only change classification if >= 4 out of 5 frames match
        if frequency >= 4:
            avg_confidence = total_confidence[most_frequent_sound] / frequency
            return {
                "sound": most_frequent_sound,
                "confidence": float(avg_confidence),
                "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
            }
        else:
            # Keep current classification to prevent flickering
            return self.detection_history[-1]

# Global detector instance
detector = SoundDetector()

async def handle_client(websocket, path):
    """
    Handle WebSocket client connection.
    
    Args:
        websocket: WebSocket connection
        path: Request path
    """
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
                    audio_data = data.get("audio_data", [])
                    
                    # Convert to numpy array if needed
                    if isinstance(audio_data, list):
                        audio_data = np.array(audio_data, dtype=np.float32)
                    
                    # Detect sound
                    result = detector.detect_sound(audio_data)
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

async def main():
    """
    Start the WebSocket server.
    """
    port = 8765
    print(f"Starting EcoSound AI Monitor WebSocket server on port {port}")
    
    try:
        # Create the server
        server = await websockets.serve(handle_client, "127.0.0.1", port)
        print("WebSocket server started successfully")
        print("Available sound classes:")
        for i, sound_class in enumerate(SOUND_CLASSES):
            print(f"  {i+1}. {sound_class}")
        print(f"\nWebSocket endpoint: ws://127.0.0.1:{port}")
        print("Press Ctrl+C to stop the server")
        
        # Keep the server running
        await server.wait_closed()
    except Exception as e:
        print(f"Failed to start WebSocket server: {e}")
        import traceback
        traceback.print_exc()
        sys.exit(1)

if __name__ == "__main__":
    asyncio.run(main())