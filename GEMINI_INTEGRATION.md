# Gemini AI Integration for EcoSound AI Monitor

This document explains how to set up and use Google's Gemini AI with the EcoSound AI Monitor system for enhanced environmental sound analysis.

## Overview

The Gemini AI integration enhances the existing sound detection system by providing:
1. Contextual analysis of detected sounds
2. Environmental threat assessment
3. Recommended actions for authorities
4. Ecological impact evaluation
5. Monitoring suggestions

## Setup Instructions

### 1. Get Google Gemini API Key

1. Go to [Google AI Studio](https://makersuite.google.com/)
2. Sign in with your Google account
3. Create a new API key
4. Copy the API key for later use

### 2. Configure the Environment

1. Open the `.env` file in the `ai_model` directory:
   ```
   c:\xamppp\htdocs\Ecosound\ai_model\.env
   ```

2. Replace `your_gemini_api_key_here` with your actual Gemini API key:
   ```
   GEMINI_API_KEY=AIzaSyB1234567890YourActualAPIKeyHere
   ```

### 3. Install Dependencies

1. Navigate to the AI model directory:
   ```
   cd c:\xamppp\htdocs\Ecosound\ai_model
   ```

2. Install the required Python packages:
   ```
   pip install -r requirements.txt
   ```

## How It Works

### Sound Detection Flow

1. Audio is processed by the existing sound classifier (`sound_classifier.py`)
2. Detection results are passed to the Gemini integration (`gemini_integration.py`)
3. Gemini analyzes the context and provides enhanced insights
4. Results are returned to the web interface

### API Integration

The PHP API endpoint (`api/analyze_sound.php`) now:
1. Receives audio file uploads
2. Calls the Python sound classifier
3. Returns enhanced results including Gemini analysis

## Testing the Integration

### Test Script

Run the test script to verify the integration:
```
cd c:\xamppp\htdocs\Ecosound\ai_model
python test_gemini.py
```

### Manual Testing

1. Start the PHP development server:
   ```
   cd c:\xamppp\htdocs\Ecosound
   php -S localhost:8000
   ```

2. Access the upload audio page in your browser:
   ```
   http://localhost:8000/dashboard.php?tab=upload
   ```

3. Upload an audio file to see the enhanced analysis

## Features

### Enhanced Analysis

When sounds are detected, Gemini provides:

1. **Threat Assessment**: Evaluation of environmental threat level
2. **Recommended Actions**: Specific actions for environmental authorities
3. **Ecological Impact**: Potential impact on the ecosystem
4. **Monitoring Suggestions**: Recommendations for continued monitoring
5. **Additional Insights**: Contextual information about the detected activity

### Simulation Mode

If no API key is provided, the system runs in simulation mode with:
- Predefined responses for different sound types
- Realistic contextual analysis
- Same JSON structure as actual Gemini responses

## Troubleshooting

### Common Issues

1. **API Key Error**: 
   - Ensure your API key is correctly set in the `.env` file
   - Verify the key has proper permissions

2. **Python Dependencies**:
   - Run `pip install -r requirements.txt` to install all dependencies
   - Ensure you're using Python 3.7 or higher

3. **File Permissions**:
   - Ensure the web server can execute Python scripts
   - Check that temporary file directories are writable

### Error Handling

The system includes robust error handling:
- Fallback to simulation mode if Gemini is unavailable
- Detailed error messages for debugging
- Graceful degradation when AI services fail

## Extending the Integration

### Customizing Prompts

Modify the `_create_analysis_prompt` method in `gemini_integration.py` to:
- Change the analysis focus
- Add new analysis categories
- Adjust the response format

### Adding New Sound Types

Update the simulation logic in `_simulate_gemini_analysis` to:
- Handle new sound classifications
- Provide appropriate contextual responses
- Maintain consistent JSON structure

## Security Considerations

1. **API Key Protection**:
   - Store the API key in environment variables, not in code
   - Use the `.env` file for local development
   - Set proper file permissions

2. **Input Validation**:
   - Audio file type validation in the PHP API
   - Temporary file handling with proper cleanup
   - Error handling for malformed requests

## Performance Notes

1. **Response Time**:
   - Gemini API calls typically take 1-3 seconds
   - Simulation mode provides immediate responses
   - Consider caching for frequently analyzed sounds

2. **Rate Limiting**:
   - Be aware of Gemini API rate limits
   - Implement queuing for high-volume applications
   - Use simulation mode for development/testing

## Future Enhancements

1. **Multi-modal Analysis**:
   - Integrate with image recognition for visual context
   - Combine with sensor data for comprehensive monitoring

2. **Advanced Prompting**:
   - Use few-shot learning with examples
   - Implement chain-of-thought reasoning
   - Add location-based contextual analysis

3. **Custom Models**:
   - Fine-tune Gemini for environmental sound analysis
   - Create specialized prompts for different ecosystems
   - Implement domain-specific knowledge bases