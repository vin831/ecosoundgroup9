import React, { useState, useEffect, useRef } from 'react';
import { useNavigate } from 'react-router-dom';
import detectionService from '../services/detectionService';
import locationService from '../utils/locationService';
import MapDisplay from '../components/MapDisplay';
import Notification from '../components/Notification';
import notificationService from '../services/notificationService';

const Dashboard = () => {
  const navigate = useNavigate();
  const [isMonitoring, setIsMonitoring] = useState(false);
  const [currentDetection, setCurrentDetection] = useState({
    sound: 'listening',
    confidence: 0
  });
  const [statistics, setStatistics] = useState({
    total: 0,
    threats: 0,
    threatPercentage: 0,
    averageConfidence: 0
  });
  const [confidenceThreshold, setConfidenceThreshold] = useState(93);
  const [currentLocation, setCurrentLocation] = useState(null);
  const [notification, setNotification] = useState(null);
  const [detectionHistory, setDetectionHistory] = useState([]);
  const canvasRef = useRef(null);
  const animationRef = useRef(null);

  // Initialize detection service listeners
  useEffect(() => {
    // Listen for detection results
    detectionService.addEventListener('detectionResult', handleDetectionResult);
    detectionService.addEventListener('monitoringStarted', handleMonitoringStarted);
    detectionService.addEventListener('monitoringStopped', handleMonitoringStopped);
    detectionService.addEventListener('error', handleError);
    
    // Subscribe to notifications
    const handleNotifications = (notifications) => {
      // Show the most recent notification
      if (notifications.length > 0) {
        setNotification(notifications[notifications.length - 1]);
      } else {
        setNotification(null);
      }
    };
    
    notificationService.subscribe(handleNotifications);
    
    // Get initial statistics
    updateStatistics();
    
    // Get current location
    getCurrentLocation();
    
    // Update statistics periodically
    const statsInterval = setInterval(updateStatistics, 5000);
    
    // Cleanup listeners on unmount
    return () => {
      detectionService.removeEventListener('detectionResult', handleDetectionResult);
      detectionService.removeEventListener('monitoringStarted', handleMonitoringStarted);
      detectionService.removeEventListener('monitoringStopped', handleMonitoringStopped);
      detectionService.removeEventListener('error', handleError);
      notificationService.unsubscribe(handleNotifications);
      clearInterval(statsInterval);
      if (animationRef.current) {
        cancelAnimationFrame(animationRef.current);
      }
    };
  }, []);

  // Get current location
  const getCurrentLocation = async () => {
    try {
      const location = await locationService.getLocation();
      setCurrentLocation(location);
    } catch (error) {
      console.error('Failed to get location:', error);
    }
  };

  // Handle detection result from service
  const handleDetectionResult = (result) => {
    setCurrentDetection({
      sound: result.sound,
      confidence: result.confidence
    });
    
    // Add to history
    setDetectionHistory(prev => [{
      sound: result.sound,
      confidence: result.confidence,
      timestamp: new Date(),
      threat: result.threat
    }, ...prev.slice(0, 9)]);
  };

  // Handle monitoring started
  const handleMonitoringStarted = () => {
    setIsMonitoring(true);
  };

  // Handle monitoring stopped
  const handleMonitoringStopped = () => {
    setIsMonitoring(false);
    setCurrentDetection({
      sound: 'listening',
      confidence: 0
    });
  };

  // Handle errors
  const handleError = (error) => {
    console.error('Dashboard error:', error);
  };

  // Update statistics
  const updateStatistics = () => {
    const stats = detectionService.getStatistics();
    setStatistics(stats);
  };

  const handleStartMonitoring = async () => {
    try {
      await detectionService.startMonitoring();
    } catch (error) {
      console.error('Failed to start monitoring:', error);
      alert(`Error: ${error.message || 'Failed to start monitoring'}`);
    }
  };

  const handleStopMonitoring = async () => {
    try {
      await detectionService.stopMonitoring();
    } catch (error) {
      console.error('Failed to stop monitoring:', error);
      alert(`Error: ${error.message || 'Failed to stop monitoring'}`);
    }
  };

  const handleConfidenceChange = (e) => {
    const value = parseInt(e.target.value);
    setConfidenceThreshold(value);
    detectionService.setConfidenceThreshold(value / 100);
  };

  // Audio visualization effect
  useEffect(() => {
    if (!canvasRef.current || !isMonitoring) return;
    
    const canvas = canvasRef.current;
    const ctx = canvas.getContext('2d');
    
    // Set canvas size
    const resizeCanvas = () => {
      canvas.width = canvas.offsetWidth;
      canvas.height = canvas.offsetHeight;
    };
    
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    
    // Animation loop for audio visualization
    const draw = () => {
      if (!ctx) return;
      
      // Clear canvas
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      
      // Draw background
      ctx.fillStyle = 'rgba(0, 0, 0, 0.8)';
      ctx.fillRect(0, 0, canvas.width, canvas.height);
      
      if (isMonitoring) {
        // Draw dynamic waveform based on current detection
        const amplitude = currentDetection.confidence * 50;
        const frequency = currentDetection.confidence * 10 + 1;
        
        ctx.beginPath();
        ctx.lineWidth = 2;
        ctx.strokeStyle = currentDetection.confidence >= 0.93 ? '#ef4444' : '#10b981';
        
        const centerY = canvas.height / 2;
        
        for (let x = 0; x < canvas.width; x++) {
          const y = centerY + Math.sin(x * 0.05 * frequency + Date.now() * 0.005) * amplitude;
          
          if (x === 0) {
            ctx.moveTo(x, y);
          } else {
            ctx.lineTo(x, y);
          }
        }
        
        ctx.stroke();
        
        // Draw confidence meter
        const meterWidth = canvas.width * 0.8;
        const meterHeight = 20;
        const meterX = (canvas.width - meterWidth) / 2;
        const meterY = canvas.height - 40;
        
        // Draw meter background
        ctx.fillStyle = '#374151';
        ctx.fillRect(meterX, meterY, meterWidth, meterHeight);
        
        // Draw meter fill
        const fillWidth = meterWidth * Math.min(currentDetection.confidence, 1);
        ctx.fillStyle = currentDetection.confidence >= 0.93 ? '#ef4444' : 
                       currentDetection.confidence >= 0.90 ? '#f59e0b' : '#10b981';
        ctx.fillRect(meterX, meterY, fillWidth, meterHeight);
        
        // Draw meter labels
        ctx.fillStyle = '#ffffff';
        ctx.font = '12px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('Confidence', canvas.width / 2, meterY - 10);
      } else {
        // Draw static pattern when not monitoring
        ctx.fillStyle = '#374151';
        ctx.font = '20px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('Audio visualization will appear when monitoring starts', canvas.width / 2, canvas.height / 2);
      }
      
      animationRef.current = requestAnimationFrame(draw);
    };
    
    draw();
    
    // Cleanup
    return () => {
      window.removeEventListener('resize', resizeCanvas);
      if (animationRef.current) {
        cancelAnimationFrame(animationRef.current);
      }
    };
  }, [isMonitoring, currentDetection]);

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Notification */}
      <Notification 
        notification={notification} 
        onClose={() => setNotification(null)} 
      />
      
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
          <h1 className="text-3xl font-bold text-gray-800 mb-2">Real-Time Dashboard</h1>
          <p className="text-gray-600">Monitor illegal logging activities in real-time using AI-powered sound detection</p>
        </div>
        
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
          {/* System Controls */}
          <div className="lg:col-span-1 bg-white rounded-lg shadow-md p-6">
            <h2 className="text-xl font-bold mb-4">System Controls</h2>
            
            <div className="mb-6">
              <button 
                onClick={handleStartMonitoring}
                disabled={isMonitoring}
                className={`w-full py-3 px-4 rounded-lg font-semibold mb-2 ${
                  isMonitoring 
                    ? 'bg-gray-300 cursor-not-allowed' 
                    : 'bg-green-600 hover:bg-green-700 text-white'
                }`}
              >
                {isMonitoring ? 'Monitoring Active' : 'Start Monitoring'}
              </button>
              
              <button 
                onClick={handleStopMonitoring}
                disabled={!isMonitoring}
                className={`w-full py-3 px-4 rounded-lg font-semibold ${
                  !isMonitoring 
                    ? 'bg-gray-300 cursor-not-allowed' 
                    : 'bg-red-600 hover:bg-red-700 text-white'
                }`}
              >
                Stop Monitoring
              </button>
            </div>
            
            <div className="mb-6">
              <h3 className="font-semibold mb-2">Confidence Threshold: {confidenceThreshold}%</h3>
              <input 
                type="range" 
                min="93" 
                max="99" 
                value={confidenceThreshold}
                onChange={handleConfidenceChange}
                className="w-full"
              />
              <div className="flex justify-between text-sm text-gray-600">
                <span>93%</span>
                <span>96%</span>
                <span>99%</span>
              </div>
            </div>
            
            <div className="bg-gray-100 p-4 rounded-lg">
              <h3 className="font-semibold mb-2">System Status</h3>
              <p className={isMonitoring ? 'text-green-600' : 'text-gray-600'}>
                {isMonitoring ? 'Active - Listening for threats' : 'Inactive - Ready to monitor'}
              </p>
            </div>
          </div>
          
          {/* Current Detection */}
          <div className="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h2 className="text-xl font-bold mb-4">Current Detection</h2>
            
            <div className="flex flex-col items-center justify-center h-64 bg-gray-900 rounded-lg mb-6 relative overflow-hidden">
              {/* Audio Visualization Canvas */}
              <canvas 
                ref={canvasRef} 
                className="absolute inset-0 w-full h-full"
              />
              
              {/* Detection Overlay */}
              <div className="relative z-10 text-center">
                <div className="text-4xl font-bold text-white mb-2 uppercase">
                  {currentDetection.sound === 'listening' ? 'LISTENING...' : 
                   currentDetection.sound === 'no_significant_sound' ? 'NO SIGNIFICANT SOUND' :
                   currentDetection.sound.replace('_', ' ')}
                </div>
                <div className="text-2xl text-green-400 mb-4">
                  {currentDetection.confidence > 0 ? `${Math.round(currentDetection.confidence * 100)}% CONFIDENCE` : ''}
                </div>
                
                {currentDetection.sound !== 'listening' && (
                  <div className="mb-4">
                    {currentDetection.confidence >= 0.95 ? (
                      <span className="px-4 py-2 bg-red-600 text-white rounded-full text-lg font-bold animate-pulse">
                        ILLEGAL LOGGING ACTIVITY DETECTED!
                      </span>
                    ) : currentDetection.confidence >= 0.90 ? (
                      <span className="px-4 py-2 bg-yellow-500 text-white rounded-full text-lg font-bold">
                        POSSIBLE THREAT DETECTED
                      </span>
                    ) : (
                      <span className="px-4 py-2 bg-green-600 text-white rounded-full text-lg font-bold">
                        NO THREAT DETECTED
                      </span>
                    )}
                  </div>
                )}
              </div>
            </div>
            
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div className="bg-red-100 p-4 rounded-lg text-center">
                <div className="text-2xl font-bold text-red-800">{statistics.threats}</div>
                <div className="text-red-600">High Risk Detections</div>
              </div>
              <div className="bg-yellow-100 p-4 rounded-lg text-center">
                <div className="text-2xl font-bold text-yellow-800">{statistics.total - statistics.threats}</div>
                <div className="text-yellow-600">Other Detections</div>
              </div>
              <div className="bg-green-100 p-4 rounded-lg text-center">
                <div className="text-2xl font-bold text-green-800">{Math.round(statistics.averageConfidence * 100)}%</div>
                <div className="text-green-600">Avg Confidence</div>
              </div>
            </div>
          </div>
        </div>
        
        {/* Detection History */}
        <div className="bg-white rounded-lg shadow-md p-6 mb-8">
          <h2 className="text-xl font-bold mb-4">Recent Detections</h2>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            {detectionHistory.length > 0 ? (
              detectionHistory.map((detection, index) => (
                <div 
                  key={index} 
                  className={`p-3 rounded-lg border-l-4 ${
                    detection.confidence >= 0.95 
                      ? 'bg-red-50 border-red-500' 
                      : detection.confidence >= 0.90 
                        ? 'bg-yellow-50 border-yellow-500' 
                        : 'bg-green-50 border-green-500'
                  }`}
                >
                  <div className="font-semibold capitalize text-sm">
                    {detection.sound === 'no_significant_sound' ? 'No Sound' : detection.sound.replace('_', ' ')}
                  </div>
                  <div className="text-xs text-gray-600">
                    {Math.round(detection.confidence * 100)}% confidence
                  </div>
                  <div className="text-xs text-gray-500">
                    {detection.timestamp?.toLocaleTimeString()}
                  </div>
                </div>
              ))
            ) : (
              <div className="col-span-full text-gray-500 text-center py-4">
                No detections yet. Start monitoring to see results.
              </div>
            )}
          </div>
        </div>
        
        {/* Map Display */}
        <div className="mt-8 bg-white rounded-lg shadow-md p-6">
          <h2 className="text-xl font-bold mb-4">Detection Map</h2>
          <MapDisplay 
            detections={detectionHistory} 
            currentPosition={currentLocation} 
          />
        </div>
        
        {/* System Overview */}
        <div className="mt-8 bg-white rounded-lg shadow-md p-6">
          <h2 className="text-xl font-bold mb-4">System Overview</h2>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div className="bg-blue-50 p-4 rounded-lg text-center">
              <div className="text-2xl font-bold text-blue-800">{statistics.total}</div>
              <div className="text-blue-600">Total Detections</div>
            </div>
            <div className="bg-red-50 p-4 rounded-lg text-center">
              <div className="text-2xl font-bold text-red-800">{statistics.threatPercentage}%</div>
              <div className="text-red-600">Threat Rate</div>
            </div>
            <div className="bg-purple-50 p-4 rounded-lg text-center">
              <div className="text-2xl font-bold text-purple-800">{isMonitoring ? 'Active' : 'Inactive'}</div>
              <div className="text-purple-600">Monitoring Status</div>
            </div>
            <div className="bg-green-50 p-4 rounded-lg text-center">
              <div className="text-2xl font-bold text-green-800">{confidenceThreshold}%</div>
              <div className="text-green-600">Min Confidence</div>
            </div>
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

export default Dashboard;