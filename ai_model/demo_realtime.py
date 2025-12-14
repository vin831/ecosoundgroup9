#!/usr/bin/env python3
"""
EcoSound AI Monitor - Real-Time Demo Script

This script demonstrates the real-time illegal activity sound detection system
with the updated requirements and target sounds.
"""

import asyncio
import websockets
import json
import numpy as np
from datetime import datetime
import sys
import os

# Add the current directory to Python path
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

# Target illegal activity sounds
# REMOVE ALL OTHER SOUND CATEGORIES
TARGET_SOUNDS = [
    "Chainsaw",           # Illegal logging
    "Gunshot",            # Illegal hunting
    "Explosion",          # Illegal mining
    "Heavy Machinery",    # Backhoe, bulldozer, excavator
    "Abnormal Bird Call"  # Rare or danger-alert bird sounds
]

# Removed sound categories (as per requirements):
# Wind, Crying, Shouting, People talking, Dogs barking, Vehicles, Crowd noise, Music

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
    
    Provides real-time processing with frequent updates every 1 second.
    
    In a real implementation, this would:
    1. Extract features using MFCC or Mel-Spectrogram preprocessing
    2. Pass through the trained model
    3. Return classification results
    
    For this demo, we'll simulate the process with proper targeting.
    """
    # Simulate processing time
    await asyncio.sleep(0.5)
    
    # Simulate classification results - focus on illegal activity sounds
    weights = [0.25, 0.2, 0.2, 0.15, 0.2]  # Higher probability for illegal sounds
    detected_sound = np.random.choice(TARGET_SOUNDS, p=weights)
    
    # Generate confidence score within specified threshold (0.60-0.70)
    confidence = np.random.uniform(0.6, 0.7)
    
    # For dangerous sounds, ensure confidence is in the upper range of threshold
    if detected_sound in ["Chainsaw", "Explosion", "Gunshot"]:
        confidence = np.random.uniform(0.65, 0.7)
    
    # Create result with proper messaging
    message = "No illegal activity sound detected."
    
    if detected_sound == "Chainsaw":
        message = "Chainsaw detected – possible illegal logging."
    elif detected_sound == "Gunshot":
        message = "Gunshots detected – possible illegal hunting."
    elif detected_sound == "Explosion":
        message = "Explosion/Blasting sounds detected – possible illegal mining."
    elif detected_sound == "Heavy Machinery":
        message = "Heavy machinery detected – possible illegal activity."
    elif detected_sound == "Abnormal Bird Call":
        # Abnormal bird calls = unique frequency spikes + rare species call patterns + danger-alert bird chirps
        message = "Unusual Wildlife Behavior Detected – possible environmental disturbance."
    
    # Create result
    result = {
        "sound_detected": detected_sound,
        "confidence": float(confidence),
        "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
        "severity": get_severity(detected_sound),
        "message": message
    }
    
    return result

async def demo_client():
    """Demo client that simulates real-time audio processing."""
    uri = "ws://localhost:8766"
    
    try:
        async with websockets.connect(uri) as websocket:
            print("Connected to WebSocket server")
            print("Starting real-time illegal activity sound detection...")
            print("Press Ctrl+C to stop")
            
            # Send start monitoring message
            start_msg = {"type": "start_monitoring"}
            await websocket.send(json.dumps(start_msg))
            
            # Listen for results
            try:
                while True:
                    # Simulate sending audio chunks every 1 second
                    audio_chunk_msg = {
                        "type": "audio_chunk",
                        "audio_data": None  # In real implementation, this would be actual audio data
                    }
                    await websocket.send(json.dumps(audio_chunk_msg))
                    
                    # Receive and process result
                    result = await websocket.recv()
                    result_data = json.loads(result)
                    
                    if "error" in result_data:
                        print(f"Error: {result_data['error']}")
                    else:
                        # Display result with proper formatting
                        if result_data.get("message") and result_data["message"] != "No illegal activity sound detected.":
                            print(f"\n[{result_data['timestamp']}] 🚨 DETECTION:")
                            print(f"  Sound: {result_data['sound_detected']}")
                            print(f"  Confidence: {(result_data['confidence'] * 100):.1f}%")
                            print(f"  Message: {result_data['message']}")
                            
                            # Add severity indicator
                            if result_data['severity'] == 'high':
                                print("  Severity: 🔴 HIGH RISK")
                            elif result_data['severity'] == 'medium':
                                print("  Severity: 🟡 MEDIUM RISK")
                            else:
                                print("  Severity: 🟢 LOW RISK")
                        else:
                            print(f"[{result_data['timestamp']}] No illegal activity sound detected.")
                    
                    # Wait 1 second before next chunk (as required)
                    await asyncio.sleep(1)
                    
            except KeyboardInterrupt:
                print("\nStopping monitoring...")
                stop_msg = {"type": "stop_monitoring"}
                await websocket.send(json.dumps(stop_msg))
                
    except Exception as e:
        print(f"Connection error: {e}")

if __name__ == "__main__":
    print("EcoSound AI Monitor - Real-Time Illegal Activity Sound Detection Demo")
    print("=" * 70)
    print("Target Sounds:")
    for sound in TARGET_SOUNDS:
        print(f"  • {sound}")
    print("=" * 70)
    
    try:
        asyncio.run(demo_client())
    except KeyboardInterrupt:
        print("\nDemo stopped by user.")
    except Exception as e:
        print(f"Demo error: {e}")