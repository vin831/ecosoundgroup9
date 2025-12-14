<div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-green-800 mb-6">Upload Audio for Analysis</h2>
    
    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <p class="text-blue-800">
            <i class="fas fa-info-circle mr-2"></i>
            Upload an audio file (WAV or MP3) to analyze it for potential illegal logging activities.
        </p>
    </div>
    
    <form id="uploadForm" enctype="multipart/form-data" class="mb-8">
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="audioFile">
                Select Audio File
            </label>
            <div class="flex items-center justify-center w-full">
                <label for="audioFile" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <i class="fas fa-cloud-upload-alt text-5xl text-gray-400 mb-3"></i>
                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                        <p class="text-xs text-gray-500">WAV, MP3 (MAX. 10MB)</p>
                    </div>
                    <input id="audioFile" name="audioFile" type="file" class="hidden" accept=".wav,.mp3" />
                </label>
            </div>
        </div>
        
        <div class="flex justify-end">
            <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-upload mr-2"></i> Analyze Audio
            </button>
        </div>
    </form>
    
    <div id="analysisResults" class="hidden">
        <h3 class="text-xl font-bold mb-4">Analysis Results</h3>
        <div class="bg-gray-50 p-6 rounded-lg">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-lg font-bold">Detected Sound</h4>
                <span id="confidenceBadge" class="px-3 py-1 rounded-full text-white">0%</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600">Sound Type</p>
                    <p id="soundType" class="text-2xl font-bold">-</p>
                </div>
                <div>
                    <p class="text-gray-600">Confidence</p>
                    <div class="w-full bg-gray-200 rounded-full h-4 mt-2">
                        <div id="confidenceBar" class="bg-green-600 h-4 rounded-full" style="width: 0%"></div>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-gray-600">Timestamp</p>
                <p id="timestamp" class="font-medium">-</p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const fileInput = document.getElementById('audioFile');
    const file = fileInput.files[0];
    
    if (!file) {
        alert('Please select an audio file to upload.');
        return;
    }
    
    // Show loading state
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Analyzing...';
    submitButton.disabled = true;
    
    // Simulate AI analysis (in a real app, this would be an AJAX call to your backend)
    setTimeout(function() {
        // Reset button
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
        
        // Show results
        document.getElementById('analysisResults').classList.remove('hidden');
        document.getElementById('soundType').textContent = 'Chainsaw';
        document.getElementById('timestamp').textContent = new Date().toLocaleString();
        
        // Set confidence values
        const confidence = 94;
        document.getElementById('confidenceBadge').textContent = confidence + '%';
        document.getElementById('confidenceBadge').className = 'px-3 py-1 rounded-full text-white bg-red-500';
        document.getElementById('confidenceBar').style.width = confidence + '%';
    }, 2000);
});
</script>