# EcoSound AI Monitor - System Architecture

## 🎯 Overview

EcoSound AI Monitor is a real-time environmental protection system that uses audio-based AI to detect illegal logging, hunting, and mining activities. The system combines advanced machine learning algorithms with real-time monitoring capabilities to identify potentially harmful sounds in forest environments.

## 🏗️ High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                            USER INTERFACE                                   │
├─────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌──────────────┐  ┌─────────────────────────────────────┐ │
│  │   Web UI    │  │  WebSocket   │  │           HTTP API                  │ │
│  │ (HTML/CSS/  │  │   Client     │  │         (Flask)                     │ │
│  │ JavaScript) │  │              │  │                                     │ │
│  └─────────────┘  └──────────────┘  └─────────────────────────────────────┘ │
└─────────────────────────────────────┬───────────────────────────────────────┘
                                      │
                                      ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                         BACKEND SERVICES                                    │
├─────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────────────────────────────────────────────────────────────────┐ │
│  │                    WebSocket Server (Python)                          │ │
│  │                              │                                          │ │
│  │                              ▼                                          │ │
│  │  ┌────────────────────────────────────────────────────────────────────┐ │ │
│  │  │                   Real-Time Detection Engine                       │ │ │
│  │  │                              │                                     │ │ │
│  │  │                              ▼                                     │ │ │
│  │  │  ┌────────────────────────────────────────────────────────────────┐│ │ │
│  │  │  │                    AI Model (TensorFlow)                       ││ │ │
│  │  │  │                                                                ││ │ │
│  │  │  │  ┌─────────────┐  ┌─────────────────┐  ┌─────────────────────┐  ││ │ │
│  │  │  │  │ Audio Input │  │ Feature Extract │  │ Classification      │  ││ │ │
│  │  │  │  │ Processing  │  │ (MFCC/MelSpec)  │  │ (CNN)               │  ││ │ │
│  │  │  │  └─────────────┘  └─────────────────┘  └─────────────────────┘  ││ │ │
│  │  │  └────────────────────────────────────────────────────────────────┘│ │ │
│  │  └────────────────────────────────────────────────────────────────────┘ │ │
│  │                              │                                          │ │
│  │                              ▼                                          │ │
│  │  ┌────────────────────────────────────────────────────────────────────┐ │ │
│  │  │                    HTTP API Wrapper                                │ │ │
│  │  └────────────────────────────────────────────────────────────────────┘ │ │
│  └─────────────────────────────────────────────────────────────────────────┘ │
│                                      │                                     │
│                                      ▼                                     │
│  ┌─────────────────────────────────────────────────────────────────────────┐ │
│  │                          MySQL Database                                 │ │
│  │  ┌─────────────┐  ┌─────────────────┐  ┌─────────────────────────────┐  │ │
│  │  │    users    │  │  sound_events   │  │        sensors              │  │ │
│  │  │             │  │                 │  │                             │  │ │
│  │  │ - id        │  │ - id            │  │ - id                        │  │ │
│  │  │ - fullname  │  │ - sound_type    │  │ - location_name             │  │ │
│  │  │ - email     │  │ - confidence    │  │ - latitude                  │  │ │
│  │  │ - username  │  │ - sensor_location│  │ - longitude                 │  │ │
│  │  │ - password  │  │ - audio_path    │  │ - status                    │  │ │
│  │  │ - role      │  │ - timestamp     │  │ - battery_level             │  │ │
│  │  │ - created_at│  │                 │  │ - last_communication        │  │ │
│  │  └─────────────┘  └─────────────────┘  └─────────────────────────────┘  │ │
│  └─────────────────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────┘
```

## 🔗 Data Flow

```
1. User Access →
2. Web UI (Browser) →
3. WebSocket Connection →
4. Real-Time Audio Streaming →
5. Audio Preprocessing (Librosa) →
6. Feature Extraction (MFCC/Mel-Spectrogram) →
7. AI Classification (TensorFlow CNN) →
8. Result Stabilization (Rolling Window) →
9. WebSocket Response →
10. UI Update →
11. Database Logging (MySQL) →
12. Analytics & Reporting
```

## 🧠 AI Model Architecture

```
Audio Input
    ↓
[Preprocessing]
- Noise Reduction
- Silence Detection
- Volume Normalization
    ↓
[Feature Extraction]
- MFCC (13 features)
- Mel-Spectrogram (128 features)
    ↓
[Neural Network - CNN]
- Conv1D Layer 1 (32 filters) + BatchNorm + MaxPool + Dropout(0.25)
- Conv1D Layer 2 (64 filters) + BatchNorm + MaxPool + Dropout(0.25)
- Conv1D Layer 3 (128 filters) + BatchNorm + MaxPool + Dropout(0.25)
- Global Average Pooling
- Dense Layer 1 (256 neurons) + BatchNorm + Dropout(0.5)
- Dense Layer 2 (128 neurons) + Dropout(0.5)
- Output Layer (6 neurons) + Softmax
    ↓
Classification Result
```

## 🛡️ Security Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        Security Layers                          │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │              Application Layer Security                   │ │
│  │  - User Authentication (PHP Sessions)                   │ │
│  │  - Role-Based Access Control (Admin/Ranger)             │ │
│  │  - Input Validation & Sanitization                      │ │
│  │  - Password Hashing (bcrypt)                            │ │
│  └─────────────────────────────────────────────────────────────┘ │
│                                  │                              │
│                                  ▼                              │
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │              Network Layer Security                       │ │
│  │  - Localhost Only Connections (127.0.0.1)               │ │
│  │  - CORS Policy                                          │ │
│  │  - HTTPS Support (via reverse proxy)                    │ │
│  └─────────────────────────────────────────────────────────────┘ │
│                                  │                              │
│                                  ▼                              │
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │              Data Layer Security                          │ │
│  │  - SQL Injection Prevention (Prepared Statements)       │ │
│  │  - Data Encryption at Rest (MySQL)                      │ │
│  │  - Secure Configuration Files                           │ │
│  └─────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘
```

