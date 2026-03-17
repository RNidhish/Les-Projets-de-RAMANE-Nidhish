import React, { useState, useEffect } from 'react';
import '../signup.css';
import { register, getRegisterInfo } from '../data/register';
// Attention : si c'est un hook, on l'appelle dans le composant
import { useNavigate } from 'react-router-dom'; 

/* --- FONCTION UTILITAIRE (Hors du composant) --- */
const getLanguageName = (code) => {
  if (!code) return "";
  try {
    // Utilisation de l'API native du navigateur
    const languageNames = new Intl.DisplayNames(['fr'], { type: 'language' });
    const name = languageNames.of(code);
    return name.charAt(0).toUpperCase() + name.slice(1);
  } catch (e) {
    return code.toUpperCase(); // Fallback : affiche "EN", "FR" si erreur
  }
};

/* --- SOUS-COMPOSANTS UI --- */
const AudioSlider = ({ label, name, value, onChange, min = 0, max = 1, step = 0.01 }) => (
  <div className="slider-container" style={{ marginBottom: '15px' }}>
    <div style={{ display: 'flex', justifyContent: 'space-between', color: '#fff', fontSize: '0.9rem' }}>
      <label>{label}</label>
      <span style={{ color: 'var(--accent-light)', fontWeight: 'bold' }}>{value}</span>
    </div>
    <input
      type="range"
      min={min}
      max={max}
      step={step}
      value={value}
      onChange={(e) => onChange(name, parseFloat(e.target.value))}
      className="custom-range"
    />
  </div>
);

const UInput = ({ type = 'text', value, onChange, placeholder, required }) => (
  <input
    type={type}
    value={value}
    onChange={onChange}
    placeholder={placeholder}
    className="signup-input"
    required={required}
  />
);

