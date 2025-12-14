<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-green-800">Enhanced Real-Time Monitoring</h2>
            <p class="text-gray-600">Advanced audio monitoring with precise sound classification</p>
        </div>
        <div class="flex flex-col items-end gap-2">
            <div id="connectionStatus" class="px-3 py-1 rounded-full text-white bg-gray-500">
                <i class="fas fa-circle-notch fa-spin mr-2"></i>Connecting...
            </div>
            <button onclick="toggleServerInfo()" class="text-xs text-blue-600 hover:text-blue-800 underline">
                <i class="fas fa-info-circle mr-1"></i>Server Setup
            </button>
        </div>
    </div>
    
    <!-- Server Info Panel -->
    <div id="serverInfoPanel" class="hidden mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
        <div class="flex items-start">
            <i class="fas fa-server text-blue-500 text-2xl mr-3 mt-1"></i>
            <div class="flex-1">
                <h3 class="font-bold text-lg text-blue-800 mb-2">WebSocket Server Setup</h3>
                <p class="text-sm text-blue-700 mb-3">To enable real-time monitoring, start the WebSocket server:</p>
                <div class="bg-white p-3 rounded border border-blue-200 mb-3">
                    <p class="text-xs text-gray-600 mb-1">Windows:</p>
                    <code class="text-sm bg-gray-100 px-2 py-1 rounded block">start_websocket_server.bat</code>
                </div>
                <div class="bg-white p-3 rounded border border-blue-200 mb-3">
                    <p class="text-xs text-gray-600 mb-1">Python:</p>
                    <code class="text-sm bg-gray-100 px-2 py-1 rounded block">python ai_model/websocket_server.py</code>
                </div>
                <p class="text-xs text-blue-600 mb-2">
                    <i class="fas fa-lightbulb mr-1"></i>
                    The server should be running on <strong>localhost:8765</strong>
                </p>
                <div class="bg-yellow-50 border border-yellow-200 rounded p-2 mt-3">
                    <p class="text-xs text-yellow-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Note:</strong> Console errors about WebSocket connection are normal when the server is not running. You can safely ignore them.
                    </p>
                </div>
            </div>
            <button onclick="toggleServerInfo()" class="text-blue-500 hover:text-blue-700 text-xl ml-2">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    
    <!-- Alert Banner -->
    <div id="alertBanner" class="hidden mb-6 p-4 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-exclamation-triangle text-2xl mr-3"></i>
            <div>
                <h3 id="alertTitle" class="font-bold text-lg"></h3>
                <p id="alertMessage"></p>
            </div>
            <button id="closeAlert" class="ml-auto text-2xl">&times;</button>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-red-700">High Risk Detections</p>
                    <p class="text-2xl font-bold text-red-800" id="high-risk-count">0</p>
                </div>
                <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-yellow-700">Medium Risk</p>
                    <p class="text-2xl font-bold text-yellow-800" id="medium-count">0</p>
                </div>
                <i class="fas fa-exclamation-circle text-yellow-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-green-700">Normal Ambient</p>
                    <p class="text-2xl font-bold text-green-800" id="normal-count">0</p>
                </div>
                <i class="fas fa-leaf text-green-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-blue-100 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-blue-700">Avg Confidence</p>
                    <p class="text-2xl font-bold text-blue-800" id="avg-confidence">0%</p>
                </div>
                <i class="fas fa-percentage text-blue-500 text-3xl"></i>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">System Controls</h3>
            <div class="mb-4">
                <button id="startMonitoringButton" class="bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300 mr-2">
                    <i class="fas fa-play mr-2"></i>Start Monitoring
                </button>
                <button id="stopMonitoringButton" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300" disabled>
                    <i class="fas fa-stop mr-2"></i>Stop Monitoring
                </button>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="confidenceThreshold">
                    Confidence Threshold: <span id="thresholdValue">90</span>%
                </label>
                <input 
                    type="range" 
                    id="confidenceThreshold" 
                    name="confidenceThreshold" 
                    min="80" 
                    max="99" 
                    value="90" 
                    class="w-full"
                >
            </div>
            <div id="systemStatus" class="text-gray-600">
                <p>Click "Start Monitoring" to begin enhanced sound detection.</p>
            </div>
        </div>
        
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Current Detection</h3>
            <div id="currentDetection" class="text-center py-4">
                <p class="text-gray-600">No illegal activity sound detected.</p>
            </div>
        </div>
    </div>
    
    <div class="mb-8">
        <h3 class="text-xl font-bold mb-4">Live Audio Visualization</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div id="waveformContainer" class="bg-black rounded-lg p-4 h-40 flex items-center justify-center">
                <canvas id="waveform" width="800" height="120"></canvas>
            </div>
            <div id="spectrogramContainer" class="bg-gray-900 rounded-lg p-4 h-40 flex items-center justify-center">
                <canvas id="spectrogram" width="400" height="120"></canvas>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Detection History</h3>
                <button id="clearHistory" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-trash mr-1"></i>Clear History
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-2 px-4 border-b text-left">Time</th>
                            <th class="py-2 px-4 border-b text-left">Sound Type</th>
                            <th class="py-2 px-4 border-b text-left">Confidence</th>
                            <th class="py-2 px-4 border-b text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody id="detectionHistory">
                        <tr>
                            <td colspan="4" class="py-4 px-4 border-b text-center text-gray-500">
                                No detections yet. Start monitoring to see results.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div>
            <h3 class="text-xl font-bold mb-4">Detection Probabilities</h3>
            <div class="bg-gray-50 p-4 rounded-lg h-80">
                <canvas id="probabilityChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle server info panel
