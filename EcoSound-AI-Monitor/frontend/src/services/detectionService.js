// Detection Service - Coordinates audio processing, AI detection, and alerting
import audioProcessor from '../utils/audioProcessor';
import websocketService from './websocket';
import locationService from '../utils/locationService';
import { detection as detectionAPI } from './api';
import EcoSoundModel from '../../ai-model/model';
import notificationService from './notificationService';
import threatLogService from './threatLogService';

class DetectionService {
  constructor() {
    this.isMonitoring = false;
    this.detectionHistory = [];
    this.historySize = 10;
    // Set confidence threshold to ≥ 93% as required
    this.confidenceThreshold = 0.93;
    this.eventListeners = new Map();
    
    // Initialize AI model
    this.aiModel = new EcoSoundModel();
    this.modelLoaded = false;
    
    // Detection stabilization using rolling window
    this.detectionWindow = [];
    this.windowSize = 5; // Use 5-frame rolling window
    
    // Bind WebSocket event handlers
    this.bindWebSocketEvents();
  }

  // Bind WebSocket event handlers
  bindWebSocketEvents() {
    websocketService.addEventListener('detection-result', (data) => {
      this.handleDetectionResult(data);
    });
    
    websocketService.addEventListener('alert-sent', (data) => {
      this.handleAlertSent(data);
    });
    
    websocketService.addEventListener('error', (error) => {
      this.handleError(error);
    });
  }

  // Start monitoring
  async startMonitoring() {
    if (this.isMonitoring) {
      console.warn('Monitoring already started');
      return false;
    }

    try {
      // Initialize audio processor
      await audioProcessor.initialize();
      
      // Request microphone access
      await audioProcessor.startCapture();
      
      // Load AI model
      if (!this.modelLoaded) {
        this.modelLoaded = await this.aiModel.loadModel();
        if (!this.modelLoaded) {
          throw new Error('Failed to load AI model');
        }
      }
      
      // Connect to WebSocket if not already connected
      if (!websocketService.isConnected) {
        await websocketService.connect();
      }
      
      // Start WebSocket monitoring
      websocketService.startMonitoring();
      
      this.isMonitoring = true;
      console.log('Monitoring started');
      
      // Start audio analysis loop
      this.startAudioAnalysis();
      
      this.dispatchEvent('monitoringStarted');
      return true;
    } catch (error) {
      console.error('Failed to start monitoring:', error);
      this.isMonitoring = false;
      this.dispatchEvent('error', error);
      throw error;
    }
  }

  // Stop monitoring
  async stopMonitoring() {
    if (!this.isMonitoring) {
      console.warn('Monitoring not started');
      return false;
    }

    try {
      // Stop audio capture
      audioProcessor.stopCapture();
      
      // Stop WebSocket monitoring
      websocketService.stopMonitoring();
      
      this.isMonitoring = false;
      console.log('Monitoring stopped');
      
      this.dispatchEvent('monitoringStopped');
      return true;
    } catch (error) {
      console.error('Error stopping monitoring:', error);
      this.dispatchEvent('error', error);
      throw error;
    }
  }

  // Start audio analysis loop
  startAudioAnalysis() {
    if (!this.analysisInterval) {
      this.analysisInterval = setInterval(() => {
        if (this.isMonitoring) {
          this.analyzeCurrentAudio();
        }
      }, 1000); // Analyze every second
    }
  }

  // Stop audio analysis loop
  stopAudioAnalysis() {
    if (this.analysisInterval) {
      clearInterval(this.analysisInterval);
      this.analysisInterval = null;
    }
  }

