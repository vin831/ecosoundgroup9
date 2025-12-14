import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';

const DeviceRegistration = () => {
  const navigate = useNavigate();
  const [deviceName, setDeviceName] = useState('');
  const [deviceType, setDeviceType] = useState('sensor');
  const [location, setLocation] = useState('');
  const [registeredDevices, setRegisteredDevices] = useState([
    {
      id: 'DEV-001',
      name: 'Forest Sensor Alpha',
      type: 'sensor',
      location: 'Forest Sector 7',
      status: 'Active',
      lastSeen: new Date(Date.now() - 3600000)
    },
    {
      id: 'DEV-002',
      name: 'Mobile Unit Beta',
      type: 'mobile',
      location: 'Forest Sector 3',
      status: 'Active',
      lastSeen: new Date(Date.now() - 86400000)
    }
  ]);

  const handleSubmit = (e) => {
    e.preventDefault();
    if (deviceName && location) {
      const newDevice = {
        id: `DEV-${String(registeredDevices.length + 1).padStart(3, '0')}`,
        name: deviceName,
        type: deviceType,
        location: location,
        status: 'Active',
        lastSeen: new Date()
      };
      
      setRegisteredDevices([newDevice, ...registeredDevices]);
      setDeviceName('');
      setLocation('');
      
      alert('Device registered successfully!');
    }
  };

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Header */}
      <header className="bg-green-800 text-white shadow-lg">
        <div className="container mx-auto px-4 py-4">
          <div className="flex justify-between items-center">
            <h1 className="text-2xl font-bold">EcoSound AI Monitor</h1>
            <nav>
              <ul className="flex space-x-6">
                <li><button onClick={() => navigate('/')} className="hover:text-green-200">Dashboard</button></li>
                <li><button onClick={() => navigate('/monitoring')} className="hover:text-green-200">Monitoring</button></li>
                <li><button onClick={() => navigate('/alerts')} className="hover:text-green-200">Alerts</button></li>
                <li><button onClick={() => navigate('/devices')} className="hover:text-green-200">Devices</button></li>
              </ul>
            </nav>
          </div>
        </div>
      </header>

      {/* Main Content */}
      <main className="container mx-auto px-4 py-8">
        <div className="mb-8">
          <h1 className="text-3xl font-bold text-gray-800 mb-2">Device Registration</h1>
          <p className="text-gray-600">Register and manage monitoring devices</p>
        </div>
        
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {/* Registration Form */}
          <div className="bg-white rounded-lg shadow-md p-6">
            <h2 className="text-xl font-bold mb-4">Register New Device</h2>
            <form onSubmit={handleSubmit}>
              <div className="mb-4">
                <label className="block text-gray-700 font-semibold mb-2" htmlFor="deviceName">
                  Device Name
                </label>
                <input
                  type="text"
                  id="deviceName"
                  value={deviceName}
                  onChange={(e) => setDeviceName(e.target.value)}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                  placeholder="Enter device name"
                  required
                />
              </div>
              
              <div className="mb-4">
                <label className="block text-gray-700 font-semibold mb-2" htmlFor="deviceType">
                  Device Type
                </label>
                <select
                  id="deviceType"
                  value={deviceType}
                  onChange={(e) => setDeviceType(e.target.value)}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                >
                  <option value="sensor">Sensor Station</option>
                  <option value="mobile">Mobile Unit</option>
                  <option value="gateway">Gateway</option>
                  <option value="controller">Controller</option>
                </select>
              </div>
              
              <div className="mb-6">
                <label className="block text-gray-700 font-semibold mb-2" htmlFor="location">
                  Location
                </label>
                <input
                  type="text"
                  id="location"
                  value={location}
                  onChange={(e) => setLocation(e.target.value)}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                  placeholder="Enter device location"
                  required
                />
              </div>
              
              <button
                type="submit"
                className="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300"
              >
                Register Device
              </button>
            </form>
          </div>
          
          {/* Registered Devices */}
          <div className="bg-white rounded-lg shadow-md p-6">
            <h2 className="text-xl font-bold mb-4">Registered Devices</h2>
            <div className="space-y-4">
              {registeredDevices.map((device) => (
                <div key={device.id} className="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                  <div className="flex justify-between items-start">
                    <div>
                      <h3 className="font-bold text-lg">{device.name}</h3>
                      <div className="text-gray-600">
                        <span className="capitalize">{device.type}</span> • {device.location}
                      </div>
                    </div>
                    <span className={`px-2 py-1 rounded-full text-xs font-semibold ${
                      device.status === 'Active' 
                        ? 'bg-green-100 text-green-800' 
                        : 'bg-gray-100 text-gray-800'
                    }`}>
                      {device.status}
                    </span>
                  </div>
                  <div className="mt-3 text-sm text-gray-500">
                    ID: {device.id} • Last seen: {device.lastSeen.toLocaleDateString()}
                  </div>
                  <div className="mt-3 flex space-x-2">
                    <button className="text-sm bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-1 rounded">
                      View Details
                    </button>
                    <button className="text-sm bg-gray-100 hover:bg-gray-200 text-gray-800 px-3 py-1 rounded">
                      Edit
                    </button>
                  </div>
                </div>
              ))}
            </div>
            
            {registeredDevices.length === 0 && (
              <div className="text-center py-8 text-gray-500">
                No devices registered yet. Register your first device using the form.
              </div>
            )}
          </div>
        </div>
        
        {/* Network Information */}
        <div className="mt-8 bg-white rounded-lg shadow-md p-6">
          <h2 className="text-xl font-bold mb-4">Network Information</h2>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div className="border border-gray-200 rounded-lg p-4">
              <div className="text-3xl font-bold text-green-600">2</div>
              <div className="text-gray-600">Active Devices</div>
            </div>
            <div className="border border-gray-200 rounded-lg p-4">
              <div className="text-3xl font-bold text-blue-600">1</div>
              <div className="text-gray-600">Network Groups</div>
            </div>
            <div className="border border-gray-200 rounded-lg p-4">
              <div className="text-3xl font-bold text-purple-600">98%</div>
              <div className="text-gray-600">Network Uptime</div>
            </div>
          </div>
        </div>
      </main>
      
      {/* Footer */}
      <footer className="bg-gray-800 text-white py-6 mt-8">
        <div className="container mx-auto px-4 text-center">
          <p>EcoSound AI Monitor &copy; 2023 - Real-time Environmental Sound Detection System</p>
        </div>
      </footer>
    </div>
  );
};

export default DeviceRegistration;