import React, { useState } from 'react';
import { navigate } from '../hooks/useNavigate';

// Role badge definitions
const ROLE_STYLES = {
  'UI/UX':     { bg: 'rgba(255, 100, 160, 0.25)', border: '1px solid rgba(255, 100, 160, 0.5)', color: 'rgb(255, 175, 210)' },
  'Design':    { bg: 'rgba(255, 160, 60, 0.25)',  border: '1px solid rgba(255, 160, 60, 0.5)',  color: 'rgb(255, 210, 140)' },
  'Frontend':  { bg: 'rgba(160, 100, 255, 0.25)', border: '1px solid rgba(160, 100, 255, 0.5)', color: 'rgb(210, 170, 255)' },
  'Backend':   { bg: 'rgba(68, 168, 255, 0.25)',  border: '1px solid rgba(68, 168, 255, 0.5)',  color: 'rgb(150, 208, 253)' },
  'API':       { bg: 'rgba(68, 200, 120, 0.25)',  border: '1px solid rgba(68, 200, 120, 0.5)',  color: 'rgb(140, 230, 180)' },
  'BDD':       { bg: 'rgba(255, 210, 50, 0.25)',  border: '1px solid rgba(255, 210, 50, 0.5)',  color: 'rgb(255, 230, 130)' },
};

const TEAM_MEMBERS = [
  {
    initials: 'NR',
    name: 'Nidhish Ramane',
    email: 'nidhish.ramane@etudiant.univ-rennes.fr',
    roles: ['UI/UX', 'Design', 'Frontend', 'Backend', 'API', 'BDD'],
  },
  {
    initials: 'NP',
    name: 'Noa Pommereul',
    email: 'noa.pommereul@etudiant.univ-rennes.fr',
    roles: ['Backend', 'API', 'BDD'],
  },
  {
    initials: 'BM',
    name: 'Baptiste Mabit',
    email: 'baptiste.mabit@etudiant.univ-rennes.fr',
    roles: ['Backend', 'API', 'BDD'],
  },
  {
    initials: 'GF',
    name: 'Gabriel Froc',
    email: 'gabriel.froc@etudiant.univ-rennes.fr',
    roles: ['Frontend', 'Backend', 'API', 'BDD'],
  },
  {
    initials: 'PG',
    name: 'Paul-Élouan Guyard-Lecerf',
    email: 'paul-elouan.guyard-lecerf@etudiant.univ-rennes.fr',
    roles: ['Frontend', 'Backend', 'API', 'BDD'],
  },
];

const RoleBadge = ({ role }) => {
  const s = ROLE_STYLES[role] || ROLE_STYLES['Backend'];
  return (
    <span
      className="genre-tag"
      style={{
        fontSize: '10px',
        padding: '2px 8px',
        background: s.bg,
        border: s.border,
        color: s.color,
        whiteSpace: 'nowrap',
      }}
    >
      {role}
    </span>
  );
};

