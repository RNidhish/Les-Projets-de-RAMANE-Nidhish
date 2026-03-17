import React, { useState, useEffect } from 'react';
import { useParams, navigate } from '../../../hooks/useNavigate';
import api from '../../../data/api';
import UserDetail from '../../../components/UserDetail';

export default function UserDetailPage({ favorites, onToggleFavorite }) {
  const { id } = useParams();
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);
  const [userRole, setUserRole] = useState(null);

  useEffect(() => {
    const role = sessionStorage.getItem('role');
    setUserRole(role);

    if (role !== 'admin') {
      navigate('/');
      return;
    }

    fetchUserDetail();
  }, [id]);

  const fetchUserDetail = async () => {
    try {
      setLoading(true);
      const response = await api.get(`/user/${id}`);

      console.log('API Response:', response.data);

      let userData;
      if (Array.isArray(response.data)) {
        userData = response.data[0];
        console.log('Extracted user from array:', userData);
      } else {
        userData = response.data;
      }

      console.log('Final user data:', userData);
      setUser(userData);
    } catch (error) {
      console.error('Error fetching user detail:', error);
      setUser(null);
    } finally {
      setLoading(false);
    }
  };

  const handleUserDeleted = (userName) => {
    console.log(`User ${userName} deleted successfully`);
  };

  if (userRole !== 'admin') {
    return null;
  }

  if (loading) {
    return <div className="loading-container">Chargement...</div>;
  }

  if (!user) {
    return (
      <div className="error-container">
        <p>Utilisateur non trouvé</p>
        <button className="error-btn" onClick={() => navigate('/pourvous')}>
          Retour aux utilisateurs
        </button>
      </div>
    );
  }

  // Hide delete button if the viewed user is an admin
  const canDelete = user.role !== 'admin';

  return (
    <UserDetail
      user={user}
      onBack={() => navigate('/pourvous')}
      onUserDeleted={handleUserDeleted}
      canDelete={canDelete}
    />
  );
}