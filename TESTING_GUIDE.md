# EcoSound AI Monitor - Testing Guide

This guide provides comprehensive instructions for testing all components of the EcoSound AI Monitor system.

## 📋 Testing Overview

The EcoSound system consists of multiple components that need thorough testing:

1. **Frontend UI** - User interface and interactions
2. **Backend API** - PHP services and database operations
3. **AI Model** - Machine learning sound classification
4. **WebSocket Server** - Real-time audio streaming
5. **HTTP API** - RESTful endpoints
6. **Database** - Data storage and retrieval
7. **Integration** - Component interoperability

## 🧪 Testing Strategy

### Test Types
- **Unit Tests**: Individual component functionality
- **Integration Tests**: Component interactions
- **System Tests**: End-to-end workflows
- **Performance Tests**: Speed and resource usage
- **Security Tests**: Access control and data protection
- **User Acceptance Tests**: Real-world scenarios

### Test Environments
- **Development**: Local development environment
- **Staging**: Pre-production testing environment
- **Production**: Live system (limited testing)

## 🔧 Unit Testing

### Frontend Unit Tests

#### Dashboard Components
```javascript
// Test enhanced monitoring panel
describe('Enhanced Monitoring Panel', () => {
  test('should initialize with correct default values', () => {
    // Test initial state
  });
  
  test('should connect to WebSocket server', () => {
    // Test WebSocket connection
  });
  
  test('should display detection results', () => {
    // Test UI updates with detection data
  });
  
  test('should handle connection errors', () => {
    // Test error handling
  });
});
```

#### Audio Processing Functions
```javascript
// Test audio data handling
describe('Audio Processing', () => {
  test('should convert audio data to correct format', () => {
    // Test audio data conversion
  });
  
  test('should handle empty audio chunks', () => {
    // Test edge cases
  });
  
  test('should apply noise reduction', () => {
    // Test preprocessing functions
  });
});
```

### Backend Unit Tests

#### PHP API Endpoints
```php
// Test sound event API
class SoundEventTest extends PHPUnitTestCase {
    public function testSaveSoundEvent() {
        // Test saving sound events to database
    }
    
    public function testGetSoundEvents() {
        // Test retrieving sound events
    }
    
    public function testEventCounts() {
        // Test event counting functionality
    }
}
```

#### Database Operations
```php
// Test database queries
class DatabaseTest extends PHPUnitTestCase {
    public function testUserAuthentication() {
        // Test user login functionality
    }
    
    public function testSoundEventInsertion() {
        // Test inserting sound events
    }
    
    public function testDataIntegrity() {
        // Test data consistency
    }
}
```

### AI Model Unit Tests

#### Feature Extraction
```python
# Test audio feature extraction
import unittest
import numpy as np
from ai_model.realtime_detection import SoundDetector

class TestFeatureExtraction(unittest.TestCase):
    def setUp(self):
        self.detector = SoundDetector()
    
    def test_mfcc_extraction(self):
        """Test MFCC feature extraction"""
        audio_data = np.random.randn(44100)  # 1 second of random audio
        features = self.detector.extract_features(audio_data)
        self.assertEqual(len(features), 141)  # 13 MFCC + 128 Mel-spec
    
    def test_silence_detection(self):
        """Test silence detection"""
        silent_audio = np.zeros(44100)  # 1 second of silence
        result = self.detector.detect_sound(silent_audio)
        self.assertEqual(result['sound'], 'Silence')
```

#### Model Prediction
```python
# Test model predictions
class TestModelPrediction(unittest.TestCase):
    def test_high_confidence_detection(self):
        """Test high confidence detections"""
        # Simulate high confidence audio
        pass
    
    def test_low_confidence_rejection(self):
        """Test low confidence rejection"""
        # Test confidence thresholding
        pass
    
    def test_rolling_window_stabilization(self):
        """Test rolling window stabilization"""
        # Test classification stability
        pass
```

## 🔗 Integration Testing

