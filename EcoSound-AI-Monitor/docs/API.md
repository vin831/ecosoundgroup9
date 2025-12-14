# API Documentation

## Base URL
All API endpoints are relative to: `http://localhost:5000/api`

For production deployments, replace with your actual domain.

## Authentication

### POST /auth/login
Authenticate a user and receive a JWT token.

**Request:**
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "user": {
    "id": "user_id",
    "email": "user@example.com",
    "fullName": "John Doe",
    "role": "ranger"
  }
}
```

**Example using curl:**
```bash
curl -X POST http://localhost:5000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "ranger@example.com",
    "password": "securePassword123!"
  }'
```

### POST /auth/register
Register a new user.

**Request:**
```json
{
  "fullName": "John Doe",
  "email": "user@example.com",
  "password": "password123",
  "role": "ranger"
}
```

**Response:**
```json
{
  "success": true,
  "message": "User registered successfully",
  "user": {
    "id": "user_id",
    "email": "user@example.com",
    "fullName": "John Doe",
    "role": "ranger"
  }
}
```

**Example using curl:**
```bash
curl -X POST http://localhost:5000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "fullName": "Forest Ranger",
    "email": "ranger@ecosound.org",
    "password": "securePassword123!",
    "role": "ranger"
  }'
```

### POST /auth/logout
Logout the current user.

**Headers:**
```
Authorization: Bearer <token>
Content-Type: application/json
```

**Request:**
```json
{
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
}
```

**Response:**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

**Example using curl:**
```bash
curl -X POST http://localhost:5000/api/auth/logout \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Content-Type: application/json" \
  -d '{
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }'
```

## Sound Detection

### POST /detection/analyze
Analyze audio data for illegal logging sounds.

**Headers:**
```
Authorization: Bearer <token>
Content-Type: application/json
```

**Request:**
```json
{
  "audioData": [0.1, 0.2, 0.3, ...], // Array of audio samples
  "timestamp": "2023-01-01T12:00:00Z"
}
```

**Response:**
```json
{
  "success": true,
  "result": {
    "sound": "chainsaw",
    "confidence": 0.97,
    "timestamp": "2023-01-01T12:00:00Z",
    "message": "THREAT DETECTED: chainsaw with 97% confidence",
    "threat": true
  }
}
```

**Example using curl:**
```bash
curl -X POST http://localhost:5000/api/detection/analyze \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Content-Type: application/json" \
  -d '{
    "audioData": [0.8, 0.9, 0.7, 0.85, 0.92],
    "timestamp": "2023-06-15T10:30:00Z"
  }'
```

### GET /detection/status
Get the current status of the detection system.

**Headers:**
```
Authorization: Bearer <token>
```

**Response:**
```json
{
  "success": true,
  "model": {
    "loaded": true,
    "threatClasses": ["chainsaw", "logging_truck", "tree_falling", "excavator", "wood_chopping"],
    "allClasses": ["chainsaw", "logging_truck", "tree_falling", "excavator", "wood_chopping", "silence", "ambient_noise", "people_talking", "birds", "insects", "wind"],
    "threatThreshold": 0.95,
    "detectionThreshold": 0.9
  },
  "stats": {
    "total": 42,
    "threats": 5,
    "threatPercentage": 12,
    "averageConfidence": 0.78
  },
  "status": "active"
}
```

**Example using curl:**
```bash
curl -X GET http://localhost:5000/api/detection/status \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
```

## Alerts

### GET /alerts
Retrieve alert logs.

**Headers:**
```
Authorization: Bearer <token>
```

**Query Parameters:**
- `limit` (optional): Number of alerts to retrieve (default: 10)
- `offset` (optional): Offset for pagination (default: 0)
- `status` (optional): Filter by status (verified, pending, false_positive)

**Response:**
```json
{
  "success": true,
  "alerts": [
    {
      "id": "alert_12345",
      "timestamp": "2023-06-15T10:30:45Z",
      "sound": "chainsaw",
      "confidence": 0.97,
      "location": {
        "latitude": 14.5995,
        "longitude": 120.9842,
        "accuracy": 10,
        "source": "gps"
      },
      "status": "verified",
      "deviceId": "device_001"
    }
  ],
  "totalCount": 1
}
```

**Example using curl:**
```bash
curl -X GET "http://localhost:5000/api/alerts?limit=5&status=verified" \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
```

### POST /alerts/send
Send a manual alert.

**Headers:**
```
Authorization: Bearer <token>
Content-Type: application/json
```

**Request:**
```json
{
  "message": "Manual alert from user",
  "location": {
    "latitude": 14.5995,
    "longitude": 120.9842
  }
}
```

**Response:**
```json
{
  "success": true,
  "message": "Alert sent successfully",
  "result": {
    "alertId": "manual_1623754800000",
    "results": {
      "sms": { "success": true, "sid": "SM1234567890abcdef1234567890abcdef" },
      "call": { "success": true, "sid": "CA1234567890abcdef1234567890abcdef" },
      "inApp": { "success": true }
    }
  }
}
```

**Example using curl:**
```bash
curl -X POST http://localhost:5000/api/alerts/send \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Content-Type: application/json" \
  -d '{
    "message": "Illegal logging activity observed manually",
    "location": {
      "latitude": 14.5995,
      "longitude": 120.9842
    }
  }'