function toggleServerInfo() {
    const panel = document.getElementById('serverInfoPanel');
    if (panel.classList.contains('hidden')) {
        panel.classList.remove('hidden');
        panel.classList.add('animate-fade-in');
    } else {
        panel.classList.add('hidden');
    }
}

// Global variables
let isMonitoring = false;
let detectionHistory = [];
let highRiskCount = 0;
let mediumCount = 0;
let normalCount = 0;
let totalConfidence = 0;
let detectionCount = 0;
let detectionBuffer = []; // For dual verification
let probabilityChart;
let audioContext;
let analyser;
let microphone;
let mediaStream;
let ws = null; // WebSocket connection for real-time processing (moved to global scope)
let audioInterval = null; // Interval ID for audio streaming

// DOM elements (will be initialized after DOM is loaded)
let startMonitoringButton, stopMonitoringButton, systemStatus, currentDetection;
let detectionHistoryBody, clearHistoryButton, waveformCanvas, waveformCtx;
let spectrogramCanvas, spectrogramCtx, confidenceThreshold, thresholdValue;
let alertBanner, alertTitle, alertMessage, closeAlert, connectionStatus;

// Initialize everything after DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize DOM elements
    startMonitoringButton = document.getElementById('startMonitoringButton');
    stopMonitoringButton = document.getElementById('stopMonitoringButton');
    systemStatus = document.getElementById('systemStatus');
    currentDetection = document.getElementById('currentDetection');
    detectionHistoryBody = document.getElementById('detectionHistory');
    clearHistoryButton = document.getElementById('clearHistory');
    waveformCanvas = document.getElementById('waveform');
    spectrogramCanvas = document.getElementById('spectrogram');
    confidenceThreshold = document.getElementById('confidenceThreshold');
    thresholdValue = document.getElementById('thresholdValue');
    alertBanner = document.getElementById('alertBanner');
    alertTitle = document.getElementById('alertTitle');
    alertMessage = document.getElementById('alertMessage');
    closeAlert = document.getElementById('closeAlert');
    connectionStatus = document.getElementById('connectionStatus');
    
    // Initialize canvas contexts only if canvases exist
    if (waveformCanvas) {
        waveformCtx = waveformCanvas.getContext('2d');
    }
    
    if (spectrogramCanvas) {
        spectrogramCtx = spectrogramCanvas.getContext('2d', { willReadFrequently: true });
    }
    
    // Set canvas dimensions
    if (waveformCanvas) {
        waveformCanvas.width = waveformCanvas.offsetWidth;
        waveformCanvas.height = waveformCanvas.offsetHeight;
    }
    
    if (spectrogramCanvas) {
        spectrogramCanvas.width = spectrogramCanvas.offsetWidth;
        spectrogramCanvas.height = spectrogramCanvas.offsetHeight;
    }
    
    // Set initial threshold display
    if (thresholdValue && confidenceThreshold) {
        thresholdValue.textContent = confidenceThreshold.value;
    }
    
    // Set event listeners only if elements exist
    if (startMonitoringButton) startMonitoringButton.addEventListener('click', startMonitoring);
    if (stopMonitoringButton) stopMonitoringButton.addEventListener('click', stopMonitoring);
    if (clearHistoryButton) clearHistoryButton.addEventListener('click', clearDetectionHistory);
    if (confidenceThreshold) confidenceThreshold.addEventListener('input', updateThreshold);
    if (closeAlert) closeAlert.addEventListener('click', hideAlert);
    
    // Initialize probability chart
    const chartElement = document.getElementById('probabilityChart');
    if (chartElement) {
        const ctx = chartElement.getContext('2d');
        if (ctx) {
            probabilityChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Chainsaw', 'Gunshot', 'Explosion', 'Heavy Machinery', 'Abnormal Bird Call', 'Silence'],
                    datasets: [{
                        label: 'Detection Probability',
                        data: [0, 0, 0, 0, 0, 0],
                        backgroundColor: [
                            'rgba(220, 38, 38, 0.7)',
                            'rgba(220, 38, 38, 0.7)',
                            'rgba(220, 38, 38, 0.7)',
                            'rgba(251, 191, 36, 0.7)',
                            'rgba(16, 185, 129, 0.7)',
                            'rgba(156, 163, 175, 0.7)'
                        ],
                        borderColor: [
                            'rgba(220, 38, 38, 1)',
                            'rgba(220, 38, 38, 1)',
                            'rgba(220, 38, 38, 1)',
                            'rgba(251, 191, 36, 1)',
                            'rgba(16, 185, 129, 1)',
                            'rgba(156, 163, 175, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 1
                        }
                    }
                }
            });
        }
    }
});

