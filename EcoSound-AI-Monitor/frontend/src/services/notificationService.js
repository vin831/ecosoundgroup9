// Notification Service - Manages in-app notifications and alerts
class NotificationService {
  constructor() {
    this.notifications = [];
    this.listeners = [];
  }

  // Subscribe to notification updates
  subscribe(callback) {
    this.listeners.push(callback);
  }

  // Unsubscribe from notification updates
  unsubscribe(callback) {
    const index = this.listeners.indexOf(callback);
    if (index > -1) {
      this.listeners.splice(index, 1);
    }
  }

  // Notify all subscribers
  notifySubscribers() {
    this.listeners.forEach(callback => {
      try {
        callback([...this.notifications]);
      } catch (error) {
        console.error('Error notifying subscriber:', error);
      }
    });
  }

  // Add a new notification
  addNotification(notification) {
    const newNotification = {
      id: Date.now(),
      timestamp: new Date().toISOString(),
      type: 'info',
      title: 'Notification',
      message: '',
      ...notification
    };

    this.notifications.push(newNotification);
    this.notifySubscribers();

    // Auto-remove after 10 seconds
    setTimeout(() => {
      this.removeNotification(newNotification.id);
    }, 10000);

    return newNotification.id;
  }

  // Remove a notification
  removeNotification(id) {
    const index = this.notifications.findIndex(n => n.id === id);
    if (index > -1) {
      this.notifications.splice(index, 1);
      this.notifySubscribers();
    }
  }

  // Clear all notifications
  clearAll() {
    this.notifications = [];
    this.notifySubscribers();
  }

  // Show success notification
  showSuccess(title, message, details = null) {
    return this.addNotification({
      type: 'success',
      title,
      message,
      details
    });
  }

  // Show warning notification
  showWarning(title, message, details = null) {
    return this.addNotification({
      type: 'warning',
      title,
      message,
      details
    });
  }

  // Show error notification
  showError(title, message, details = null) {
    return this.addNotification({
      type: 'error',
      title,
      message,
      details
    });
  }

  // Show info notification
  showInfo(title, message, details = null) {
    return this.addNotification({
      type: 'info',
      title,
      message,
      details
    });
  }

  // Show threat alert notification
  showAlert(title, message, confidence, location) {
    const details = location 
      ? `Location: ${location.latitude.toFixed(4)}, ${location.longitude.toFixed(4)} | Confidence: ${(confidence * 100).toFixed(1)}%`
      : `Confidence: ${(confidence * 100).toFixed(1)}%`;

    return this.addNotification({
      type: 'error',
      title: `🚨 ${title}`,
      message,
      details
    });
  }

  // Get all notifications
  getNotifications() {
    return [...this.notifications];
  }
}

// Export singleton instance
const notificationService = new NotificationService();
export default notificationService;