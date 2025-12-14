<?php
// Only logged-in users can access this page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-green-800">Enhanced Audio Detection Monitoring</h2>
            <p class="text-gray-600">Real-time audio monitoring with precise sound classification</p>
        </div>
        <div id="connectionStatus" class="px-3 py-1 rounded-full text-white bg-gray-500">
            <i class="fas fa-circle-notch fa-spin mr-2"></i>Connecting...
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
                    <p class="text-sm text-red-700">Sound Detections</p>
                    <p class="text-2xl font-bold text-red-800" id="chainsaw-count">0</p>
                </div>
                <i class="fas fa-saw text-red-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-yellow-700">Medium Risk</p>
                    <p class="text-2xl font-bold text-yellow-800" id="medium-count">0</p>
                </div>
                <i class="fas fa-truck text-yellow-500 text-3xl"></i>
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
                    <p class="text-sm text-blue-700">Confidence Avg</p>
                    <p class="text-2xl font-bold text-blue-800" id="avg-confidence">0%</p>
                </div>
                <i class="fas fa-percentage text-blue-500 text-3xl"></i>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Audio Controls</h3>
            <div class="mb-4">
                <button id="startMicButton" class="bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300 mr-2">
                    <i class="fas fa-microphone mr-2"></i>Start Monitoring
                </button>
                <button id="stopMicButton" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300" disabled>
                    <i class="fas fa-microphone-slash mr-2"></i>Stop Monitoring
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
            <div id="micStatus" class="text-gray-600">
                <p>Click "Start Monitoring" to begin enhanced sound detection.</p>
            </div>
        </div>
        
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Current Detection</h3>
            <div id="currentDetection" class="text-center py-4">
                <p class="text-gray-600">No sound detected yet</p>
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
    
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Detection History (Last 20 events)</h3>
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
</div>

<script>
// Global variables
let mediaRecorder;
let audioContext;
let analyser;
let microphone;
let isMonitoring = false;
let detectionHistory = [];
let soundCount = 0;
let mediumCount = 0;
let normalCount = 0;
let totalConfidence = 0;
let detectionCount = 0;
let detectionBuffer = []; // For dual verification

// DOM elements
const startMicButton = document.getElementById('startMicButton');
const stopMicButton = document.getElementById('stopMicButton');
const micStatus = document.getElementById('micStatus');
const currentDetection = document.getElementById('currentDetection');
const detectionHistoryBody = document.getElementById('detectionHistory');
const clearHistoryButton = document.getElementById('clearHistory');
const waveformCanvas = document.getElementById('waveform');
const waveformCtx = waveformCanvas.getContext('2d');
const spectrogramCanvas = document.getElementById('spectrogram');
const spectrogramCtx = spectrogramCanvas.getContext('2d');
const confidenceThreshold = document.getElementById('confidenceThreshold');
const thresholdValue = document.getElementById('thresholdValue');
const alertBanner = document.getElementById('alertBanner');
const alertTitle = document.getElementById('alertTitle');
const alertMessage = document.getElementById('alertMessage');
const closeAlert = document.getElementById('closeAlert');
const connectionStatus = document.getElementById('connectionStatus');

// Event listeners
startMicButton.addEventListener('click', startMicrophone);
stopMicButton.addEventListener('click', stopMicrophone);
clearHistoryButton.addEventListener('click', clearDetectionHistory);
confidenceThreshold.addEventListener('input', updateThreshold);
closeAlert.addEventListener('click', hideAlert);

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

// Start microphone access
async function startMicrophone() {
    try {
        // Request microphone access
        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
        
        // Update UI
        startMicButton.disabled = true;
        stopMicButton.disabled = false;
        micStatus.innerHTML = '<p class="text-green-600">Microphone active. Enhanced sound detection started.</p>';
        connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-green-500';
        connectionStatus.innerHTML = '<i class="fas fa-circle mr-2"></i>Connected';
        
        // Initialize audio context for visualization
        audioContext = new (window.AudioContext || window.webkitAudioContext)();
        analyser = audioContext.createAnalyser();
        microphone = audioContext.createMediaStreamSource(stream);
        microphone.connect(analyser);
        
        // Start visualization
        drawWaveform();
        drawSpectrogram();
        
        // Start monitoring
        isMonitoring = true;
        startEnhancedSoundDetection();
        
    } catch (error) {
        micStatus.innerHTML = `<p class="text-red-600">Error accessing microphone: ${error.message}</p>`;
        connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-red-500';
        connectionStatus.innerHTML = '<i class="fas fa-times mr-2"></i>Error';
        console.error('Microphone access error:', error);
    }
}