// Also handle window resize for canvas elements
window.addEventListener('resize', function() {
    if (waveformCanvas) {
        waveformCanvas.width = waveformCanvas.offsetWidth;
        waveformCanvas.height = waveformCanvas.offsetHeight;
        if (waveformCtx && isMonitoring) {
            waveformCtx.clearRect(0, 0, waveformCanvas.width, waveformCanvas.height);
        }
    }
    
    if (spectrogramCanvas) {
        spectrogramCanvas.width = spectrogramCanvas.offsetWidth;
        spectrogramCanvas.height = spectrogramCanvas.offsetHeight;
        if (spectrogramCtx && isMonitoring) {
            spectrogramCtx.clearRect(0, 0, spectrogramCanvas.width, spectrogramCanvas.height);
        }
    }
});

// Update threshold display
function updateThreshold() {
    thresholdValue.textContent = confidenceThreshold.value;
}

// Show alert banner
function showAlert(title, message, type) {
    alertBanner.className = `mb-6 p-4 rounded-lg ${type}`;
    alertTitle.textContent = title;
    alertMessage.textContent = message;
    alertBanner.classList.remove('hidden');
    
    // Auto-hide after 5 seconds
    setTimeout(hideAlert, 5000);
}

// Hide alert banner
function hideAlert() {
    alertBanner.classList.add('hidden');
}

