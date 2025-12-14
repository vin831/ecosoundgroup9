// Audio Processing Service - Handles audio analysis and preprocessing
const fs = require('fs-extra');
const path = require('path');
const wav = require('node-wav');

class AudioService {
  constructor() {
    // Supported audio formats
    this.supportedFormats = ['wav', 'mp3', 'ogg', 'flac'];
    
    // Audio processing parameters
    this.sampleRate = 44100; // Standard CD quality
    this.channels = 1;       // Mono
    this.bitDepth = 16;      // 16-bit
    
    // Buffer for real-time processing
    this.audioBuffer = [];
    this.bufferSize = 44100; // 1 second at 44.1kHz
  }

  /**
   * Validate audio file format
   * @param {string} filePath - Path to audio file
   * @returns {boolean} - Validity
   */
  isValidAudioFormat(filePath) {
    const ext = path.extname(filePath).toLowerCase().substring(1);
    return this.supportedFormats.includes(ext);
  }

  /**
   * Read WAV file
   * @param {string} filePath - Path to WAV file
   * @returns {Object} - Audio data
   */
  readWAVFile(filePath) {
    try {
      const buffer = fs.readFileSync(filePath);
      const result = wav.decode(buffer);
      
      return {
        channels: result.channelData,
        sampleRate: result.sampleRate,
        bitDepth: result.bitDepth,
        length: result.channelData[0].length
      };
    } catch (error) {
      throw new Error(`Failed to read WAV file: ${error.message}`);
    }
  }

  /**
   * Convert stereo to mono
   * @param {Array} channels - Audio channels
   * @returns {Float32Array} - Mono audio data
   */
  toMono(channels) {
    if (channels.length === 1) {
      return channels[0];
    }
    
    // Average all channels to create mono
    const length = channels[0].length;
    const mono = new Float32Array(length);
    
    for (let i = 0; i < length; i++) {
      let sum = 0;
      for (let ch = 0; ch < channels.length; ch++) {
        sum += channels[ch][i];
      }
      mono[i] = sum / channels.length;
    }
    
    return mono;
  }

  /**
   * Resample audio to target sample rate
   * @param {Float32Array} audioData - Audio data
   * @param {number} originalRate - Original sample rate
   * @param {number} targetRate - Target sample rate
   * @returns {Float32Array} - Resampled audio data
   */
  resample(audioData, originalRate, targetRate) {
    if (originalRate === targetRate) {
      return audioData;
    }
    
    const ratio = targetRate / originalRate;
    const newLength = Math.round(audioData.length * ratio);
    const resampled = new Float32Array(newLength);
    
    for (let i = 0; i < newLength; i++) {
      const originalIndex = i / ratio;
      const lowerIndex = Math.floor(originalIndex);
      const upperIndex = Math.min(lowerIndex + 1, audioData.length - 1);
      const fraction = originalIndex - lowerIndex;
      
      resampled[i] = audioData[lowerIndex] * (1 - fraction) + 
                     audioData[upperIndex] * fraction;
    }
    
    return resampled;
  }