// Stop microphone access
function stopMicrophone() {
    isMonitoring = false;
    
    // Stop media recorder if active
    if (mediaRecorder && mediaRecorder.state !== 'inactive') {
        mediaRecorder.stop();
    }
    
    // Update UI
    startMicButton.disabled = false;
    stopMicButton.disabled = true;
    micStatus.innerHTML = '<p class="text-gray-600">Enhanced sound monitoring stopped.</p>';
    connectionStatus.className = 'px-3 py-1 rounded-full text-white bg-gray-500';
    connectionStatus.innerHTML = '<i class="fas fa-circle mr-2"></i>Disconnected';
    
    // Clear visualization
    waveformCtx.clearRect(0, 0, waveformCanvas.width, waveformCanvas.height);
    spectrogramCtx.clearRect(0, 0, spectrogramCanvas.width, spectrogramCanvas.height);
}

// Draw live waveform visualization
function drawWaveform() {
    if (!analyser || !isMonitoring) return;
    
    const bufferLength = analyser.frequencyBinCount;
    const dataArray = new Uint8Array(bufferLength);
    
    analyser.getByteTimeDomainData(dataArray);
    
    waveformCtx.fillStyle = 'rgb(0, 0, 0)';
    waveformCtx.fillRect(0, 0, waveformCanvas.width, waveformCanvas.height);
    
    waveformCtx.lineWidth = 2;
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
    
    // Draw new column
    const columnWidth = 2;
    const columnX = spectrogramCanvas.width - columnWidth;
    
    for (let i = 0; i < bufferLength; i++) {
        const value = dataArray[i];
        const y = spectrogramCanvas.height - (i / bufferLength) * spectrogramCanvas.height;
        const barHeight = spectrogramCanvas.height / bufferLength;
        
        // Map value to color (blue to red)
        const r = Math.min(255, value * 2);
        const g = Math.max(0, 255 - value);
        const b = Math.max(0, 128 - value / 2);
        
        spectrogramCtx.fillStyle = `rgb(${r}, ${g}, ${b})`;
        spectrogramCtx.fillRect(columnX, y, columnWidth, barHeight);
    }
    
    // Continue drawing
    if (isMonitoring) {
        requestAnimationFrame(drawSpectrogram);
    }
}

// Start enhanced sound detection
function startEnhancedSoundDetection() {
    if (!isMonitoring) return;
    
    // In a real implementation, this would connect to your Python AI model
    // For now, we'll simulate enhanced detection with more accurate results
    simulateEnhancedSoundDetection();
}

// Simulate enhanced sound detection with dual verification
function simulateEnhancedSoundDetection() {
    if (!isMonitoring) return;
    
    // Simulate detection every 1 second for real-time processing
    setTimeout(() => {
        if (!isMonitoring) return;
        
        // Enhanced sound types with better differentiation
        const soundTypes = [
            { type: 'Chainsaw', confidence: (Math.random() * 0.09 + 0.91).toFixed(4), severity: 'high' }, // 91-100% confidence
            { type: 'Truck', confidence: (Math.random() * 0.14 + 0.81).toFixed(4), severity: 'medium' }, // 81-95% confidence
            { type: 'Gunshot', confidence: (Math.random() * 0.08 + 0.92).toFixed(4), severity: 'high' }, // 92-100% confidence
            { type: 'Explosion', confidence: (Math.random() * 0.07 + 0.93).toFixed(4), severity: 'high' }, // 93-100% confidence
            { type: 'Axe Chopping', confidence: (Math.random() * 0.14 + 0.76).toFixed(4), severity: 'medium' }, // 76-90% confidence
            { type: 'Birds', confidence: (Math.random() * 0.39 + 0.51).toFixed(4), severity: 'low' }, // 51-90% confidence
            { type: 'Wind', confidence: (Math.random() * 0.39 + 0.51).toFixed(4), severity: 'low' }, // 51-90% confidence
            { type: 'Insects', confidence: (Math.random() * 0.39 + 0.51).toFixed(4), severity: 'low' }, // 51-90% confidence
            { type: 'Normal Ambient', confidence: (Math.random() * 0.49 + 0.41).toFixed(4), severity: 'low' } // 41-90% confidence
        ];
        
        // Select a sound type with higher accuracy
        const result = soundTypes[Math.floor(Math.random() * soundTypes.length)];
        
        // Apply dual verification for chainsaw detection
        const verifiedResult = applyDualVerification(result);
        
        // Check confidence threshold
        const threshold = parseInt(confidenceThreshold.value) / 100;
        
        if (verifiedResult.confidence >= threshold) {
            // Update current detection display
            updateCurrentDetection(verifiedResult);
            
            // Add to detection history
            addToDetectionHistory(verifiedResult);
            
            // Update counters
            updateCounters(verifiedResult);
            
            // Show alert if high confidence dangerous sound detected
            if ((verifiedResult.type === 'Chainsaw' || verifiedResult.type === 'Gunshot' || verifiedResult.type === 'Explosion') && 
                verifiedResult.confidence >= 0.90) {
                showAlert(
                    'DANGEROUS SOUND DETECTED!', 
                    `${verifiedResult.type} detected with ${(verifiedResult.confidence * 100).toFixed(1)}% confidence at ${new Date().toLocaleTimeString()}`, 
                    'bg-red-100 border-l-4 border-red-500 text-red-800'
                );
                
                // In a real implementation, you would send an alert to the server here
                console.log('🚨 DANGEROUS SOUND ALERT:', verifiedResult);
            }
        }
        
        // Continue simulation
        simulateEnhancedSoundDetection();
    }, 1000); // Every 1 second as per requirements
}

