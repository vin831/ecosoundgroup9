# Testing Guide

## 🧪 Overview

This document outlines the testing strategy for the EcoSound AI Monitor system. The testing approach includes unit tests, integration tests, end-to-end tests, and performance tests to ensure the reliability and quality of the application.

## 🎯 Testing Objectives

1. **Functional Correctness**: Verify that all features work as intended
2. **Performance**: Ensure real-time processing meets latency requirements
3. **Reliability**: Confirm system stability under various conditions
4. **Security**: Validate authentication and data protection mechanisms
5. **Usability**: Test user interface and experience

## 🧱 Testing Layers

### Unit Tests
- Test individual functions and components in isolation
- Focus on business logic in services
- Mock external dependencies
- Target: 80% code coverage

### Integration Tests
- Test interactions between components
- Validate API endpoints
- Test database operations
- Verify WebSocket communication

### End-to-End Tests
- Simulate real user workflows
- Test complete user journeys
- Validate UI interactions
- Check cross-component functionality

### Performance Tests
- Measure response times
- Test concurrent user handling
- Validate real-time processing speed
- Check resource utilization

## 🧪 Unit Testing

### Backend Unit Tests

#### Detection Service
```javascript
// Test audio processing
describe('DetectionService', () => {
  describe('processAudio', () => {
    it('should detect silence when no audio is present', async () => {
      const result = await detectionService.processAudio([]);
      expect(result.sound).toBe('silence');
      expect(result.confidence).toBeGreaterThan(0.9);
    });

    it('should detect threats with high confidence', async () => {
      // Mock high-amplitude audio data that should trigger threat detection
      const audioData = new Array(44100).fill(0.9);
      const result = await detectionService.processAudio(audioData);
      
      // Should either detect a threat or have high confidence in detection
      expect(result.confidence).toBeGreaterThan(0.8);
    });
  });

  describe('isThreatClass', () => {
    it('should identify threat classes correctly', () => {
      expect(detectionService.isThreatClass('chainsaw')).toBe(true);
      expect(detectionService.isThreatClass('birds')).toBe(false);
    });
  });
});
```

#### Audio Service
```javascript
// Test audio processing functions
describe('AudioService', () => {
  describe('normalize', () => {
    it('should normalize audio data to [-1, 1] range', () => {
      const testData = new Float32Array([2, 4, 6, 8, 10]);
      const normalized = audioService.normalize(testData);
      
      // Check that all values are in [-1, 1] range
      for (let value of normalized) {
        expect(value).toBeGreaterThanOrEqual(-1);
        expect(value).toBeLessThanOrEqual(1);
      }
      
      // Check that maximum value is 1 or -1
      const maxAbs = Math.max(...normalized.map(Math.abs));
      expect(maxAbs).toBeCloseTo(1, 5);
    });
  });

  describe('hasSignificantSound', () => {
    it('should detect significant sound above threshold', () => {
      const loudAudio = new Float32Array(1000).fill(0.5);
      expect(audioService.hasSignificantSound(loudAudio)).toBe(true);
    });

    it('should not detect significant sound below threshold', () => {
      const quietAudio = new Float32Array(1000).fill(0.005);
      expect(audioService.hasSignificantSound(quietAudio)).toBe(false);
    });
  });
});
```

#### Location Service
```javascript
// Test location functionality
describe('LocationService', () => {
  describe('isValidCoordinate', () => {
    it('should validate correct coordinates', () => {
      expect(locationService.isValidCoordinate(14.5995, 120.9842)).toBe(true);
      expect(locationService.isValidCoordinate(-90, -180)).toBe(true);
      expect(locationService.isValidCoordinate(90, 180)).toBe(true);
    });

    it('should reject invalid coordinates', () => {
      expect(locationService.isValidCoordinate(91, 0)).toBe(false);
      expect(locationService.isValidCoordinate(0, 181)).toBe(false);
      expect(locationService.isValidCoordinate('invalid', 0)).toBe(false);
    });
  });

  describe('calculateDistance', () => {
    it('should calculate distance between points', () => {
      const point1 = { latitude: 0, longitude: 0 };
      const point2 = { latitude: 0, longitude: 1 };
      
      // Distance should be approximately 111 km for 1 degree of longitude at equator
      const distance = locationService.calculateDistance(point1, point2);
      expect(distance).toBeCloseTo(111, -1); // Within 10 km
    });
  });
});
```