  // Analyze current audio
  async analyzeCurrentAudio() {
    try {
      // Get audio analysis from processor
      const analysis = audioProcessor.analyzeAudio();
      
      if (!analysis) {
        return;
      }
      
      // Only send for detection if there's significant sound and it's not silence
      if (analysis.hasSound && !analysis.isSilent) {
        // Process audio for detection
        const processedAudio = audioProcessor.processForDetection(analysis.audioData);
        
        // Use our TensorFlow.js model for prediction
        const prediction = await this.aiModel.predict(processedAudio);
        
        // Apply stabilization using rolling window algorithm
        const stabilizedResult = this.stabilizeDetection(prediction);
        
        // Determine if this is a threat
        const isThreat = this.isThreatSound(stabilizedResult.sound);
        
        // Create detection result
        const detectionResult = {
          sound: stabilizedResult.sound,
          confidence: stabilizedResult.confidence,
          timestamp: stabilizedResult.timestamp,
          threat: isThreat && stabilizedResult.confidence >= this.confidenceThreshold
        };
        
        // Handle the detection result
        this.handleDetectionResult(detectionResult);
        
        // Send to WebSocket for real-time analysis
        websocketService.sendAudioData(processedAudio);
        
        // Also send to REST API for backup analysis
        try {
          const apiResult = await detectionAPI.analyzeAudio(Array.from(processedAudio));
          if (apiResult.success) {
            this.handleDetectionResult(apiResult.result);
          }
        } catch (apiError) {
          console.warn('API detection failed:', apiError);
        }
      } else if (analysis.isSilent) {
        // Send silence detection result
        this.handleDetectionResult({
          sound: 'silence',
          confidence: 0.99,
          timestamp: new Date().toISOString(),
          threat: false
        });
      } else {
        // Send no significant sound result
        this.handleDetectionResult({
          sound: 'no_significant_sound',
          confidence: 0.95,
          timestamp: new Date().toISOString(),
          threat: false
        });
      }
    } catch (error) {
      console.error('Error analyzing audio:', error);
      this.dispatchEvent('error', error);
    }
  }

  // Handle detection result
  handleDetectionResult(result) {
    // Add to history
    this.addToHistory(result);
    
    // Log the detection
    threatLogService.addLogEntry(result);
    
    // Check if this is a high-confidence threat
    if (result.threat && result.confidence >= this.confidenceThreshold) {
      // Trigger alert
      this.triggerAlert(result);
    }
    
    console.log('Detection result:', result);
    this.dispatchEvent('detectionResult', result);
  }

  // Stabilize detection using rolling window algorithm to prevent flickering
  stabilizeDetection(prediction) {
    // Add current prediction to window
    this.detectionWindow.push(prediction);
    
    // Keep only the last N predictions
    if (this.detectionWindow.length > this.windowSize) {
      this.detectionWindow.shift();
    }
    
    // If we don't have enough samples, return current prediction
    if (this.detectionWindow.length < this.windowSize) {
      return prediction;
    }
    
    // Find the most common sound class in the window
    const soundCounts = {};
    let maxCount = 0;
    let dominantSound = prediction.sound;
    
    for (const pred of this.detectionWindow) {
      soundCounts[pred.sound] = (soundCounts[pred.sound] || 0) + 1;
      if (soundCounts[pred.sound] > maxCount) {
        maxCount = soundCounts[pred.sound];
        dominantSound = pred.sound;
      }
    }
    
    // Only change classification if we have consensus (>50% agreement)
    if (maxCount >= Math.ceil(this.windowSize / 2)) {
      // Find average confidence for the dominant sound
      let totalConfidence = 0;
      let count = 0;
      
      for (const pred of this.detectionWindow) {
        if (pred.sound === dominantSound) {
          totalConfidence += pred.confidence;
          count++;
        }
      }
      
      const avgConfidence = count > 0 ? totalConfidence / count : prediction.confidence;
      
      return {
        sound: dominantSound,
        confidence: avgConfidence,
        timestamp: prediction.timestamp
      };
    }
    
    // Otherwise, return current prediction
    return prediction;
  }

  // Check if a sound is a threat type
  isThreatSound(sound) {
    const threatSounds = ['chainsaw', 'logging_truck', 'tree_falling', 'bulldozer'];
    return threatSounds.includes(sound);
  }

  // Handle alert sent confirmation
  handleAlertSent(data) {
    console.log('Alert sent:', data);
    this.dispatchEvent('alertSent', data);
  }

  // Handle errors
  handleError(error) {
    console.error('Detection service error:', error);
    this.dispatchEvent('error', error);
  }

  // Add detection to history
  addToHistory(detection) {
    this.detectionHistory.push(detection);
    
    // Keep only the last N detections
    if (this.detectionHistory.length > this.historySize) {
      this.detectionHistory.shift();
    }
  }

