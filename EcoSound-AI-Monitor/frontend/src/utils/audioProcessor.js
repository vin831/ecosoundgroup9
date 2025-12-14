// Audio Processor - Handles audio capture and preprocessing for the EcoSound system
class AudioProcessor {
  constructor() {
    this.audioContext = null;
    this.analyzer = null;
    this.microphone = null;
    this.mediaStream = null;
    this.isRecording = false;
    this.audioChunks = [];
    this.sampleRate = 44100;
    this.bufferSize = 4096;
    
    // Audio processing parameters
    this.minAmplitudeThreshold = 0.01;
    this.analysisInterval = 1000; // 1 second
    this.analysisTimer = null;
  }

  // Initialize audio context
  async initialize() {
    try {
      // Create audio context
      this.audioContext = new (window.AudioContext || window.webkitAudioContext)();
      
      // Set sample rate
      this.sampleRate = this.audioContext.sampleRate;
      
      console.log(`Audio context initialized with sample rate: ${this.sampleRate}Hz`);
      return true;
    } catch (error) {
      console.error('Failed to initialize audio context:', error);
      throw new Error('Microphone access denied or not supported');
    }
  }

  // Request microphone access
  async requestMicrophone() {
    try {
      // Request microphone access
      this.mediaStream = await navigator.mediaDevices.getUserMedia({ 
        audio: {
          echoCancellation: true,
          noiseSuppression: true,
          autoGainControl: true
        } 
      });
      
      console.log('Microphone access granted');
      return true;
    } catch (error) {
      console.error('Microphone access denied:', error);
      throw new Error('Microphone access denied. Please allow microphone access to use this feature.');
    }
  }

  // Start audio capture
  async startCapture() {
    if (this.isRecording) {
      console.warn('Audio capture already started');
      return false;
    }

    try {
      // Initialize if needed
      if (!this.audioContext) {
        await this.initialize();
      }

      // Request microphone if needed
      if (!this.mediaStream) {
        await this.requestMicrophone();
      }

      // Create audio analyzer
      this.analyzer = this.audioContext.createAnalyser();
      this.analyzer.fftSize = 2048;
      
      // Connect microphone to analyzer
      const microphoneSource = this.audioContext.createMediaStreamSource(this.mediaStream);
      microphoneSource.connect(this.analyzer);
      
      // Resume audio context if suspended
      if (this.audioContext.state === 'suspended') {
        await this.audioContext.resume();
      }
      
      this.isRecording = true;
      console.log('Audio capture started');
      
      // Start periodic analysis
      this.startAnalysisLoop();
      
      return true;
    } catch (error) {
      console.error('Failed to start audio capture:', error);
      this.isRecording = false;
      throw error;
    }
  }

  // Stop audio capture
  stopCapture() {
    if (!this.isRecording) {
      console.warn('Audio capture not started');
      return false;
    }

    // Stop media stream tracks
    if (this.mediaStream) {
      this.mediaStream.getTracks().forEach(track => track.stop());
    }

    // Stop analysis loop
    if (this.analysisTimer) {
      clearInterval(this.analysisTimer);
      this.analysisTimer = null;
    }

    // Reset state
    this.isRecording = false;
    this.audioChunks = [];
    
    console.log('Audio capture stopped');
    return true;
  }

  // Start analysis loop
  startAnalysisLoop() {
    if (this.analysisTimer) {
      clearInterval(this.analysisTimer);
    }
    
    this.analysisTimer = setInterval(() => {
      if (this.isRecording && this.analyzer) {
        this.analyzeAudio();
      }
    }, this.analysisInterval);
  }

  // Analyze current audio data
  analyzeAudio() {
    if (!this.analyzer) return null;
    
    // Get time domain data
    const bufferLength = this.analyzer.frequencyBinCount;
    const dataArray = new Uint8Array(bufferLength);
    this.analyzer.getByteTimeDomainData(dataArray);
    
    // Convert to float array (-1 to 1 range)
    const audioData = new Float32Array(bufferLength);
    for (let i = 0; i < bufferLength; i++) {
      audioData[i] = (dataArray[i] - 128) / 128;
    }
    
    // Check if audio has significant amplitude
    const hasSound = this.hasSignificantSound(audioData);
    const isSilent = this.isSilent(audioData);
    
    // Create analysis result
    const analysis = {
      audioData: audioData,
      timestamp: new Date().toISOString(),
      hasSound: hasSound,
      isSilent: isSilent,
      rms: this.calculateRMS(audioData),
      peak: this.calculatePeak(audioData)
    };
    
    return analysis;
  }