/* --- COMPOSANT PRINCIPAL --- */
const Signup = ({ onNavigate }) => {
  // Si tu utilises react-router-dom, utilise useNavigate() ici :
  // const navigate = useNavigate(); 
  
  const [step, setStep] = useState(1);
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState('');

  const [options, setOptions] = useState({ genres: [], langues: [] });

  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);

  const [selectedGenres, setSelectedGenres] = useState([]);
  const [selectedLangue, setSelectedLangue] = useState('en');
  const [audioFeatures, setAudioFeatures] = useState({
    accousticness: 0.5,
    danceability: 0.5,
    energy: 0.5,
    instrumentalness: 0.1,
    liveness: 0.1,
    speechiness: 0.1,
    tempo: 120,
    valence: 0.5
  });

  useEffect(() => {
    const loadOptions = async () => {
      try {
        const data = await getRegisterInfo();
        setOptions(data);
        if (data.langues && data.langues.length > 0) {
          setSelectedLangue(data.langues[0]);
        }
      } catch (err) {
        console.error("Erreur chargement options", err);
      }
    };
    loadOptions();
  }, []);

  const passwordCriteria = {
    length: password.length >= 12,
    upper: /[A-Z]/.test(password),
    number: /[0-9]/.test(password),
    special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
  };

  const isPasswordValid = Object.values(passwordCriteria).every(Boolean);

  const handleNextStep = (e) => {
    e.preventDefault();
    if (!isPasswordValid) {
      setError("Le mot de passe est trop faible.");
      return;
    }
    if (password !== confirmPassword) {
      setError("Les mots de passe ne correspondent pas.");
      return;
    }
    setError('');
    setStep(2);
  };

  const toggleGenre = (genre) => {
    setSelectedGenres(prev =>
      prev.includes(genre) ? prev.filter(g => g !== genre) : [...prev, genre]
    );
  };

  const handleAudioChange = (name, value) => {
    setAudioFeatures(prev => ({ ...prev, [name]: value }));
  };

  const handleFinalSubmit = async () => {
    setIsLoading(true);
    setError('');

    const payload = {
      email,
      pwd: password,
      fv: selectedGenres,
      audio_feature_accousticness: audioFeatures.accousticness,
      audio_feature_danceability: audioFeatures.danceability,
      audio_feature_energy: audioFeatures.energy,
      audio_feature_instrumentalness: audioFeatures.instrumentalness,
      audio_feature_liveness: audioFeatures.liveness,
      audio_feature_speechiness: audioFeatures.speechiness,
      audio_feature_tempo: parseInt(audioFeatures.tempo),
      audio_feature_valence: audioFeatures.valence,
      langue: selectedLangue
    };

    try {
      await register(payload);
      // Utilisation de la prop de navigation passée par ton App.js
      onNavigate('login'); 
    } catch (err) {
      if (err.response && err.response.status === 400) {
        setError(err.response.data.detail || "Email déjà utilisé");
        setStep(1); 
      } else {
        setError("Erreur serveur. Réessayez.");
      }
    } finally {
      setIsLoading(false);
    }
  };

  const renderStep1 = () => (
    <form onSubmit={handleNextStep}>
      <div className="form-body-column">
        {error && <div className="error-message">{error}</div>}
        
        <div className="field-group">
          <label className="field-label">Email</label>
          <UInput type="email" value={email} onChange={(e) => setEmail(e.target.value)} placeholder="votre@email.com" required />
        </div>

        <div className="field-group">
          <label className="field-label">Mot de passe</label>
          <div className="pw-wrap" style={{ position: 'relative', display: 'flex', alignItems: 'center' }}>
            <input
              type={showPassword ? 'text' : 'password'} // Utilise showPassword
              value={password} // Utilise password
              onChange={e => setPassword(e.target.value)} // Utilise setPassword
              placeholder="••••••••"
              className="pw-input"
              required
              autoComplete="new-password"
              style={{ width: '100%' }}
            />
            
            <button 
              className="eye-btn" 
              type="button" 
              onClick={() => setShowPassword(!showPassword)} // Utilise setShowPassword
              style={{
                position: 'absolute',
                right: '10px',
                background: 'none',
                border: 'none',
                cursor: 'pointer',
                display: 'flex',
                alignItems: 'center',
                padding: '5px'
              }}
            >
              {showPassword ? (
                /* Icône Œil barré */
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent-light)" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                  <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                  <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
              ) : (
                /* Icône Œil */
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent-light)" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
              )}
            </button>
          </div>

          <div className="password-checklist">
            <p className={passwordCriteria.length ? 'valid' : ''}>• 12 caractères</p>
            <p className={passwordCriteria.upper ? 'valid' : ''}>• 1 majuscule</p>
            <p className={passwordCriteria.number ? 'valid' : ''}>• 1 chiffre</p>
            <p className={passwordCriteria.special ? 'valid' : ''}>• 1 spécial</p>
          </div>
        </div>

        <div className="field-group">
          <label className="field-label">Confirmer</label>
          <input
            type={showPassword ? 'text' : 'password'}
            value={confirmPassword}
            onChange={(e) => setConfirmPassword(e.target.value)}
            className="pw-input"
            required
          />
        </div>
      </div>
      <div className="btn-row">
        <button className="next-btn" type="submit" disabled={!isPasswordValid}>Suivant</button>
      </div>
    </form>
  );

  const renderStep2 = () => (
    <div className="form-body-column">
      <h3 className="section-title">Genres favoris</h3>
      <div className="genres-grid">
        {options.genres.map(genre => (
          <button
            key={genre}
            type="button"
            onClick={() => toggleGenre(genre)}
            className={`genre-chip ${selectedGenres.includes(genre) ? 'active' : ''}`}
          >
            {genre}
          </button>
        ))}
      </div>

      <h3 className="section-title">Préférences audio</h3>
      <AudioSlider label="Acoustique" name="accousticness" value={audioFeatures.accousticness} onChange={handleAudioChange} />
      <AudioSlider label="Dansabilité" name="danceability" value={audioFeatures.danceability} onChange={handleAudioChange} />
      <AudioSlider label="Énergie" name="energy" value={audioFeatures.energy} onChange={handleAudioChange} />
      <AudioSlider label="Instrumentalité" name="instrumentalness" value={audioFeatures.instrumentalness} onChange={handleAudioChange} />
      <AudioSlider label="Présence de public" name="liveness" value={audioFeatures.liveness} onChange={handleAudioChange} />
      <AudioSlider label="Présence de parole" name="speechiness" value={audioFeatures.speechiness} onChange={handleAudioChange} />
      <AudioSlider label="Positivité (Valence)" name="valence" value={audioFeatures.valence} onChange={handleAudioChange} />
      
      <div className="field-group">
        <label className="field-label">Tempo (BPM)</label>
        <UInput type="number" value={audioFeatures.tempo} onChange={(e) => handleAudioChange('tempo', e.target.value)} />
      </div>

      <h3 className="section-title">Langue préférée</h3>
      <select className="step2-select" value={selectedLangue} onChange={(e) => setSelectedLangue(e.target.value)}>
        {options.langues && options.langues.map(l => (
          <option key={l} value={l}>
            {getLanguageName(l)}
          </option>
        ))}
      </select>

      <div className="btn-row">
        <button className="prev-btn" onClick={() => setStep(1)}>Retour</button>
        <button className="next-btn" onClick={handleFinalSubmit} disabled={isLoading}>
          {isLoading ? 'Création...' : 'Terminer'}
        </button>
      </div>
    </div>
  );

  return (
    <div className="auth-container">
      {/* Background */}
      <div className="auth-background">
        {[...Array(18)].map((_, i) => (
          <div key={i} className={`floating-element element-${i + 1}`} />
        ))}
      </div>

      <div className="auth-card">
        <h2 style={{ color: 'white', marginBottom: '20px' }}>Inscription</h2>
        {step === 1 ? renderStep1() : renderStep2()}
      </div>
    </div>
  );
};

export default Signup;