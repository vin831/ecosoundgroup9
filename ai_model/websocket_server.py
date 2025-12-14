#!/usr/bin/env python3
"""
EcoSound AI Monitor - WebSocket Server

This script provides a WebSocket server for real-time illegal environmental 
activity sound detection using a trained TensorFlow model.
"""

import asyncio
import websockets
import json
import numpy as np
from datetime import datetime
import sys
import os
import logging

# Set up logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# Add the current directory to Python path
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

# Import our simplified real-time detection system (instead of the original)
try:
    from realtime_detection_simple import SoundDetector, SOUND_CLASSES
    logger.info("Using simplified sound detection module")
except ImportError:
    # Fallback to original if simplified version is not available
    try:
        from realtime_detection import SoundDetector, SOUND_CLASSES
        logger.info("Using original sound detection module")
    except ImportError:
        # Create a mock detector for testing
        class SoundDetector:
            def detect_sound(self, audio_data):
                # Mock detection - randomly return different sounds for testing
                import random
                sounds = ["Silence", "Chainsaw", "Gunshot", "Explosion", "Heavy Machinery", "Abnormal Bird Call"]
                sound = random.choice(sounds)
                confidence = random.uniform(0.1, 0.9)
                return {
                    "sound": sound,
                    "confidence": confidence,
                    "timestamp": datetime.now().isoformat()
                }
        SOUND_CLASSES = ["Chainsaw", "Gunshot", "Explosion", "Heavy Machinery", "Abnormal Bird Call", "Silence"]
        logger.warning("Using mock sound detection module")

# Global detector instance
sound_detector = SoundDetector()

def get_severity(sound_type):
    """Determine the severity level of a detected sound."""
    high_risk = ["Chainsaw", "Explosion", "Gunshot"]
    medium_risk = ["Heavy Machinery"]
    
    if sound_type in high_risk:
        return "high"
    elif sound_type in medium_risk:
        return "medium"
    else:
        return "low"

async def process_audio_chunk(audio_data):
    """
    Process an audio chunk and return classification results.
    
    Provides frequent real-time updates every 1 second as required.
    
    In a real implementation, this would:
    1. Extract features using MFCC or Mel-Spectrogram preprocessing
    2. Pass through the trained model
    3. Return classification results
    """
    try:
        # Convert to numpy array if needed
        # Handle different data formats from client
        if isinstance(audio_data, list):
            # Convert list of numbers to numpy array
            # Normalize the data to float32 range [-1, 1] if needed
            audio_data = np.array(audio_data, dtype=np.float32)
            # If data is in byte range [0, 255], normalize to [-1, 1]
            if np.max(audio_data) > 1.0:
                audio_data = (audio_data / 128.0) - 1.0
        
        # Detect sound using our system
        result = sound_detector.detect_sound(audio_data)
        
        # Add severity and message
        sound_type = result["sound"]
        confidence = result["confidence"]
        
        # Create result with proper messaging
        message = "No illegal activity sound detected."
        
        if sound_type == "Chainsaw":
            message = "Chainsaw detected – possible illegal logging."
        elif sound_type == "Gunshot":
            message = "Gunshots detected – possible illegal hunting."
        elif sound_type == "Explosion":
            message = "Explosion/Blasting sounds detected – possible illegal mining."
        elif sound_type == "Heavy Machinery":
            message = "Heavy machinery detected – possible illegal activity."
        elif sound_type == "Abnormal Bird Call":
            # Abnormal bird calls = unique frequency spikes + rare species call patterns + danger-alert bird chirps
            message = "Unusual Wildlife Behavior Detected – possible environmental disturbance."
        elif sound_type == "Silence":
            message = "No sound detected."
        
        # Create result with new format
        formatted_result = {
            "sound": sound_type,
            "confidence": float(confidence),  # Ensure it's a float
            "timestamp": result["timestamp"],
            "severity": get_severity(sound_type),
            "message": message
        }
        
        return formatted_result
    except Exception as e:
        logger.error(f"Error processing audio chunk: {e}")
        import traceback
        traceback.print_exc()
        return {
            "error": f"Processing error: {str(e)}",
            "timestamp": datetime.now().isoformat()
        }

async def handle_client(websocket, path):
    """Handle a WebSocket client connection."""
    client_addr = websocket.remote_address
    logger.info(f"Client connected from {client_addr}")
    
    try:
        async for message in websocket:
            try:
                # Parse the incoming message
                data = json.loads(message)
                
                if data.get("type") == "start_monitoring":
                    logger.info("Starting real-time monitoring")
                    await websocket.send(json.dumps({"status": "monitoring_started"}))
                    
                elif data.get("type") == "audio_chunk":
                    # Process the audio chunk
                    audio_data = data.get("audio_data", [])
                    result = await process_audio_chunk(audio_data)
                    await websocket.send(json.dumps(result))
                    
                elif data.get("type") == "stop_monitoring":
                    logger.info("Stopping real-time monitoring")
                    await websocket.send(json.dumps({"status": "monitoring_stopped"}))
                    
                else:
                    await websocket.send(json.dumps({"error": "Unknown message type"}))
                    
            except json.JSONDecodeError as e:
                logger.error(f"JSON decode error: {e}")
                await websocket.send(json.dumps({"error": "Invalid JSON"}))
            except Exception as e:
                logger.error(f"Error processing message: {e}")
                import traceback
                traceback.print_exc()
                await websocket.send(json.dumps({"error": f"Message processing error: {str(e)}"}))
                
    except websockets.exceptions.ConnectionClosed:
        logger.info("Client disconnected")
    except Exception as e:
        logger.error(f"Error handling client: {e}")
        import traceback
        traceback.print_exc()
        try:
            await websocket.send(json.dumps({"error": str(e)}))
        except:
            pass  # Client may have disconnected

async def main():
    """Start the WebSocket server."""
    port = 8765  # Changed from 8766 to match frontend expectation
    logger.info(f"Starting WebSocket server on port {port}")
    
    try:
        # Create the server
        server = await websockets.serve(handle_client, "127.0.0.1", port)
        logger.info("WebSocket server started successfully")
        # Keep the server running
        await server.wait_closed()
    except Exception as e:
        logger.error(f"Failed to start WebSocket server: {e}")
        import traceback
        traceback.print_exc()
        sys.exit(1)

if __name__ == "__main__":
    asyncio.run(main())