const Contact = () => {
  const [copied, setCopied] = useState(null);

  const handleCopy = (email, name) => {
    navigator.clipboard.writeText(email).then(() => {
      setCopied(name);
      setTimeout(() => setCopied(null), 2000);
    });
  };

  return (
    <div className="auth-container">
      <div className="auth-background">
        {Array.from({ length: 18 }, (_, i) => (
          <div key={i} className={`floating-element element-${i + 1}`} />
        ))}
      </div>

      <div className="auth-card profile-card" style={{ maxWidth: '700px', width: '100%' }}>

        {/* ── Header ── */}
        <div className="profile-card-header">
          <div
            className="profile-avatar"
            style={{
              background: 'linear-gradient(135deg, rgba(125,168,200,0.5) 0%, rgba(68,111,160,0.6) 100%)',
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'center',
            }}
          >
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none"
              stroke="rgba(255,255,255,0.9)" strokeWidth="1.6"
              strokeLinecap="round" strokeLinejoin="round">
              <rect x="2" y="4" width="20" height="16" rx="3" />
              <polyline points="2,4 12,13 22,4" />
            </svg>
          </div>
          <div className="profile-header-info">
            <div style={{ display: 'flex', alignItems: 'center', gap: '12px', flexWrap: 'wrap' }}>
              <h2 className="profile-username">Contact</h2>
              <span className="genre-tag" style={{
                fontSize: '12px', padding: '4px 12px',
                background: 'rgba(125,168,200,0.25)',
                border: '1px solid rgba(125,168,200,0.5)',
                color: 'rgb(180,220,248)',
              }}>
                ÉQUIPE
              </span>
            </div>
            <p className="profile-email-display">
              IUT DE LANNION - Projet MUSE Uprising
            </p>
          </div>
        </div>

        <div className="profile-divider" />

        {/* ── Intro ── */}
        <p style={{ color: 'rgba(255,255,255,0.65)', fontSize: '14px', lineHeight: '1.7', marginBottom: '24px' }}>
          Une question, un bug ou une suggestion&nbsp;? Contactez directement le membre
          de l'équipe concerné. Cliquez sur une adresse e-mail pour la copier.
        </p>

        {/* ── Team cards ── */}
        <div style={{ display: 'flex', flexDirection: 'column', gap: '12px' }}>
          {TEAM_MEMBERS.map((member) => (
            <div
              key={member.name}
              className="info-item"
              style={{
                display: 'flex',
                alignItems: 'flex-start',
                gap: '16px',
                padding: '16px 20px',
                transition: 'transform 0.2s ease',
                cursor: 'default',
              }}
              onMouseEnter={(e) => (e.currentTarget.style.transform = 'translateY(-2px)')}
              onMouseLeave={(e) => (e.currentTarget.style.transform = 'translateY(0)')}
            >
              {/* Avatar */}
              <div style={{
                width: '46px', height: '46px', minWidth: '46px',
                fontSize: '15px', fontFamily: '"sf-bold", sans-serif',
                background: 'rgba(125,168,200,0.2)',
                border: '1px solid rgba(255,255,255,0.12)',
                display: 'flex', alignItems: 'center', justifyContent: 'center',
                borderRadius: '50%', color: 'white', marginTop: '2px',
              }}>
                {member.initials}
              </div>

              {/* Info */}
              <div style={{ flex: 1, minWidth: 0 }}>
                {/* Name */}
                <span style={{
                  color: 'white', fontFamily: '"sf-medium", sans-serif',
                  fontSize: '15px', fontWeight: 600, display: 'block', marginBottom: '7px',
                }}>
                  {member.name}
                </span>

                {/* Role badges */}
                <div style={{ display: 'flex', flexWrap: 'wrap', gap: '5px', marginBottom: '8px' }}>
                  {member.roles.map((r) => <RoleBadge key={r} role={r} />)}
                </div>

                {/* Description */}
                <p style={{ color: 'rgba(255,255,255,0.5)', fontSize: '12px', marginBottom: '8px' }}>
                  {member.description}
                </p>

                {/* Email — click to copy */}
                <button
                  onClick={() => handleCopy(member.email, member.name)}
                  style={{
                    background: 'none', border: 'none', padding: 0, cursor: 'pointer',
                    display: 'flex', alignItems: 'center', gap: '6px',
                    color: copied === member.name ? 'rgba(68,200,120,0.9)' : 'rgba(125,168,200,0.85)',
                    fontSize: '13px', fontFamily: '"sf-regular", sans-serif',
                    transition: 'color 0.2s ease',
                  }}
                  onMouseEnter={(e) => { if (copied !== member.name) e.currentTarget.style.color = 'rgba(157,197,221,1)'; }}
                  onMouseLeave={(e) => { if (copied !== member.name) e.currentTarget.style.color = 'rgba(125,168,200,0.85)'; }}
                  title="Cliquer pour copier"
                >
                  {copied === member.name ? (
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                      <path d="M2.5 7L5.5 10L11.5 4" stroke="rgba(68,200,120,0.9)" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" />
                    </svg>
                  ) : (
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                      <rect x="4" y="4" width="8" height="8" rx="1.5" stroke="currentColor" strokeWidth="1.4" />
                      <path d="M3 9H2.5A1.5 1.5 0 011 7.5v-5A1.5 1.5 0 012.5 1h5A1.5 1.5 0 019 2.5V3" stroke="currentColor" strokeWidth="1.4" strokeLinecap="round" />
                    </svg>
                  )}
                  {copied === member.name ? 'Copié !' : member.email}
                </button>
              </div>
            </div>
          ))}
        </div>

        {/* ── Footer note ── */}
        <div style={{
          marginTop: '24px', padding: '14px 18px',
          background: 'rgba(0,0,0,0.15)', borderRadius: '10px',
          border: '1px solid rgba(255,255,255,0.07)',
        }}>
          <p style={{ color: 'rgba(255,255,255,0.45)', fontSize: '12px', lineHeight: '1.6' }}>
            &nbsp; Ce projet est réalisé dans le cadre d'un cours à l'
            <span style={{ color: 'rgba(255,255,255,0.65)' }}>IUT De Lannion</span>.
          </p>
        </div>

        {/* ── Back link ── */}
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

export default Contact;