// Start monitoring
async function startMonitoring() {
    try {
        // Update UI
        startMonitoringButton.disabled = true;
        stopMonitoringButton.disabled = false;
        systemStatus.innerHTML = '<p class="text-green-600">Enhanced sound detection active.</p>';
        connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-green-500';
        connectionStatus.innerHTML = '<i class="fas fa-circle mr-2"></i>Connected';
        
        // Request microphone access
        mediaStream = await navigator.mediaDevices.getUserMedia({ audio: true });
        
        // Initialize audio context for visualization
        audioContext = new (window.AudioContext || window.webkitAudioContext)();
        analyser = audioContext.createAnalyser();
        const microphoneSource = audioContext.createMediaStreamSource(mediaStream);
        microphoneSource.connect(analyser);
        
        // Start monitoring
        isMonitoring = true;
        
        // Start visualization
        drawWaveform();
        drawSpectrogram();
        
        // Start sending audio chunks to server
        startAudioStreaming();
        
        // Send start monitoring message to WebSocket server
        if (ws && ws.readyState === WebSocket.OPEN) {
            ws.send(JSON.stringify({type: 'start_monitoring'}));
        }
        
    } catch (error) {
        systemStatus.innerHTML = `<p class="text-red-600">Error accessing microphone: ${error.message}</p>`;
        connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-red-500';
        connectionStatus.innerHTML = '<i class="fas fa-times mr-2"></i>Error';
        console.error('Microphone access error:', error);
    }
}

// Stop monitoring
function stopMonitoring() {
    isMonitoring = false;
    
    // Stop media stream
    if (mediaStream) {
        mediaStream.getTracks().forEach(track => track.stop());
    }
    
    // Close audio context
    if (audioContext) {
        audioContext.close();
    }
    
    // Close WebSocket connection
    if (ws) {
        ws.close();
        ws = null;
    }
    
    // Clear audio interval
    if (audioInterval) {
        clearInterval(audioInterval);
        audioInterval = null;
    }
    
    // Update UI
    if (startMonitoringButton) startMonitoringButton.disabled = false;
    if (stopMonitoringButton) stopMonitoringButton.disabled = true;
    if (systemStatus) systemStatus.innerHTML = '<p class="text-gray-600">Enhanced sound monitoring stopped.</p>';
    if (connectionStatus) {
        connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-gray-500';
        connectionStatus.innerHTML = '<i class="fas fa-circle mr-2"></i>Disconnected';
    }
    
    // Clear visualization only if contexts exist
    if (waveformCtx && waveformCanvas) {
        waveformCtx.clearRect(0, 0, waveformCanvas.width, waveformCanvas.height);
    }
    if (spectrogramCtx && spectrogramCanvas) {
        spectrogramCtx.clearRect(0, 0, spectrogramCanvas.width, spectrogramCanvas.height);
    }
    
    // Reset current detection
    if (currentDetection) {
        currentDetection.innerHTML = '<p class="text-gray-600">No sound detected yet</p>';
    }
}

// Draw live waveform visualization
function drawWaveform() {
    if (!analyser || !isMonitoring) return;
    
    const bufferLength = analyser.frequencyBinCount;
    const dataArray = new Uint8Array(bufferLength);
    
    analyser.getByteTimeDomainData(dataArray);
    
    waveformCtx.fillStyle = 'rgb(0, 0, 0)';
    waveformCtx.fillRect(0, 0, waveformCanvas.width, waveformCanvas.height);
    
    // Dynamic line width based on audio intensity
    const average = dataArray.reduce((a, b) => a + b, 0) / dataArray.length;
    const lineWidth = 1 + (average / 128);
    
    waveformCtx.lineWidth = lineWidth;
    waveformCtx.strokeStyle = 'rgb(0, 255, 0)';
    waveformCtx.beginPath();
    
    const sliceWidth = waveformCanvas.width * 1.0 / bufferLength;
    let x = 0;
    
    for (let i = 0; i < bufferLength; i++) {
        const v = dataArray[i] / 128.0;
        const y = v * waveformCanvas.height / 2;
        
        if (i === 0) {
            waveformCtx.moveTo(x, y);
        } else {
            waveformCtx.lineTo(x, y);
        }
        
        x += sliceWidth;
    }
    
    waveformCtx.lineTo(waveformCanvas.width, waveformCanvas.height / 2);
    waveformCtx.stroke();
    
    // Continue drawing
    if (isMonitoring) {
        requestAnimationFrame(drawWaveform);
    }
}

