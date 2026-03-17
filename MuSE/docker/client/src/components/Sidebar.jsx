import React, { useState, useEffect, useRef } from 'react';
import { navigate } from '../hooks/useNavigate';
import { jwtDecode } from 'jwt-decode';

const Sidebar = () => {
  const [currentPath, setCurrentPath] = useState(window.location.pathname);
  const [userData, setUserData] = useState({ name: null, role: 'guest' });
  const [dropdownOpen, setDropdownOpen] = useState(false);
  const dropdownRef = useRef(null);

  // Listen to URL changes
  useEffect(() => {
    const handlePopState = () => setCurrentPath(window.location.pathname);
    window.addEventListener('popstate', handlePopState);
    return () => window.removeEventListener('popstate', handlePopState);
  }, []);

  // Load user from token
  useEffect(() => {
    const token = sessionStorage.getItem('token');
    const role = sessionStorage.getItem('role');

    if (token) {
      try {
        const decoded = jwtDecode(token);
        setUserData({
          name: decoded.name || 'User',
          role: role || decoded.role || 'user'
        });
      } catch (error) {
        console.error('Error decoding token:', error);
        setUserData({ name: null, role: 'guest' });
      }
    }
  }, []);

  // Close dropdown on outside click
  useEffect(() => {
    const handleClickOutside = (e) => {
      if (dropdownRef.current && !dropdownRef.current.contains(e.target)) {
        setDropdownOpen(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  const navItems = [
    { icon: 'icon-music',  label: 'Musiques', id: 'music',   path: '/music' },
    { icon: 'icon-artist', label: 'Artistes', id: 'artists', path: '/artists' },
    { icon: 'icon-album',  label: 'Albums',   id: 'albums',  path: '/albums' },
    {
      icon: 'icon-user',
      label: userData.role === 'admin' ? 'Users' : 'Pour vous',
      id: 'pourvous',
      path: '/pourvous'
    }
  ];

  const isActive = (path) => {
    if (path === '/' && currentPath === '/') return true;
    if (path !== '/' && (currentPath === path || currentPath.startsWith(path + '/'))) return true;
    return false;
  };

  const handleNavClick = (e, path) => {
    e.preventDefault();
    navigate(path);
    setCurrentPath(path);
  };

  const handleLogout = (e) => {
    e.preventDefault();
    sessionStorage.removeItem('token');
    sessionStorage.removeItem('role');
    setUserData({ name: null, role: 'guest' });
    setDropdownOpen(false);
    navigate('/login');
  };

  const isLoggedIn = !!sessionStorage.getItem('token');

  return (
    <aside className="sidebar">
      <a
        href="/"
        className="logo"
        onClick={(e) => handleNavClick(e, '/')}
        style={{ textDecoration: 'none', color: 'inherit', cursor: 'pointer' }}
      >
        <div style={{ display: 'flex', alignItems: 'center', gap: '10px', marginBottom: '5px' }}>
          <h1>MUSE</h1>
          <span className="genre-tag" style={{
            fontSize: '12px',
            padding: '4px 10px',
            background: userData.role === 'admin' ? 'rgba(255, 68, 68, 0.3)' :
                        userData.role === 'user'  ? 'rgba(68, 168, 255, 0.3)' :
                        'rgba(150, 150, 150, 0.3)',
            border: userData.role === 'admin' ? '1px solid rgba(255, 68, 68, 0.5)' :
                    userData.role === 'user'  ? '1px solid rgba(68, 168, 255, 0.5)' :
                    '1px solid rgba(150, 150, 150, 0.5)'
          }}>
            {userData.role.toUpperCase()}
          </span>
        </div>
        <p>Uprising</p>
      </a>

      <ul className="nav-menu">
        {navItems.map((item) => (
          <li key={item.id}>
            <a
              href={item.path}
              onClick={(e) => handleNavClick(e, item.path)}
              className={`nav-item ${isActive(item.path) ? 'active' : ''}`}
              style={{ cursor: 'pointer', textDecoration: 'none', display: 'flex', alignItems: 'center' }}
            >
              <span className={`nav-icon ${item.icon}`}></span>
              <span>{item.label}</span>
            </a>
          </li>
        ))}
      </ul>

      <div className="profile-section">
        {isLoggedIn ? (
          /* ── Dropdown trigger ── */
          <div className="profile-dropdown-wrap" ref={dropdownRef}>
            <button
              className={`profile-item profile-dropdown-trigger ${dropdownOpen ? 'dropdown-open' : ''}`}
              onClick={() => setDropdownOpen((prev) => !prev)}
              style={{ width: '100%', background: 'none', border: 'none', padding: '12px 16px', cursor: 'pointer' }}
            >
              <div className="sidebar-avatar">
                {(userData.name || '?')[0].toUpperCase()}
              </div>
              <div style={{ flex: 1, textAlign: 'left', minWidth: 0 }}>
                <div style={{ display: 'flex', alignItems: 'center', gap: '7px', flexWrap: 'wrap' }}>
                  <span style={{ whiteSpace: 'nowrap', overflow: 'hidden', textOverflow: 'ellipsis' }}>
                    {userData.name || 'Profile'}
                  </span>
                </div>
              </div>
              <svg
                width="14"
                height="14"
                viewBox="0 0 14 14"
                fill="none"
                style={{
                  transition: 'transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s ease',
                  transform: dropdownOpen ? 'rotate(180deg)' : 'rotate(0deg)',
                  opacity: dropdownOpen ? 0.9 : 0.45,
                  flexShrink: 0
                }}
              >
                <path
                  d="M3 5L7 9L11 5"
                  stroke="white"
                  strokeWidth="1.8"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                />
              </svg>
            </button>

            {/* Dropdown panel */}
            {dropdownOpen && (
              <div className="profile-dropdown-menu">
                <button
                  className="profile-dropdown-item"
                  onClick={(e) => {
                    e.preventDefault();
                    setDropdownOpen(false);
                    navigate('/profile');
                    setCurrentPath('/profile');
                  }}
                >
                  <span className="nav-icon icon-user" style={{ width: '18px', height: '18px' }}></span>
                  Paramètres
                </button>
                <div className="dropdown-separator" />
                <button
                  className="profile-dropdown-item logout-item"
                  onClick={handleLogout}
                >
                  <span className="nav-icon icon-logout" style={{ width: '18px', height: '18px' }}></span>
                  Déconnexion
                </button>
              </div>
            )}
          </div>
        ) : (
          /* ── Guest: simple login link ── */
          <a
            href="/login"
            onClick={(e) => handleNavClick(e, '/login')}
            className="profile-item"
            style={{ cursor: 'pointer', textDecoration: 'none' }}
          >
            <span className="nav-icon icon-user"></span>
            <span>Se connecter</span>
          </a>
        )}

        <div className="footer-links">
          <a href="/contact" onClick={(e) => handleNavClick(e, '/contact')}>Contact</a>
          <a href="http://localhost:8000/docs">API</a>
          <a href="#" onClick={(e) => e.preventDefault()}>Mentions légales</a>
        </div>
      </div>
    </aside>
  );
};

export default Sidebar;