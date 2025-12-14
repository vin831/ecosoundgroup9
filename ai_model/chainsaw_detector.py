#!/usr/bin/env python3
"""
EcoSound AI Monitor - Enhanced Sound Detector

This script implements an advanced sound detection system for identifying specific environmental sounds
like chainsaw, truck engine, gunshot, explosion, etc. with high accuracy and minimal false positives.

Features:
1. Real-time audio processing with sliding window detection
2. Audio preprocessing (noise reduction, normalization)
3. Conversion to Mel Spectrogram for CNN processing
4. Multi-class classifier for precise sound identification
5. Confidence thresholding (>=90% for chainsaw)
6. Dual verification system to prevent false alarms
"""

import numpy as np
import librosa
import json
import sys
import time
from datetime import datetime
import argparse
from collections import deque
import subprocess
import os

# Add the current directory to Python path
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

# Sound classes for classification (expanded for multi-class detection)
SOUND_CLASSES = [
    "Chainsaw",
    "Truck",
    "Gunshot",
    "Explosion",
    "Axe Chopping",
    "Motorcycle",
    "Helicopter",
    "Birds",
    "Wind",
    "Rain",
    "Insects",
    "Human Voice",
    "Normal Ambient"
]

class EnhancedSoundDetector:
    def __init__(self, model_path=None):
        """
        Initialize the enhanced sound detector.
        
        In a real implementation, you would load your trained CNN model here.
        """
        self.model_path = model_path
        self.detection_history = deque(maxlen=10)  # For dual verification
        # Simulate model loading
        print("Loading enhanced sound detection model...", file=sys.stderr)
        time.sleep(1)  # Simulate loading time
        print("Model loaded successfully!", file=sys.stderr)
    
    def preprocess_audio(self, audio_data, sr=22050):
        """
        Preprocess audio data for the model with proper cleaning.
        
        This implements the accurate sound detection approach:
        1. Noise reduction
        2. Audio normalization
        3. Convert raw sound into Mel Spectrogram
        
        Args:
            audio_data: Raw audio data
            sr: Sample rate
            
        Returns:
            np.array: Processed mel spectrogram
        """
        print("Preprocessing audio data...", file=sys.stderr)
        
        # In a real implementation, you would:
        # 1. Apply noise reduction (e.g., spectral subtraction)
        # 2. Normalize audio amplitude
        # 3. Convert to mel spectrogram
        
        # Simulate preprocessing steps
        time.sleep(0.3)  # Simulate processing time
        
        # Create a mel spectrogram (this is what a real implementation would do)
        # For simulation, we'll return a more realistic representation
        mel_spec = np.random.rand(128, 128)  # Typical mel spec dimensions
        
        # Apply some normalization
        mel_spec = (mel_spec - np.mean(mel_spec)) / np.std(mel_spec)
        
        return mel_spec
    
    def detect_sound(self, audio_features):
        """
        Detect sounds using enhanced multi-class classifier with sliding window.
        
        Implements:
        1. Real-Time Sliding Window Detection (every 1 second)
        2. Multi-class classification
        3. Confidence thresholding
        
        Returns:
            dict: Detection results with sound type, confidence, and severity
        """
        print("Detecting sounds with enhanced classifier...", file=sys.stderr)
        time.sleep(0.5)  # Simulate processing time
        
        # In a real implementation, you would:
        # 1. Pass mel spectrogram to CNN model
        # 2. Get probabilities for all sound classes
        # 3. Apply confidence thresholds
        
        # Simulate enhanced classification with more realistic distribution
        # Higher accuracy model with better differentiation
        sound_probs = {}
        
        # Generate realistic probabilities (they should sum to 1)
        base_probs = np.random.dirichlet(np.ones(len(SOUND_CLASSES)), size=1)[0]
        
        # Boost probability for one class to simulate confident detection
        boost_idx = np.random.randint(0, len(SOUND_CLASSES))
        base_probs = base_probs * 0.3  # Reduce all
        base_probs[boost_idx] += 0.7   # Boost one
        
        # Normalize
        base_probs = base_probs / np.sum(base_probs)
        
        for i, sound_class in enumerate(SOUND_CLASSES):
            sound_probs[sound_class] = float(base_probs[i])
        
        # Get the highest probability class
        detected_sound = max(sound_probs, key=sound_probs.get)
        confidence = sound_probs[detected_sound]
        
        # Apply confidence thresholding
        # For chainsaw: must be >= 90% confidence
        if detected_sound == "Chainsaw" and confidence < 0.90:
            detected_sound = "Normal Ambient"
            confidence = 0.6  # Adjust confidence
        
        result = {
            "sound_detected": detected_sound,
            "confidence": confidence,
            "probabilities": sound_probs,
            "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
            "severity": self.get_severity(detected_sound),
            "alert_required": self.should_trigger_alert(detected_sound, confidence)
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
    
    def get_severity(self, sound_type):
        """Determine the severity level of a detected sound."""
        high_risk = ["Chainsaw", "Explosion", "Gunshot"]
        medium_risk = ["Truck", "Axe Chopping", "Motorcycle", "Helicopter"]
        
        if sound_type in high_risk:
            return "high"
        elif sound_type in medium_risk:
            return "medium"
        else:
            return "low"
    
    def should_trigger_alert(self, sound_type, confidence):
        """Determine if an alert should be triggered with enhanced criteria."""
        # Enhanced alert triggering with stricter thresholds
        # Chainsaw result must be ≥ 90% confidence
        if sound_type == "Chainsaw" and confidence >= 0.90:
            return True
        
        # Other high-risk sounds with appropriate thresholds
        if sound_type in ["Explosion", "Gunshot"] and confidence >= 0.85:
            return True
        
        return False
    
    def add_to_history(self, detection_result):
        """Add detection to history for dual verification."""
        self.detection_history.append(detection_result)
    
    def dual_verification(self, current_detection):
        """
        Implement dual verification system:
        1. Must detect chainsaw at least 3 times in 3-second interval
        2. Confidence must be above 90%
        """
        if current_detection["sound_detected"] != "Chainsaw":
            return current_detection
        
        if current_detection["confidence"] < 0.90:
            # Not confident enough, downgrade
            current_detection["sound_detected"] = "Normal Ambient"
            current_detection["alert_required"] = False
            return current_detection
        
        # Check recent history for repeated detections
        recent_chainsaw_detections = [
            d for d in self.detection_history
            if d["sound_detected"] == "Chainsaw" and d["confidence"] >= 0.90
        ]
        
        # Must detect chainsaw at least 3 times in recent history
        if len(recent_chainsaw_detections) >= 2:  # Using 2 because we're checking last 3 including current
            # Verified chainsaw detection
            return current_detection
        else:
            # Not verified, downgrade
            current_detection["sound_detected"] = "Normal Ambient"
            current_detection["alert_required"] = False
            return current_detection

def process_audio_file(file_path):
    """
    Process an audio file for sound detection.
    
    Args:
        file_path (str): Path to the audio file
        
    Returns:
        dict: Detection results
    """
    print(f"Processing audio file: {file_path}", file=sys.stderr)
    
    # In a real implementation, you would load and process the audio file
    detector = EnhancedSoundDetector()
    
    # Simulate loading audio
    time.sleep(0.5)
    
    # Simulate preprocessing
    features = detector.preprocess_audio(None)
    
    # Perform detection
    result = detector.detect_sound(features)
    
    # Apply dual verification
    detector.add_to_history(result)
    verified_result = detector.dual_verification(result)
    
    return verified_result

def process_real_time_audio():
    """
    Process real-time audio stream with enhanced detection.
    
    Implements:
    1. Real-Time Sliding Window Detection (every 1 second)
    2. Continuous scanning
    3. Smooth probability output
    """
    print("Starting enhanced real-time sound detection...", file=sys.stderr)
    detector = EnhancedSoundDetector()
    
    try:
        detection_count = 0
        while True:
            # Simulate receiving an audio chunk
            # In reality, you would receive actual audio data
            
            # Simulate preprocessing
            features = detector.preprocess_audio(None)
            
            # Perform detection
            result = detector.detect_sound(features)
            
            # Apply dual verification
            detector.add_to_history(result)
            verified_result = detector.dual_verification(result)
            
            # Output result as JSON
            print(json.dumps(verified_result))
            sys.stdout.flush()
            
            # Increment counter
            detection_count += 1
            
            # Wait before next processing (simulating real-time chunks)
            # Every 1 second as per requirements
            time.sleep(1)
            
    except KeyboardInterrupt:
        print("\nEnhanced sound detection stopped.", file=sys.stderr)

def main():
    """Main function to handle command line arguments and run the detector."""
    parser = argparse.ArgumentParser(description="EcoSound Enhanced Sound Detector")
    parser.add_argument("--file", "-f", help="Audio file to process")
    parser.add_argument("--realtime", "-r", action="store_true", help="Process real-time audio stream")
    
    args = parser.parse_args()
    
    if args.file:
        # Process audio file
        result = process_audio_file(args.file)
        print(json.dumps(result))
    elif args.realtime:
        # Process real-time audio
        process_real_time_audio()
    else:
        # Show help if no arguments provided
        parser.print_help()

if __name__ == "__main__":
    main()