### Frontend Unit Tests

#### React Components
```javascript
// Test Dashboard component
import { render, screen, fireEvent } from '@testing-library/react';
import Dashboard from '../src/pages/Dashboard';

describe('Dashboard', () => {
  it('should render system controls', () => {
    render(<Dashboard />);
    
    expect(screen.getByText('System Controls')).toBeInTheDocument();
    expect(screen.getByText('Start Monitoring')).toBeInTheDocument();
    expect(screen.getByText('Stop Monitoring')).toBeInTheDocument();
  });

  it('should start monitoring when button is clicked', () => {
    render(<Dashboard />);
    
    const startButton = screen.getByText('Start Monitoring');
    fireEvent.click(startButton);
    
    expect(startButton).toBeDisabled();
    expect(screen.getByText('Monitoring Active')).toBeInTheDocument();
  });
});
```

#### Services
```javascript
// Test API service
import { detectionAPI } from '../src/services/api';

describe('DetectionAPI', () => {
  it('should send audio data for analysis', async () => {
    const mockAudioData = [0.1, 0.2, 0.3];
    const mockResponse = {
      success: true,
      result: {
        sound: 'chainsaw',
        confidence: 0.95
      }
    };

    // Mock the fetch call
    global.fetch = jest.fn(() =>
      Promise.resolve({
        json: () => Promise.resolve(mockResponse),
        ok: true
      })
    );

    const result = await detectionAPI.analyzeAudio(mockAudioData);
    
    expect(result).toEqual(mockResponse);
    expect(global.fetch).toHaveBeenCalledWith(
      '/api/detection/analyze',
      expect.objectContaining({
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ audioData: mockAudioData })
      })
    );
  });
});
```

## 🔗 Integration Testing

### API Endpoint Testing

#### Authentication Endpoints
```javascript
// Test auth endpoints
describe('Auth API', () => {
  it('should register a new user', async () => {
    const userData = {
      fullName: 'Test User',
      email: 'test@example.com',
      password: 'password123',
      role: 'ranger'
    };

    const response = await request(app)
      .post('/api/auth/register')
      .send(userData)
      .expect(200);

    expect(response.body.success).toBe(true);
    expect(response.body.user.email).toBe(userData.email);
    expect(response.body.user.role).toBe(userData.role);
  });

  it('should login existing user', async () => {
    const loginData = {
      email: 'test@example.com',
      password: 'password123'
    };

    const response = await request(app)
      .post('/api/auth/login')
      .send(loginData)
      .expect(200);

    expect(response.body.success).toBe(true);
    expect(response.body.token).toBeDefined();
  });
});
```

#### Detection Endpoints
```javascript
// Test detection endpoints
describe('Detection API', () => {
  it('should analyze audio data', async () => {
    const audioData = new Array(1000).fill(0.5);

    const response = await request(app)
      .post('/api/detection/analyze')
      .send({ audioData })
      .expect(200);

    expect(response.body.success).toBe(true);
    expect(response.body.result).toBeDefined();
    expect(response.body.result.sound).toBeDefined();
    expect(response.body.result.confidence).toBeDefined();
  });

  it('should return error for missing audio data', async () => {
    const response = await request(app)
      .post('/api/detection/analyze')
      .send({})
      .expect(400);

    expect(response.body.success).toBe(false);
    expect(response.body.error).toBe('No audio data provided');
  });
});
```

