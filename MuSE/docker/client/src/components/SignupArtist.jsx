import React, { useState, useRef } from 'react';

const Radio = ({ checked, label, onChange }) => (
  <div className="radio-item" onClick={onChange}>
    <div className={`radio-circle ${checked ? 'checked' : ''}`}>
      <div className={`radio-dot ${checked ? 'checked' : ''}`} />
    </div>
    <span className="radio-label">{label}</span>
  </div>
);

const UInput = ({ type = 'text', value, onChange, placeholder }) => (
  <input
    type={type}
    value={value}
    onChange={onChange}
    placeholder={placeholder}
    className="signup-input"
  />
);

/* ARTIST SIGNUP COMPONENT */
const SignupArtist = ({ onNavigate, onSignupComplete }) => {
  const [step, setStep] = useState(1);
  const fileInputRef = useRef(null);

  /* Step 1 state - Basic Info */
  const [profileImage, setProfileImage] = useState(null);
  const [artistName, setArtistName] = useState('');
  const [artistHandle, setArtistHandle] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [website, setWebsite] = useState('');
  const [artistUrl, setArtistUrl] = useState('');
  const [genre, setGenre] = useState('');

  /* Step 2 state - Artist Details */
  const [activeYearBegin, setActiveYearBegin] = useState('');
  const [activeYearEnd, setActiveYearEnd] = useState('');
  const [bio, setBio] = useState('');
  const [wikipediaPage, setWikipediaPage] = useState('');
  const [longitude, setLongitude] = useState('');
  const [latitude, setLatitude] = useState('');
  const [verifiedArtist, setVerifiedArtist] = useState(null);
  const [independentArtist, setIndependentArtist] = useState(null);
  const [hasLabel, setHasLabel] = useState(null);

  /* Image upload handler */
  const handleImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onloadend = () => setProfileImage(reader.result);
      reader.readAsDataURL(file);
    }
  };

  /* Stepper (matching Signup exactly) */
  const renderStepper = () => (
    <div className="stepper-wrap">
      {/* pills */}
      <div className="pill-row">
        <div className={`pill ${step === 1 ? 'active' : ''}`}>Informations</div>
        <div className={`pill ${step === 2 ? 'active' : ''}`}>Détails</div>
      </div>

      {/* circles + connector */}
      <div className="circle-row">
        <div className={`stepper-circle ${step >= 1 ? 'filled' : ''}`}>
          <div className={`stepper-dot ${step >= 1 ? 'filled' : ''}`} />
        </div>

        <div className="connector">
          <div className={`connector-fill ${step >= 2 ? 'filled' : ''}`} />
        </div>

        <div className={`stepper-circle ${step >= 2 ? 'filled' : ''}`}>
          <div className={`stepper-dot ${step >= 2 ? 'filled' : ''}`} />
        </div>
      </div>
    </div>
  );

  /* Step 1 - Basic Info */
  const renderStep1 = () => (
    <div>
      {/* profile photo + two-col fields */}
      <div className="form-body-row">
        {/* Profile photo box */}
        <div className="profile-box" onClick={() => fileInputRef.current.click()}>
          <input
            type="file"
            accept="image/*"
            ref={fileInputRef}
            onChange={handleImageChange}
            style={{ display: 'none' }}
          />
          {profileImage ? (
            <img src={profileImage} alt="Profile" />
          ) : (
            <span className="icon-camera" />
          )}
        </div>

        {/* Two-column grid */}
        <div style={{ flex: 1 }}>
          <div className="two-col">
            {/* Artist Name */}
            <div className="field-group">
              <label className="field-label">Nom d'artiste</label>
              <UInput 
                value={artistName} 
                onChange={(e) => setArtistName(e.target.value)} 
                placeholder="Nom d'artiste" 
              />
            </div>

            {/* Password */}
            <div className="field-group">
              <label className="field-label">Password</label>
              <div className="pw-wrap">
                <input
                  type={showPassword ? 'text' : 'password'}
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="••••••••"
                  className="pw-input"
                />
                <button className="eye-btn" type="button" onClick={() => setShowPassword(!showPassword)}>
                  <span className={showPassword ? 'icon-eye-off' : 'icon-eye'} />
                </button>
              </div>
            </div>

            {/* Artist Handle */}
            <div className="field-group">
              <label className="field-label">Handle / Pseudo</label>
              <UInput 
                value={artistHandle} 
                onChange={(e) => setArtistHandle(e.target.value)} 
                placeholder="@artisthandle" 
              />
            </div>

            {/* Artist URL */}
            <div className="field-group">
              <label className="field-label">URL profil artiste</label>
              <UInput 
                value={artistUrl} 
                onChange={(e) => setArtistUrl(e.target.value)} 
                placeholder="https://profil.com/artiste" 
              />
            </div>

            {/* Email */}
            <div className="field-group">
              <label className="field-label">Email</label>
              <UInput 
                type="email" 
                value={email} 
                onChange={(e) => setEmail(e.target.value)} 
                placeholder="exemple@email.com" 
              />
            </div>

            {/* Website */}
            <div className="field-group">
              <label className="field-label">Site web</label>
              <UInput 
                value={website} 
                onChange={(e) => setWebsite(e.target.value)} 
                placeholder="https://monsite.com" 
              />
            </div>
          </div>
        </div>
      </div>

      {/* Genre radios - full width below */}
      <div className="status-wrap">
        <label className="field-label">Genre musical principal</label>
        <div className="status-radios">
          {['Pop', 'Rock', 'Hip-Hop', 'Jazz', 'Électro', 'Classique', 'Autres'].map((opt) => (
            <Radio 
              key={opt} 
              checked={genre === opt} 
              label={opt} 
              onChange={() => setGenre(opt)} 
            />
          ))}
        </div>
      </div>

      {/* Suivant button → goes to step 2 */}
      <div className="btn-row">
        <button className="next-btn" onClick={() => setStep(2)}>
          Suivant <span className="icon-arrow-right" />
        </button>
      </div>
    </div>
  );

  /* Step 2 - Artist Details */
  const renderStep2 = () => {
    /* Input fields questions */
    const inputs = [
      {
        label: 'Année de début d\'activité',
        value: activeYearBegin,
        set: setActiveYearBegin,
        placeholder: '2020',
        type: 'number'
      },
      {
        label: 'Année de fin d\'activité (optionnel)',
        value: activeYearEnd,
        set: setActiveYearEnd,
        placeholder: 'Laisser vide si actif',
        type: 'number'
      },
      {
        label: 'Page Wikipedia (optionnel)',
        value: wikipediaPage,
        set: setWikipediaPage,
        placeholder: 'https://fr.wikipedia.org/wiki/...',
        type: 'text'
      },
      {
        label: 'Longitude (optionnel)',
        value: longitude,
        set: setLongitude,
        placeholder: '2.3522',
        type: 'number'
      },
      {
        label: 'Latitude (optionnel)',
        value: latitude,
        set: setLatitude,
        placeholder: '48.8566',
        type: 'number'
      }
    ];

    /* yes/no radio questions */
    const radios = [
      { 
        label: 'Êtes-vous un artiste vérifié ?', 
        value: verifiedArtist, 
        set: setVerifiedArtist 
      },
      { 
        label: 'Êtes-vous un artiste indépendant ?', 
        value: independentArtist, 
        set: setIndependentArtist 
      },
      { 
        label: 'Avez-vous un label de musique ?', 
        value: hasLabel, 
        set: setHasLabel 
      }
    ];

    return (
      <div>
        {/* Input fields (inline row layout) */}
        {inputs.map((q, i) => (
          <div key={i} className="step2-row">
            <label className="step2-label">{q.label}</label>
            <input
              type={q.type}
              className="step2-select-artist"
              style={{ 
                backgroundImage: 'none',
                padding: '10px 14px',
                cursor: 'text'
              }}
              value={q.value}
              onChange={(e) => q.set(e.target.value)}
              placeholder={q.placeholder}
              step={q.type === 'number' ? 'any' : undefined}
            />
          </div>
        ))}

        {/* Bio textarea - full width */}
        <div style={{ marginBottom: '18px', marginTop: '8px' }}>
          <label className="step2-label block">Biographie</label>
          <textarea
            style={{
              width: '100%',
              background: 'rgba(255, 255, 255, 0.18)',
              border: '2px solid rgba(255, 255, 255, 0.1)',
              borderRadius: '10px',
              padding: '12px 14px',
              color: 'white',
              fontSize: '15px',
              fontFamily: 'sf-regular, sans-serif',
              outline: 'none',
              resize: 'vertical',
              minHeight: '100px',
              transition: 'border-color 0.3s ease',
              marginTop: '8px'
            }}
            value={bio}
            onChange={(e) => setBio(e.target.value)}
            placeholder="Parlez-nous de votre parcours artistique, vos influences, vos réalisations..."
            onFocus={(e) => e.target.style.borderColor = 'rgb(196, 196, 196)'}
            onBlur={(e) => e.target.style.borderColor = 'rgb(255, 255, 255)'}
          />
        </div>

        {/* Yes/No radios (inline row: label left, Oui/Non right) */}
        {radios.map((q, i) => (
          <div key={i} className="step2-row">
            <label className="step2-label wide">{q.label}</label>
            <div className="step2-radio-group">
              {['Oui', 'Non'].map((opt) => (
                <Radio 
                  key={opt} 
                  checked={q.value === opt} 
                  label={opt} 
                  onChange={() => q.set(opt)} 
                />
              ))}
            </div>
          </div>
        ))}

        {/* Précédent + Terminé buttons */}
        <div className="btn-row">
          {/* Back button → step 1 */}
          <button className="prev-btn" onClick={() => setStep(1)}>
            <span className="icon-arrow-left-sm" /> Précédent
          </button>

          {/* Finish button */}
          <button className="next-btn" onClick={onSignupComplete}>
            Terminé <span className="icon-check" />
          </button>
        </div>
      </div>
    );
  };

  /* Main render */
  return (
    <div className="auth-container">
      {/* Animated floating background bubbles */}
      <div className="auth-background">
        {Array.from({ length: 18 }, (_, i) => (
          <div key={i} className={`floating-element element-${i + 1}`} />
        ))}
      </div>

      {/* Glass card */}
      <div className="auth-card signup-card">
        {/* Title */}
        <div style={{ marginBottom: '24px' }}>
          <h2 style={{ color: 'white', fontFamily: 'sf-bold, sans-serif', fontSize: '32px', fontWeight: '600' }}>
            Inscription Artiste
          </h2>
        </div>

        {/* Step indicator pills + circles */}
        {renderStepper()}

        {/* Current step content */}
        {step === 1 ? renderStep1() : renderStep2()}

        {/* Footer link */}
        <div className="auth-footer" style={{ marginTop: '28px' }}>
          <p>
            Déjà un compte ?{' '}
            <button className="link-btn" onClick={() => onNavigate('login')}>Se connecter</button>
          </p>
        </div>
      </div>
    </div>
  );
};

export default SignupArtist;