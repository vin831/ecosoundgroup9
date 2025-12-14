#!/usr/bin/env python3
"""
EcoSound AI Monitor - Real-Time Detection System

This script provides real-time illegal environmental activity sound detection
using a trained TensorFlow model and WebSocket streaming.
"""

import asyncio
import websockets
import json
import numpy as np
import librosa
import tensorflow as tf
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

# Audio preprocessing parameters
SAMPLE_RATE = 22050
DURATION = 2  # seconds
N_MFCC = 13
N_MELS = 128
HOP_LENGTH = 512
N_FFT = 2048

# Confidence threshold
CONFIDENCE_THRESHOLD = 0.60

# Rolling window for stabilization
ROLLING_WINDOW_SIZE = 5

class SoundDetector:
    """
    Real-time sound detector using trained TensorFlow model.
    """
    
    def __init__(self, model_path="ecosound_model.h5", classes_path="classes.json"):
        """
        Initialize the sound detector.
        
        Args:
            model_path (str): Path to trained model
            classes_path (str): Path to classes JSON file
        """
        self.model = None
        self.classes = None
        self.detection_history = deque(maxlen=ROLLING_WINDOW_SIZE)
        
        # Load model and classes
        if os.path.exists(model_path):
            print(f"Loading model from {model_path}...")
            self.model = tf.keras.models.load_model(model_path)
        else:
            print(f"Model file {model_path} not found. Using simulation mode.")
            
        if os.path.exists(classes_path):
            import json
            with open(classes_path, 'r') as f:
                self.classes = json.load(f)
            # Convert string keys to integers
            self.classes = {int(k): v for k, v in self.classes.items()}
        else:
            print(f"Classes file {classes_path} not found. Using default classes.")
            self.classes = {i: cls for i, cls in enumerate(SOUND_CLASSES)}
    
    def extract_features(self, audio_data):
        """
        Extract MFCC and Mel-spectrogram features from audio data.
        
        Args:
            audio_data (np.array): Audio data array
            
        Returns:
            np.array: Combined features (MFCC + Mel-spectrogram)
        """
        try:
            # Ensure audio_data is the correct type
            if isinstance(audio_data, list):
                audio_data = np.array(audio_data, dtype=np.float32)
            
            # Normalize audio data to [-1, 1] range
            if np.max(np.abs(audio_data)) > 0:
                audio_data = audio_data / np.max(np.abs(audio_data))
            
            # Apply noise reduction
            audio_data = librosa.effects.remix(audio_data, intervals=librosa.effects.split(audio_data, top_db=20))
            
            # Extract MFCC features
            mfccs = librosa.feature.mfcc(y=audio_data, sr=SAMPLE_RATE, n_mfcc=N_MFCC, 
                                       n_fft=N_FFT, hop_length=HOP_LENGTH)
            mfccs = np.mean(mfccs.T, axis=0)
            
            # Extract Mel-spectrogram features
            mel_spec = librosa.feature.melspectrogram(y=audio_data, sr=SAMPLE_RATE, 
                                                    n_mels=N_MELS, n_fft=N_FFT, hop_length=HOP_LENGTH)
            mel_spec = np.mean(mel_spec.T, axis=0)
            
            # Combine features
            features = np.concatenate([mfccs, mel_spec])
            
            return features
        except Exception as e:
            print(f"Error extracting features: {e}")
            # Return zero features if error
            return np.zeros(N_MFCC + N_MELS)
    
    def detect_sound(self, audio_data):
        """
        Detect sound from audio data.
        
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
        
        # Extract features
        features = self.extract_features(audio_data)
        
        # If model is not loaded, simulate detection
        if self.model is None:
            return self.simulate_detection()
        
        # Reshape features for model input
        features = features.reshape(1, -1)
        
        # Predict using model
        predictions = self.model.predict(features, verbose=0)
        predicted_class = np.argmax(predictions[0])
        confidence = float(predictions[0][predicted_class])
        
        # Get class name
        sound_type = self.classes.get(predicted_class, "Unknown")
        
        # Apply confidence threshold
        if confidence < CONFIDENCE_THRESHOLD:
            sound_type = "Silence"
            confidence = 0.95
        
        result = {
            "sound": sound_type,
            "confidence": confidence,
            "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        }
        
        # Add to detection history for stabilization
        self.detection_history.append(result)
        
        # Apply rolling window stabilization
        stabilized_result = self.stabilize_detection()
        
        return stabilized_result
    
    def simulate_detection(self):
        """
        Simulate detection for demonstration purposes.
        
        Returns:
            dict: Simulated detection result
        """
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