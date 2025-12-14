#!/usr/bin/env python3
"""
EcoSound AI Monitor - Gemini AI Integration

This script integrates Google's Gemini AI for enhanced environmental sound analysis
and contextual understanding of detected sounds.
"""

import os
import json
import sys
import time
from datetime import datetime

# Try to import Google Generative AI, fallback if not available
try:
    import google.generativeai as genai
    GEMINI_AVAILABLE = True
except ImportError:
    genai = None
    GEMINI_AVAILABLE = False
    print("Google Generative AI library not installed. Running in simulation mode.", file=sys.stderr)

from dotenv import load_dotenv

# Load environment variables
load_dotenv()

# Configure Gemini API
GEMINI_API_KEY = os.getenv('GEMINI_API_KEY')
if GEMINI_API_KEY and GEMINI_AVAILABLE:
    genai.configure(api_key=GEMINI_API_KEY)

class GeminiSoundAnalyzer:
    def __init__(self):
        """Initialize the Gemini sound analyzer."""
        self.model = None
        if GEMINI_API_KEY and GEMINI_AVAILABLE:
            try:
                # Initialize the Gemini model
                self.model = genai.GenerativeModel('gemini-pro')
                print("Gemini AI model initialized successfully!", file=sys.stderr)
            except Exception as e:
                print(f"Failed to initialize Gemini model: {e}", file=sys.stderr)
                self.model = None
        else:
            if not GEMINI_AVAILABLE:
                print("Google Generative AI library not installed. Running in simulation mode.", file=sys.stderr)
            elif not GEMINI_API_KEY:
                print("GEMINI_API_KEY not found. Running in simulation mode.", file=sys.stderr)
    
    def analyze_sound_context(self, sound_data):
        """
        Analyze the context and implications of detected sounds using Gemini AI.
        
        Args:
            sound_data (dict): Sound detection data from the existing system
            
        Returns:
            dict: Enhanced analysis with contextual insights
        """
        if not self.model or not GEMINI_AVAILABLE:
            # Return simulated response if Gemini is not available
            return self._simulate_gemini_analysis(sound_data)
        
        try:
            # Create a prompt for Gemini to analyze the sound detection
            prompt = self._create_analysis_prompt(sound_data)
            
            # Generate response from Gemini
            response = self.model.generate_content(prompt)
            
            # Parse and return the analysis
            return self._parse_gemini_response(response, sound_data)
            
        except Exception as e:
            print(f"Error during Gemini analysis: {e}", file=sys.stderr)
            # Fallback to simulation
            return self._simulate_gemini_analysis(sound_data)
    
    def _create_analysis_prompt(self, sound_data):
        """Create a detailed prompt for Gemini AI analysis."""
        sound_type = sound_data.get('sound_detected', 'Unknown')
        confidence = sound_data.get('confidence', 0)
        probabilities = sound_data.get('probabilities', {})
        timestamp = sound_data.get('timestamp', '')
        severity = sound_data.get('severity', 'low')
        
        prompt = f"""
        As an environmental protection AI assistant, analyze the following sound detection event:

        Sound Detected: {sound_type}
        Confidence Level: {confidence:.2%}
        Severity: {severity}
        Timestamp: {timestamp}

        Probability Distribution:
        {json.dumps(probabilities, indent=2)}

        Based on this information, please provide:
        1. A brief assessment of the environmental threat level
        2. Recommended immediate actions for environmental authorities
        3. Potential ecological impact of this activity
        4. Suggestions for follow-up monitoring
        5. Any additional contextual insights

        Keep your response concise but informative, focused on environmental protection.
        Format your response as a JSON object with these keys:
        - threat_assessment
        - recommended_actions
        - ecological_impact
        - monitoring_suggestions
        - additional_insights
        """
        
        return prompt
    
    def _parse_gemini_response(self, response, sound_data):
        """Parse Gemini's response and format it properly."""
        try:
            # Try to parse Gemini's response as JSON
            analysis = json.loads(response.text)
        except json.JSONDecodeError:
            # If not valid JSON, create a structured response from text
            analysis = {
                "threat_assessment": "Analysis completed",
                "recommended_actions": response.text[:200] + "..." if len(response.text) > 200 else response.text,
                "ecological_impact": "See recommended actions for details",
                "monitoring_suggestions": "Continue monitoring the area",
                "additional_insights": "Gemini provided contextual analysis"
            }
        
        # Combine with original sound data
        enhanced_analysis = {
            **sound_data,
            "gemini_analysis": analysis,
            "analysis_timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        }
        
        return enhanced_analysis
    
    def _simulate_gemini_analysis(self, sound_data):
        """Simulate Gemini analysis when API is not available."""
        sound_type = sound_data.get('sound_detected', 'Unknown')
        
        # Create simulated analysis based on sound type
        if sound_type == "Chainsaw":
            analysis = {
                "threat_assessment": "HIGH - Illegal logging activity detected",
                "recommended_actions": "Dispatch forest rangers immediately to investigate and stop illegal logging",
                "ecological_impact": "Direct tree loss, habitat destruction, potential soil erosion",
                "monitoring_suggestions": "Increase monitoring frequency in this area for the next 24 hours",
                "additional_insights": "Pattern suggests organized illegal logging operation"
            }
        elif sound_type in ["Explosion", "Gunshot"]:
            analysis = {
                "threat_assessment": "HIGH - Potential poaching or illegal mining activity",
                "recommended_actions": "Alert law enforcement and environmental protection agencies immediately",
                "ecological_impact": "Potential wildlife disturbance, habitat destruction",
                "monitoring_suggestions": "Deploy additional sensors in surrounding areas",
                "additional_insights": "Activity may be part of larger illegal operation"
            }
        elif sound_type == "Truck":
            analysis = {
                "threat_assessment": "MEDIUM - Potential illegal transport of timber or resources",
                "recommended_actions": "Monitor truck movement patterns, verify transport permits",
                "ecological_impact": "Potential overharvesting of forest resources",
                "monitoring_suggestions": "Track vehicle movement in and out of protected areas",
                "additional_insights": "Could indicate organized illegal logging network"
            }
        else:
            analysis = {
                "threat_assessment": "LOW - Normal environmental sounds",
                "recommended_actions": "Continue routine monitoring",
                "ecological_impact": "Minimal to none",
                "monitoring_suggestions": "Maintain standard monitoring protocols",
                "additional_insights": "No immediate environmental threats detected"
            }
        
        # Combine with original sound data
        enhanced_analysis = {
            **sound_data,
            "gemini_analysis": analysis,
            "analysis_timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        }
        
        return enhanced_analysis

def main():
    """Main function to process sound detection data and provide Gemini analysis."""
    if len(sys.argv) != 2:
        print("Usage: python gemini_integration.py <sound_detection_json>")
        sys.exit(1)
    
    try:
        # Read sound detection data from stdin or argument
        sound_detection_json = sys.argv[1]
        sound_data = json.loads(sound_detection_json)
        
        # Initialize Gemini analyzer
        analyzer = GeminiSoundAnalyzer()
        
        # Analyze with Gemini
        enhanced_analysis = analyzer.analyze_sound_context(sound_data)
        
        # Output the enhanced analysis
        print(json.dumps(enhanced_analysis))
        
    except Exception as e:
        error_result = {
            "error": str(e),
            "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        }
        print(json.dumps(error_result))
        sys.exit(1)

if __name__ == "__main__":
    main()