```

## Devices

### GET /devices
Retrieve registered devices.

**Headers:**
```
Authorization: Bearer <token>
```

**Response:**
```json
{
  "success": true,
  "devices": [
    {
      "id": "device_001",
      "name": "Forest Sensor Alpha",
      "type": "sensor",
      "location": "Forest Sector 7",
      "status": "active",
      "lastSeen": "2023-06-15T10:30:00Z"
    },
    {
      "id": "device_002",
      "name": "Mobile Unit Beta",
      "type": "mobile",
      "location": "Forest Sector 3",
      "status": "active",
      "lastSeen": "2023-06-15T09:15:00Z"
    }
  ],
  "totalCount": 2
}
```

**Example using curl:**
```bash
curl -X GET http://localhost:5000/api/devices \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
```

### POST /devices/register
Register a new device.

**Headers:**
```
Authorization: Bearer <token>
Content-Type: application/json
```

**Request:**
```json
{
  "name": "New Forest Sensor",
  "type": "sensor",
  "location": "Forest Sector 12"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Device registered successfully",
  "device": {
    "id": "device_003",
    "name": "New Forest Sensor",
    "type": "sensor",
    "location": "Forest Sector 12",
    "status": "active",
    "lastSeen": "2023-06-15T10:35:00Z"
  }
}
```

**Example using curl:**
```bash
curl -X POST http://localhost:5000/api/devices/register \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Mountain View Sensor",
    "type": "sensor",
    "location": "Mountain View Area"
  }'
```

## WebSocket API

The application also provides real-time communication via WebSocket at `ws://localhost:5000`.

### Events from Client

#### join-monitoring
Join the monitoring room to receive real-time updates.

**Payload:**
```json
{
  "type": "join-monitoring"
}
```

#### start-monitoring
Begin real-time monitoring.

**Payload:**
```json
{
  "type": "start-monitoring"
}
```

#### audio-data
Send audio data for analysis.

**Payload:**
```json
{
  "type": "audio-data",
  "audioData": [0.1, 0.2, 0.3, ...],
  "timestamp": "2023-01-01T12:00:00Z"
}
```

#### stop-monitoring
Stop real-time monitoring.

**Payload:**
```json
{
  "type": "stop-monitoring"
}
```

#### manual-alert
Send a manual alert via WebSocket.

**Payload:**
```json
{
  "type": "manual-alert",
  "message": "Manual alert from user",
  "location": {
    "latitude": 14.5995,
    "longitude": 120.9842
  }
}
```

### Events from Server

#### system-status
Initial connection status.

**Payload:**
```json
{
  "status": "connected",
  "message": "Connected to EcoSound AI Monitor"
}
```

#### monitoring-status
Monitoring state changes.

**Payload:**
```json
{
  "status": "active",
  "message": "Monitoring started"
}
```

#### detection-result
Real-time detection result.

**Payload:**
```json
{
  "sound": "chainsaw",
  "confidence": 0.97,
  "timestamp": "2023-01-01T12:00:00Z",
  "stable": true,
  "message": "THREAT DETECTED: chainsaw with 97% confidence",
  "threat": true,
  "clientId": "socket_client_id"
}
```

#### alert-sent
Confirmation that an alert was sent.

**Payload:**
```json
{
  "success": true,
  "alertId": "alert_12345",
  "results": {
    "sms": { "success": true, "sid": "SM1234567890abcdef" },
    "call": { "success": true, "sid": "CA1234567890abcdef" },
    "inApp": { "success": true }
  }
}
```

#### error
Error messages from the server.

**Payload:**
```json
{
  "message": "Failed to process audio data"
}
```

## Error Responses

All API endpoints return standardized error responses:

```json
{
  "success": false,
  "error": {
    "code": "ERROR_CODE",
    "message": "Human-readable error message"
  }
}
```

### Common Error Codes

- `UNAUTHORIZED`: Missing or invalid authentication token
- `VALIDATION_ERROR`: Request data failed validation
- `NOT_FOUND`: Requested resource not found
- `INTERNAL_ERROR`: Unexpected server error

## Rate Limiting

API endpoints are rate-limited to prevent abuse:
- 100 requests per minute per IP for unauthenticated endpoints
- 1000 requests per minute per user for authenticated endpoints

Exceeding these limits will result in a 429 Too Many Requests response.

## CORS Policy

The API allows cross-origin requests from:
- `http://localhost:3000` (development)
- `https://yourdomain.com` (production - configurable)

## Versioning

This documentation covers API version 1.0. Future versions will be accessible at `/api/v2/` etc.