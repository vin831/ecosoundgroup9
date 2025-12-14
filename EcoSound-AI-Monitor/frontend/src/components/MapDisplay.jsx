import React, { useEffect, useRef } from 'react';
import { MapContainer, TileLayer, Marker, Popup } from 'react-leaflet';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';

// Fix for default marker icons in React-Leaflet
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
  iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
  shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
});

const MapDisplay = ({ detections = [], currentPosition = null }) => {
  // Default center (Manila, Philippines)
  const defaultCenter = [14.5995, 120.9842];
  const defaultZoom = 13;

  // Create custom icons for different detection types
  const getDetectionIcon = (type) => {
    let color;
    switch (type) {
      case 'chainsaw':
        color = 'red';
        break;
      case 'logging_truck':
        color = 'orange';
        break;
      case 'tree_falling':
        color = 'brown';
        break;
      case 'bulldozer':
        color = 'yellow';
        break;
      default:
        color = 'blue';
    }

    return new L.Icon({
      iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${color}.png`,
      shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
      iconSize: [25, 41],
      iconAnchor: [12, 41],
      popupAnchor: [1, -34],
      shadowSize: [41, 41]
    });
  };

  // Create a custom icon for current position
  const currentPositionIcon = new L.Icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
  });

  return (
    <div className="h-96 w-full rounded-lg overflow-hidden shadow-md">
      <MapContainer 
        center={currentPosition ? [currentPosition.latitude, currentPosition.longitude] : defaultCenter} 
        zoom={defaultZoom} 
        style={{ height: '100%', width: '100%' }}
      >
        <TileLayer
          attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
          url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
        />
        
        {/* Current position marker */}
        {currentPosition && (
          <Marker 
            position={[currentPosition.latitude, currentPosition.longitude]} 
            icon={currentPositionIcon}
          >
            <Popup>
              <div className="font-bold">Current Location</div>
              <div>Accuracy: ±{currentPosition.accuracy}m</div>
              <div>Source: {currentPosition.source || 'GPS'}</div>
            </Popup>
          </Marker>
        )}
        
        {/* Detection markers */}
        {detections.map((detection, index) => {
          // Skip if no location data
          if (!detection.location) return null;
          
          const position = [detection.location.latitude, detection.location.longitude];
          const icon = getDetectionIcon(detection.sound);
          
          return (
            <Marker 
              key={index} 
              position={position} 
              icon={icon}
            >
              <Popup>
                <div className="font-bold capitalize">{detection.sound.replace('_', ' ')}</div>
                <div>Confidence: {(detection.confidence * 100).toFixed(1)}%</div>
                <div>Time: {new Date(detection.timestamp).toLocaleTimeString()}</div>
                <div>Location: {position[0].toFixed(4)}, {position[1].toFixed(4)}</div>
              </Popup>
            </Marker>
          );
        })}
      </MapContainer>
    </div>
  );
};

export default MapDisplay;