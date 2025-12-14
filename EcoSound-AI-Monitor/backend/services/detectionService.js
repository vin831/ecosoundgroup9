// Detection Service - Integrates with AI model for sound classification
const audioService = require('./audioService');
const path = require('path');

class DetectionService {
  constructor() {
    // Sound classes for classification
    this.soundClasses = [
      'chainsaw',
      'logging_truck',
      'tree_falling',
      'excavator',
      'wood_chopping',
      'silence',
      'ambient_noise',
      'people_talking',
      'birds',
      'insects',
      'wind'
    ];
    
    // Threat classes (first 5) that trigger alerts
    this.threatClasses = this.soundClasses.slice(0, 5);
    
    // Confidence threshold for threat detection (95%)
    this.threatThreshold = 0.95;
    
    // Confidence threshold for any detection (90%)
    this.detectionThreshold = 0.90;
    
    // Detection history for stabilization
    this.detectionHistory = [];
    this.historySize = 5; // Keep last 5 detections
    
    // Model status
    this.modelLoaded = false;
    this.model = null;
  }

  /**
   * Load the TensorFlow.js model
   * @returns {Promise<boolean>} - Load success
   */
  async loadModel() {
    try {
      // In a real implementation, this would load the actual TF.js model
      // For simulation, we'll just mark it as loaded
      this.modelLoaded = true;
      console.log('Sound classification model loaded successfully');
      return true;
    } catch (error) {
      console.error('Failed to load sound classification model:', error);
      return false;
    }
  }

  /**
   * Simulate AI model prediction
   * In a real implementation, this would use TensorFlow.js
   * @param {Array|Float32Array} audioData - Audio data
   * @returns {Object} - Prediction result
   */
  async predict(audioData) {
    // Simulate processing time
    await new Promise(resolve => setTimeout(resolve, 50));
    
    // In a real implementation, this would:
    // 1. Convert audioData to Mel spectrogram
    // 2. Pass spectrogram through the neural network
    // 3. Return predictions
    
    // For simulation, generate random predictions
    // But with a bias toward certain classes for demonstration
    const isThreat = Math.random() > 0.8; // 20% chance of threat class
    const classIndex = isThreat 
      ? Math.floor(Math.random() * this.threatClasses.length)
      : Math.floor(Math.random() * this.soundClasses.length);
    
    const soundClass = this.soundClasses[classIndex];
    const confidence = isThreat
      ? Math.random() * 0.05 + 0.95  // 95-100% for threats
      : Math.random() * 0.9;          // 0-90% for non-threats
    
    return {
      sound: soundClass,
      confidence: confidence,
      timestamp: new Date().toISOString()
    };
  }

  /**
   * Add detection to history for stabilization
   * @param {Object} detection - Detection result
   */
  addToHistory(detection) {
    this.detectionHistory.push(detection);
    
    // Keep only the last N detections
    if (this.detectionHistory.length > this.historySize) {
      this.detectionHistory.shift();
    }
  }

  /**
   * Check if detection is stable (consistent over time)
   * @param {Object} detection - Current detection
   * @returns {boolean} - Stability status
   */
  isDetectionStable(detection) {
    if (this.detectionHistory.length < 2) {
      return false;
    }
    
    // Count how many recent detections match the current one
    const matchingDetections = this.detectionHistory.filter(
      hist => hist.sound === detection.sound
    ).length;
    
    // Require at least 2 matching detections for stability
    return matchingDetections >= 2;
  }

