import React, { useState, useEffect } from 'react';
import { navigate } from '../hooks/useNavigate';
import api from '../data/api';
import { jwtDecode } from 'jwt-decode';

const GENRES = [
  'Pop', 'Rock', 'Hip-Hop', 'Jazz', 'Classical', 'Electronic',
  'R&B', 'Metal', 'Folk', 'Reggae', 'Soul', 'Blues', 'Punk', 'Indie'
];

const LANGUES = [
  { value: 'fr', label: 'Français' },
  { value: 'en', label: 'English' },
  { value: 'ta', label: 'தமிழ்' },
  { value: 'es', label: 'Español' },
  { value: 'de', label: 'Deutsch' },
  { value: 'it', label: 'Italiano' },
  { value: 'pt', label: 'Português' },
];

const UserProfile = () => {
  const [userData, setUserData]   = useState(null);
  const [isLoading, setIsLoading] = useState(true);
  const [activeTab, setActiveTab] = useState('info');

  // Edit mode state for each tab
  const [isEditMode, setIsEditMode] = useState(false);

  const [saving, setSaving]   = useState(false);
  const [error, setError]     = useState('');
  const [success, setSuccess] = useState('');

  // Tab: info
  const [editName, setEditName]   = useState('');
  const [editEmail, setEditEmail] = useState('');

  // Tab: password
  const [currentPwd, setCurrentPwd] = useState('');
  const [newPwd, setNewPwd]         = useState('');
  const [confirmPwd, setConfirmPwd] = useState('');
  const [showPwd, setShowPwd]       = useState(false);
  const [currentPwdError, setCurrentPwdError] = useState(false);

  // Tab: prefs
  const [editLangue, setEditLangue] = useState('fr');
  const [editGenres, setEditGenres] = useState([]);

  useEffect(() => {
    const fetchUser = async () => {
      const token = sessionStorage.getItem('token');
      if (!token) { navigate('/login'); return; }
      try {
        const res  = await api.get('/user/me');
        const user = Array.isArray(res.data) ? res.data[0] : res.data;
        setUserData(user);
        setEditName(user.user_name   || '');
        setEditEmail(user.user_email || '');
        setEditLangue(user.langue    || 'fr');
        setEditGenres(user.favorite_genre || []);
      } catch {
        try {
          const decoded = jwtDecode(token);
          const role    = sessionStorage.getItem('role');
          const fb = {
            user_name: decoded.name || 'Utilisateur',
            user_email: decoded.email || decoded.sub || '',
            role: role || decoded.role || 'user',
            user_id: decoded.id || decoded.sub,
            favorite_genre: [],
            langue: 'fr'
          };
          setUserData(fb);
          setEditName(fb.user_name);
          setEditEmail(fb.user_email);
        } catch (_) {}
      } finally { setIsLoading(false); }
    };
    fetchUser();
  }, []);

  const clearMessages = () => { 
    setError(''); 
    setSuccess(''); 
    setCurrentPwdError(false);
  };
  
  const switchTab = (tab) => { 
    setActiveTab(tab); 
    clearMessages();
    setIsEditMode(false); // Reset edit mode when switching tabs
  };

  const handleEditToggle = () => {
    if (isEditMode) {
      // Cancel edit mode - reset values to original
      setEditName(userData.user_name || '');
      setEditEmail(userData.user_email || '');
      setEditLangue(userData.langue || 'fr');
      setEditGenres(userData.favorite_genre || []);
      setCurrentPwd('');
      setNewPwd('');
      setConfirmPwd('');
      clearMessages();
    }
    setIsEditMode(!isEditMode);
  };

  const handleSaveInfo = async (e) => {
    e.preventDefault();
    setSaving(true); clearMessages();
    try {
      await api.put('/user', {
        user_id: userData.user_id,
        user_name: editName,
        user_email: editEmail,
        favorite_genre: userData.favorite_genre || [],
        langue: userData.langue || 'fr'
      });
      setUserData(p => ({ ...p, user_name: editName, user_email: editEmail }));
      setSuccess('Profil mis à jour avec succès !');
      setIsEditMode(false); // Exit edit mode after successful save
    } catch (err) {
      setError(err.response?.data?.detail || 'Erreur lors de la mise à jour.');
    } finally { setSaving(false); }
  };

  const handleSavePassword = async (e) => {
    e.preventDefault();
  
    if (!currentPwd || currentPwd.trim() === '') {
      setError('Veuillez entrer votre mot de passe actuel.');
      setCurrentPwdError(true);
      return;
    }
    
    if (currentPwd === newPwd) {
      setError('Le nouveau mot de passe doit être différent du mot de passe actuel.');
      return;
    }
    
    if (newPwd !== confirmPwd) {
      setError('Les mots de passe ne correspondent pas.');
      return;
    }
    
    if (newPwd.length < 6) {
      setError('Le mot de passe doit contenir au moins 6 caractères.');
      return;
    }
    
    setSaving(true); 
    setError('');
    setSuccess('');
    setCurrentPwdError(false);
    
    try {
      await api.put('/user/mdp', {
        email: userData.user_email, 
        current_psswd: currentPwd,
        new_psswd: newPwd
      });
      setSuccess('Mot de passe mis à jour avec succès !');
      setCurrentPwd(''); 
      setNewPwd(''); 
      setConfirmPwd('');
      setIsEditMode(false);
    } catch (err) {
      // Always set the error flag when there's any error
      setCurrentPwdError(true);
      
      //  error message
      let errorMsg = 'Erreur lors du changement de mot de passe.';
      
      if (err.response) {
        // possible error message locations
        errorMsg = err.response?.data?.detail 
          || err.response?.data?.message 
          || err.response?.data?.error
          || (err.response?.status === 401 ? 'Le mot de passe actuel est incorrect.' : errorMsg)
          || (err.response?.status === 400 ? 'Données invalides.' : errorMsg);
      }
      
      setError(errorMsg);
    } finally { 
      setSaving(false); 
    }
  };

  const handleSavePrefs = async (e) => {
    e.preventDefault();
    setSaving(true); clearMessages();
    try {
      await api.put('/user', {
        user_id: userData.user_id,
        user_name: userData.user_name,
        user_email: userData.user_email,
        favorite_genre: editGenres,
        langue: editLangue
      });
      setUserData(p => ({ ...p, favorite_genre: editGenres, langue: editLangue }));
      setSuccess('Préférences mises à jour !');
      setIsEditMode(false); // Exit edit mode after successful save
    } catch (err) {
      setError(err.response?.data?.detail || 'Erreur lors de la mise à jour.');
    } finally { setSaving(false); }
  };

  const toggleGenre = (genre) => {
    if (!isEditMode) return; // Only allow toggling in edit mode
    setEditGenres(prev =>
      prev.includes(genre) ? prev.filter(g => g !== genre) : [...prev, genre]
    );
  };

  const handleLogout = () => {
    sessionStorage.removeItem('token');
    sessionStorage.removeItem('role');
    navigate('/login');
  };

  const getInitials = (name) => {
    if (!name) return '?';
    return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
  };

  const getRoleBadgeStyle = (role) => {
    if (role === 'admin') return {
      background: 'rgba(255, 68, 68, 0.25)',
      border: '1px solid rgba(255, 68, 68, 0.5)',
      color: 'rgb(255 196 196)'
    };
    return {
      background: 'rgba(68, 168, 255, 0.25)',
      border: '1px solid rgba(68, 168, 255, 0.5)',
      color: 'rgb(150, 208, 253)'
    };
  };

  const pwStrength = newPwd.length >= 12 ? 2 : newPwd.length >= 8 ? 1 : 0;
  const pwStrengthColor = ['rgba(255,80,80,0.8)', 'rgba(255,190,60,0.8)', 'rgba(68,200,120,0.8)'][pwStrength];
  const pwStrengthLabel = ['Faible', 'Moyen', 'Fort'][pwStrength];

  if (isLoading) return (
    <div className="auth-container">
      <div className="auth-background">
        {Array.from({ length: 18 }, (_, i) => <div key={i} className={`floating-element element-${i + 1}`} />)}
      </div>
      <div className="auth-card" style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', minHeight: '300px' }}>
        <div style={{ color: 'rgba(255,255,255,0.7)', fontSize: '18px' }}>Chargement...</div>
      </div>
    </div>
  );

  const role       = userData?.role || sessionStorage.getItem('role') || 'user';
  const badgeStyle = getRoleBadgeStyle(role);

  return (
    <div className="auth-container">
      <div className="auth-background">
        {Array.from({ length: 18 }, (_, i) => <div key={i} className={`floating-element element-${i + 1}`} />)}
      </div>

      <div className="auth-card profile-card">

        {/* ── Header ── */}
        <div className="profile-card-header">
          <div className="profile-avatar">
            <span className="profile-avatar-initials">{getInitials(userData?.user_name)}</span>
          </div>
          <div className="profile-header-info">
            <div style={{ display: 'flex', alignItems: 'center', gap: '12px', flexWrap: 'wrap' }}>
              <h2 className="profile-username">{userData?.user_name || 'Utilisateur'}</h2>
              <span className="genre-tag" style={{ ...badgeStyle, fontSize: '12px', padding: '4px 12px' }}>
                {role.toUpperCase()}
              </span>
            </div>
            <p className="profile-email-display">{userData?.user_email || ''}</p>
          </div>
        </div>

        <div className="profile-divider" />

        {/* ── Tabs ── */}
        <div className="profile-tabs">
          {[
            { id: 'info',     label: 'Profil' },
            { id: 'password', label: 'Mot de passe' },
            { id: 'prefs',    label: 'Préférences' },
          ].map(t => (
            <button
              key={t.id}
              className={`profile-tab-btn ${activeTab === t.id ? 'active' : ''}`}
              onClick={() => switchTab(t.id)}
            >
              {t.label}
            </button>
          ))}
        </div>

        {/* ── Messages ── */}
        {error   && <div className="profile-message error">{error}</div>}
        {success && <div className="profile-message success">{success}</div>}

        {/* ── Edit/Cancel Button ── */}
        <div style={{ marginBottom: '20px', display: 'flex', justifyContent: 'flex-end' }}>
          <button 
            className={isEditMode ? "prev-btn" : "next-btn"}
            onClick={handleEditToggle}
            style={{ padding: '10px 24px' }}
          >
            {isEditMode ? (
              <>
                <span className="icon-arrow-left-sm" />
                Annuler
              </>
            ) : (
              <>
                Modifier
                <span className="icon-check" />
              </>
            )}
          </button>
        </div>

        {/* ════════════════════ TAB: Profil ════════════════════ */}
        {activeTab === 'info' && (
          <form onSubmit={handleSaveInfo} className="profile-edit-form">
            <div className="field-group">
              <label className="field-label">Nom d'utilisateur</label>
              <input
                type="text"
                value={editName}
                onChange={e => setEditName(e.target.value)}
                className="signup-input"
                placeholder="Votre nom"
                disabled={!isEditMode}
                autoComplete="name"
                style={{ 
                  opacity: isEditMode ? 1 : 0.6,
                  cursor: isEditMode ? 'text' : 'not-allowed'
                }}
              />
            </div>
            <div className="field-group">
              <label className="field-label">Email</label>
              <input
                type="email"
                value={editEmail}
                onChange={e => setEditEmail(e.target.value)}
                className="signup-input"
                placeholder="exemple@email.com"
                disabled={!isEditMode}
                autoComplete="email"
                style={{ 
                  opacity: isEditMode ? 1 : 0.6,
                  cursor: isEditMode ? 'text' : 'not-allowed'
                }}
              />
            </div>
            <div className="field-group">
              <label className="field-label">ID Utilisateur</label>
              <input
                type="text"
                value={`#${userData?.user_id || '—'}`}
                className="signup-input"
                disabled
                autoComplete="off"
                style={{ opacity: 0.4, cursor: 'not-allowed' }}
              />
            </div>
            {isEditMode && (
              <div className="btn-row" style={{ marginTop: '1.5rem' }}>
                <button type="submit" className="next-btn" disabled={saving}>
                  {saving ? 'Sauvegarde...' : 'Sauvegarder'}
                  {!saving && <span className="icon-check" />}
                </button>
              </div>
            )}
          </form>
        )}

        {/* ════════════════════ TAB: Mot de passe ════════════════════ */}
        {activeTab === 'password' && (
          <form onSubmit={handleSavePassword} className="profile-edit-form">
            <div className="field-group">
              <label className="field-label">Mot de passe actuel</label>
              <div className="pw-wrap">
                <input
                  type={showPwd ? 'text' : 'password'}
                  value={currentPwd}
                  onChange={e => {
                    setCurrentPwd(e.target.value);
                    if (currentPwdError) {
                      setCurrentPwdError(false);
                    }
                  }}
                  placeholder="••••••••"
                  className="pw-input"
                  required={isEditMode}
                  disabled={!isEditMode}
                  autoComplete="current-password"
                  style={{ 
                    opacity: isEditMode ? 1 : 0.6,
                    cursor: isEditMode ? 'text' : 'not-allowed',
                    borderColor: currentPwdError ? 'rgba(255,100,100,0.9)' : undefined,
                    boxShadow: currentPwdError ? '0 0 0 1px rgba(255,100,100,0.3)' : undefined
                  }}
                />
                {isEditMode && (
                  <button className="eye-btn" type="button" onClick={() => setShowPwd(p => !p)}>
                    <span className={showPwd ? 'icon-eye-off' : 'icon-eye'} />
                  </button>
                )}
              </div>
              {currentPwdError && (
                <span style={{ 
                  color: 'rgba(255,100,100,0.9)', 
                  fontSize: '12px', 
                  marginTop: '4px', 
                  display: 'block' 
                }}>
                  Le mot de passe actuel est incorrect
                </span>
              )}
            </div>

            <div className="field-group">
              <label className="field-label">Nouveau mot de passe</label>
              <div className="pw-wrap">
                <input
                  type={showPwd ? 'text' : 'password'}
                  value={newPwd}
                  onChange={e => setNewPwd(e.target.value)}
                  placeholder="••••••••"
                  className="pw-input"
                  required={isEditMode}
                  disabled={!isEditMode}
                  autoComplete="new-password"
                  style={{ 
                    opacity: isEditMode ? 1 : 0.6,
                    cursor: isEditMode ? 'text' : 'not-allowed'
                  }}
                />
              </div>
            </div>

            {newPwd && isEditMode && (
              <div className="pwd-strength-wrap">
                {[0, 1, 2].map(i => (
                  <div key={i} className="pwd-strength-bar" style={{
                    background: i <= pwStrength ? pwStrengthColor : 'rgba(255,255,255,0.1)'
                  }} />
                ))}
                <span className="pwd-strength-label" style={{ color: pwStrengthColor }}>
                  {pwStrengthLabel}
                </span>
              </div>
            )}

            <div className="field-group">
              <label className="field-label">Confirmer le nouveau mot de passe</label>
              <div className="pw-wrap">
                <input
                  type={showPwd ? 'text' : 'password'}
                  value={confirmPwd}
                  onChange={e => setConfirmPwd(e.target.value)}
                  placeholder="••••••••"
                  className="pw-input"
                  required={isEditMode}
                  disabled={!isEditMode}
                  autoComplete="new-password"
                  style={{ 
                    opacity: isEditMode ? 1 : 0.6,
                    cursor: isEditMode ? 'text' : 'not-allowed'
                  }}
                />
              </div>
              {confirmPwd && newPwd !== confirmPwd && isEditMode && (
                <span style={{ color: 'rgba(255,100,100,0.9)', fontSize: '12px', marginTop: '4px', display: 'block' }}>
                  Les mots de passe ne correspondent pas
                </span>
              )}
            </div>

            {isEditMode && (
              <div className="btn-row" style={{ marginTop: '1.5rem' }}>
                <button type="submit" className="next-btn" disabled={saving}>
                  {saving ? 'Mise à jour...' : 'Changer le mot de passe'}
                  {!saving && <span className="icon-check" />}
                </button>
              </div>
            )}
          </form>
        )}

        {/* ════════════════════ TAB: Préférences ════════════════════ */}
        {activeTab === 'prefs' && (
          <form onSubmit={handleSavePrefs} className="profile-edit-form">
            <div className="field-group">
              <label className="field-label">Langue</label>
              <select
                value={editLangue}
                onChange={e => setEditLangue(e.target.value)}
                className="step2-select"
                style={{ width: '100%', marginTop: '6px' }}
                disabled={!isEditMode}
              >
                {LANGUES.map(l => (
                  <option key={l.value} value={l.value}>{l.label}</option>
                ))}
              </select>
            </div>

            <div className="field-group">
              <label className="field-label" style={{ marginBottom: '10px', display: 'block' }}>
                Genres favoris
                <span style={{ opacity: 0.45, fontWeight: 'normal', marginLeft: '8px', fontSize: '12px' }}>
                  ({editGenres.length} sélectionné{editGenres.length !== 1 ? 's' : ''})
                </span>
              </label>
              <div className="genre-picker">
                {GENRES.map(genre => (
                  <button
                    key={genre}
                    type="button"
                    className={`genre-pick-btn ${editGenres.includes(genre) ? 'selected' : ''}`}
                    onClick={() => toggleGenre(genre)}
                    disabled={!isEditMode}
                    style={{ 
                      cursor: isEditMode ? 'pointer' : 'not-allowed',
                      opacity: isEditMode ? 1 : 0.6
                    }}
                  >
                    {genre}
                  </button>
                ))}
              </div>
            </div>

            {isEditMode && (
              <div className="btn-row" style={{ marginTop: '1.5rem' }}>
                <button type="submit" className="next-btn" disabled={saving}>
                  {saving ? 'Sauvegarde...' : 'Sauvegarder'}
                  {!saving && <span className="icon-check" />}
                </button>
              </div>
            )}
          </form>
        )}

        {/* ── Logout ── */}
        <div style={{ marginTop: '20px' }}>
          <button className="profile-logout-btn" onClick={handleLogout} style={{ width: '100%' }}>
            <span className="icon-logout" />
            Déconnexion
          </button>
        </div>

        <div className="auth-footer" style={{ marginTop: '20px' }}>
          <p>
            <button className="link-btn" onClick={() => navigate('/')}>
              ← Retour à l'accueil
            </button>
          </p>
        </div>
      </div>
    </div>
  );
};

export default UserProfile;