#!/usr/bin/env python3
"""
Test script for Gemini AI integration with EcoSound AI Monitor
"""

import json
import sys
import os
from datetime import datetime

# Add the current directory to Python path
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

def test_gemini_integration():
    """Test the Gemini AI integration with sample sound detection data."""
    
    # Sample sound detection data
    sample_detections = [
        {
            "sound_detected": "Chainsaw",
            "confidence": 0.95,
            "probabilities": {
                "Chainsaw": 0.95,
                "Truck": 0.02,
                "Gunshot": 0.01,
                "Explosion": 0.005,
                "Axe Chopping": 0.01,
                "Birds": 0.003,
                "Wind": 0.002,
                "Normal Ambient": 0.0
            },
            "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
            "severity": "high",
            "alert_required": True
        },
        {
            "sound_detected": "Birds",
            "confidence": 0.85,
            "probabilities": {
                "Chainsaw": 0.01,
                "Truck": 0.02,
                "Gunshot": 0.005,
                "Explosion": 0.005,
                "Axe Chopping": 0.01,
                "Birds": 0.85,
                "Wind": 0.08,
                "Normal Ambient": 0.02
            },
            "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
            "severity": "low",
            "alert_required": False
        }
    ]
    
    # Import the Gemini analyzer
    try:
        from gemini_integration import GeminiSoundAnalyzer
        analyzer = GeminiSoundAnalyzer()
        
        print("Testing Gemini AI integration with EcoSound AI Monitor...")
        print("=" * 60)
        
        for i, detection in enumerate(sample_detections, 1):
            print(f"\nTest {i}: {detection['sound_detected']} detection")
            print("-" * 40)
            
            # Analyze with Gemini
            enhanced_analysis = analyzer.analyze_sound_context(detection)
            
            # Display results
            print(f"Sound Detected: {enhanced_analysis['sound_detected']}")
            print(f"Confidence: {enhanced_analysis['confidence']:.2%}")
            print(f"Severity: {enhanced_analysis['severity']}")
            
            if 'gemini_analysis' in enhanced_analysis:
                gemini_analysis = enhanced_analysis['gemini_analysis']
                print(f"\nGemini AI Analysis:")
                print(f"  Threat Assessment: {gemini_analysis['threat_assessment']}")
                print(f"  Recommended Actions: {gemini_analysis['recommended_actions']}")
                print(f"  Ecological Impact: {gemini_analysis['ecological_impact']}")
                print(f"  Monitoring Suggestions: {gemini_analysis['monitoring_suggestions']}")
                print(f"  Additional Insights: {gemini_analysis['additional_insights']}")
            else:
                print("Gemini analysis not available.")
            
            print()
        
        print("=" * 60)
        print("Gemini AI integration test completed successfully!")
        
    except Exception as e:
        print(f"Error during testing: {e}")
        sys.exit(1)

if __name__ == "__main__":
    test_gemini_integration()