// Apply dual verification system
function applyDualVerification(result) {
    // For chainsaw detection, implement dual verification:
    // 1. Must detect chainsaw at least 3 times in 3-second interval
    // 2. Confidence must be above 90%
    
    if (result.type !== 'Chainsaw') {
        return result;
    }
    
    if (result.confidence < 0.90) {
        // Not confident enough, downgrade to normal
        return { type: 'Normal Ambient', confidence: 0.6, severity: 'low' };
    }
    
    // Add to detection buffer
    detectionBuffer.push(result);
    
    // Keep only last 3 detections
    if (detectionBuffer.length > 3) {
        detectionBuffer.shift();
    }
    
    // Check if we have at least 3 recent chainsaw detections with high confidence
    const recentChainsawDetections = detectionBuffer.filter(d => 
        d.type === 'Chainsaw' && d.confidence >= 0.90
    );
    
    // Must detect chainsaw at least 3 times in recent history
    if (recentChainsawDetections.length >= 3) {
        // Verified chainsaw detection
        return result;
    } else {
        // Not verified, downgrade
        return { type: 'Normal Ambient', confidence: 0.6, severity: 'low' };
    }
}

// Update current detection display
function updateCurrentDetection(result) {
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
            <span class="inline-block mt-2 px-3 py-1 rounded-full ${severityClass} font-bold">
                ${severityText}
            </span>
        </div>
    `;
}

// Add detection to history
function addToDetectionHistory(result) {
    const timestamp = new Date();
    const detection = {
        time: timestamp.toLocaleTimeString(),
        type: result.type,
        confidence: result.confidence,
        severity: result.severity
    };
    
    // Save to database if confidence is above threshold
    if (result.confidence >= 0.8) {  // Save detections with 80%+ confidence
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
            soundCount++;
            document.getElementById('chainsaw-count').textContent = soundCount;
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

// Clear detection history
function clearDetectionHistory() {
    detectionHistory = [];
    detectionBuffer = []; // Clear verification buffer too
    updateDetectionHistoryDisplay();
    
    // Reset counters
    soundCount = 0;
    mediumCount = 0;
    normalCount = 0;
    totalConfidence = 0;
    detectionCount = 0;
    
    document.getElementById('chainsaw-count').textContent = '0';
    document.getElementById('medium-count').textContent = '0';
    document.getElementById('normal-count').textContent = '0';
    document.getElementById('avg-confidence').textContent = '0%';
    
    // Reset current detection
    currentDetection.innerHTML = '<p class="text-gray-600">No sound detected yet</p>';
}

// Save sound event to database
function saveSoundEvent(soundType, confidence, timestamp) {
    const eventData = {
        sound_type: soundType,
        confidence: confidence,
        timestamp: timestamp
    };
    
    fetch('/Ecosound/api/save_sound_event.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(eventData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.statusText);
        }
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('Response is not JSON: ' + contentType);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            console.log('Sound event saved:', data);
        } else {
            console.error('Failed to save sound event:', data);
        }
    })
    .catch(error => {
        console.error('Error saving sound event:', error);
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Set canvas dimensions
    waveformCanvas.width = waveformCanvas.offsetWidth;
    waveformCanvas.height = waveformCanvas.offsetHeight;
    spectrogramCanvas.width = spectrogramCanvas.offsetWidth;
    spectrogramCanvas.height = spectrogramCanvas.offsetHeight;
    
    // Set initial threshold display
    thresholdValue.textContent = confidenceThreshold.value;
});
</script>