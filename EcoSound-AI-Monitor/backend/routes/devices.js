const express = require('express');
const router = express.Router();

// Mock device storage (in a real app, this would be a database)
let devices = [
  {
    id: 'device-001',
    name: 'Forest Sensor Alpha',
    type: 'sensor',
    location: 'Forest Sector 7',
    status: 'active',
    lastSeen: new Date()
  },
  {
    id: 'device-002',
    name: 'Mobile Unit Beta',
    type: 'mobile',
    location: 'Forest Sector 3',
    status: 'active',
    lastSeen: new Date(Date.now() - 3600000) // 1 hour ago
  }
];

// Get registered devices
router.get('/', (req, res) => {
  try {
    res.status(200).json({
      success: true,
      devices,
      totalCount: devices.length
    });
  } catch (error) {
    console.error('Error fetching devices:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to fetch devices'
    });
  }
});

// Register new device
router.post('/register', (req, res) => {
  try {
    const { name, type, location } = req.body;
    
    if (!name || !type || !location) {
      return res.status(400).json({
        success: false,
        error: 'Name, type, and location are required'
      });
    }
    
    const newDevice = {
      id: `device-${String(devices.length + 1).padStart(3, '0')}`,
      name,
      type,
      location,
      status: 'active',
      lastSeen: new Date()
    };
    
    devices.push(newDevice);
    
    res.status(200).json({
      success: true,
      message: 'Device registered successfully',
      device: newDevice
    });
  } catch (error) {
    console.error('Error registering device:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to register device'
    });
  }
});

module.exports = router;