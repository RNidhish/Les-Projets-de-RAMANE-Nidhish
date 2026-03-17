import React, { useState, useEffect } from 'react';
import { navigate } from '../../hooks/useNavigate';
import UsersPage from './admin/UsersPage';
import PourVousUserPage from './user/PourVousUserPage';

export default function PourVousPage({ favorites, onToggleFavorite, ...otherProps }) {
  const [userRole, setUserRole] = useState(null);

  useEffect(() => {
    const role = sessionStorage.getItem('role');

    if (!role || role === 'guest') {
      navigate('/login');
      return;
    }

    setUserRole(role);
  }, []);

  // Still waiting for role
  if (!userRole) {
    return <div className="loading-container">Chargement...</div>;
  }

  if (userRole === 'admin') {
    return <UsersPage {...otherProps} />;
  }

  if (userRole === 'user') {
    return (
      <PourVousUserPage
        favorites={favorites}
        onToggleFavorite={onToggleFavorite}
        {...otherProps}
      />
    );
  }

  return null;
}