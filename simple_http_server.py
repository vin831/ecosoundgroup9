import http.server
import json
import random
from datetime import datetime
import sys
import os

# Add the current directory to Python path
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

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

def process_audio_chunk(audio_data):
    """
    Process an audio chunk and return classification results.
    
    In a real implementation, this would call your actual AI model.
    For this example, we'll simulate the process.
    """
    # Simulate classification results
    detected_sound = random.choices(SOUND_CLASSES, weights=[0.1, 0.15, 0.1, 0.05, 0.2, 0.2, 0.15, 0.05], k=1)[0]
    
    # Generate confidence score
    confidence = random.uniform(0.7, 0.99)
    
    # Adjust confidence for dangerous sounds
    if detected_sound in ["Chainsaw", "Explosion"]:
        confidence = random.uniform(0.85, 0.99)
    
    # Create result
    result = {
        "sound_detected": detected_sound,
        "confidence": float(confidence),
        "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
        "severity": get_severity(detected_sound)
    }
    
    return result

class SoundDetectionHandler(http.server.BaseHTTPRequestHandler):
    def do_POST(self):
        if self.path == '/api/detect':
            # Get the content length
            content_length = int(self.headers['Content-Length'])
            post_data = self.rfile.read(content_length)
            
            try:
                # Parse the JSON data
                data = json.loads(post_data.decode('utf-8'))
                
                # Process the audio chunk
                result = process_audio_chunk(data.get('audio_data', []))
                
                # Send response
                self.send_response(200)
                self.send_header('Content-type', 'application/json')
                self.send_header('Access-Control-Allow-Origin', '*')
                self.end_headers()
                
                # Send the result as JSON
                self.wfile.write(json.dumps(result).encode('utf-8'))
                
            except Exception as e:
                # Send error response
                self.send_response(500)
                self.send_header('Content-type', 'application/json')
                self.send_header('Access-Control-Allow-Origin', '*')
                self.end_headers()
                
                error_response = {'error': str(e)}
                self.wfile.write(json.dumps(error_response).encode('utf-8'))
        else:
            # Send 404 for unknown paths
            self.send_response(404)
            self.end_headers()
    
    def do_OPTIONS(self):
        # Handle CORS preflight requests
        self.send_response(200)
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Access-Control-Allow-Methods', 'POST, OPTIONS')
        self.send_header('Access-Control-Allow-Headers', 'Content-Type')
        self.end_headers()

if __name__ == '__main__':
    port = 8766
    server_address = ('127.0.0.1', port)
    httpd = http.server.HTTPServer(server_address, SoundDetectionHandler)
    print(f"HTTP server started on port {port}")
    httpd.serve_forever()