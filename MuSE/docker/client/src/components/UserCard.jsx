import React from 'react';

const UserCard = ({ user, onClick }) => {
  const getInitials = (name) => {
    if (!name) return 'U';
    return name
      .split(' ')
      .map(word => word[0])
      .join('')
      .toUpperCase()
      .slice(0, 2);
  };

  const getRoleBadgeStyle = (role) => {
    switch (role?.toLowerCase()) {
      case 'admin':
        return {
          background: 'rgba(255, 68, 68, 0.3)',
          border: '1px solid rgba(255, 68, 68, 0.5)',
          color: 'rgb(241, 192, 192)'
        };
      case 'user':
        return {
          background: 'rgba(68, 168, 255, 0.3)',
          border: '1px solid rgba(68, 168, 255, 0.5)',
          color: 'rgb(183, 222, 255)'
        };
      default:
        return {
          background: 'rgba(150, 150, 150, 0.3)',
          border: '1px solid rgba(150, 150, 150, 0.5)',
          color: '#999'
        };
    }
  };

  // Handle different field names from API (user_name vs name)
  const userName = user.user_name || 'Unknown User';
  const userEmail = user.user_email || 'No email';
  const userRole = user.role || 'guest';

  return (
    <div className="user-card" onClick={onClick}>
      <div className="user-card-avatar">
        {getInitials(userName)}
      </div>
      
      <div className="user-card-info">
        <h3>{userName}</h3>
        <p>{userEmail}</p>
        <span 
          className="role-badge" 
          style={getRoleBadgeStyle(userRole)}
        >
          {userRole.toUpperCase()}
        </span>
      </div>
    </div>
  );
};

export default UserCard;