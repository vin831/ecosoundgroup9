// Location Service - Handles geolocation for the EcoSound system
class LocationService {
  constructor() {
    this.currentPosition = null;
    this.watchId = null;
    this.isWatching = false;
    
    // Default location (Manila, Philippines)
    this.defaultLocation = {
      latitude: 14.5995,
      longitude: 120.9842,
      accuracy: 1000,
      timestamp: new Date().toISOString()
    };
  }

  // Get current position
  getCurrentPosition(options = {}) {
    return new Promise((resolve, reject) => {
      // Check if geolocation is supported
      if (!navigator.geolocation) {
        console.warn('Geolocation is not supported by this browser');
        return resolve({ ...this.defaultLocation });
      }

      // Set default options
      const defaultOptions = {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 60000
      };

      const geoOptions = { ...defaultOptions, ...options };

      navigator.geolocation.getCurrentPosition(
        (position) => {
          this.currentPosition = {
            latitude: position.coords.latitude,
            longitude: position.coords.longitude,
            accuracy: position.coords.accuracy,
            altitude: position.coords.altitude,
            altitudeAccuracy: position.coords.altitudeAccuracy,
            heading: position.coords.heading,
            speed: position.coords.speed,
            timestamp: new Date(position.timestamp).toISOString()
          };
          
          console.log('Location acquired:', this.currentPosition);
          resolve(this.currentPosition);
        },
        (error) => {
          console.warn('Geolocation error:', error);
          
          // Return default location on error
          resolve({ ...this.defaultLocation });
        },
        geoOptions
      );
    });
  }

  // Watch position changes
  watchPosition(callback, options = {}) {
    // Check if geolocation is supported
    if (!navigator.geolocation) {
      console.warn('Geolocation is not supported by this browser');
      return null;
    }

    // Stop existing watch if any
    if (this.watchId) {
      this.clearWatch();
    }

    // Set default options
    const defaultOptions = {
      enableHighAccuracy: true,
      timeout: 10000,
      maximumAge: 60000
    };

    const geoOptions = { ...defaultOptions, ...options };

    this.watchId = navigator.geolocation.watchPosition(
      (position) => {
        this.currentPosition = {
          latitude: position.coords.latitude,
          longitude: position.coords.longitude,
          accuracy: position.coords.accuracy,
          altitude: position.coords.altitude,
          altitudeAccuracy: position.coords.altitudeAccuracy,
          heading: position.coords.heading,
          speed: position.coords.speed,
          timestamp: new Date(position.timestamp).toISOString()
        };
        
        this.isWatching = true;
        console.log('Location updated:', this.currentPosition);
        
        // Call callback with new position
        if (callback) {
          callback(this.currentPosition);
        }
      },
      (error) => {
        console.error('Geolocation watch error:', error);
        
        // Call callback with error
        if (callback) {
          callback(null, error);
        }
      },
      geoOptions
    );

    return this.watchId;
  }

  // Clear watch
  clearWatch() {
    if (this.watchId) {
      navigator.geolocation.clearWatch(this.watchId);
      this.watchId = null;
      this.isWatching = false;
      console.log('Location watching stopped');
    }
  }

  // Get location from IP address (fallback)
  async getLocationFromIP() {
    try {
      // Using ipapi.co for IP geolocation (free tier available)
      const response = await fetch('https://ipapi.co/json/');
      
      if (!response.ok) {
        throw new Error(`IP geolocation API error: ${response.status}`);
      }
      
      const data = await response.json();
      
      if (data.error) {
        throw new Error(data.reason || 'IP geolocation failed');
      }
      
      const location = {
        latitude: data.latitude,
        longitude: data.longitude,
        accuracy: 5000, // Approximate accuracy in meters
        city: data.city,
        region: data.region,
        country: data.country_name,
        source: 'ip-geolocation',
        timestamp: new Date().toISOString()
      };
      
      this.currentPosition = location;
      return location;
    } catch (error) {
      console.warn('IP geolocation failed:', error.message);
      return { ...this.defaultLocation, source: 'default' };
    }
  }

  // Get device location with fallbacks
  async getDeviceLocation() {
    try {
      // Try GPS first
      const gpsLocation = await this.getCurrentPosition();
      
      // If we got a good GPS location, use it
      if (gpsLocation && gpsLocation.accuracy < 1000) {
        return gpsLocation;
      }
      
      // Fallback to IP geolocation
      console.log('GPS location not available, falling back to IP geolocation');
      return await this.getLocationFromIP();
    } catch (error) {
      console.warn('All location methods failed:', error.message);
      return { ...this.defaultLocation, source: 'fallback-default' };
    }
  }

  // Validate geographic coordinates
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

  // Calculate distance between two points (Haversine formula)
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

  // Convert degrees to radians
  toRadians(degrees) {
    return degrees * (Math.PI / 180);
  }

  // Check if two locations are within a certain distance
  areLocationsNear(loc1, loc2, maxDistance = 1) {
    const distance = this.calculateDistance(loc1, loc2);
    return distance <= maxDistance;
  }

  // Format location for display
  formatLocation(location) {
    if (!location) return 'Unknown location';
    
    const lat = location.latitude.toFixed(4);
    const lon = location.longitude.toFixed(4);
    const acc = location.accuracy ? `±${location.accuracy}m` : '';
    
    return `${lat}, ${lon} ${acc}`.trim();
  }

  // Get current location (cached or new)
  async getLocation(forceRefresh = false) {
    // Return cached location if available and not forcing refresh
    if (this.currentPosition && !forceRefresh) {
      return this.currentPosition;
    }
    
    // Get new location
    return await this.getDeviceLocation();
  }

  // Get status
  getStatus() {
    return {
      hasLocation: !!this.currentPosition,
      isWatching: this.isWatching,
      currentPosition: this.currentPosition,
      defaultLocation: this.defaultLocation
    };
  }
}

// Export singleton instance
const locationService = new LocationService();
export default locationService;

// Export class for potential multiple instances
export { LocationService };