  // Check if audio has significant sound above threshold
  hasSignificantSound(audioData) {
    const rms = this.calculateRMS(audioData);
    return rms > this.minAmplitudeThreshold;
  }

  // Enhanced silence detection with more robust filtering
  isSilent(audioData) {
    const rms = this.calculateRMS(audioData);
    const peak = this.calculatePeak(audioData);
    
    // Consider silent if both RMS and peak are below thresholds
    return rms < this.minAmplitudeThreshold && peak < (this.minAmplitudeThreshold * 2);
  }

  // Calculate RMS (Root Mean Square) of audio data
  calculateRMS(audioData) {
    let sum = 0;
    for (let i = 0; i < audioData.length; i++) {
      sum += audioData[i] * audioData[i];
    }
    return Math.sqrt(sum / audioData.length);
  }

  // Calculate peak amplitude of audio data
  calculatePeak(audioData) {
    let max = 0;
    for (let i = 0; i < audioData.length; i++) {
      const absValue = Math.abs(audioData[i]);
      if (absValue > max) {
        max = absValue;
      }
    }
    return max;
  }

  // Normalize audio data to [-1, 1] range
  normalizeAudio(audioData) {
    let maxAmplitude = 0;
    
    // Find maximum amplitude
    for (let i = 0; i < audioData.length; i++) {
      const absValue = Math.abs(audioData[i]);
      if (absValue > maxAmplitude) {
        maxAmplitude = absValue;
      }
    }
    
    // Normalize if needed
    if (maxAmplitude > 0 && maxAmplitude !== 1) {
      const normalized = new Float32Array(audioData.length);
      const scale = 1 / maxAmplitude;
      
      for (let i = 0; i < audioData.length; i++) {
        normalized[i] = audioData[i] * scale;
      }
      
      return normalized;
    }
    
    return audioData;
  }

  // Apply pre-emphasis filter to boost high frequencies
  preEmphasis(audioData, coefficient = 0.97) {
    const filtered = new Float32Array(audioData.length);
    filtered[0] = audioData[0];
    
    for (let i = 1; i < audioData.length; i++) {
      filtered[i] = audioData[i] - coefficient * audioData[i - 1];
    }
    
    return filtered;
  }

  // Process audio for detection
  processForDetection(audioData) {
    // Normalize audio
    let processed = this.normalizeAudio(audioData);
    
    // Apply pre-emphasis
    processed = this.preEmphasis(processed);
    
    return processed;
  }

  // Get current audio level (0-1)
  getAudioLevel() {
    if (!this.analyzer) return 0;
    
    const bufferLength = this.analyzer.frequencyBinCount;
    const dataArray = new Uint8Array(bufferLength);
    this.analyzer.getByteTimeDomainData(dataArray);
    
    let sum = 0;
    for (let i = 0; i < bufferLength; i++) {
      const amplitude = (dataArray[i] - 128) / 128;
      sum += amplitude * amplitude;
    }
    
    const rms = Math.sqrt(sum / bufferLength);
    return rms;
  }

  // Get frequency data
  getFrequencyData() {
    if (!this.analyzer) return null;
    
    const bufferLength = this.analyzer.frequencyBinCount;
    const dataArray = new Uint8Array(bufferLength);
    this.analyzer.getByteFrequencyData(dataArray);
    
    return Array.from(dataArray);
  }

  // Check if supported
  static isSupported() {
    return !!(
      window.AudioContext || 
      window.webkitAudioContext || 
      navigator.mediaDevices
    );
  }

  // Get current status
  getStatus() {
    return {
      isRecording: this.isRecording,
      isInitialized: !!this.audioContext,
      hasMicrophone: !!this.mediaStream,
      sampleRate: this.sampleRate,
      bufferSize: this.bufferSize
    };
  }
}

// Export singleton instance
const audioProcessor = new AudioProcessor();
export default audioProcessor;

// Export class for potential multiple instances
export { AudioProcessor };