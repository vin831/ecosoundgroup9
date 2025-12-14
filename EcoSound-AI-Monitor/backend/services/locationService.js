// Location Service - Handles geolocation functionality
const nodeFetch = require('node-fetch');

class LocationService {
  constructor() {
    // Default location if geolocation fails
    this.defaultLocation = {
      latitude: 14.5995,   // Manila, Philippines (default)
      longitude: 120.9842,
      accuracy: 1000       // 1km accuracy
    };
  }

  /**
   * Get location from IP address
   * @param {string} ip - IP address
   * @returns {Promise<Object>} - Location data
   */
  async getLocationFromIP(ip) {
    try {
      // Using ipapi.co for IP geolocation (free tier available)
      const response = await nodeFetch(`https://ipapi.co/${ip}/json/`);
      
      if (!response.ok) {
        throw new Error(`IP geolocation API error: ${response.status}`);
      }
      
      const data = await response.json();
      
      if (data.error) {
        throw new Error(data.reason || 'IP geolocation failed');
      }
      
      return {
        latitude: data.latitude,
        longitude: data.longitude,
        accuracy: 5000, // Approximate accuracy in meters
        city: data.city,
        region: data.region,
        country: data.country_name,
        source: 'ip-geolocation'
      };
    } catch (error) {
      console.warn('IP geolocation failed:', error.message);
      return { ...this.defaultLocation, source: 'default' };
    }
  }

  /**
   * Validate geographic coordinates
   * @param {number} lat - Latitude
   * @param {number} lon - Longitude
   * @returns {boolean} - Validity
   */
  isValidCoordinate(lat, lon) {
    return (
      typeof lat === 'number' &&
      typeof lon === 'number' &&
      lat >= -90 &&
      lat <= 90 &&
      lon >= -180 &&
      lon <= 180
    );
  }

  /**
   * Calculate distance between two points (Haversine formula)
   * @param {Object} point1 - First point {latitude, longitude}
   * @param {Object} point2 - Second point {latitude, longitude}
   * @returns {number} - Distance in kilometers
   */
  calculateDistance(point1, point2) {
    const R = 6371; // Earth radius in kilometers
    const dLat = this.toRadians(point2.latitude - point1.latitude);
    const dLon = this.toRadians(point2.longitude - point1.longitude);
    
    const a =
      Math.sin(dLat / 2) * Math.sin(dLat / 2) +
      Math.cos(this.toRadians(point1.latitude)) *
      Math.cos(this.toRadians(point2.latitude)) *
      Math.sin(dLon / 2) *
      Math.sin(dLon / 2);
      
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
  }

  /**
   * Convert degrees to radians
   * @param {number} degrees - Degrees
   * @returns {number} - Radians
   */
  toRadians(degrees) {
    return degrees * (Math.PI / 180);
  }

  /**
   * Get device location based on various sources
   * @param {Object} req - HTTP request object
   * @returns {Promise<Object>} - Location data
   */
  async getDeviceLocation(req) {
    // Try to get location from request headers/params
    let location = null;
    
    // 1. Check if location is provided in request body
    if (req.body && req.body.location) {
      const { latitude, longitude } = req.body.location;
      if (this.isValidCoordinate(latitude, longitude)) {
        location = {
          latitude,
          longitude,
          accuracy: req.body.location.accuracy || 100,
          source: 'client-provided'
        };
      }
    }
    
    // 2. Check if location is provided as query parameters
    if (!location && req.query && req.query.lat && req.query.lon) {
      const latitude = parseFloat(req.query.lat);
      const longitude = parseFloat(req.query.lon);
      
      if (this.isValidCoordinate(latitude, longitude)) {
        location = {
          latitude,
          longitude,
          accuracy: parseFloat(req.query.accuracy) || 100,
          source: 'query-params'
        };
      }
    }
    
    // 3. Try IP-based geolocation
    if (!location) {
      const ip = this.getClientIP(req);
      if (ip && ip !== '127.0.0.1' && ip !== '::1') {
        location = await this.getLocationFromIP(ip);
      }
    }
    
    // 4. Fall back to default location
    if (!location) {
      location = { ...this.defaultLocation, source: 'fallback-default' };
    }
    
    return location;
  }

  /**
   * Get client IP address from request
   * @param {Object} req - HTTP request object
   * @returns {string|null} - IP address
   */
  getClientIP(req) {
    return (
      req.headers['x-forwarded-for'] ||
      req.headers['x-real-ip'] ||
      req.connection.remoteAddress ||
      req.socket.remoteAddress ||
      (req.connection.socket ? req.connection.socket.remoteAddress : null)
    );
  }

  /**
   * Check if two locations are within a certain distance
   * @param {Object} loc1 - First location
   * @param {Object} loc2 - Second location
   * @param {number} maxDistance - Maximum distance in kilometers
   * @returns {boolean} - True if within distance
   */
  areLocationsNear(loc1, loc2, maxDistance = 1) {
    const distance = this.calculateDistance(loc1, loc2);
    return distance <= maxDistance;
  }

  /**
   * Format location for display
   * @param {Object} location - Location object
   * @returns {string} - Formatted location string
   */
  formatLocation(location) {
    if (!location) return 'Unknown location';
    
    const lat = location.latitude.toFixed(4);
    const lon = location.longitude.toFixed(4);
    const acc = location.accuracy ? `±${location.accuracy}m` : '';
    
    return `${lat}, ${lon} ${acc}`.trim();
  }
}

module.exports = new LocationService();