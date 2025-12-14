# EcoSound AI Monitor - Real-Time Monitoring Setup

This document explains how to set up and run the real-time illegal activity sound detection system.

## 🚀 Quick Start

1. Install the required dependencies:
   ```bash
   pip install -r ai_model/realtime_requirements.txt
   ```

2. Start the servers:
   ```bash
   python ai_model/start_servers.py
   ```

3. Open the dashboard in your browser:
   ```
   http://localhost/Ecosound/dashboard.php
   ```

4. Navigate to "Enhanced Monitoring" tab
5. Click "Start Monitoring" to begin real-time detection

## 🏗️ System Architecture

The real-time monitoring system consists of:

1. **WebSocket Server** (`websocket_server.py`) - Handles real-time audio processing
2. **HTTP API** (`http_api.py`) - Provides RESTful endpoints (fallback option)
3. **Frontend** (`views/enhanced_monitoring.php`) - User interface for monitoring
4. **Starter Script** (`start_servers.py`) - Launches all services

## 📡 Server Endpoints

### WebSocket Server
- Address: `ws://localhost:8766`
- Messages:
  - `{type: "start_monitoring"}` - Begin monitoring
  - `{type: "audio_chunk", audio_data: [...]}` - Send audio data for processing
  - `{type: "stop_monitoring"}` - Stop monitoring

### HTTP API
- Base URL: `http://localhost:8767`
- Endpoints:
  - `POST /api/detect` - Sound detection
  - `GET /api/status` - API status
  - `GET /health` - Health check

## ⚙️ Running Individual Components

### WebSocket Server Only
```bash
python ai_model/websocket_server.py
```

### HTTP API Only
```bash
python ai_model/http_api.py
```

## 🔧 Troubleshooting

### Connection Refused Errors
If you see "net::ERR_CONNECTION_REFUSED" in the browser console:

1. Make sure the servers are running:
   ```bash
   python ai_model/start_servers.py
   ```

2. Check that port 8766 (WebSocket) is available

3. Verify firewall settings aren't blocking the ports

### No Audio Detection
1. Ensure your browser has microphone permissions
2. Check that your microphone is working
3. Verify that the confidence threshold is set appropriately

## 🛠️ Development Notes

### Adding New Sound Classes
1. Update `SOUND_CLASSES` in `websocket_server.py`
2. Update the frontend probability chart in `enhanced_monitoring.php`
3. Update database schema if needed

### Modifying Confidence Thresholds
Adjust the confidence ranges in `process_audio_chunk()` function in `websocket_server.py`

### Changing Processing Interval
Modify the `setInterval` timing in `startAudioStreaming()` function in `enhanced_monitoring.php`

## 📊 Monitoring Dashboard Features

- Real-time audio waveform visualization
- Live spectrogram display
- Current detection status with confidence scores
- Detection history timeline
- Probability chart for sound classifications
- System status indicators
- Confidence threshold controls

## 🎯 Target Sounds

The system detects ONLY these 5 illegal activity sounds:
1. Chainsaw (illegal logging)
2. Gunshots (illegal hunting)
3. Explosion / blasting sounds (illegal mining)
4. Heavy machinery (backhoe, bulldozer, excavator)
5. Abnormal bird calls (rare or danger-alert bird sounds)

All other sounds are filtered out.