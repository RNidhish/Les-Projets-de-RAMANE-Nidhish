import React, { useState } from 'react';
import api from '../data/api';

const UserDetail = ({ user, onBack, onUserDeleted, canDelete = true }) => {
  const [showDeleteConfirm, setShowDeleteConfirm] = useState(false);
  const [deleting, setDeleting] = useState(false);

  const handleDeleteClick = () => {
    setShowDeleteConfirm(true);
  };

  const handleConfirmDelete = async () => {
    try {
      setDeleting(true);
      console.log('Deleting user with ID:', user.user_id);
      
      await api.delete('/user', {
        data: { id: parseInt(user.user_id) }
      });
      
      console.log('User deleted successfully');
      
      if (onUserDeleted) {
        onUserDeleted(user.user_name || user.user_email);
      }
      onBack();
    } catch (error) {
      console.error('Error deleting user:', error);
      console.error('Error details:', error.response?.data);
      alert('Erreur lors de la suppression de l\'utilisateur');
    } finally {
      setDeleting(false);
      setShowDeleteConfirm(false);
    }
  };

  const handleCancelDelete = () => {
    setShowDeleteConfirm(false);
  };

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

  const userName = user.user_name || 'Unknown User';
  const userEmail = user.user_email || 'No email';
  const userRole = user.role || 'guest';
  const userId = user.user_id;
  const userLanguage = user.langue || 'Not specified';
  const favoriteGenres = Array.isArray(user.favorite_genre) ? user.favorite_genre : [];

  const hasAffinities = 
    user.af_v !== undefined && 
    user.af_i !== undefined && 
    user.af_a !== undefined && 
    user.af_d !== undefined &&
    user.af_e !== undefined && 
    user.af_s !== undefined &&
    user.af_l !== undefined &&
    user.af_t !== undefined;

  return (
    <div className="user-detail">
      <button className="back-button" onClick={onBack}>
        <span className="icon-arrow-left"></span>
      </button>

      <div className="user-detail-content">
        {/* Header Section */}
        <div className="user-detail-header">
          <div className="user-detail-avatar">
            {getInitials(userName)}
          </div>
          <div className="user-detail-info">
            <h1>{userName}</h1>
            <p className="user-email">{userEmail}</p>
            <span className="role-badge" style={getRoleBadgeStyle(userRole)}>
              {userRole.toUpperCase()}
            </span>
          </div>
        </div>

        {/* Basic Information Section */}
        <div className="user-detail-section">
          <h2>Informations de base</h2>
          <div className="info-grid">
            <div className="info-item">
              <label>ID</label>
              <p>{userId}</p>
            </div>
            <div className="info-item">
              <label>Nom</label>
              <p>{userName}</p>
            </div>
            <div className="info-item">
              <label>Email</label>
              <p>{userEmail}</p>
            </div>
            <div className="info-item">
              <label>Rôle</label>
              <p>{userRole}</p>
            </div>
            <div className="info-item">
              <label>Langue</label>
              <p>{userLanguage}</p>
            </div>
          </div>
        </div>

        {/* Musical Preferences Section */}
        {favoriteGenres.length > 0 && (
          <div className="user-detail-section">
            <h2>Genres préférés</h2>
            <div className="user-genre-list">
              {favoriteGenres.map((genre, index) => (
                <span key={index} className="user-genre-badge">
                  {genre}
                </span>
              ))}
            </div>
          </div>
        )}

        {/* Music Affinities Section */}
        {hasAffinities && (
          <div className="user-detail-section">
            <h2>Affinités musicales</h2>
            <div className="user-affinity-grid">
              <div className="user-affinity-card">
                <div className="user-affinity-top">
                  <label>Valence</label>
                  <span className="user-affinity-percent">{Math.round(user.af_v * 100)}%</span>
                </div>
                <div className="user-affinity-progress">
                  <div className="user-affinity-progress-fill" style={{ width: `${user.af_v * 100}%`, background: 'linear-gradient(90deg, #5d8cb5, #9dc5dd)' }} />
                </div>
              </div>
              <div className="user-affinity-card">
                <div className="user-affinity-top">
                  <label>Instrumentalité</label>
                  <span className="user-affinity-percent">{Math.round(user.af_i * 100)}%</span>
                </div>
                <div className="user-affinity-progress">
                  <div className="user-affinity-progress-fill" style={{ width: `${user.af_i * 100}%`, background: 'linear-gradient(90deg, #7da8c8, #b8d8e8)' }} />
                </div>
              </div>
              <div className="user-affinity-card">
                <div className="user-affinity-top">
                  <label>Acoustique</label>
                  <span className="user-affinity-percent">{Math.round(user.af_a * 100)}%</span>
                </div>
                <div className="user-affinity-progress">
                  <div className="user-affinity-progress-fill" style={{ width: `${user.af_a * 100}%`, background: 'linear-gradient(90deg, #6b9ac4, #a8c9dc)' }} />
                </div>
              </div>
              <div className="user-affinity-card">
                <div className="user-affinity-top">
                  <label>Dansabilité</label>
                  <span className="user-affinity-percent">{Math.round(user.af_d * 100)}%</span>
                </div>
                <div className="user-affinity-progress">
                  <div className="user-affinity-progress-fill" style={{ width: `${user.af_d * 100}%`, background: 'linear-gradient(90deg, #8eb5d1, #c5e0ee)' }} />
                </div>
              </div>
              <div className="user-affinity-card">
                <div className="user-affinity-top">
                  <label>Énergie</label>
                  <span className="user-affinity-percent">{Math.round(user.af_e * 100)}%</span>
                </div>
                <div className="user-affinity-progress">
                  <div className="user-affinity-progress-fill" style={{ width: `${user.af_e * 100}%`, background: 'linear-gradient(90deg, #4f7fa3, #7da8c8)' }} />
                </div>
              </div>
              <div className="user-affinity-card">
                <div className="user-affinity-top">
                  <label>Discours</label>
                  <span className="user-affinity-percent">{Math.round(user.af_s * 100)}%</span>
                </div>
                <div className="user-affinity-progress">
                  <div className="user-affinity-progress-fill" style={{ width: `${user.af_s * 100}%`, background: 'linear-gradient(90deg, #5a89b0, #92bdd9)' }} />
                </div>
              </div>
              <div className="user-affinity-card">
                <div className="user-affinity-top">
                  <label>Intensité</label>
                  <span className="user-affinity-percent">{Math.round(user.af_l * 100)}%</span>
                </div>
                <div className="user-affinity-progress">
                  <div className="user-affinity-progress-fill" style={{ width: `${user.af_l * 100}%`, background: 'linear-gradient(90deg, #446fa0, #6b9ac4)' }} />
                </div>
              </div>
              <div className="user-affinity-card">
                <div className="user-affinity-top">
                  <label>Tempo</label>
                  <span className="user-affinity-percent">{Math.round(user.af_t)} BPM</span>
                </div>
                <div className="user-affinity-progress">
                  <div className="user-affinity-progress-fill" style={{ width: `${Math.min((user.af_t / 200) * 100, 100)}%`, background: 'linear-gradient(90deg, #7099ba, #a3c7dd)' }} />
                </div>
              </div>
            </div>
          </div>
        )}

        {/* Delete button — hidden for admin users */}
        {canDelete && (
          <div className="user-detail-actions">
            <button
              className="bin-button"
              onClick={handleDeleteClick}
              disabled={deleting}
            >
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 39 7" className="bin-top">
                <line strokeWidth="4" stroke="white" y2="5" x2="39" y1="5"></line>
                <line strokeWidth="3" stroke="white" y2="1.5" x2="26.0357" y1="1.5" x1="12"></line>
              </svg>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 33 39" className="bin-bottom">
                <mask fill="white" id="path-1-inside-1_8_19">
                  <path d="M0 0H33V35C33 37.2091 31.2091 39 29 39H4C1.79086 39 0 37.2091 0 35V0Z"></path>
                </mask>
                <path mask="url(#path-1-inside-1_8_19)" fill="white" d="M0 0H33H0ZM37 35C37 39.4183 33.4183 43 29 43H4C-0.418278 43 -4 39.4183 -4 35H4H29H37ZM4 43C-0.418278 43 -4 39.4183 -4 35V0H4V35V43ZM37 0V35C37 39.4183 33.4183 43 29 43V35V0H37Z"></path>
                <path strokeWidth="4" stroke="white" d="M12 6L12 29"></path>
                <path strokeWidth="4" stroke="white" d="M21 6V29"></path>
              </svg>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 89 80" className="garbage">
                <path fill="white" d="M20.5 10.5L37.5 15.5L42.5 11.5L51.5 12.5L68.75 0L72 11.5L79.5 12.5H88.5L87 22L68.75 31.5L75.5066 25L86 26L87 35.5L77.5 48L70.5 49.5L80 50L77.5 71.5L63.5 58.5L53.5 68.5L65.5 70.5L45.5 73L35.5 79.5L28 67L16 63L12 51.5L0 48L16 25L22.5 17L20.5 10.5Z"></path>
              </svg>
            </button>
          </div>
        )}
      </div>

      {/* Delete Confirmation Modal */}
      {showDeleteConfirm && (
        <div className="modal-overlay" onClick={handleCancelDelete}>
          <div className="modal-content" onClick={(e) => e.stopPropagation()}>
            <h2>Confirmer la suppression</h2>
            <p>
              Êtes-vous sûr de vouloir supprimer le compte de{' '}
              <strong>{userName}</strong> ?
            </p>
            <p className="warning-text">Cette action est irréversible.</p>
            <div className="modal-actions">
              <button className="cancel-btn" onClick={handleCancelDelete} disabled={deleting}>
                Annuler
              </button>
              <button className="delete-btn" onClick={handleConfirmDelete} disabled={deleting}>
                {deleting ? 'Suppression...' : 'Supprimer'}
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default UserDetail;