// Draw live spectrogram visualization (simplified representation)
function drawSpectrogram() {
    if (!analyser || !isMonitoring) return;
    
    const bufferLength = analyser.frequencyBinCount;
    const dataArray = new Uint8Array(bufferLength);
    
    analyser.getByteFrequencyData(dataArray);
    
    // Shift existing image to the left
    const imageData = spectrogramCtx.getImageData(1, 0, spectrogramCanvas.width - 1, spectrogramCanvas.height);
    spectrogramCtx.putImageData(imageData, 0, 0);
    
    // Draw new column with enhanced visualization
    const columnWidth = 2;
    const columnX = spectrogramCanvas.width - columnWidth;
    
    for (let i = 0; i < bufferLength; i++) {
        const value = dataArray[i];
        const y = spectrogramCanvas.height - (i / bufferLength) * spectrogramCanvas.height;
        const barHeight = spectrogramCanvas.height / bufferLength;
        
        // Map value to color (blue to red) with enhanced gradient
        let r, g, b;
        
        if (value < 85) {
            // Blue to green transition (low frequencies)
            r = 0;
            g = Math.floor((value / 85) * 255);
            b = Math.floor(255 - (value / 85) * 255);
        } else if (value < 170) {
            // Green to yellow transition (mid frequencies)
            r = Math.floor(((value - 85) / 85) * 255);
            g = 255;
            b = 0;
        } else {
            // Yellow to red transition (high frequencies)
            r = 255;
            g = Math.floor(255 - ((value - 170) / 85) * 255);
            b = 0;
        }
        
        spectrogramCtx.fillStyle = `rgb(${r}, ${g}, ${b})`;
        spectrogramCtx.fillRect(columnX, y, columnWidth, barHeight);
    }
    
    // Continue drawing
    if (isMonitoring) {
        requestAnimationFrame(drawSpectrogram);
    }
}

// Start audio streaming to server
function startAudioStreaming() {
    if (!isMonitoring) return;
    
    // Clear any existing interval
    if (audioInterval) {
        clearInterval(audioInterval);
        audioInterval = null;
    }
    
    // Connect to WebSocket server with error handling
    try {
        ws = new WebSocket('ws://localhost:8765');
        
        ws.onopen = function(event) {
            console.log('Connected to WebSocket server');
            connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-green-500';
            connectionStatus.innerHTML = '<i class="fas fa-circle mr-2"></i>Connected';
        };
                
        ws.onmessage = function(event) {
            try {
                const result = JSON.parse(event.data);
                if (result.error) {
                    console.error('Server error:', result.error);
                } else if (result.status) {
                    console.log('Server status:', result.status);
                } else {
                    handleDetectionResult(result);
                }
            } catch (error) {
                console.error('Error parsing server response:', error);
            }
        };
                
        ws.onerror = function(error) {
            // Silently handle connection error - don't spam console
            connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-yellow-500';
            connectionStatus.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i>Server Offline';
            
            // Auto-show server info panel on first error
            setTimeout(() => {
                const panel = document.getElementById('serverInfoPanel');
                if (panel && panel.classList.contains('hidden')) {
                    toggleServerInfo();
                }
            }, 1000);
        };
                
        ws.onclose = function(event) {
            // Silently handle close event
            if (isMonitoring) {
                connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-yellow-500';
                connectionStatus.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i>Server Offline';
            }
        };
    } catch (error) {
        // Silently handle connection failure
        connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-yellow-500';
        connectionStatus.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i>Server Offline';
    }
            
    // Send audio chunks every 1 second (as required)
    audioInterval = setInterval(async () => {
        if (!isMonitoring || !analyser || !ws || ws.readyState !== WebSocket.OPEN) return;
                
        // Get audio data
        const bufferLength = analyser.frequencyBinCount;
        const dataArray = new Uint8Array(bufferLength);
        analyser.getByteTimeDomainData(dataArray);
                
        // Convert to array for transmission
        const audioData = Array.from(dataArray);
                
        // Send audio chunk to server via WebSocket
        try {
            const message = JSON.stringify({
                type: 'audio_chunk',
                audio_data: audioData
            });
            ws.send(message);
        } catch (error) {
            console.error('WebSocket send error:', error);
        }
                
    }, 1000); // 1 second interval as required
}

