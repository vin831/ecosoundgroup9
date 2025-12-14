# EcoSound AI Monitor - AI Model System

This directory contains the machine learning components for the EcoSound AI Monitor system, which detects illegal environmental activities based on real-time audio from a microphone.

## 🎯 System Overview

The AI system is designed to detect six specific sound categories:

1. **Chainsaw** - Illegal logging activities
2. **Gunshot** - Illegal hunting activities
3. **Explosion** - Illegal mining activities
4. **Heavy Machinery** - Backhoe, bulldozer, excavator
5. **Abnormal Bird Call** - Rare or danger-alert bird sounds
6. **Silence** - No significant sound detected

## 📁 Directory Structure

```
ai_model/
├── model_training.py      # Model training script
├── realtime_detection.py  # Real-time detection with TensorFlow model
├── websocket_server.py    # WebSocket server for real-time streaming
├── http_api.py           # HTTP API wrapper
├── start_servers.py      # Script to start all servers
├── install_deps.py       # Dependency installation script
├── requirements.txt      # Python dependencies
└── README.md            # This file
```

## 🧠 AI Model Architecture

The system uses a Convolutional Neural Network (CNN) built with TensorFlow/Keras that processes audio features:

1. **Audio Preprocessing**:
   - MFCC (Mel-Frequency Cepstral Coefficients) extraction
   - Mel-spectrogram generation
   - Noise reduction
   - Silence detection

2. **Feature Extraction**:
   - 13 MFCC features
   - 128 Mel-spectrogram features
   - Combined feature vector of 141 dimensions

3. **Neural Network**:
   - 3 Conv1D layers with batch normalization
   - Global average pooling
   - 2 Dense layers with dropout for regularization
   - Softmax output for 6-class classification

4. **Stabilization**:
   - Rolling window of 5 frames
   - Minimum 4/5 frame consensus required for classification change
   - Prevents flickering between classifications

## 🚀 Getting Started

### 1. Install Dependencies

```bash
python install_deps.py
```

Or manually:

```bash
pip install -r requirements.txt
```

### 2. Prepare Dataset

Create a dataset directory with the following structure:

```
dataset/
├── Chainsaw/
├── Gunshot/
├── Explosion/
├── Heavy Machinery/
├── Abnormal Bird Call/
└── Silence/
```

Each directory should contain audio files in .wav, .mp3, or .flac format.

### 3. Train the Model

```bash
python model_training.py
```

This will:
- Load and preprocess audio data
- Train the CNN model
- Save the trained model as `ecosound_model.h5`
- Generate training plots and metrics

### 4. Start the Detection System

```bash
python start_servers.py
```

This will start:
- WebSocket server on `ws://localhost:8765`
- HTTP API on `http://localhost:8767`

## 📡 API Endpoints

### WebSocket Server
- **Address**: `ws://localhost:8765`
- **Messages**:
  - `{type: "start_monitoring"}` - Begin monitoring
  - `{type: "audio_chunk", audio_data: [...]}` - Send audio data
  - `{type: "stop_monitoring"}` - Stop monitoring

### HTTP API
- **Base URL**: `http://localhost:8767`
- **Endpoints**:
  - `POST /api/detect` - Sound detection
  - `GET /api/status` - API status
  - `GET /api/classes` - Available sound classes
  - `GET /health` - Health check

## 🎛️ Configuration

Key parameters can be adjusted in `realtime_detection.py`:

- `SAMPLE_RATE`: Audio sample rate (default: 22050 Hz)
- `DURATION`: Audio chunk duration (default: 2 seconds)
- `CONFIDENCE_THRESHOLD`: Minimum confidence for detection (default: 0.60)
- `ROLLING_WINDOW_SIZE`: Stabilization window size (default: 5 frames)

## 📊 Model Performance

The model is designed to:
- Achieve high accuracy on target sound classes
- Reject non-target sounds with low confidence
- Maintain stable classifications through rolling window
- Process audio in real-time (2-second chunks)

## 🔧 Development

### Testing the Model

```bash
# Test WebSocket connection
python test_websocket.py

# Check HTTP API
curl http://localhost:8767/health
```

### Model Improvements

To improve the model:
1. Add more training data
2. Adjust network architecture
3. Tune hyperparameters
4. Implement data augmentation

## 📈 Monitoring and Logging

The system provides:
- Real-time classification results
- Confidence scores
- Timestamps for each detection
- Error handling and logging

## 🛡️ Security Considerations

- All WebSocket connections are local (127.0.0.1)
- HTTP API includes CORS support
- No sensitive data is transmitted
- Audio processing is done locally

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.