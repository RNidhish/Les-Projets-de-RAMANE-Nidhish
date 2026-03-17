import React, { useState } from 'react';
import { navigate } from '../hooks/useNavigate';
import { login } from '../data/auth';

const Login = () => {
  const [formData, setFormData] = useState({
    email: '',
    password: ''
  });

  const [showPassword, setShowPassword] = useState(false);
  const [isLoading, setIsLoading] = useState(false);
  const [showAccountTypeModal, setShowAccountTypeModal] = useState(false);
  const [error, setError] = useState('');

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleLogin = async (e) => {
    e.preventDefault();
    setIsLoading(true);
    setError('');

    try {
      const data = await login(formData.email, formData.password);
      console.log('Login success:', data);

      // ✅ Redirect to HOME
      navigate('/');
    } catch (err) {
      const errorMessage =
        err.response?.data?.detail ||
        'Erreur de connexion. Vérifiez vos identifiants.';
      setError(errorMessage);
    } finally {
      setIsLoading(false);
    }
  };

  const handleCreateAccountClick = () => {
    console.log("hop");
    navigate('/signup');
  };

  const handleAccountTypeSelect = (type) => {
    setShowAccountTypeModal(false);
    if (type === 'user') navigate('/signup');
    if (type === 'artist') navigate('/signupArtist');
  };

  return (
    <div className="auth-container">
      {/* Background */}
      <div className="auth-background">
        {[...Array(18)].map((_, i) => (
          <div key={i} className={`floating-element element-${i + 1}`} />
        ))}
      </div>

      <div className="auth-card login-card">
        {/* ✅ Clickable Logo */}
        <a 
          href="/" 
          className="auth-logo" 
          aria-label="Go to home"
          onClick={(e) => {
            e.preventDefault();
            navigate('/');
          }}
          style={{ cursor: 'pointer', textDecoration: 'none', color: 'inherit' }}
        >
          <h1>MUSE</h1>
          <p>Uprising</p>
        </a>

        <div className="auth-header">
          <h2>Bienvenue</h2>
          <p>Connectez-vous à votre compte</p>
        </div>

        {/* Error */}
        {error && (
          <div
            className="error-message"
            style={{
              background: '#fee',
              border: '1px solid #fcc',
              color: '#c33',
              padding: '12px',
              borderRadius: '8px',
              marginBottom: '16px',
              fontSize: '14px'
            }}
          >
            {error}
          </div>
        )}

        {/* Form */}
        <form className="auth-form" onSubmit={handleLogin}>
          {/* Email */}
          <div className="form-group">
            <label htmlFor="email">Email</label>
            <div className="input-wrapper">
              <input
                type="email"
                id="email"
                name="email"
                autoComplete="username email"
                value={formData.email}
                onChange={handleChange}
                placeholder="exemple@email.com"
                required
              />
              <span className="input-icon icon-mail" />
            </div>
          </div>

          {/* Password */}
          <div className="form-group">
            <label htmlFor="password">Mot de passe</label>
            <div className="input-wrapper">
              <input
                type={showPassword ? 'text' : 'password'}
                id="password"
                name="password"
                autoComplete="current-password"
                value={formData.password}
                onChange={handleChange}
                placeholder="********"
                required
              />
              <button
                type="button"
                className="input-icon-btn"
                onClick={() => setShowPassword(!showPassword)}
                aria-label={
                  showPassword
                    ? 'Masquer le mot de passe'
                    : 'Afficher le mot de passe'
                }
              >
                <span className={showPassword ? 'icon-eye-off' : 'icon-eye'} />
              </button>
            </div>
          </div>

          {/* Submit */}
          <button type="submit" className="auth-btn" disabled={isLoading}>
            {isLoading ? <span className="btn-loader" /> : 'Se connecter'}
          </button>
        </form>

        <div className="auth-divider">
          <span>ou</span>
        </div>

        <div className="auth-footer">
          <p>
            Vous n&apos;avez pas de compte ?{' '}
            <button
              className="link-btn"
              onClick={handleCreateAccountClick}
              type="button"
            >
              Créer un compte
            </button>
          </p>
        </div>
      </div>

      {/* Account Type Modal */}
      {showAccountTypeModal && (
        <div
          className="modal-overlay"
          onClick={() => setShowAccountTypeModal(false)}
        >
          <div
            className="modal-card"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="modal-header">
              <h3>Quel type de compte souhaitez-vous créer ?</h3>
              <button
                className="modal-close"
                onClick={() => setShowAccountTypeModal(false)}
                type="button"
              >
                ✕
              </button>
            </div>

            <div className="account-type-options">
              <button
                className="account-type-card"
                onClick={() => handleAccountTypeSelect('user')}
                type="button"
              >
                <div className="account-type-icon">🎧</div>
                <h4>Utilisateur</h4>
                <p>Découvrez et écoutez de la musique</p>
              </button>

              <button
                className="account-type-card"
                onClick={() => handleAccountTypeSelect('artist')}
                type="button"
              >
                <div className="account-type-icon">🎵</div>
                <h4>Artiste</h4>
                <p>Partagez votre musique avec le monde</p>
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default Login;