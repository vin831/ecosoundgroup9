// WebSocket Service - Handles real-time communication with the backend
const WS_BASE_URL = `ws://${window.location.host}`;

class WebSocketService {
  constructor() {
    this.socket = null;
    this.isConnected = false;
    this.eventListeners = new Map();
    this.reconnectAttempts = 0;
    this.maxReconnectAttempts = 5;
    this.reconnectDelay = 1000;
  }

  // Connect to WebSocket server
  connect() {
    return new Promise((resolve, reject) => {
      try {
        this.socket = new WebSocket(`${WS_BASE_URL}/`);

        this.socket.onopen = (event) => {
          console.log('WebSocket connected');
          this.isConnected = true;
          this.reconnectAttempts = 0;
          
          // Join monitoring room
          this.sendMessage({ type: 'join-monitoring' });
          
          this.dispatchEvent('connected', event);
          resolve(event);
        };

        this.socket.onmessage = (event) => {
          try {
            const data = JSON.parse(event.data);
            this.dispatchEvent('message', data);
            
            // Handle specific message types
            if (data.type) {
              this.dispatchEvent(data.type, data);
            }
          } catch (error) {
            console.error('Error parsing WebSocket message:', error);
            this.dispatchEvent('error', { 
              type: 'parse_error', 
              message: 'Failed to parse WebSocket message',
              originalData: event.data
            });
          }
        };

        this.socket.onclose = (event) => {
          console.log('WebSocket disconnected', event);
          this.isConnected = false;
          this.dispatchEvent('disconnected', event);
          
          // Attempt to reconnect if not manually closed
          if (!event.wasClean && this.reconnectAttempts < this.maxReconnectAttempts) {
            this.attemptReconnect();
          }
        };

        this.socket.onerror = (error) => {
          console.error('WebSocket error:', error);
          this.dispatchEvent('error', error);
        };
      } catch (error) {
        console.error('Failed to create WebSocket connection:', error);
        reject(error);
      }
    });
  }

  // Attempt to reconnect with exponential backoff
  attemptReconnect() {
    this.reconnectAttempts++;
    const delay = this.reconnectDelay * Math.pow(2, this.reconnectAttempts - 1);
    
    console.log(`Attempting to reconnect (${this.reconnectAttempts}/${this.maxReconnectAttempts}) in ${delay}ms`);
    
    setTimeout(() => {
      this.connect().catch(error => {
        console.error('Reconnection failed:', error);
      });
    }, delay);
  }

  // Send message to server
  sendMessage(message) {
    if (!this.isConnected || !this.socket) {
      console.warn('WebSocket not connected. Message not sent:', message);
      return false;
    }

    try {
      const messageString = JSON.stringify(message);
      this.socket.send(messageString);
      return true;
    } catch (error) {
      console.error('Error sending WebSocket message:', error);
      this.dispatchEvent('error', { 
        type: 'send_error', 
        message: 'Failed to send WebSocket message',
        originalMessage: message
      });
      return false;
    }
  }

  // Start monitoring
  startMonitoring() {
    return this.sendMessage({ type: 'start-monitoring' });
  }

  // Stop monitoring
  stopMonitoring() {
    return this.sendMessage({ type: 'stop-monitoring' });
  }

  // Send audio data for analysis
  sendAudioData(audioData) {
    return this.sendMessage({
      type: 'audio-data',
      audioData: Array.from(audioData),
      timestamp: new Date().toISOString()
    });
  }

  // Send manual alert
  sendManualAlert(message, location = null) {
    return this.sendMessage({
      type: 'manual-alert',
      message,
      location
    });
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
        console.error(`Error in WebSocket event listener for ${eventType}:`, error);
      }
    });
  }

  // Close connection
  disconnect() {
    if (this.socket) {
      this.socket.close();
      this.isConnected = false;
    }
  }

  // Check connection status
  getStatus() {
    return {
      isConnected: this.isConnected,
      readyState: this.socket ? this.socket.readyState : null,
      reconnectAttempts: this.reconnectAttempts
    };
  }
}

// Export singleton instance
const websocketService = new WebSocketService();
export default websocketService;