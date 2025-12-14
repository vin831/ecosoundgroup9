// Simulated Alert Service - Simulates SMS and Call notifications for demo purposes
class SimulatedAlertService {
  constructor() {
    // Emergency contact number (Philippines number from requirements)
    this.emergencyNumber = '09953999137';
    
    // Store active alerts
    this.activeAlerts = new Map();
  }

  /**
   * Simulate sending SMS alert
   * @param {string} message - Alert message
   * @param {string} to - Recipient phone number
   * @returns {Promise<Object>} - Simulation response
   */
  async sendSMS(message, to = this.emergencyNumber) {
    console.log(`📱 SIMULATED SMS to ${to}: ${message}`);
    
    // Simulate network delay
    await new Promise(resolve => setTimeout(resolve, 1000));
    
    // Simulate success response
    return { 
      success: true, 
      sid: `SM${Math.random().toString(36).substr(2, 9).toUpperCase()}`,
      simulated: true 
    };
  }

  /**
   * Simulate making emergency phone call
   * @param {string} message - Message to read
   * @param {string} to - Recipient phone number
   * @returns {Promise<Object>} - Simulation response
   */
  async makeCall(message, to = this.emergencyNumber) {
    console.log(`📞 SIMULATED CALL to ${to}: ${message}`);
    
    // Simulate network delay
    await new Promise(resolve => setTimeout(resolve, 1500));
    
    // Simulate success response
    return { 
      success: true, 
      sid: `CA${Math.random().toString(36).substr(2, 9).toUpperCase()}`,
      simulated: true 
    };
  }

  /**
   * Simulate sending browser notification
   * @param {Object} alertData - Alert information
   * @returns {Promise<Object>} - Simulation response
   */
  async sendBrowserNotification(alertData) {
    // Check if browser notifications are supported
    if (!("Notification" in window)) {
      console.warn("Browser notifications not supported");
      return { success: false, message: "Browser notifications not supported" };
    }
    
    // Request permission if not granted
    if (Notification.permission !== "granted") {
      const permission = await Notification.requestPermission();
      if (permission !== "granted") {
        console.warn("Browser notification permission denied");
        return { success: false, message: "Notification permission denied" };
      }
    }
    
    // Create notification
    const notification = new Notification("🚨 EcoSound Alert", {
      body: alertData.message,
      icon: "https://placehold.co/100x100/22c55e/white?text=🚨",
      tag: `alert-${alertData.id}`
    });
    
    console.log("🔔 Browser notification sent:", alertData.message);
    
    return { success: true, notification };
  }

  /**
   * Trigger comprehensive simulated alert for high-confidence detection
   * @param {Object} detection - Detection result
   * @param {Object} location - Geographic location
   * @returns {Promise<Object>} - Alert results
   */
  async triggerAlert(detection, location) {
    // Only trigger alerts for high-confidence detections
    if (detection.confidence < 0.93) {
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
Location: ${location.latitude.toFixed(4)}, ${location.longitude.toFixed(4)}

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
      browser: await this.sendBrowserNotification(alertData)
    };

    console.log(`🔔 Alert triggered: ${threatType} (${confidencePercent}% confidence)`);

    return {
      success: true,
      alertId,
      results
    };
  }

  /**
   * Send manual simulated alert
   * @param {string} message - Custom alert message
   * @param {Object} location - Geographic location
   * @returns {Promise<Object>} - Alert results
   */
  async sendManualAlert(message, location) {
    const alertMessage = `🚨 MANUAL ECOLOGICAL ALERT 🚨
    
Message: ${message}
Time: ${new Date().toLocaleString()}
Location: ${location.latitude.toFixed(4)}, ${location.longitude.toFixed(4)}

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
      browser: await this.sendBrowserNotification(alertData)
    };

    console.log(`🔔 Manual alert sent: ${message}`);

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

// Export singleton instance
const simulatedAlertService = new SimulatedAlertService();
export default simulatedAlertService;