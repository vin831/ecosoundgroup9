<?php
// EcoSound AI Monitor - Sound Analysis API Endpoint
// This endpoint connects to the Python ML model with Gemini AI integration
	header('Content-Type: application/json');
	header('Access-Control-Allow-Origin: *');
	header('Access-Control-Allow-Methods: POST');
	header('Access-Control-Allow-Headers: Content-Type');

	// Check if file was uploaded
	if (!isset($_FILES['audio']) || $_FILES['audio']['error'] !== UPLOAD_ERR_OK) {
		http_response_code(400);
		echo json_encode(['error' => 'No audio file uploaded or upload error']);
		exit;
	}

	// Get the uploaded file
	$audioFile = $_FILES['audio']['tmp_name'];
	$fileName = $_FILES['audio']['name'];

	// Validate file type (basic check)
	$allowedTypes = ['audio/wav', 'audio/x-wav', 'audio/mpeg', 'audio/mp3', 'audio/x-m4a'];
	if (!in_array($_FILES['audio']['type'], $allowedTypes)) {
		http_response_code(400);
		echo json_encode(['error' => 'Invalid file type. Only WAV, MP3, and M4A files are allowed']);
		exit;
	}

	// Save the file temporarily
	$tempDir = sys_get_temp_dir();
	$tempFile = $tempDir . DIRECTORY_SEPARATOR . uniqid('ecosound_') . '_' . $fileName;
	if (!move_uploaded_file($audioFile, $tempFile)) {
		http_response_code(500);
		echo json_encode(['error' => 'Failed to save uploaded file']);
		exit;
	}

	try {
		// Call the Python sound classifier with Gemini integration
		$pythonScript = __DIR__ . '/../ai_model/sound_classifier.py';
		
		// Execute the Python script
		$command = "python " . escapeshellarg($pythonScript) . " " . escapeshellarg($tempFile) . " 2>&1";
		
		// Run the command and capture output
		exec($command, $output, $returnCode);
		
		// Delete the temporary file
		unlink($tempFile);
		
		if ($returnCode === 0) {
			// Parse the JSON output from Python script
			$result = json_decode(implode("\n", $output), true);
			
			if ($result === null) {
				throw new Exception("Failed to parse Python script output: " . implode("\n", $output));
			}
			
			echo json_encode($result);
		} else {
			http_response_code(500);
			echo json_encode([
				'error' => 'AI analysis failed',
				'details' => implode("\n", $output)
			]);
		}
	} catch (Exception $e) {
		// Delete the temporary file if it exists
		if (file_exists($tempFile)) {
			unlink($tempFile);
		}
		
		http_response_code(500);
		echo json_encode([
			'error' => 'Server error',
			'message' => $e->getMessage()
		]);
	}
?>