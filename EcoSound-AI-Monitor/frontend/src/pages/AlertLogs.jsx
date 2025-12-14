import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import threatLogService from '../services/threatLogService';

const AlertLogs = () => {
  const navigate = useNavigate();
  const [alerts, setAlerts] = useState([]);
  const [filter, setFilter] = useState('all');
  const [statistics, setStatistics] = useState({
    total: 0,
    threats: 0,
    threatPercentage: 0,
    averageConfidence: 0,
    mostCommonSound: null
  });

  // Load alerts and statistics on component mount
  useEffect(() => {
    loadAlerts();
    updateStatistics();
  }, []);

  // Load alerts based on filter
  const loadAlerts = () => {
    const logs = threatLogService.getFilteredLogs(filter);
    setAlerts(logs);
  };

  // Update statistics
  const updateStatistics = () => {
    const stats = threatLogService.getStatistics();
    setStatistics(stats);
  };

  // Refresh alerts when filter changes
  useEffect(() => {
    loadAlerts();
  }, [filter]);

  const filteredAlerts = filter === 'all' 
    ? alerts 
    : alerts.filter(alert => alert.status.toLowerCase() === filter);

  const handleMarkAs = (id, status) => {
    // In a real implementation, this would update the log entry in the service
    // For now, we'll just update the local state
    setAlerts(alerts.map(alert => 
      alert.id === id ? { ...alert, status } : alert
    ));
  };

  // Clear all logs
  const handleClearLogs = () => {
    if (window.confirm('Are you sure you want to clear all logs?')) {
      threatLogService.clearLogs();
      setAlerts([]);
      updateStatistics();
    }
  };

  // Export logs
  const handleExportLogs = (format) => {
    let data, filename, mimeType;
    
    if (format === 'csv') {
      data = threatLogService.exportAsCSV();
      filename = 'ecosound_threat_logs.csv';
      mimeType = 'text/csv';
    } else {
      data = threatLogService.exportAsJSON();
      filename = 'ecosound_threat_logs.json';
      mimeType = 'application/json';
    }
    
    // Create download link
    const blob = new Blob([data], { type: mimeType });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  };

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Header */}
      <header className="bg-green-800 text-white shadow-lg">
        <div className="container mx-auto px-4 py-4">
          <div className="flex justify-between items-center">
            <h1 className="text-2xl font-bold">EcoSound AI Monitor</h1>
            <nav>
              <ul className="flex space-x-6">
                <li><button onClick={() => navigate('/')} className="hover:text-green-200">Dashboard</button></li>
                <li><button onClick={() => navigate('/monitoring')} className="hover:text-green-200">Monitoring</button></li>
                <li><button onClick={() => navigate('/alerts')} className="hover:text-green-200">Alerts</button></li>
                <li><button onClick={() => navigate('/devices')} className="hover:text-green-200">Devices</button></li>
              </ul>
            </nav>
          </div>
        </div>
      </header>

      {/* Main Content */}
      <main className="container mx-auto px-4 py-8">
        <div className="mb-8">
          <h1 className="text-3xl font-bold text-gray-800 mb-2">Alert Logs</h1>
          <p className="text-gray-600">Historical record of detected threats and system alerts</p>
        </div>
        
        {/* Filters and Actions */}
        <div className="bg-white rounded-lg shadow-md p-6 mb-8">
          <div className="flex flex-wrap items-center justify-between gap-4">
            <h2 className="text-xl font-bold">Filter Alerts</h2>
            <div className="flex flex-wrap gap-2">
              <button 
                onClick={() => setFilter('all')}
                className={`px-4 py-2 rounded-lg ${
                  filter === 'all' 
                    ? 'bg-green-600 text-white' 
                    : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                }`}
              >
                All Alerts
              </button>
              <button 
                onClick={() => setFilter('threats')}
                className={`px-4 py-2 rounded-lg ${
                  filter === 'threats' 
                    ? 'bg-red-600 text-white' 
                    : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                }`}
              >
                High Threats
              </button>
              <button 
                onClick={() => setFilter('high_confidence')}
                className={`px-4 py-2 rounded-lg ${
                  filter === 'high_confidence' 
                    ? 'bg-orange-500 text-white' 
                    : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                }`}
              >
                High Confidence
              </button>
              <button 
                onClick={() => setFilter('recent')}
                className={`px-4 py-2 rounded-lg ${
                  filter === 'recent' 
                    ? 'bg-blue-500 text-white' 
                    : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                }`}
              >
                Recent (24h)
              </button>
            </div>
            <div className="flex flex-wrap gap-2 mt-2">
              <button 
                onClick={() => handleExportLogs('csv')}
                className="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300"
              >
                Export CSV
              </button>
              <button 
                onClick={() => handleExportLogs('json')}
                className="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300"
              >
                Export JSON
              </button>
              <button 
                onClick={handleClearLogs}
                className="px-4 py-2 rounded-lg bg-red-500 text-white hover:bg-red-600"
              >
                Clear Logs
              </button>
            </div>
          </div>
        </div>
        
        {/* Alert Table */}
        <div className="bg-white rounded-lg shadow-md overflow-hidden">
          <div className="overflow-x-auto">
            <table className="min-w-full divide-y divide-gray-200">
              <thead className="bg-gray-50">
                <tr>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sound Detected</th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Confidence</th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody className="bg-white divide-y divide-gray-200">
                {filteredAlerts.map((alert) => (
                  <tr key={alert.id} className="hover:bg-gray-50">
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {new Date(alert.timestamp).toLocaleString()}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <div className="text-sm font-medium text-gray-900 capitalize">
                        {alert.sound.replace('_', ' ')}
                      </div>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <div className="text-sm text-gray-900">
                        {(alert.confidence * 100).toFixed(1)}%
                      </div>
                      <div className="w-24 h-2 bg-gray-200 rounded-full overflow-hidden mt-1">
                        <div 
                          className="h-full bg-green-500 rounded-full"
                          style={{ width: `${alert.confidence * 100}%` }}
                        ></div>
                      </div>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {alert.location ? 
                        `${alert.location.latitude.toFixed(4)}, ${alert.location.longitude.toFixed(4)}` : 
                        'Unknown'}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${
                        alert.threat 
                          ? 'bg-red-100 text-red-800' 
                          : alert.confidence >= 0.9 
                            ? 'bg-yellow-100 text-yellow-800' 
                            : 'bg-green-100 text-green-800'
                      }`}>
                        {alert.threat ? 'Threat' : alert.confidence >= 0.9 ? 'High Confidence' : 'Low Confidence'}
                      </span>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">
                      <button 
                        onClick={() => handleMarkAs(alert.id, 'Verified')}
                        className="text-red-600 hover:text-red-900 mr-3"
                      >
                        Verify
                      </button>
                      <button 
                        onClick={() => handleMarkAs(alert.id, 'False Positive')}
                        className="text-green-600 hover:text-green-900 mr-3"
                      >
                        False +
                      </button>
                      <button className="text-blue-600 hover:text-blue-900">
                        View
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
          
          {filteredAlerts.length === 0 && (
            <div className="text-center py-12">
              <div className="text-gray-400 mb-4">No alerts found</div>
              <button 
                onClick={() => setFilter('all')}
                className="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300"
              >
                Clear Filters
              </button>
            </div>
          )}
        </div>
        
        {/* Statistics */}
        <div className="grid grid-cols-1 md:grid-cols-5 gap-6 mt-8">
          <div className="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <div className="text-blue-800 font-bold text-2xl">
              {statistics.total}
            </div>
            <div className="text-blue-600">Total Detections</div>
          </div>
          <div className="bg-red-50 border-l-4 border-red-500 p-4 rounded">
            <div className="text-red-800 font-bold text-2xl">
              {statistics.threats}
            </div>
            <div className="text-red-600">Threats Detected</div>
          </div>
          <div className="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
            <div className="text-yellow-800 font-bold text-2xl">
              {statistics.threatPercentage}%
            </div>
            <div className="text-yellow-600">Threat Rate</div>
          </div>
          <div className="bg-green-50 border-l-4 border-green-500 p-4 rounded">
            <div className="text-green-800 font-bold text-2xl">
              {(statistics.averageConfidence * 100).toFixed(1)}%
            </div>
            <div className="text-green-600">Avg Confidence</div>
          </div>
          <div className="bg-purple-50 border-l-4 border-purple-500 p-4 rounded">
            <div className="text-purple-800 font-bold text-2xl">
              {statistics.mostCommonSound ? statistics.mostCommonSound.replace('_', ' ') : 'N/A'}
            </div>
            <div className="text-purple-600">Most Common</div>
          </div>
        </div>
      </main>
      
      {/* Footer */}
      <footer className="bg-gray-800 text-white py-6 mt-8">
        <div className="container mx-auto px-4 text-center">
          <p>EcoSound AI Monitor &copy; 2023 - Real-time Environmental Sound Detection System</p>
        </div>
      </footer>
    </div>
  );
};

export default AlertLogs;