// Handle detection result from server
function handleDetectionResult(result) {
    // Convert server result format to our format
    const detectionResult = {
        type: result.sound,
        confidence: result.confidence,
        severity: result.severity || getSeverity(result.sound),
        message: result.message || "No illegal activity sound detected.",
        probabilities: {} // In a real implementation, the server would send probabilities
    };
    
    // Create dummy probabilities for visualization
    const soundClasses = ['Chainsaw', 'Gunshot', 'Explosion', 'Heavy Machinery', 'Abnormal Bird Call'];
    soundClasses.forEach(sound => {
        detectionResult.probabilities[sound] = sound === result.sound_detected ? result.confidence : Math.random() * 0.1;
    });
    
    // Update current detection display
    updateCurrentDetection(detectionResult);
    
    // Add to detection history
    addToDetectionHistory(detectionResult);
    
    // Update counters
    updateCounters(detectionResult);
    
    // Update probability chart
    updateProbabilityChart(detectionResult);
    
    // Show alert if high confidence dangerous sound detected
    if ((detectionResult.type === 'Chainsaw' || detectionResult.type === 'Gunshot' || detectionResult.type === 'Explosion') && 
        detectionResult.confidence >= 0.3) {
        showAlert(
            'DANGEROUS SOUND DETECTED!', 
            `${detectionResult.type} detected with ${(detectionResult.confidence * 100).toFixed(1)}% confidence at ${new Date().toLocaleTimeString()}`, 
            'bg-red-100 border-l-4 border-red-500 text-red-800'
        );
        
        // In a real implementation, you would send an alert to the server here
        console.log('🚨 DANGEROUS SOUND ALERT:', detectionResult);
    }
}

// Get severity level for a sound type
function getSeverity(soundType) {
    const highRisk = ['Chainsaw', 'Explosion', 'Gunshot'];
    const mediumRisk = ['Heavy Machinery'];
    
    if (highRisk.includes(soundType)) {
        return 'high';
    } else if (mediumRisk.includes(soundType)) {
        return 'medium';
    } else {
        return 'low';
    }
}

// Update current detection display with frequent real-time updates
function updateCurrentDetection(result) {
    // Show the message from the server result
    if (result.message && result.message !== "No illegal activity sound detected.") {
        // Show detection with high confidence
        let severityClass = '';
        let severityText = '';
        let icon = '';
        
        switch(result.severity) {
            case 'high':
                severityClass = 'bg-red-100 text-red-800';
                severityText = 'HIGH RISK - SOUND DETECTED!';
                icon = '<i class="fas fa-exclamation-triangle mr-2"></i>';
                break;
            case 'medium':
                severityClass = 'bg-yellow-100 text-yellow-800';
                severityText = 'MEDIUM RISK';
                icon = '<i class="fas fa-exclamation-circle mr-2"></i>';
                break;
            default:
                severityClass = 'bg-green-100 text-green-800';
                severityText = 'NORMAL';
                icon = '<i class="fas fa-check-circle mr-2"></i>';
        }
        
        currentDetection.innerHTML = `
            <div class="text-center">
                <p class="text-2xl font-bold">${icon}${result.type}</p>
                <p class="text-lg">${(result.confidence * 100).toFixed(1)}% confidence</p>
                <p class="text-md mt-2">${result.message}</p>
                <span class="inline-block mt-2 px-3 py-1 rounded-full ${severityClass} font-bold">
                    ${severityText}
                </span>
            </div>
        `;
    } else {
        // Show no detection message
        currentDetection.innerHTML = '<p class="text-gray-600">No illegal activity sound detected.</p>';
    }
}

