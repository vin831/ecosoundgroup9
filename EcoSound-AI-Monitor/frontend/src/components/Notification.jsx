import React, { useEffect } from 'react';

const Notification = ({ notification, onClose }) => {
  // Auto-close after 5 seconds
  useEffect(() => {
    if (notification) {
      const timer = setTimeout(() => {
        onClose();
      }, 5000);
      
      return () => clearTimeout(timer);
    }
  }, [notification, onClose]);

  if (!notification) return null;

  const getTypeStyles = (type) => {
    switch (type) {
      case 'success':
        return 'bg-green-500 text-white';
      case 'warning':
        return 'bg-yellow-500 text-white';
      case 'error':
        return 'bg-red-500 text-white';
      case 'info':
      default:
        return 'bg-blue-500 text-white';
    }
  };

  return (
    <div className="fixed top-4 right-4 z-50 animate-fade-in">
      <div className={`${getTypeStyles(notification.type)} rounded-lg shadow-lg p-4 max-w-sm`}>
        <div className="flex justify-between items-start">
          <div>
            <h4 className="font-bold">{notification.title}</h4>
            <p className="text-sm mt-1">{notification.message}</p>
            {notification.details && (
              <p className="text-xs mt-2 opacity-90">{notification.details}</p>
            )}
          </div>
          <button 
            onClick={onClose}
            className="ml-4 text-white hover:text-gray-200 focus:outline-none"
          >
            <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
              <path fillRule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clipRule="evenodd" />
            </svg>
          </button>
        </div>
        {notification.progress && (
          <div className="mt-2 w-full bg-black bg-opacity-20 rounded-full h-1.5">
            <div 
              className="bg-white h-1.5 rounded-full" 
              style={{ width: `${notification.progress}%` }}
            ></div>
          </div>
        )}
      </div>
    </div>
  );
};

export default Notification;