  /**
   * Process audio data for detection
   * @param {Array|Float32Array} audioData - Audio data
   * @returns {Promise<Object>} - Detection result
   */
  async processAudio(audioData) {
    // Validate input
    if (!audioData || audioData.length === 0) {
      return {
        sound: 'silence',
        confidence: 1.0,
        timestamp: new Date().toISOString(),
        message: 'No audio data received'
      };
    }
    
    // Check if significant sound is present
    if (!audioService.hasSignificantSound(audioData, 0.01)) {
      return {
        sound: 'silence',
        confidence: 0.99,
        timestamp: new Date().toISOString(),
        message: 'No significant sound detected'
      };
    }
    
    // Get prediction from AI model
    const prediction = await this.predict(audioData);
    
    // Add to history for stabilization
    this.addToHistory(prediction);
    
    // Check if detection is stable
    const isStable = this.isDetectionStable(prediction);
    
    // Create result object
    const result = {
      sound: prediction.sound,
      confidence: prediction.confidence,
      timestamp: prediction.timestamp,
      stable: isStable
    };
    
    // Add message based on detection
    if (prediction.sound === 'silence') {
      result.message = 'No sound detected';
    } else if (this.threatClasses.includes(prediction.sound)) {
      if (prediction.confidence >= this.threatThreshold && isStable) {
        result.message = `THREAT DETECTED: ${prediction.sound.replace('_', ' ')} with ${Math.round(prediction.confidence * 100)}% confidence`;
        result.threat = true;
      } else if (prediction.confidence >= this.detectionThreshold) {
        result.message = `Possible threat: ${prediction.sound.replace('_', ' ')} (${Math.round(prediction.confidence * 100)}% confidence)`;
        result.threat = false;
      } else {
        result.message = `Low confidence detection: ${prediction.sound.replace('_', ' ')} (${Math.round(prediction.confidence * 100)}% confidence)`;
        result.threat = false;
      }
    } else {
      result.message = `Non-threatening sound detected: ${prediction.sound.replace('_', ' ')} (${Math.round(prediction.confidence * 100)}% confidence)`;
      result.threat = false;
    }
    
    return result;
  }

  /**
   * Process real-time audio stream
   * @param {Array|Float32Array} audioChunk - Audio data chunk
   * @returns {Promise<Object|null>} - Detection result or null if not ready
   */
  async processAudioStream(audioChunk) {
    // Process audio chunk through audio service
    const processedChunk = audioService.processAudioChunk(audioChunk);
    
    // If we have enough data, process it
    if (processedChunk) {
      return await this.processAudio(processedChunk.audioData);
    }
    
    // Not enough data yet, return null
    return null;
  }

  /**
   * Process uploaded audio file
   * @param {string} filePath - Path to audio file
   * @returns {Promise<Array>} - Array of detection results
   */
  async processUploadedFile(filePath) {
    try {
      // Process the audio file
      const processedAudio = await audioService.processUploadedFile(filePath);
      
      // Segment audio into chunks for analysis
      const segments = audioService.segmentAudio(processedAudio.audioData);
      
      // Process each segment
      const results = [];
      for (let i = 0; i < segments.length; i++) {
        const segment = segments[i];
        const result = await this.processAudio(segment);
        result.timestamp = new Date(processedAudio.timestamp).getTime() + 
                          (i * segment.length / audioService.sampleRate * 1000);
        results.push(result);
      }
      
      return results;
    } catch (error) {
      throw new Error(`Failed to process audio file: ${error.message}`);
    }
  }

  /**
   * Get detection statistics
   * @returns {Object} - Detection statistics
   */
  getDetectionStats() {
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
      detection => this.threatClasses.includes(detection.sound)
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

  /**
   * Clear detection history
   */
  clearHistory() {
    this.detectionHistory = [];
  }

  /**
   * Check if a sound class is a threat
   * @param {string} soundClass - Sound class name
   * @returns {boolean} - True if threat class
   */
  isThreatClass(soundClass) {
    return this.threatClasses.includes(soundClass);
  }

  /**
   * Get current model status
   * @returns {Object} - Model status
   */
  getModelStatus() {
    return {
      loaded: this.modelLoaded,
      threatClasses: this.threatClasses,
      allClasses: this.soundClasses,
      threatThreshold: this.threatThreshold,
      detectionThreshold: this.detectionThreshold
    };
  }
}

module.exports = new DetectionService();