  /**
   * Normalize audio amplitude to [-1, 1]
   * @param {Float32Array} audioData - Audio data
   * @returns {Float32Array} - Normalized audio data
   */
  normalize(audioData) {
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

  /**
   * Apply pre-emphasis filter to boost high frequencies
   * @param {Float32Array} audioData - Audio data
   * @param {number} coefficient - Pre-emphasis coefficient (typically 0.95-0.97)
   * @returns {Float32Array} - Filtered audio data
   */
  preEmphasis(audioData, coefficient = 0.97) {
    const filtered = new Float32Array(audioData.length);
    filtered[0] = audioData[0];
    
    for (let i = 1; i < audioData.length; i++) {
      filtered[i] = audioData[i] - coefficient * audioData[i - 1];
    }
    
    return filtered;
  }

  /**
   * Create Mel spectrogram from audio data
   * @param {Float32Array} audioData - Audio data
   * @param {Object} options - Spectrogram options
   * @returns {Array} - Mel spectrogram data
   */
  createMelSpectrogram(audioData, options = {}) {
    // Default options
    const opts = {
      sampleRate: this.sampleRate,
      fftSize: options.fftSize || 2048,
      hopSize: options.hopSize || 512,
      melBands: options.melBands || 128,
      ...options
    };
    
    // This is a simplified implementation
    // In a real system, you would use a library like Meyda or implement FFT
    const frameCount = Math.floor((audioData.length - opts.fftSize) / opts.hopSize) + 1;
    const spectrogram = [];
    
    // Generate random spectrogram data for simulation
    for (let i = 0; i < frameCount; i++) {
      const frame = [];
      for (let j = 0; j < opts.melBands; j++) {
        // Random values between 0 and 1 for simulation
        frame.push(Math.random());
      }
      spectrogram.push(frame);
    }
    
    return spectrogram;
  }

  /**
   * Process audio chunk for real-time analysis
   * @param {Array|Float32Array} audioChunk - Audio data chunk
   * @returns {Object} - Processed audio data
   */
  processAudioChunk(audioChunk) {
    // Convert to Float32Array if needed
    let audioData = Array.isArray(audioChunk) 
      ? new Float32Array(audioChunk) 
      : audioChunk;
    
    // Add to buffer
    this.audioBuffer.push(...audioData);
    
    // If buffer is full, process and return data
    if (this.audioBuffer.length >= this.bufferSize) {
      const bufferedData = new Float32Array(this.audioBuffer);
      
      // Reset buffer
      this.audioBuffer = [];
      
      // Process the buffered data
      const normalized = this.normalize(bufferedData);
      const preEmphasized = this.preEmphasis(normalized);
      
      return {
        audioData: preEmphasized,
        sampleRate: this.sampleRate,
        timestamp: new Date().toISOString()
      };
    }
    
    // Buffer not full yet, return null
    return null;
  }

  /**
   * Process uploaded audio file
   * @param {string} filePath - Path to audio file
   * @returns {Object} - Processed audio data
   */
  async processUploadedFile(filePath) {
    if (!this.isValidAudioFormat(filePath)) {
      throw new Error('Unsupported audio format');
    }
    
    let audioData, sampleRate;
    
    // Read audio file based on format
    if (path.extname(filePath).toLowerCase() === '.wav') {
      const wavData = this.readWAVFile(filePath);
      audioData = this.toMono(wavData.channels);
      sampleRate = wavData.sampleRate;
    } else {
      // For other formats, you would use a library like ffmpeg
      throw new Error('Only WAV files currently supported in this implementation');
    }
    
    // Resample if needed
    if (sampleRate !== this.sampleRate) {
      audioData = this.resample(audioData, sampleRate, this.sampleRate);
    }
    
    // Normalize audio
    audioData = this.normalize(audioData);
    
    // Apply pre-emphasis
    audioData = this.preEmphasis(audioData);
    
    // Create spectrogram
    const spectrogram = this.createMelSpectrogram(audioData);
    
    return {
      audioData,
      spectrogram,
      sampleRate: this.sampleRate,
      duration: audioData.length / this.sampleRate,
      timestamp: new Date().toISOString()
    };
  }

  /**
   * Segment audio into fixed-length chunks
   * @param {Float32Array} audioData - Audio data
   * @param {number} segmentLength - Length of each segment in samples
   * @param {number} overlap - Overlap between segments in samples
   * @returns {Array} - Array of audio segments
   */
  segmentAudio(audioData, segmentLength = 44100, overlap = 8820) {
    const segments = [];
    const step = segmentLength - overlap;
    
    for (let i = 0; i < audioData.length - segmentLength; i += step) {
      const segment = audioData.slice(i, i + segmentLength);
      segments.push(segment);
    }
    
    return segments;
  }

  /**
   * Calculate audio features for analysis
   * @param {Float32Array} audioData - Audio data
   * @returns {Object} - Audio features
   */
  calculateFeatures(audioData) {
    let sum = 0;
    let sumSquares = 0;
    let maxAmplitude = 0;
    
    for (let i = 0; i < audioData.length; i++) {
      const value = audioData[i];
      sum += value;
      sumSquares += value * value;
      maxAmplitude = Math.max(maxAmplitude, Math.abs(value));
    }
    
    const mean = sum / audioData.length;
    const rms = Math.sqrt(sumSquares / audioData.length);
    const variance = (sumSquares / audioData.length) - (mean * mean);
    const stdDev = Math.sqrt(variance);
    
    return {
      mean,
      rms,
      variance,
      stdDev,
      maxAmplitude,
      duration: audioData.length / this.sampleRate
    };
  }

  /**
   * Check if audio contains significant sound
   * @param {Float32Array} audioData - Audio data
   * @param {number} threshold - Amplitude threshold (0-1)
   * @returns {boolean} - True if significant sound detected
   */
  hasSignificantSound(audioData, threshold = 0.01) {
    const features = this.calculateFeatures(audioData);
    return features.maxAmplitude > threshold;
  }
}

module.exports = new AudioService();