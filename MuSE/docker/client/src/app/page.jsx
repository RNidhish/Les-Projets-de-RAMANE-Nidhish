import React, { useContext, useState, useEffect, useRef } from 'react';
import { navigate } from '../hooks/useNavigate';
import { getMainPage } from '../data/api';
import DefaultMusicImage from '../components/defaultMusicImage';
import { MusicPlayerContext } from '../contexts/MusicPlayerContext';

function RecommendationSlider({ title, subtitle, tracks, onCardClick }) {
  const trackRef = useRef(null);

  const scroll = (dir) => {
    if (trackRef.current) {
      trackRef.current.scrollBy({ left: dir * 220, behavior: 'smooth' });
    }
  };

  if (!tracks || tracks.length === 0) return null;

  return (
    <div className="recommendation-section">
      <div className="slider-header">
        <div>
          <h2 style={{
            color: 'white',
            fontFamily: '"sf-bold", sans-serif',
            fontSize: '32px',
            fontWeight: '700',
            margin: 0,
            lineHeight: 1.1,
          }}>
            {title}
          </h2>
          {subtitle && (
            <p style={{
              color: 'rgba(255,255,255,0.7)',
              fontSize: '16px',
              marginTop: '6px',
              marginBottom: 0,
              fontFamily: '"sf-regular", sans-serif',
            }}>
              {subtitle}
            </p>
          )}
        </div>
        <div className="slider-nav">
          <button className="slider-btn" onClick={() => scroll(-1)} aria-label="Précédent">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" strokeWidth="2.5">
              <path d="M15 18l-6-6 6-6" />
            </svg>
          </button>
          <button className="slider-btn" onClick={() => scroll(1)} aria-label="Suivant">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" strokeWidth="2.5">
              <path d="M9 18l6-6-6-6" />
            </svg>
          </button>
        </div>
      </div>

      <div className="slider-track" ref={trackRef}>
        {tracks.map((track) => (
          <div
            key={track.id}
            className="slider-card"
            onClick={() => onCardClick(track)}
          >
            <div className="recommended-cover">
              <DefaultMusicImage
                music={{ ...track, imageUrl: track.image_url }}
                className="recommended-cover-image"
              />
            </div>

            <div className="recommended-info">
              <div className="recommended-content">
                <p className="recommended-artist">{track.title}</p>
                <p className="recommended-track">{track.artist}</p>
                {track.genre && track.genre !== 'Inconnu' && (
                  <span className="genre-tag">{track.genre}</span>
                )}
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

export default function HomePage() {
  const { setTrack } = useContext(MusicPlayerContext);
  const [mainData, setMainData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchMain = async () => {
      try {
        setLoading(true);
        const data = await getMainPage({ limit: 20 });
        setMainData(data);
      } catch (err) {
        console.error('Erreur chargement page principale:', err);
        setError('Impossible de charger les recommandations.');
      } finally {
        setLoading(false);
      }
    };
    fetchMain();
  }, []);

  const handleTrackClick = (track) => {
    setTrack({
      id: track.id,
      title: track.title,
      artist: track.artist,
      album: track.album,
      image_url: track.image_url,
      audioUrl: track.audio_url,
    });
    navigate(`/music/${track.id}`);
  };

  const moodSubtitle = mainData?.current_mood_name || "Musique selon l'ambiance";

  return (
    <div className="home-page">
      {/* Hero Section */}
      <section className="hero-section">
        <div className="hero-content">
          <h1 className="hero-title">
            Découvrez la musique
            <span className="gradient-text"> qui vous ressemble</span>
          </h1>
          <p className="hero-description">
            Des millions de titres, artistes et albums à explorer. Votre musique, vos règles.
          </p>
          <div className="hero-buttons">
            <button className="btn btn-primary" onClick={() => navigate('/music')}>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                <polygon points="5 3 19 12 5 21 5 3" />
              </svg>
              Commencer à écouter
            </button>
            <button className="btn btn-secondary" onClick={() => navigate('/pourvous')}>
              Pour vous
            </button>
          </div>
        </div>
        <div className="hero-visual">
          <div className="floating-card card-1">
            <div className="music-wave">
              <span></span><span></span><span></span><span></span><span></span>
            </div>
          </div>
          <div className="floating-card card-2">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
              <path d="M9 18V5l12-2v13" />
              <circle cx="6" cy="18" r="3" />
              <circle cx="18" cy="16" r="3" />
            </svg>
          </div>
          <div className="floating-card card-3">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
              <path d="M3 18v-6a9 9 0 0 1 18 0v6" />
              <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z" />
            </svg>
          </div>
        </div>
      </section>

      {loading && (
        <div className="loading-container">Chargement des recommandations</div>
      )}

      {error && (
        <div className="error-container">
          <p>{error}</p>
          <button className="error-btn" onClick={() => window.location.reload()}>
            Réessayer
          </button>
        </div>
      )}

      {mainData && !loading && (
        <div style={{ paddingBottom: '20px' }}>
          <RecommendationSlider
            title="Tendances"
            subtitle="Les titres les plus écoutés en ce moment"
            tracks={mainData.trending}
            onCardClick={handleTrackClick}
          />
          <RecommendationSlider
            title="Meilleures notes"
            subtitle="Les titres les mieux notés de la plateforme"
            tracks={mainData.top_rated}
            onCardClick={handleTrackClick}
          />
          <RecommendationSlider
            title="Pépites cachées"
            subtitle="Des titres rares et sous-estimés à découvrir"
            tracks={mainData.hidden_gems}
            onCardClick={handleTrackClick}
          />
          <RecommendationSlider
            title="Dernières sorties"
            subtitle="Les ajouts les plus récents de la bibliothèque"
            tracks={mainData.latest}
            onCardClick={handleTrackClick}
          />
          <RecommendationSlider
            title="Ambiance du moment"
            subtitle={moodSubtitle}
            tracks={mainData.mood_based}
            onCardClick={handleTrackClick}
          />
        </div>
      )}
    </div>
  );
}