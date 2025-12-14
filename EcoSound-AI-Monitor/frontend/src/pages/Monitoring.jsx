import React, { useState, useEffect, useRef } from 'react';
import { useNavigate } from 'react-router-dom';
import detectionService from '../services/detectionService';
import audioProcessor from '../utils/audioProcessor';
import Notification from '../components/Notification';
import notificationService from '../services/notificationService';

const Monitoring = () => {
  const navigate = useNavigate();
  const [isMonitoring, setIsMonitoring] = useState(false);
  const [currentDetection, setCurrentDetection] = useState({
    sound: 'listening',
    confidence: 0,
    timestamp: null
  });
  const [detectionHistory, setDetectionHistory] = useState([]);
  const [confidenceThreshold, setConfidenceThreshold] = useState(93);
  const [notification, setNotification] = useState(null);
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
    
    // Cleanup listeners on unmount
    return () => {
      detectionService.removeEventListener('detectionResult', handleDetectionResult);
      detectionService.removeEventListener('monitoringStarted', handleMonitoringStarted);
      detectionService.removeEventListener('monitoringStopped', handleMonitoringStopped);
      detectionService.removeEventListener('error', handleError);
      notificationService.unsubscribe(handleNotifications);
    };
  }, []);

  // Handle detection result from service
  const handleDetectionResult = (result) => {
    setCurrentDetection({
      sound: result.sound,
      confidence: result.confidence,
      timestamp: new Date(result.timestamp),
      message: result.message,
      threat: result.threat
    });
    
    // Add to history
    if (result.confidence > 0.1) {
      setDetectionHistory(prev => [{
        sound: result.sound,
        confidence: result.confidence,
        timestamp: new Date(result.timestamp),
        message: result.message,
        threat: result.threat
      }, ...prev.slice(0, 9)]);
    }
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
      confidence: 0,
      timestamp: null
    });
  };

  // Handle errors
  const handleError = (error) => {
    console.error('Monitoring error:', error);
    alert(`Error: ${error.message || 'An unknown error occurred'}`);
  };

  const handleStartMonitoring = async () => {
    try {
      await detectionService.startMonitoring();
    } catch (error) {
      handleError(error);
    }
  };

  const handleStopMonitoring = async () => {
    try {
      await detectionService.stopMonitoring();
    } catch (error) {
      handleError(error);
    }
  };

  const handleManualAlert = async () => {
    try {
      const message = prompt('Enter alert message:');
      if (message) {
        await detectionService.sendManualAlert(message);
        alert('Manual alert sent successfully!');
      }
    } catch (error) {
      handleError(error);
    }
  };

  const handleConfidenceChange = (e) => {
    const value = parseInt(e.target.value);
    setConfidenceThreshold(value);
    detectionService.setConfidenceThreshold(value / 100);
  };

  // Audio visualization
  useEffect(() => {
    if (!canvasRef.current) return;
    
    const canvas = canvasRef.current;
    const ctx = canvas.getContext('2d');
    
    // Set canvas size
    const resizeCanvas = () => {
      canvas.width = canvas.offsetWidth;
      canvas.height = canvas.offsetHeight;
    };
    
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    
    // Animation loop
    const draw = () => {
      if (!ctx) return;
      
      // Clear canvas
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      
      // Draw background
      ctx.fillStyle = 'rgba(0, 0, 0, 0.8)';
      ctx.fillRect(0, 0, canvas.width, canvas.height);
      
      if (isMonitoring) {
        // Draw audio waveform
        const audioLevel = audioProcessor.getAudioLevel();
        
        // Draw waveform
        ctx.beginPath();
        ctx.lineWidth = 2;
        ctx.strokeStyle = '#10B981'; // green-500
        
        const centerY = canvas.height / 2;
        const amplitude = audioLevel * canvas.height / 2;
        
        for (let x = 0; x < canvas.width; x++) {
          const y = centerY + Math.sin(x * 0.05 + Date.now() * 0.005) * amplitude;
          
          if (x === 0) {
            ctx.moveTo(x, y);
          } else {
            ctx.lineTo(x, y);
          }
        }
        
        ctx.stroke();
        
        // Draw frequency bars
        const freqData = audioProcessor.getFrequencyData();
        if (freqData) {
          const barWidth = canvas.width / freqData.length;
          
          for (let i = 0; i < freqData.length; i++) {
            const barHeight = (freqData[i] / 255) * canvas.height;
            
            ctx.fillStyle = `rgba(16, 185, 129, ${freqData[i] / 255})`; // green-500 with opacity
            ctx.fillRect(i * barWidth, canvas.height - barHeight, barWidth - 1, barHeight);
          }
        }
      } else {
        // Draw static pattern when not monitoring
        ctx.fillStyle = '#374151'; // gray-600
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
  }, [isMonitoring]);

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
          <h1 className="text-3xl font-bold text-gray-800 mb-2">Real-Time Monitoring</h1>
          <p className="text-gray-600">Continuous detection of illegal logging activities</p>
        </div>
        
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
          {/* Main Detection Display */}
          <div className="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <div className="flex justify-between items-center mb-6">
              <h2 className="text-2xl font-bold">Current Detection</h2>
              <div className="flex space-x-2">
                <button 
                  onClick={handleStartMonitoring}
                  disabled={isMonitoring}
                  className={`px-4 py-2 rounded-lg font-semibold ${
                    isMonitoring 
                      ? 'bg-gray-300 cursor-not-allowed' 
                      : 'bg-green-600 hover:bg-green-700 text-white'
                  }`}
                >
                  Start
                </button>
                <button 
                  onClick={handleStopMonitoring}
                  disabled={!isMonitoring}
                  className={`px-4 py-2 rounded-lg font-semibold ${
                    !isMonitoring 
                      ? 'bg-gray-300 cursor-not-allowed' 
                      : 'bg-red-600 hover:bg-red-700 text-white'
                  }`}
                >
                  Stop
                </button>
                <button 
                  onClick={handleManualAlert}
                  className="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg font-semibold"
                >
                  Manual Alert
                </button>
              </div>
            </div>
            
            <div className="flex flex-col items-center justify-center h-96 bg-gray-900 rounded-lg mb-6 relative overflow-hidden">
              {/* Audio Visualization Canvas */}
              <canvas 
                ref={canvasRef} 
                className="absolute inset-0 w-full h-full"
              />
              
              {/* Detection Overlay */}
              <div className="relative z-10 text-center">
                <div className="text-5xl font-bold text-white mb-4 uppercase">
                  {currentDetection.sound === 'listening' ? 'LISTENING...' : 
                   currentDetection.sound === 'no_significant_sound' ? 'NO SIGNIFICANT SOUND' :
                   currentDetection.sound.replace('_', ' ')}
                </div>
                <div className="text-3xl text-green-400 mb-6">
                  {currentDetection.confidence > 0 ? `${Math.round(currentDetection.confidence * 100)}% CONFIDENCE` : ''}
                </div>
                
                {currentDetection.sound !== 'listening' && (
                  <div className="mb-6">
                    {currentDetection.confidence >= 0.95 ? (
                      <div className="px-6 py-3 bg-red-600 text-white rounded-full text-xl font-bold animate-pulse">
                        ILLEGAL LOGGING ACTIVITY DETECTED!
                      </div>
                    ) : currentDetection.confidence >= 0.90 ? (
                      <div className="px-6 py-3 bg-yellow-500 text-white rounded-full text-xl font-bold">
                        POSSIBLE THREAT DETECTED
                      </div>
                    ) : (
                      <div className="px-6 py-3 bg-green-600 text-white rounded-full text-xl font-bold">
                        NO THREAT DETECTED
                      </div>
                    )}
                  </div>
                )}
                
                <div className="w-64 h-2 bg-gray-700 rounded-full overflow-hidden">
                  <div 
                    className="h-full bg-green-500 rounded-full"
                    style={{ width: `${Math.min(currentDetection.confidence * 100, 100)}%` }}
                  ></div>
                </div>
                <div className="text-gray-400 mt-2">Confidence Level</div>
              </div>
            </div>
            
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div className="bg-blue-50 p-4 rounded-lg">
                <h3 className="font-semibold text-blue-800 mb-2">System Status</h3>
                <p className={isMonitoring ? 'text-green-600' : 'text-gray-600'}>
                  {isMonitoring ? 'ACTIVE - Monitoring environment' : 'INACTIVE - Press Start to begin'}
                </p>
              </div>
              <div className="bg-purple-50 p-4 rounded-lg">
                <h3 className="font-semibold text-purple-800 mb-2">Last Detection</h3>
                <p className="text-gray-600">
                  {currentDetection.timestamp ? currentDetection.timestamp.toLocaleString() : 'None'}
                </p>
              </div>
            </div>
          </div>
          
          {/* Side Panel */}
          <div className="lg:col-span-1">
            {/* Detection History */}
            <div className="bg-white rounded-lg shadow-md p-6 mb-8">
              <h2 className="text-xl font-bold mb-4">Detection History</h2>
              <div className="space-y-3 max-h-96 overflow-y-auto">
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
                      <div className="font-semibold capitalize">
                        {detection.sound === 'no_significant_sound' ? 'No Significant Sound' : detection.sound.replace('_', ' ')}
                      </div>
                      <div className="text-sm text-gray-600">
                        {Math.round(detection.confidence * 100)}% confidence
                      </div>
                      <div className="text-xs text-gray-500">
                        {detection.timestamp?.toLocaleTimeString()}
                      </div>
                    </div>
                  ))
                ) : (
                  <div className="text-gray-500 text-center py-8">
                    No detections yet. Start monitoring to see results.
                  </div>
                )}
              </div>
            </div>
            
            {/* Confidence Settings */}
            <div className="bg-white rounded-lg shadow-md p-6">
              <h2 className="text-xl font-bold mb-4">Detection Settings</h2>
              <div className="mb-6">
                <label className="block text-gray-700 font-semibold mb-2">
                  Confidence Threshold: {confidenceThreshold}%
                </label>
                <input 
                  type="range" 
                  min="93" 
                  max="99" 
                  value={confidenceThreshold}
                  onChange={handleConfidenceChange}
                  className="w-full"
                  disabled={isMonitoring}
                />
                <div className="flex justify-between text-sm text-gray-600 mt-1">
                  <span>90%</span>
                  <span>95%</span>
                  <span>99%</span>
                </div>
              </div>
              
              <div className="bg-gray-100 p-4 rounded-lg">
                <h3 className="font-semibold mb-2">Detection Rules</h3>
                <ul className="text-sm text-gray-600 list-disc pl-5 space-y-1">
                  <li>Only detect illegal logging sounds</li>
                  <li>Minimum {confidenceThreshold}% confidence required</li>
                  <li>Ignore ambient noise and false positives</li>
                  <li>Stable detection for 1+ seconds</li>
                </ul>
              </div>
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

export default Monitoring;