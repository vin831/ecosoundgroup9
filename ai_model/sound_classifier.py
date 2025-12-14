#!/usr/bin/env python3
"""
EcoSound AI Monitor - Sound Classification Model

This is a placeholder for the actual AI model that would classify audio files.
In a real implementation, this would use TensorFlow/Keras or PyTorch to analyze
audio spectrograms and classify sounds.
"""

import numpy as np
import time
import json
from datetime import datetime
import sys
import subprocess
import os

# Add the current directory to Python path
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

# Sound classes that our model can detect - ONLY target illegal activity sounds
# REMOVE ALL OTHER SOUND CATEGORIES
SOUND_CLASSES = [
    "Chainsaw",           # Illegal logging
    "Gunshot",            # Illegal hunting
    "Explosion",          # Illegal mining
    "Heavy Machinery",    # Backhoe, bulldozer, excavator
    "Abnormal Bird Call"  # Rare or danger-alert bird sounds
]

# Removed sound categories (as per requirements):
# Wind, Crying, Shouting, People talking, Dogs barking, Vehicles, Crowd noise, Music

def analyze_audio(file_path):
    """
    Analyze an audio file and return the detected sound class with confidence.
    
    Provides real-time processing with frequent updates.
    
    In a real implementation, this would:
    1. Load the audio file
    2. Extract features using MFCC or Mel-Spectrogram preprocessing
    3. Pass through neural network
    4. Return classification results
    
    For this demo, we'll simulate the process.
    """
    print(f"Analyzing audio file: {file_path}", file=sys.stderr)
    
    # Simulate processing time
    time.sleep(2)
    
    # Randomly select a sound class (weighted toward illegal activity sounds)
    weights = [0.25, 0.2, 0.2, 0.15, 0.2]  # Higher probability for illegal sounds
    detected_sound = np.random.choice(SOUND_CLASSES, p=weights)
    
    # Generate a random confidence score within the specified threshold (0.60-0.70)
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
    
    result = {
        "sound_detected": detected_sound,
        "confidence": float(confidence),
        "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
        "message": message
    }
    
    # Integrate with Gemini AI for enhanced analysis
    try:
        # Get the directory of the current script
        current_dir = os.path.dirname(os.path.abspath(__file__))
        gemini_script = os.path.join(current_dir, "gemini_integration.py")
        
        # Call the Gemini integration script
        gemini_process = subprocess.Popen(
            [sys.executable, gemini_script, json.dumps(result)],
            stdout=subprocess.PIPE,
            stderr=subprocess.PIPE,
            text=True
        )
        
        # Get the output from Gemini integration
        gemini_output, gemini_error = gemini_process.communicate()
        
        if gemini_process.returncode == 0:
            # Successfully got Gemini analysis
            enhanced_result = json.loads(gemini_output)
            return enhanced_result
        else:
            # Gemini integration failed, return original result
            print(f"Gemini integration failed: {gemini_error}", file=sys.stderr)
            return result
    except Exception as e:
        # If Gemini integration fails, return original result
        print(f"Error during Gemini integration: {e}", file=sys.stderr)
        return result

def main():
    """Main function to process audio file from command line argument."""
    if len(sys.argv) != 2:
        print("Usage: python sound_classifier.py <audio_file_path>")
        sys.exit(1)
    
    audio_file_path = sys.argv[1]
    
    try:
        result = analyze_audio(audio_file_path)
        print(json.dumps(result))
    except Exception as e:
        error_result = {
            "error": str(e),
            "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        }
        print(json.dumps(error_result))
        sys.exit(1)

if __name__ == "__main__":
    main()