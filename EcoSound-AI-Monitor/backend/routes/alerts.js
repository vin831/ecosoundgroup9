const express = require('express');
const router = express.Router();
const alertService = require('../services/alertService');
const locationService = require('../services/locationService');

// Get alert logs
router.get('/', (req, res) => {
  try {
    const alerts = alertService.getActiveAlerts();
    
    res.status(200).json({
      success: true,
      alerts,
      totalCount: alerts.length
    });
  } catch (error) {
    console.error('Error fetching alerts:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to fetch alerts'
    });
  }
});

// Send manual alert
router.post('/send', async (req, res) => {
  try {
    const { message, location } = req.body;
    
    if (!message) {
      return res.status(400).json({
        success: false,
        error: 'Message is required'
      });
    }
    
    // Get location if not provided
    const alertLocation = location || await locationService.getDeviceLocation(req);
    
    // Send alert (without Socket.io in this context)
    const result = await alertService.sendManualAlert(message, alertLocation);
    
    res.status(200).json({
      success: true,
      message: 'Alert sent successfully',
      result
    });
  } catch (error) {
    console.error('Error sending alert:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to send alert'
    });
  }
});

module.exports = router;