// API Service - Handles all communication with the backend
const API_BASE_URL = '/api';

class APIService {
  constructor() {
    this.token = localStorage.getItem('ecosound_token');
  }

  // Set authentication token
  setToken(token) {
    this.token = token;
    localStorage.setItem('ecosound_token', token);
  }

  // Clear authentication token
  clearToken() {
    this.token = null;
    localStorage.removeItem('ecosound_token');
  }

  // Get default headers
  getDefaultHeaders() {
    const headers = {
      'Content-Type': 'application/json'
    };

    if (this.token) {
      headers['Authorization'] = `Bearer ${this.token}`;
    }

    return headers;
  }

  // Generic API request handler
  async request(endpoint, options = {}) {
    const url = `${API_BASE_URL}${endpoint}`;
    const config = {
      headers: this.getDefaultHeaders(),
      ...options
    };

    try {
      const response = await fetch(url, config);
      
      // Handle authentication errors
      if (response.status === 401) {
        this.clearToken();
        window.location.href = '/login';
        throw new Error('Authentication required');
      }

      // Parse JSON response
      const data = await response.json();
      
      // Throw error for unsuccessful requests
      if (!response.ok) {
        throw new Error(data.error?.message || 'API request failed');
      }

      return data;
    } catch (error) {
      console.error(`API request failed: ${endpoint}`, error);
      throw error;
    }
  }

  // Authentication API
  auth = {
    // Login user
    login: async (email, password) => {
      const response = await this.request('/auth/login', {
        method: 'POST',
        body: JSON.stringify({ email, password })
      });

      if (response.success && response.token) {
        this.setToken(response.token);
      }

      return response;
    },

    // Register new user
    register: async (userData) => {
      return await this.request('/auth/register', {
        method: 'POST',
        body: JSON.stringify(userData)
      });
    },

    // Logout user
    logout: async () => {
      try {
        await this.request('/auth/logout', {
          method: 'POST',
          body: JSON.stringify({ token: this.token })
        });
      } catch (error) {
        console.warn('Logout request failed:', error);
      } finally {
        this.clearToken();
      }
    }
  };

  // Detection API
  detection = {
    // Analyze audio data
    analyzeAudio: async (audioData) => {
      return await this.request('/detection/analyze', {
        method: 'POST',
        body: JSON.stringify({ audioData })
      });
    },

    // Get detection system status
    getStatus: async () => {
      return await this.request('/detection/status', {
        method: 'GET'
      });
    }
  };

  // Alerts API
  alerts = {
    // Get alert logs
    getAlerts: async (params = {}) => {
      const queryParams = new URLSearchParams(params).toString();
      const url = queryParams ? `/alerts?${queryParams}` : '/alerts';
      
      return await this.request(url, {
        method: 'GET'
      });
    },

    // Send manual alert
    sendAlert: async (message, location = null) => {
      const payload = { message };
      if (location) {
        payload.location = location;
      }

      return await this.request('/alerts/send', {
        method: 'POST',
        body: JSON.stringify(payload)
      });
    }
  };

  // Devices API
  devices = {
    // Get registered devices
    getDevices: async () => {
      return await this.request('/devices', {
        method: 'GET'
      });
    },

    // Register new device
    registerDevice: async (deviceData) => {
      return await this.request('/devices/register', {
        method: 'POST',
        body: JSON.stringify(deviceData)
      });
    }
  };
}

// Export singleton instance
const apiService = new APIService();
export default apiService;

// Export individual services for direct access
export const { auth, detection, alerts, devices } = apiService;