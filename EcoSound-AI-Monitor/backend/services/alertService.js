// Alert Service - Handles all alert-related functionality
const twilio = require('twilio');
require('dotenv').config();

class AlertService {
  constructor() {
    // Initialize Twilio client if credentials are provided
    if (process.env.TWILIO_ACCOUNT_SID && process.env.TWILIO_AUTH_TOKEN) {
      this.twilioClient = twilio(
        process.env.TWILIO_ACCOUNT_SID,
        process.env.TWILIO_AUTH_TOKEN
      );
    }
    
    // Emergency contact number (Philippines number from requirements)
    this.emergencyNumber = '09953999137';
    
    // Store active alerts
    this.activeAlerts = new Map();
  }

  /**
   * Send SMS alert
   * @param {string} message - Alert message
   * @param {string} to - Recipient phone number
   * @returns {Promise<Object>} - Twilio response
   */
  async sendSMS(message, to = this.emergencyNumber) {
    if (!this.twilioClient) {
      console.warn('Twilio not configured. SMS alert not sent.');
      return { success: false, message: 'Twilio not configured' };
    }

    try {
      const response = await this.twilioClient.messages.create({
        body: message,
        from: process.env.TWILIO_PHONE_NUMBER,
        to: to.startsWith('+') ? to : `+${to}`
      });
      
      console.log(`SMS sent successfully to ${to}: ${response.sid}`);
      return { success: true, sid: response.sid };
    } catch (error) {
      console.error('Failed to send SMS:', error);
      return { success: false, error: error.message };
    }
  }

  /**
   * Make emergency phone call
   * @param {string} message - Message to read (via TwiML)
   * @param {string} to - Recipient phone number
   * @returns {Promise<Object>} - Twilio response
   */
  async makeCall(message, to = this.emergencyNumber) {
    if (!this.twilioClient) {
      console.warn('Twilio not configured. Call alert not made.');
      return { success: false, message: 'Twilio not configured' };
    }

    try {
      // For a real implementation, you would need to host a TwiML file
      // This is a simplified version
      const response = await this.twilioClient.calls.create({
        url: 'http://demo.twilio.com/docs/voice.xml', // Placeholder TwiML
        from: process.env.TWILIO_PHONE_NUMBER,
        to: to.startsWith('+') ? to : `+${to}`
      });
      
      console.log(`Call initiated to ${to}: ${response.sid}`);
      return { success: true, sid: response.sid };
    } catch (error) {
      console.error('Failed to make call:', error);
      return { success: false, error: error.message };
    }
  }

  /**
   * Send in-app notification via WebSocket
   * @param {Object} io - Socket.io instance
   * @param {string} roomId - Room to send notification to
   * @param {Object} alertData - Alert information
   */
  sendInAppNotification(io, roomId, alertData) {
    io.to(roomId).emit('alert', {
      type: 'threat-detected',
      ...alertData
    });
  }

  /**
   * Send browser notification
   * @param {Object} io - Socket.io instance
   * @param {string} userId - User to notify
   * @param {Object} alertData - Alert information
   */
  sendBrowserNotification(io, userId, alertData) {
    io.to(`user-${userId}`).emit('browser-notification', {
      title: 'EcoSound Alert',
      body: alertData.message,
      ...alertData
    });
  }

  /**
   * Trigger comprehensive alert for high-confidence detection
   * @param {Object} detection - Detection result
   * @param {Object} location - Geographic location
   * @param {Object} io - Socket.io instance (optional)
   * @returns {Promise<Object>} - Alert results
   */
  async triggerAlert(detection, location, io = null) {
    // Only trigger alerts for high-confidence detections
    if (detection.confidence < 0.95) {
      return { success: false, reason: 'Confidence too low for alert' };
    }

    // Create alert message
    const threatType = detection.sound.replace('_', ' ');
    const confidencePercent = Math.round(detection.confidence * 100);
    const timestamp = new Date().toLocaleString();
    
    const alertMessage = `🚨 ECOLOGICAL THREAT DETECTED 🚨
    
Type: ${threatType.toUpperCase()}
Confidence: ${confidencePercent}%
Time: ${timestamp}
Location: ${location.latitude}, ${location.longitude}

Immediate investigation required!`;

    // Store active alert
    const alertId = `alert-${Date.now()}`;
    const alertData = {
      id: alertId,
      detection,
      location,
      message: alertMessage,
      timestamp: new Date(),
      status: 'triggered'
    };
    
    this.activeAlerts.set(alertId, alertData);

    // Send all types of alerts
    const results = {
      sms: await this.sendSMS(alertMessage),
      call: await this.makeCall(`Ecological threat detected: ${threatType}`),
      inApp: null,
      browser: null
    };

    // Send in-app notifications if Socket.io instance provided
    if (io) {
      this.sendInAppNotification(io, 'monitoring-room', alertData);
      results.inApp = { success: true };
    }

    console.log(`Alert triggered: ${threatType} (${confidencePercent}% confidence)`);

    return {
      success: true,
      alertId,
      results
    };
  }

  /**
   * Send manual alert
   * @param {string} message - Custom alert message
   * @param {Object} location - Geographic location
   * @param {Object} io - Socket.io instance (optional)
   * @returns {Promise<Object>} - Alert results
   */
  async sendManualAlert(message, location, io = null) {
    const alertMessage = `🚨 MANUAL ECOLOGICAL ALERT 🚨
    
Message: ${message}
Time: ${new Date().toLocaleString()}
Location: ${location.latitude}, ${location.longitude}

Immediate attention required!`;

    const alertId = `manual-${Date.now()}`;
    const alertData = {
      id: alertId,
      message: alertMessage,
      location,
      timestamp: new Date(),
      type: 'manual'
    };

    this.activeAlerts.set(alertId, alertData);

    // Send alerts
    const results = {
      sms: await this.sendSMS(alertMessage),
      call: await this.makeCall(`Manual ecological alert: ${message}`),
      inApp: null,
      browser: null
    };

    // Send in-app notifications if Socket.io instance provided
    if (io) {
      this.sendInAppNotification(io, 'monitoring-room', alertData);
      results.inApp = { success: true };
    }

    console.log(`Manual alert sent: ${message}`);

    return {
      success: true,
      alertId,
      results
    };
  }

  /**
   * Get active alerts
   * @returns {Array} - List of active alerts
   */
  getActiveAlerts() {
    return Array.from(this.activeAlerts.values());
  }

  /**
   * Resolve an alert
   * @param {string} alertId - Alert identifier
   * @param {string} resolution - Resolution status
   * @returns {boolean} - Success status
   */
  resolveAlert(alertId, resolution = 'resolved') {
    if (this.activeAlerts.has(alertId)) {
      const alert = this.activeAlerts.get(alertId);
      alert.status = resolution;
      alert.resolvedAt = new Date();
      this.activeAlerts.set(alertId, alert);
      return true;
    }
    return false;
  }

  /**
   * Clear all alerts
   */
  clearAlerts() {
    this.activeAlerts.clear();
  }
}

module.exports = new AlertService();