#### WebSocket Testing
```javascript
// Test WebSocket communication
describe('WebSocket Server', () => {
  let io, serverSocket, clientSocket;

  beforeAll((done) => {
    // Setup WebSocket server and client for testing
    const httpServer = http.createServer();
    io = new Server(httpServer);
    
    httpServer.listen(() => {
      const port = httpServer.address().port;
      clientSocket = ioClient(`http://localhost:${port}`);
      io.on('connection', (socket) => {
        serverSocket = socket;
      });
      clientSocket.on('connect', done);
    });
  });

  afterAll(() => {
    io.close();
    clientSocket.close();
  });

  it('should process audio data and return detection results', (done) => {
    const audioData = new Array(1000).fill(0.5);
    
    clientSocket.on('detection-result', (result) => {
      expect(result).toBeDefined();
      expect(result.sound).toBeDefined();
      expect(result.confidence).toBeDefined();
      done();
    });

    clientSocket.emit('audio-data', { audioData });
  });
});
```

## 🔄 End-to-End Testing

### User Journey Tests

#### Complete Monitoring Flow
```javascript
// Test complete user journey
describe('Complete Monitoring Flow', () => {
  it('should allow user to register, login, and monitor', async () => {
    // 1. Register new user
    await page.goto('/register');
    await page.fill('[name="fullName"]', 'Test Ranger');
    await page.fill('[name="email"]', 'ranger@test.com');
    await page.fill('[name="password"]', 'password123');
    await page.fill('[name="confirmPassword"]', 'password123');
    await page.selectOption('[name="role"]', 'ranger');
    await page.click('button[type="submit"]');
    
    // 2. Login
    await page.waitForNavigation();
    await page.fill('[name="email"]', 'ranger@test.com');
    await page.fill('[name="password"]', 'password123');
    await page.click('button[type="submit"]');
    
    // 3. Navigate to monitoring
    await page.waitForNavigation();
    await page.click('a[href="/monitoring"]');
    
    // 4. Start monitoring
    await page.click('button:has-text("Start")');
    
    // 5. Verify monitoring started
    await expect(page.locator('text=ACTIVE')).toBeVisible();
  });
});
```

#### Alert Response Flow
```javascript
// Test alert response workflow
describe('Alert Response Flow', () => {
  it('should trigger and respond to alerts', async () => {
    // Navigate to monitoring page
    await page.goto('/monitoring');
    await page.click('button:has-text("Start")');
    
    // Simulate threat detection (mocked in this case)
    // In a real test, we would send audio data that triggers a threat
    
    // Wait for alert to appear
    await page.waitForSelector('.threat-detected', { timeout: 10000 });
    
    // Verify alert content
    await expect(page.locator('text=THREAT DETECTED')).toBeVisible();
    
    // Check that SMS alert was sent (mocked)
    // In a real test, we would verify with Twilio API
    
    // Navigate to alerts page
    await page.click('a[href="/alerts"]');
    
    // Verify alert appears in logs
    await expect(page.locator('text=chainsaw')).toBeVisible();
  });
});
```

## 📈 Performance Testing

### Load Testing

#### Concurrent User Simulation
```javascript
// Test system under load
describe('Load Testing', () => {
  it('should handle 100 concurrent users', async () => {
    const startTime = Date.now();
    
    // Simulate 100 concurrent users starting monitoring
    const promises = [];
    for (let i = 0; i < 100; i++) {
      promises.push(
        fetch('/api/detection/analyze', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            audioData: new Array(1000).fill(Math.random())
          })
        })
      );
    }
    
    const responses = await Promise.all(promises);
    const endTime = Date.now();
    
    // Verify all requests succeeded
    for (const response of responses) {
      expect(response.ok).toBe(true);
    }
    
    // Verify response time is acceptable (< 500ms average)
    const avgResponseTime = (endTime - startTime) / 100;
    expect(avgResponseTime).toBeLessThan(500);
  });
});
```

#### Real-time Processing Speed
```javascript
// Test real-time processing performance
describe('Real-time Processing', () => {
  it('should process audio chunks within 100ms', async () => {
    const audioChunk = new Array(44100).fill(Math.random());
    
    const startTime = performance.now();
    const result = await detectionService.processAudio(audioChunk);
    const endTime = performance.now();
    
    const processingTime = endTime - startTime;
    
    // Processing should complete within 100ms for real-time performance
    expect(processingTime).toBeLessThan(100);
    
    // Result should still be valid
    expect(result).toBeDefined();
    expect(result.sound).toBeDefined();
  });
});
```

## 🔒 Security Testing

### Authentication Security
```javascript
// Test authentication security
describe('Authentication Security', () => {
  it('should reject invalid credentials', async () => {
    const response = await request(app)
      .post('/api/auth/login')
      .send({
        email: 'invalid@example.com',
        password: 'wrongpassword'
      })
      .expect(401);

    expect(response.body.success).toBe(false);
    expect(response.body.error).toBe('Invalid credentials');
  });

  it('should protect routes with authentication', async () => {
    const response = await request(app)
      .get('/api/detection/status')
      .expect(401);

    expect(response.body.success).toBe(false);
    expect(response.body.error).toBe('Unauthorized');
  });
});
```

### Input Validation
```javascript
// Test input validation
describe('Input Validation', () => {
  it('should reject malformed audio data', async () => {
    const response = await request(app)
      .post('/api/detection/analyze')
      .send({
        audioData: 'not-an-array'
      })
      .expect(400);

    expect(response.body.success).toBe(false);
    expect(response.body.error).toBe('Invalid audio data format');
  });

  it('should handle extremely large payloads', async () => {
    // Create extremely large audio data
    const hugeAudioData = new Array(1000000).fill(0.5);
    
    const response = await request(app)
      .post('/api/detection/analyze')
      .send({ audioData: hugeAudioData })
      .expect(413); // Payload Too Large

    expect(response.body.success).toBe(false);
  });
});
```

## 🧪 Test Execution

### Running Tests

#### Unit Tests
```bash
# Run all unit tests
npm run test:unit