## 📊 System Components

### 1. Frontend (Client-Side)
- **Technology**: HTML5, CSS3 (TailwindCSS), JavaScript (ES6+)
- **Frameworks**: Vanilla JavaScript with Chart.js for data visualization
- **Features**:
  - Real-time audio waveform visualization
  - Live monitoring dashboard
  - Interactive data charts
  - Responsive design
  - Role-based UI components

### 2. Backend (Server-Side)
- **Primary Language**: PHP 8+ (Main application)
- **AI Components**: Python 3.8+ (TensorFlow, Librosa)
- **Web Server**: Apache 2.4+ or Nginx
- **Database**: MySQL 8.0+
- **API Communication**: WebSocket (real-time) + HTTP REST (auxiliary)

### 3. AI/ML Engine
- **Framework**: TensorFlow 2.x with Keras
- **Audio Processing**: Librosa, NumPy, SciPy
- **Model Type**: Convolutional Neural Network (CNN)
- **Input**: 2-second audio chunks
- **Output**: 6-class sound classification with confidence scores

### 4. Database Layer
- **Primary Database**: MySQL 8.0+
- **Tables**:
  - `users`: Authentication and role management
  - `sound_events`: Detection logs with metadata
  - `sensors`: Sensor/location information

## ⚡ Performance Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                    Performance Optimization                      │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │              Real-Time Processing                         │ │
│  │  - 2-second audio chunks                                │ │
│  │  - Asynchronous WebSocket communication                 │ │
│  │  - Non-blocking I/O operations                          │ │
│  └─────────────────────────────────────────────────────────────┘ │
│                                  │                              │
│                                  ▼                              │
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │              Model Optimization                           │ │
│  │  - Model quantization                                   │ │
│  │  - Batch processing                                     │ │
│  │  - GPU acceleration (if available)                      │ │
│  └─────────────────────────────────────────────────────────────┘ │
│                                  │                              │
│                                  ▼                              │
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │              Database Optimization                        │ │
│  │  - Indexed queries                                       │ │
│  │  - Connection pooling                                    │ │
│  │  - Query optimization                                    │ │
│  └─────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘
```

## 🔄 System Workflow

### Real-Time Detection Flow
```
Microphone → Audio Capture → Preprocessing → Feature Extraction → 
AI Model → Classification → Confidence Thresholding → 
Rolling Window Stabilization → WebSocket Response → 
UI Update & Database Logging
```

### User Authentication Flow
```
User Login → PHP Session Creation → Role Verification → 
Dashboard Access → Feature Authorization → 
Activity Logging
```

### Data Analytics Flow
```
Database Queries → Data Aggregation → 
Statistical Processing → Chart Generation → 
Dashboard Visualization
```

## 📦 Deployment Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        Deployment Tiers                         │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │                    Load Balancer                          │ │
│  │              (Optional for scaling)                     │ │
│  └─────────────────────────────────────────────────────────────┘ │
│                                  │                              │
│                        ┌─────────┴─────────┐                    │
│                        ▼                   ▼                    │
│  ┌─────────────────────────────┐ ┌─────────────────────────────┐ │
│  │      Web Server Tier        │ │      AI Processing Tier     │ │
│  │  ┌───────────────────────┐  │ │  ┌───────────────────────┐  │ │
│  │  │   Apache/Nginx        │  │ │  │   Python Services     │  │ │
│  │  │                       │  │ │  │  ┌─────────────────┐  │  │ │
│  │  │  ┌─────────────────┐  │  │ │  │  │ WebSocket       │  │  │ │
│  │  │  │   PHP Engine    │  │  │ │  │  │ Server          │  │  │ │
│  │  │  └─────────────────┘  │  │ │  │  └─────────────────┘  │  │ │
│  │  │  ┌─────────────────┐  │  │ │  │  ┌─────────────────┐  │  │ │
│  │  │  │ Static Assets   │  │  │ │  │  │ HTTP API        │  │  │ │
│  │  │  │ (HTML/CSS/JS)   │  │  │ │  │  │ (Flask)         │  │  │ │
│  │  │  └─────────────────┘  │  │ │  │  └─────────────────┘  │  │ │
│  │  └───────────────────────┘  │ │  └───────────────────────┘  │ │
│  └─────────────────────────────┘ └─────────────────────────────┘ │
│                                  │                              │
│                                  ▼                              │
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │                   Database Tier                           │ │
│  │              ┌─────────────────────┐                    │ │
│  │              │      MySQL          │                    │ │
│  │              └─────────────────────┘                    │ │
│  └─────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘
```

## 🛠️ Monitoring & Maintenance

### Health Checks
- WebSocket server status
- HTTP API availability
- Database connectivity
- Model inference performance
- Disk space monitoring

### Logging
- User activity logs
- System error logs
- Detection event logs
- Performance metrics
- Security audit logs

### Backup Strategy
- Daily database backups
- Model version control
- Configuration file backups
- Automated recovery procedures

This architecture ensures a robust, scalable, and maintainable system for real-time illegal environmental activity detection.