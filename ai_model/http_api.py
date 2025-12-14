#!/usr/bin/env python3
"""
EcoSound AI Monitor - HTTP API Wrapper

This script provides an HTTP API wrapper for the real-time illegal activity 
sound detection system using TensorFlow model.
"""

import numpy as np
from datetime import datetime
from flask import Flask, request, jsonify
from flask_cors import CORS
import sys
import os

# Add the current directory to Python path
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

# Import our real-time detection system
from realtime_detection import SoundDetector

app = Flask(__name__)
CORS(app)  # Enable CORS for all routes

# Global detector instance
sound_detector = SoundDetector()

@app.route('/api/detect', methods=['POST'])
def detect_sound():
    """
    HTTP endpoint for sound detection.
    Receives audio data and returns classification results.
    """
    try:
        # Get audio data from request
        data = request.get_json()
        audio_data = data.get('audio_data')
        
        # Create a mock audio data if none provided
        if audio_data is None:
            audio_data = [0] * 1024  # Mock audio data
        
        # Convert to numpy array if needed
        if isinstance(audio_data, list):
            audio_data = np.array(audio_data, dtype=np.float32)
            
        # Process the audio chunk
        result = sound_detector.detect_sound(audio_data)
        
        return jsonify(result)
        
    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/api/status', methods=['GET'])
def get_status():
    """
    HTTP endpoint to check API status.
    """
    return jsonify({
        'status': 'online',
        'timestamp': datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
        'service': 'EcoSound AI Monitor - Illegal Activity Sound Detection'
    })

@app.route('/api/classes', methods=['GET'])
def get_sound_classes():
    """
    HTTP endpoint to get available sound classes.
    """
    return jsonify({
        'classes': [
            "Chainsaw",           # Illegal logging
            "Gunshot",            # Illegal hunting
            "Explosion",          # Illegal mining
            "Heavy Machinery",    # Backhoe, bulldozer, excavator
            "Abnormal Bird Call", # Rare or danger-alert bird sounds
            "Silence"             # No sound detected
        ]
    })

@app.route('/health', methods=['GET'])
def health_check():
    """
    Health check endpoint.
    """
    return jsonify({'status': 'healthy'}), 200

if __name__ == '__main__':
    print("Starting EcoSound AI Monitor HTTP API...")
    print("Available endpoints:")
    print("  POST /api/detect   - Sound detection")
    print("  GET  /api/status   - API status")
    print("  GET  /api/classes  - Sound classes")
    print("  GET  /health       - Health check")
    
    # Run Flask app
    app.run(host='127.0.0.1', port=8767, debug=False)