# Run backend unit tests
cd backend
npm run test:unit

# Run frontend unit tests
cd frontend
npm run test:unit

# Run tests with coverage
npm run test:coverage
```

#### Integration Tests
```bash
# Run all integration tests
npm run test:integration

# Run specific integration test
npm run test:integration -- detection-api.test.js
```

#### End-to-End Tests
```bash
# Run all end-to-end tests
npm run test:e2e

# Run specific E2E test
npm run test:e2e -- monitoring-flow.test.js
```

#### Performance Tests
```bash
# Run performance tests
npm run test:perf

# Run load tests
npm run test:load
```

### Test Coverage

The project aims for the following coverage targets:

| Test Type | Coverage Target |
|-----------|-----------------|
| Unit Tests | 80% |
| Integration Tests | 70% |
| End-to-End Tests | 60% |
| Critical Paths | 90% |

Generate coverage reports with:
```bash
npm run test:coverage
```

## 🛠️ Test Tools

### Backend Testing Tools

1. **Jest**: JavaScript testing framework
2. **Supertest**: HTTP assertions for API testing
3. **Mocking**: Jest built-in mocking capabilities
4. **Coverage**: Istanbul/nyc for coverage reporting

### Frontend Testing Tools

1. **Jest**: JavaScript testing framework
2. **React Testing Library**: React component testing
3. **Playwright**: End-to-end browser testing
4. **Mock Service Worker**: API mocking

### Performance Testing Tools

1. **Artillery**: Load testing toolkit
2. **k6**: Performance testing tool
3. **Lighthouse**: Web performance auditing
4. **Webpack Bundle Analyzer**: Bundle size analysis

## 📊 Test Reporting

### Test Results

Test results are available in:
- **Console output** during test execution
- **HTML reports** in `reports/` directory
- **Coverage reports** in `coverage/` directory

### Continuous Integration

Tests are automatically run on:
- Every pull request
- Every merge to development branch
- Scheduled nightly builds

CI pipeline includes:
1. Unit test execution
2. Integration test execution
3. Coverage verification
4. Performance benchmarks

## 🐛 Debugging Test Failures

### Common Test Issues

#### 1. Async Test Timeouts
```javascript
// Solution: Use proper async/await
it('should process audio', async () => {
  const result = await detectionService.processAudio(audioData);
  expect(result.sound).toBe('chainsaw');
});
```

#### 2. Mock Not Working
```javascript
// Solution: Ensure mocks are set up before the test
beforeEach(() => {
  jest.clearAllMocks();
  // Set up mocks here
});
```

#### 3. Database Test Isolation
```javascript
// Solution: Use separate test databases
beforeEach(async () => {
  await mongoose.connect('mongodb://localhost:27017/ecosound_test');
});

afterEach(async () => {
  await mongoose.connection.dropDatabase();
  await mongoose.connection.close();
});
```

## 🔄 Test Maintenance

### Updating Tests

When modifying code:

1. **Update unit tests** for changed functions
2. **Update integration tests** for API changes
3. **Update E2E tests** for UI changes
4. **Add new tests** for new features

### Test Data Management

1. **Use factories** for test data generation
2. **Clean up** test data after each test
3. **Use fixtures** for consistent test data
4. **Mock external services** to isolate tests

This testing guide provides a comprehensive framework for ensuring the quality and reliability of the EcoSound AI Monitor system. Regular testing and adherence to these practices will help maintain a robust and trustworthy application.