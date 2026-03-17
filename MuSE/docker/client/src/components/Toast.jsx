import React, { useState, useEffect } from 'react';

const Toast = ({ message, type, onClose }) => {
  const [isExiting, setIsExiting] = useState(false);

  useEffect(() => {
    const timer = setTimeout(() => {
      setIsExiting(true);
      setTimeout(onClose, 400); // Wait for exit animation to complete
    }, 2000);
    return () => clearTimeout(timer);
  }, [onClose]);

  return (
    <div className={`toast ${isExiting ? 'hide' : 'show'} ${type}`}>
      <div className="toast-icon">{type === 'added' ? '♥' : '✕'}</div>
      <span>{message}</span>
    </div>
  );
};

export default Toast;
