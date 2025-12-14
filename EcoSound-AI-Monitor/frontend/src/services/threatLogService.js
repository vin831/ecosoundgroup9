// Threat Log Service - Manages threat detection logs with time, location, and detection type
class ThreatLogService {
  constructor() {
    this.logs = this.loadLogs();
  }

  // Load logs from localStorage
  loadLogs() {
    try {
      const savedLogs = localStorage.getItem('ecosound_threat_logs');
      return savedLogs ? JSON.parse(savedLogs) : [];
    } catch (error) {
      console.error('Failed to load threat logs:', error);
      return [];
    }
  }

  // Save logs to localStorage
  saveLogs() {
    try {
      localStorage.setItem('ecosound_threat_logs', JSON.stringify(this.logs));
    } catch (error) {
      console.error('Failed to save threat logs:', error);
    }
  }

  // Add a new threat log entry
  addLogEntry(entry) {
    const logEntry = {
      id: Date.now(),
      timestamp: new Date().toISOString(),
      sound: entry.sound || 'unknown',
      confidence: entry.confidence || 0,
      location: entry.location || null,
      threat: entry.threat || false,
      ...entry
    };

    this.logs.unshift(logEntry); // Add to beginning of array
    
    // Keep only the last 100 logs to prevent storage bloat
    if (this.logs.length > 100) {
      this.logs = this.logs.slice(0, 100);
    }

    this.saveLogs();
    return logEntry;
  }

  // Get all logs
  getLogs() {
    return [...this.logs];
  }

  // Get logs filtered by criteria
  getFilteredLogs(filter = 'all') {
    switch (filter) {
      case 'threats':
        return this.logs.filter(log => log.threat && log.confidence >= 0.93);
      case 'high_confidence':
        return this.logs.filter(log => log.confidence >= 0.95);
      case 'recent':
        // Last 24 hours
        const twentyFourHoursAgo = new Date(Date.now() - 24 * 60 * 60 * 1000);
        return this.logs.filter(log => new Date(log.timestamp) > twentyFourHoursAgo);
      case 'all':
      default:
        return [...this.logs];
    }
  }

  // Get log statistics
  getStatistics() {
    const total = this.logs.length;
    if (total === 0) {
      return {
        total: 0,
        threats: 0,
        threatPercentage: 0,
        averageConfidence: 0,
        mostCommonSound: null
      };
    }

    const threats = this.logs.filter(log => log.threat).length;
    const totalConfidence = this.logs.reduce((sum, log) => sum + log.confidence, 0);
    
    // Find most common sound type
    const soundCounts = {};
    this.logs.forEach(log => {
      soundCounts[log.sound] = (soundCounts[log.sound] || 0) + 1;
    });
    
    let mostCommonSound = null;
    let maxCount = 0;
    for (const [sound, count] of Object.entries(soundCounts)) {
      if (count > maxCount) {
        maxCount = count;
        mostCommonSound = sound;
      }
    }

    return {
      total,
      threats,
      threatPercentage: Math.round((threats / total) * 100),
      averageConfidence: Math.round((totalConfidence / total) * 100) / 100,
      mostCommonSound
    };
  }

  // Clear all logs
  clearLogs() {
    this.logs = [];
    this.saveLogs();
  }

  // Export logs as CSV
  exportAsCSV() {
    const headers = ['ID', 'Timestamp', 'Sound Type', 'Confidence', 'Latitude', 'Longitude', 'Threat'];
    const rows = this.logs.map(log => [
      log.id,
      log.timestamp,
      log.sound,
      log.confidence,
      log.location ? log.location.latitude : '',
      log.location ? log.location.longitude : '',
      log.threat ? 'Yes' : 'No'
    ]);

    let csvContent = headers.join(',') + '\n';
    rows.forEach(row => {
      csvContent += row.map(field => `"${field}"`).join(',') + '\n';
    });

    return csvContent;
  }

  // Export logs as JSON
  exportAsJSON() {
    return JSON.stringify(this.logs, null, 2);
  }
}

// Export singleton instance
const threatLogService = new ThreatLogService();
export default threatLogService;