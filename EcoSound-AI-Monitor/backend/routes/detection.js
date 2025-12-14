const express = require('express');
const router = express.Router();
const detectionService = require('../services/detectionService');

// Analyze audio data
router.post('/analyze', async (req, res) => {
  try {
    const { audioData } = req.body;
    
    if (!audioData) {
      return res.status(400).json({
        success: false,
        error: 'No audio data provided'
      });
    }
    
    const result = await detectionService.processAudio(audioData);
    
    res.status(200).json({
      success: true,
      result
    });
  } catch (error) {
    console.error('Detection error:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to analyze audio data'
    });
  }
});

// Get detection system status
router.get('/status', (req, res) => {
  const modelStatus = detectionService.getModelStatus();
  const detectionStats = detectionService.getDetectionStats();
  
  res.status(200).json({
    success: true,
    model: modelStatus,
    stats: detectionStats,
    status: 'active'
  });
});

module.exports = router;