  // Trigger alert for high-confidence threat
  async triggerAlert(detection) {
    try {
      // Get current location
      const location = await locationService.getLocation();
      
      // Create alert message
      const soundType = detection.sound.replace('_', ' ').toUpperCase();
      const confidencePercent = Math.round(detection.confidence * 100);
      
      // Show in-app notification
      notificationService.showAlert(
        'THREAT DETECTED',
        `${soundType} detected with ${confidencePercent}% confidence`,
        detection.confidence,
        location
      );
      
      // Send simulated alerts (SMS, Call, Browser)
      import('../services/simulatedAlertService').then(module => {
        const simulatedAlertService = module.default;
        simulatedAlertService.triggerAlert(detection, location);
      });
      
      // Send alert via WebSocket
      websocketService.sendManualAlert(detection.message, location);
      
      console.log('Alert triggered for:', detection);
      this.dispatchEvent('alertTriggered', { detection, location });
    } catch (error) {
      console.error('Failed to trigger alert:', error);
      this.dispatchEvent('error', error);
      
      // Show error notification
      notificationService.showError(
        'Alert Error',
        'Failed to send alert notification'
      );
    }
  }

  // Send manual alert
  async sendManualAlert(message) {
    try {
      const location = await locationService.getLocation();
      
      // Send simulated alerts (SMS, Call, Browser)
      import('../services/simulatedAlertService').then(module => {
        const simulatedAlertService = module.default;
        simulatedAlertService.sendManualAlert(message, location);
      });
      
      websocketService.sendManualAlert(message, location);
      
      console.log('Manual alert sent:', message);
      this.dispatchEvent('manualAlertSent', { message, location });
      
      // Show notification
      notificationService.showInfo(
        'Manual Alert Sent',
        'Your alert has been sent successfully'
      );
    } catch (error) {
      console.error('Failed to send manual alert:', error);
      this.dispatchEvent('error', error);
      
      // Show error notification
      notificationService.showError(
        'Alert Error',
        'Failed to send manual alert'
      );
      
      throw error;
    }
  }

  // Set confidence threshold
  setConfidenceThreshold(threshold) {
    // Update to require minimum 0.93 as per requirements
    if (threshold >= 0.93 && threshold <= 0.99) {
      this.confidenceThreshold = threshold;
      console.log(`Confidence threshold set to ${threshold}`);
      this.dispatchEvent('thresholdChanged', threshold);
    } else {
      console.warn('Invalid confidence threshold. Must be between 0.93 and 0.99');
    }
  }

  // Add event listener
  addEventListener(eventType, callback) {
    if (!this.eventListeners.has(eventType)) {
      this.eventListeners.set(eventType, []);
    }
    
    this.eventListeners.get(eventType).push(callback);
  }

  // Remove event listener
  removeEventListener(eventType, callback) {
    if (!this.eventListeners.has(eventType)) {
      return;
    }
    
    const listeners = this.eventListeners.get(eventType);
    const index = listeners.indexOf(callback);
    
    if (index !== -1) {
      listeners.splice(index, 1);
    }
  }

  // Dispatch event to all listeners
  dispatchEvent(eventType, data) {
    if (!this.eventListeners.has(eventType)) {
      return;
    }
    
    const listeners = this.eventListeners.get(eventType);
    listeners.forEach(callback => {
      try {
        callback(data);
      } catch (error) {
        console.error(`Error in detection event listener for ${eventType}:`, error);
      }
    });
  }

  // Get current status
  getStatus() {
    return {
      isMonitoring: this.isMonitoring,
      confidenceThreshold: this.confidenceThreshold,
      detectionHistory: this.detectionHistory,
      audioStatus: audioProcessor.getStatus(),
      websocketStatus: websocketService.getStatus()
    };
  }

  // Get detection statistics
  getStatistics() {
    const total = this.detectionHistory.length;
    if (total === 0) {
      return {
        total: 0,
        threats: 0,
        threatPercentage: 0,
        averageConfidence: 0
      };
    }
    
    const threats = this.detectionHistory.filter(
      detection => detection.threat
    ).length;
    
    const totalConfidence = this.detectionHistory.reduce(
      (sum, detection) => sum + detection.confidence, 0
    );
    
    return {
      total,
      threats,
      threatPercentage: Math.round((threats / total) * 100),
      averageConfidence: Math.round((totalConfidence / total) * 100) / 100
    };
  }

  // Clear detection history
  clearHistory() {
    this.detectionHistory = [];
    console.log('Detection history cleared');
    this.dispatchEvent('historyCleared');
  }
}

// Export singleton instance
const detectionService = new DetectionService();
export default detectionService;

// Export class for potential multiple instances
export { DetectionService };