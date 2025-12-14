# EcoSound AI Monitor - API Documentation

## Overview

This document provides detailed information about the RESTful API endpoints available in the EcoSound AI Monitor system. The API enables communication between the frontend web interface and the backend services, including user management, sound event logging, and system status monitoring.

## Authentication

Most API endpoints require authentication through PHP sessions. Users must log in through the web interface before accessing protected endpoints.

## Base URL

```
http://localhost/Ecosound/api/
```

## User Management Endpoints

### User Login
```
POST /login.php
```

**Request Body:**
```json
{
  "username": "string",
  "password": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "user": {
    "id": 1,
    "username": "admin",
    "fullname": "Admin User",
    "role": "admin"
  }
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```

### User Registration
```
POST /register.php
```

**Request Body:**
```json
{
  "fullname": "string",
  "email": "string",
  "username": "string",
  "password": "string",
  "confirm_password": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Registration successful"
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Registration failed: [error details]"
}
```

### User Logout
```
GET /logout.php
```

**Response:**
Redirects to login page

## Sound Detection Endpoints

### Process Audio Chunk
```
POST /process_audio.php
```

**Description:** Processes an audio chunk and returns sound classification results. In the current implementation, this endpoint simulates the AI processing for demonstration purposes.

**Request Body:**
```json
{
  "audio_data": [0.1, 0.2, 0.3, ...]  // Array of audio sample values
}
```

**Response:**
```json
{
  "sound": "Chainsaw",
  "confidence": 0.93,
  "timestamp": "2025-01-01 12:42:00",
  "severity": "high",
  "message": "Chainsaw detected – possible illegal logging."
}
```

### Save Sound Event
```
POST /save_sound_event.php
```

**Description:** Saves a sound detection event to the database.

**Request Body:**
```json
{
  "sound_type": "Chainsaw",
  "confidence": 0.93,
  "timestamp": "2025-01-01 12:42:00",
  "location": "Sensor Location"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Sound event saved successfully",
  "id": 123
}
```

**Error Response:**
```json
{
  "error": "Failed to save sound event",
  "details": "Database error message"
}
```

### Get Recent Sound Events
```
GET /sound_events.php
```

**Description:** Retrieves the 50 most recent sound detection events.

**Response:**
```json
[
  {
    "id": 123,
    "sound_type": "Chainsaw",
    "confidence": 0.93,
    "audio_path": null,
    "location": "Default Location",
    "timestamp": "2025-01-01 12:42:00"
  },
  {
    "id": 122,
    "sound_type": "Silence",
    "confidence": 0.95,
    "audio_path": null,
    "location": "Default Location",
    "timestamp": "2025-01-01 12:41:00"
  }
]
```

### Get Event Counts
```
GET /event_counts.php
```

**Description:** Retrieves counts of different types of sound events.

**Response:**
```json
{
  "high_risk": 15,
  "medium_risk": 8,
  "wildlife_alert": 3
}
```

## System Status Endpoints

### Health Check
```
GET /health.php
```

**Description:** Returns the current health status of the system.

**Response:**
```json
{
  "status": "healthy",
  "timestamp": "2025-01-01 12:42:00",
  "services": {
    "database": "connected",
    "ai_model": "available",
    "web_server": "running"
  }
}
```

### Get Sensors
```
GET /sensors.php
```

**Description:** Retrieves information about deployed sensors (placeholder endpoint).

**Response:**
```json
[]
```

## User Profile Endpoints

### Update Profile
```
POST /update_profile.php
```

**Request Body:**
```json
{
  "fullname": "string",
  "email": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Profile updated successfully"
}
```

### Change Password
```
POST /change_password.php
```

**Request Body:**
```json
{
  "current_password": "string",
  "new_password": "string",
  "confirm_password": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Password changed successfully"
}
```

## Administrative Endpoints

### Manage Users
```
POST /manage_users.php
```

**Description:** Administrative endpoint for managing users (requires admin role).

**Request Body:**
```json
{
  "action": "create|update|delete",
  "user_id": 123,  // Required for update/delete
  "fullname": "string",  // Required for create/update
  "email": "string",  // Required for create/update
  "username": "string",  // Required for create/update
  "password": "string",  // Required for create
  "role": "admin|forest_ranger"  // Required for create/update
}
```

**Response:**
```json
{
  "success": true,
  "message": "User operation successful"
}
```

## WebSocket API

The real-time sound detection system uses WebSocket protocol for low-latency communication.

### Connection Endpoint
```
WebSocket: ws://localhost:8765
```

### Client Messages

#### Start Monitoring
```json
{
  "type": "start_monitoring"
}
```

#### Send Audio Chunk
```json
{
  "type": "audio_chunk",
  "audio_data": [0.1, 0.2, 0.3, ...]  // Array of audio sample values
}
```

#### Stop Monitoring
```json
{
  "type": "stop_monitoring"
}
```

### Server Messages

#### Status Updates
```json
{
  "status": "monitoring_started"
}
```

#### Detection Results
```json
{
  "sound": "Chainsaw",
  "confidence": 0.93,
  "timestamp": "2025-01-01 12:42:00",
  "severity": "high",
  "message": "Chainsaw detected – possible illegal logging."
}
```

#### Error Messages
```json
{
  "error": "Error description"
}
```

## Error Handling

All API endpoints follow standard HTTP status codes:

- **200 OK**: Request successful
- **400 Bad Request**: Invalid request data
- **401 Unauthorized**: Authentication required
- **403 Forbidden**: Insufficient permissions
- **404 Not Found**: Resource not found
- **500 Internal Server Error**: Server-side error

Error responses include a JSON object with an error message:
```json
{
  "error": "Description of the error"
}
```

## Rate Limiting

The API implements basic rate limiting to prevent abuse:
- Maximum 100 requests per minute per IP address
- Excessive requests will receive a 429 Too Many Requests response

## Data Formats

### Date/Time Format
All timestamps use the format: `YYYY-MM-DD HH:MM:SS`

### Confidence Values
Confidence scores are decimal values between 0.0000 and 1.0000, with four decimal places of precision.

### Sound Types
Valid sound types include:
- Chainsaw
- Gunshot
- Explosion
- Heavy Machinery
- Abnormal Bird Call
- Silence

### Severity Levels
- high: Dangerous illegal activities (Chainsaw, Gunshot, Explosion)
- medium: Potentially illegal activities (Heavy Machinery)
- low: Normal or non-threatening sounds

## Security Considerations

1. **Input Validation**: All endpoints validate and sanitize input data
2. **SQL Injection Prevention**: Prepared statements used for all database queries
3. **Cross-Site Scripting (XSS) Prevention**: Output encoding for all user-generated content
4. **Cross-Origin Resource Sharing (CORS)**: Controlled access policies
5. **Session Management**: Secure session handling with timeout mechanisms

## Versioning

This documentation reflects API version 1.0. Future updates will maintain backward compatibility where possible and clearly document breaking changes.

## Support

For API-related issues or questions, please contact the development team through the official support channels.