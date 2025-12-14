<?php
// Only logged-in users can access this page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-green-800 mb-6">General Real-Time Audio Monitoring</h2>
        <p class="text-gray-600 mb-6">General real-time audio monitoring. For specialized chainsaw detection, see the Chainsaw Detection section.</p>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-red-700">High Risk</p>
                    <p class="text-2xl font-bold text-red-800" id="high-risk-count">0</p>
                </div>
                <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-yellow-700">Suspicious</p>
                    <p class="text-2xl font-bold text-yellow-800" id="suspicious-count">0</p>
                </div>
                <i class="fas fa-exclamation-circle text-yellow-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-green-700">Normal</p>
                    <p class="text-2xl font-bold text-green-800" id="normal-count">0</p>
                </div>
                <i class="fas fa-check-circle text-green-500 text-3xl"></i>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Microphone Access</h3>
            <div class="mb-4">
                <button id="startMicButton" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300 mr-2">
                    <i class="fas fa-microphone mr-2"></i>Start Monitoring
                </button>
                <button id="stopMicButton" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300" disabled>
                    <i class="fas fa-microphone-slash mr-2"></i>Stop Monitoring
                </button>
            </div>
            <div id="micStatus" class="text-gray-600">
                <p>Click "Start Monitoring" to begin real-time audio detection.</p>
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
        <h3 class="text-xl font-bold mb-4">Live Audio Waveform</h3>
        <div id="waveformContainer" class="bg-black rounded-lg p-4 h-32 flex items-center justify-center">
            <canvas id="waveform" width="800" height="100"></canvas>
        </div>
    </div>
    
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Detection History (Last 10 events)</h3>
            <button id="clearHistory" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-1 px-3 rounded">
                Clear History
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="py-2 px-4 border-b text-left">Time</th>
                        <th class="py-2 px-4 border-b text-left">Sound Type</th>
                        <th class="py-2 px-4 border-b text-left">Confidence</th>
                        <th class="py-2 px-4 border-b text-left">Severity</th>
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

// DOM elements
const startMicButton = document.getElementById('startMicButton');
const stopMicButton = document.getElementById('stopMicButton');
const micStatus = document.getElementById('micStatus');
const currentDetection = document.getElementById('currentDetection');
const detectionHistoryBody = document.getElementById('detectionHistory');
const clearHistoryButton = document.getElementById('clearHistory');
const waveformCanvas = document.getElementById('waveform');
const waveformCtx = waveformCanvas.getContext('2d');

// Event listeners
startMicButton.addEventListener('click', startMicrophone);
stopMicButton.addEventListener('click', stopMicrophone);
clearHistoryButton.addEventListener('click', clearDetectionHistory);

// Start microphone access
async function startMicrophone() {
    try {
        // Request microphone access
        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
        
        // Update UI
        startMicButton.disabled = true;
        stopMicButton.disabled = false;
        micStatus.innerHTML = '<p class="text-green-600">Microphone active. Real-time monitoring started.</p>';
        
        // Initialize audio context for visualization
        audioContext = new (window.AudioContext || window.webkitAudioContext)();
        analyser = audioContext.createAnalyser();
        microphone = audioContext.createMediaStreamSource(stream);
        microphone.connect(analyser);
        
        // Start visualization
        drawWaveform();
        
        // Start monitoring
        isMonitoring = true;
        simulateRealTimeDetection();
        
    } catch (error) {
        micStatus.innerHTML = `<p class="text-red-600">Error accessing microphone: ${error.message}</p>`;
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
    micStatus.innerHTML = '<p class="text-gray-600">Microphone monitoring stopped.</p>';
    
    // Clear visualization
    waveformCtx.clearRect(0, 0, waveformCanvas.width, waveformCanvas.height);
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

// Simulate real-time detection (in a real implementation, this would call your AI model)
function simulateRealTimeDetection() {
    if (!isMonitoring) return;
    
    // Simulate detection every 2-5 seconds
    const delay = Math.floor(Math.random() * 3000) + 2000;
    
    setTimeout(() => {
        if (!isMonitoring) return;
        
        // Simulate detection result
        const soundTypes = [
            { type: 'Chainsaw', confidence: (Math.random() * 0.7 + 0.25).toFixed(2), severity: 'high' },
            { type: 'Truck', confidence: (Math.random() * 0.6 + 0.3).toFixed(2), severity: 'medium' },
            { type: 'Axe Chopping', confidence: (Math.random() * 0.5 + 0.35).toFixed(2), severity: 'medium' },
            { type: 'Birds', confidence: (Math.random() * 0.4 + 0.5).toFixed(2), severity: 'low' },
            { type: 'Wind', confidence: (Math.random() * 0.3 + 0.6).toFixed(2), severity: 'low' },
            { type: 'Insects', confidence: (Math.random() * 0.4 + 0.55).toFixed(2), severity: 'low' }
        ];
        
        const result = soundTypes[Math.floor(Math.random() * soundTypes.length)];
        
        // Update current detection display
        updateCurrentDetection(result);
        
        // Add to detection history
        addToDetectionHistory(result);
        
        // Update counters
        updateCounters(result.severity);
        
        // Continue simulation
        simulateRealTimeDetection();
    }, delay);
}

// Update current detection display
function updateCurrentDetection(result) {
    let severityClass = '';
    let severityText = '';
    
    switch(result.severity) {
        case 'high':
            severityClass = 'bg-red-100 text-red-800';
            severityText = 'HIGH RISK';
            break;
        case 'medium':
            severityClass = 'bg-yellow-100 text-yellow-800';
            severityText = 'SUSPICIOUS';
            break;
        default:
            severityClass = 'bg-green-100 text-green-800';
            severityText = 'NORMAL';
    }
    
    currentDetection.innerHTML = `
        <div class="text-center">
            <p class="text-2xl font-bold">${result.type}</p>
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
    
    detectionHistory.unshift(detection);
    
    // Keep only last 10 detections
    if (detectionHistory.length > 10) {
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
        
        switch(detection.severity) {
            case 'high':
                severityClass = 'bg-red-100 text-red-800';
                severityText = 'High Risk';
                break;
            case 'medium':
                severityClass = 'bg-yellow-100 text-yellow-800';
                severityText = 'Suspicious';
                break;
            default:
                severityClass = 'bg-green-100 text-green-800';
                severityText = 'Normal';
        }
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="py-2 px-4 border-b">${detection.time}</td>
            <td class="py-2 px-4 border-b">${detection.type}</td>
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
function updateCounters(severity) {
    const highRiskCount = document.getElementById('high-risk-count');
    const suspiciousCount = document.getElementById('suspicious-count');
    const normalCount = document.getElementById('normal-count');
    
    switch(severity) {
        case 'high':
            highRiskCount.textContent = parseInt(highRiskCount.textContent) + 1;
            break;
        case 'medium':
            suspiciousCount.textContent = parseInt(suspiciousCount.textContent) + 1;
            break;
        default:
            normalCount.textContent = parseInt(normalCount.textContent) + 1;
    }
}

// Clear detection history
function clearDetectionHistory() {
    detectionHistory = [];
    updateDetectionHistoryDisplay();
    
    // Reset counters
    document.getElementById('high-risk-count').textContent = '0';
    document.getElementById('suspicious-count').textContent = '0';
    document.getElementById('normal-count').textContent = '0';
    
    // Reset current detection
    currentDetection.innerHTML = '<p class="text-gray-600">No sound detected yet</p>';
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Set canvas dimensions
    waveformCanvas.width = waveformCanvas.offsetWidth;
    waveformCanvas.height = waveformCanvas.offsetHeight;
});
</script>