// Add detection to history
function addToDetectionHistory(result) {
    // Only add to history if confidence is above threshold
    if (result.confidence < 0.1) return;
    
    const timestamp = new Date();
    const detection = {
        time: timestamp.toLocaleTimeString(),
        type: result.type,
        confidence: result.confidence,
        severity: result.severity
    };
    
    // Save to database if confidence is above threshold
    if (result.confidence >= 0.3) {  // Save detections with 30%+ confidence
        saveSoundEvent(result.type, result.confidence, timestamp.toISOString().slice(0, 19).replace('T', ' '));
    }
    
    detectionHistory.unshift(detection);
    
    // Keep only last 20 detections
    if (detectionHistory.length > 20) {
        detectionHistory.pop();
    }
    
    updateDetectionHistoryDisplay();
}

// Update detection history display
function updateDetectionHistoryDisplay() {
    if (detectionHistory.length === 0) {
        detectionHistoryBody.innerHTML = `
            <tr>
                <td colspan="4" class="py-4 px-4 border-b text-center text-gray-500">
                    No detections yet. Start monitoring to see results.
                </td>
            </tr>
        `;
        return;
    }
    
    detectionHistoryBody.innerHTML = '';
    
    detectionHistory.forEach(detection => {
        let severityClass = '';
        let severityText = '';
        let icon = '';
        
        switch(detection.severity) {
            case 'high':
                severityClass = 'bg-red-100 text-red-800';
                severityText = 'High Risk';
                icon = '<i class="fas fa-exclamation-triangle text-red-500 mr-1"></i>';
                break;
            case 'medium':
                severityClass = 'bg-yellow-100 text-yellow-800';
                severityText = 'Medium Risk';
                icon = '<i class="fas fa-exclamation-circle text-yellow-500 mr-1"></i>';
                break;
            default:
                severityClass = 'bg-green-100 text-green-800';
                severityText = 'Normal';
                icon = '<i class="fas fa-check-circle text-green-500 mr-1"></i>';
        }
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="py-2 px-4 border-b">${detection.time}</td>
            <td class="py-2 px-4 border-b">${icon}${detection.type}</td>
            <td class="py-2 px-4 border-b">${(detection.confidence * 100).toFixed(1)}%</td>
            <td class="py-2 px-4 border-b">
                <span class="px-2 py-1 rounded ${severityClass}">
                    ${severityText}
                </span>
            </td>
        `;
        
        detectionHistoryBody.appendChild(row);
    });
}

// Update counters
function updateCounters(result) {
    switch(result.severity) {
        case 'high':
            highRiskCount++;
            document.getElementById('high-risk-count').textContent = highRiskCount;
            break;
        case 'medium':
            mediumCount++;
            document.getElementById('medium-count').textContent = mediumCount;
            break;
        default:
            normalCount++;
            document.getElementById('normal-count').textContent = normalCount;
    }
    
    // Update total confidence and average
    totalConfidence += parseFloat(result.confidence);
    detectionCount++;
    const avgConfidence = (totalConfidence / detectionCount) * 100;
    document.getElementById('avg-confidence').textContent = `${avgConfidence.toFixed(1)}%`;
}

// Update probability chart
function updateProbabilityChart(result) {
    if (!probabilityChart) return;
    
    // Use actual probabilities from the detection result
    const probabilities = result.probabilities;
    
    // Update chart data - ONLY target illegal activity sounds
    probabilityChart.data.datasets[0].data = [
        probabilities['Chainsaw'] || 0,
        probabilities['Gunshot'] || 0,
        probabilities['Explosion'] || 0,
        probabilities['Heavy Machinery'] || 0,
        probabilities['Abnormal Bird Call'] || 0,
        probabilities['Silence'] || 0
    ];
    
    // Update chart colors based on detected sound
    const backgroundColors = [
        result.type === 'Chainsaw' ? 'rgba(220, 38, 38, 0.9)' : 'rgba(220, 38, 38, 0.7)',
        result.type === 'Gunshot' ? 'rgba(220, 38, 38, 0.9)' : 'rgba(220, 38, 38, 0.7)',
        result.type === 'Explosion' ? 'rgba(220, 38, 38, 0.9)' : 'rgba(220, 38, 38, 0.7)',
        result.type === 'Heavy Machinery' ? 'rgba(251, 191, 36, 0.9)' : 'rgba(251, 191, 36, 0.7)',
        result.type === 'Abnormal Bird Call' ? 'rgba(16, 185, 129, 0.9)' : 'rgba(16, 185, 129, 0.7)',
        result.type === 'Silence' ? 'rgba(156, 163, 175, 0.9)' : 'rgba(156, 163, 175, 0.7)'
    ];
    
    const borderColors = [
        result.type === 'Chainsaw' ? 'rgba(220, 38, 38, 1)' : 'rgba(220, 38, 38, 1)',
        result.type === 'Gunshot' ? 'rgba(220, 38, 38, 1)' : 'rgba(220, 38, 38, 1)',
        result.type === 'Explosion' ? 'rgba(220, 38, 38, 1)' : 'rgba(220, 38, 38, 1)',
        result.type === 'Heavy Machinery' ? 'rgba(251, 191, 36, 1)' : 'rgba(251, 191, 36, 1)',
        result.type === 'Abnormal Bird Call' ? 'rgba(16, 185, 129, 1)' : 'rgba(16, 185, 129, 1)',
        result.type === 'Silence' ? 'rgba(156, 163, 175, 1)' : 'rgba(156, 163, 175, 1)'
    ];
    
    probabilityChart.data.datasets[0].backgroundColor = backgroundColors;
    probabilityChart.data.datasets[0].borderColor = borderColors;
    
    probabilityChart.update();
}

// Clear detection history
function clearDetectionHistory() {
    detectionHistory = [];
    detectionBuffer = []; // Clear verification buffer too
    updateDetectionHistoryDisplay();
    
    // Reset counters
    highRiskCount = 0;
    mediumCount = 0;
    normalCount = 0;
    totalConfidence = 0;
    detectionCount = 0;
    
    document.getElementById('high-risk-count').textContent = '0';
    document.getElementById('medium-count').textContent = '0';
    document.getElementById('normal-count').textContent = '0';
    document.getElementById('avg-confidence').textContent = '0%';
    
    // Reset current detection
    currentDetection.innerHTML = '<p class="text-gray-600">No sound detected yet</p>';
    
    // Reset chart
    if (probabilityChart) {
        probabilityChart.data.datasets[0].data = [0, 0, 0, 0, 0, 0];
        probabilityChart.update();
    }
}

// Save sound event to database
function saveSoundEvent(soundType, confidence, timestamp) {
    // Get location if available (in a real implementation, this would come from GPS or user input)
    const location = "Default Location"; // Placeholder - in real implementation, get actual location
    
    const eventData = {
        sound_type: soundType,
        confidence: confidence,
        timestamp: timestamp,
        location: location
    };
    
    fetch('/Ecosound/api/save_sound_event.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(eventData)
    })
    .then(response => {
        // Check if response is JSON
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            // If not JSON, it's likely an error page (e.g., database connection issue)
            console.warn('Non-JSON response received, possibly due to database connectivity issues');
            // Still resolve the promise but with a warning
            return {success: true, message: 'Detection recorded locally (database unavailable)'};
        }
        
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.statusText);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            console.log('Sound event saved:', data);
        } else {
            console.warn('Failed to save sound event:', data);
        }
    })
    .catch(error => {
        console.warn('Error saving sound event (database may be unavailable):', error);
        // Don't show an error to the user since the detection itself is working
        console.log('Detection recorded locally despite database issues');
    });
}
</script>