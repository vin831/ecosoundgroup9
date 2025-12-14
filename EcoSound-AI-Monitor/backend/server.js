const express = require('express');
const http = require('http');
const socketIo = require('socket.io');
const cors = require('cors');
const mongoose = require('mongoose');
const path = require('path');
require('dotenv').config();

// Services
const detectionService = require('./services/detectionService');
const alertService = require('./services/alertService');
const locationService = require('./services/locationService');

const app = express();
const server = http.createServer(app);
const io = socketIo(server, {
  cors: {
    origin: "*",
    methods: ["GET", "POST"]
  }
});

// Middleware
app.use(cors());
app.use(express.json({ limit: '10mb' }));
app.use(express.static(path.join(__dirname, '../frontend/dist')));

// MongoDB connection
mongoose.connect(process.env.MONGODB_URI || 'mongodb://localhost:27017/ecosound', {
  useNewUrlParser: true,
  useUnifiedTopology: true,
});

// Load AI model on startup
(async () => {
  try {
    await detectionService.loadModel();
    console.log('AI model loaded successfully');
  } catch (error) {
    console.error('Failed to load AI model:', error);
  }
})();

// Routes
app.use('/api/auth', require('./routes/auth'));
app.use('/api/detection', require('./routes/detection'));
app.use('/api/alerts', require('./routes/alerts'));
app.use('/api/devices', require('./routes/devices'));

// Serve frontend app
app.get('*', (req, res) => {
  res.sendFile(path.join(__dirname, '../frontend/dist/index.html'));
});

// Socket.io connection
io.on('connection', (socket) => {
  console.log('New client connected:', socket.id);
  
  // Join monitoring room
  socket.on('join-monitoring', (data) => {
    socket.join('monitoring-room');
    console.log('Client joined monitoring room:', socket.id);
    
    // Send welcome message
    socket.emit('system-status', {
      status: 'connected',
      message: 'Connected to EcoSound AI Monitor'
    });
  });
  
  // Start monitoring
  socket.on('start-monitoring', async (data) => {
    console.log('Client started monitoring:', socket.id);
    
    socket.to('monitoring-room').emit('monitoring-status', {
      status: 'active',
      message: 'Monitoring started'
    });
  });
  
  // Process audio data
  socket.on('audio-data', async (data) => {
    try {
      // Process audio chunk
      const result = await detectionService.processAudioStream(data.audioData);
      
      // If we have a result, send it back
      if (result) {
        // Add client info to result
        result.clientId = socket.id;
        
        // Send detection result to client
        socket.emit('detection-result', result);
        
        // Broadcast to monitoring room
        socket.to('monitoring-room').emit('detection-result', result);
        
        // Trigger alert if high-confidence threat detected
        if (result.threat && result.confidence >= detectionService.threatThreshold && result.stable) {
          // Get location (in a real implementation, this would come from the client)
          const location = await locationService.getDeviceLocation({
            headers: {},
            connection: { remoteAddress: '127.0.0.1' }
          });
          
          // Trigger alert
          await alertService.triggerAlert(result, location, io);
        }
      }
    } catch (error) {
      console.error('Error processing audio data:', error);
      socket.emit('error', { message: 'Failed to process audio data' });
    }
  });
  
  // Manual alert
  socket.on('manual-alert', async (data) => {
    try {
      const location = data.location || await locationService.getDeviceLocation({
        headers: {},
        connection: { remoteAddress: '127.0.0.1' }
      });
      
      const result = await alertService.sendManualAlert(data.message, location, io);
      
      socket.emit('alert-sent', result);
      socket.to('monitoring-room').emit('alert-sent', result);
    } catch (error) {
      console.error('Error sending manual alert:', error);
      socket.emit('error', { message: 'Failed to send manual alert' });
    }
  });
  
  // Stop monitoring
  socket.on('stop-monitoring', (data) => {
    console.log('Client stopped monitoring:', socket.id);
    
    socket.to('monitoring-room').emit('monitoring-status', {
      status: 'inactive',
      message: 'Monitoring stopped'
    });
  });
  
  // Disconnect
  socket.on('disconnect', () => {
    console.log('Client disconnected:', socket.id);
  });
});

const PORT = process.env.PORT || 5000;
server.listen(PORT, () => {
  console.log(`EcoSound AI Monitor server running on port ${PORT}`);
});