### WebSocket Integration
```python
# Test WebSocket server integration
import asyncio
import websockets
import json

class TestWebSocketIntegration(unittest.TestCase):
    def test_connection_establishment(self):
        """Test WebSocket connection"""
        # Test connection handshake
        pass
    
    def test_audio_streaming(self):
        """Test real-time audio streaming"""
        # Test audio chunk transmission
        pass
    
    def test_detection_response(self):
        """Test detection result format"""
        # Test response structure
        pass
```

### HTTP API Integration
```python
# Test HTTP API integration
import requests

class TestHttpApiIntegration(unittest.TestCase):
    def setUp(self):
        self.base_url = 'http://localhost:8767'
    
    def test_detect_endpoint(self):
        """Test sound detection endpoint"""
        audio_data = [0.1] * 1024
        response = requests.post(
            f'{self.base_url}/api/detect',
            json={'audio_data': audio_data}
        )
        self.assertEqual(response.status_code, 200)
    
    def test_status_endpoint(self):
        """Test status endpoint"""
        response = requests.get(f'{self.base_url}/api/status')
        self.assertEqual(response.status_code, 200)
```

## 🔄 System Testing

### End-to-End Workflows

#### User Login Flow
1. Navigate to login page
2. Enter valid credentials
3. Submit login form
4. Verify dashboard access
5. Check user role permissions

#### Real-Time Monitoring Flow
1. Start monitoring session
2. Grant microphone access
3. Verify WebSocket connection
4. Process audio chunks
5. Display detection results
6. Log events to database
7. Stop monitoring session

#### Analytics Reporting Flow
1. Navigate to analytics page
2. Select date range
3. Generate report
4. Verify data accuracy
5. Export report in different formats

### Edge Case Testing

#### Network Disruptions
- Test WebSocket reconnection
- Handle HTTP API timeouts
- Manage database connection failures
- Graceful degradation scenarios

#### Audio Quality Variations
- Test with noisy audio
- Test with low-volume audio
- Test with distorted audio
- Test with mixed sound sources

#### Data Integrity
- Test concurrent database access
- Verify transaction handling
- Check data validation
- Test error recovery

## 🚀 Performance Testing

### Load Testing
```python
# Test system under load
import concurrent.futures
import requests
import time

def simulate_user_session():
    """Simulate a user monitoring session"""
    # Simulate user interactions
    pass

def load_test(duration=60, concurrent_users=10):
    """Run load test with multiple concurrent users"""
    start_time = time.time()
    
    with concurrent.futures.ThreadPoolExecutor(max_workers=concurrent_users) as executor:
        futures = [executor.submit(simulate_user_session) for _ in range(concurrent_users)]
        concurrent.futures.wait(futures)
    
    end_time = time.time()
    print(f"Load test completed in {end_time - start_time:.2f} seconds")
```

### Stress Testing
- Maximum concurrent WebSocket connections
- Database query performance under load
- Memory usage with prolonged monitoring
- CPU utilization during peak processing

### Benchmark Testing
- Audio processing speed
- Model inference time
- Database query response times
- UI rendering performance

## 🛡️ Security Testing

### Authentication Testing
- Valid login credentials
- Invalid login attempts
- Session timeout handling
- Password strength requirements

### Authorization Testing
- Role-based access control
- Protected resource access
- Admin-only functionality
- Cross-role privilege escalation

### Data Security Testing
- SQL injection prevention
- Cross-site scripting (XSS) protection
- Cross-site request forgery (CSRF) protection
- Sensitive data exposure prevention

### Network Security Testing
- Port scanning resistance
- Denial of service resilience
- Man-in-the-middle attack prevention
- Secure communication protocols

## 🧑‍💼 User Acceptance Testing

### User Story Testing

#### Forest Ranger Role
1. **As a forest ranger, I want to monitor illegal activities in real-time**
   - Start monitoring session
   - Receive immediate alerts
   - View detection history
   - Export incident reports

2. **As a forest ranger, I want to analyze trends in illegal activities**
   - Access analytics dashboard
   - Generate monthly reports
   - Identify hotspots
   - Share findings with authorities

#### Admin Role
1. **As an admin, I want to manage user accounts