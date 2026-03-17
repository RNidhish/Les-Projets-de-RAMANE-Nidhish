import React, { useContext, useState, useEffect, useRef } from 'react';
import { navigate } from '../../../hooks/useNavigate';
import DefaultMusicImage from '../../../components/defaultMusicImage';
import api, { getMainPage } from '../../../data/api';
import { MusicPlayerContext } from '../../../contexts/MusicPlayerContext';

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

export default function PourVousUserPage({ favorites, onToggleFavorite }) {
  const { setTrack } = useContext(MusicPlayerContext);
  const [userBased, setUserBased] = useState([]);
  const [mainData, setMainData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchAll = async () => {
      try {
        setLoading(true);

        // Always fetch main page (trending, top_rated, etc.)
        const main = await getMainPage({ limit: 20 });
        console.log('✅ main page response:', main);
        setMainData(main);

        // Try to get personalised user_based recommendations
        try {
          const res = await api.get('/user/me');
          const user = Array.isArray(res.data) ? res.data[0] : res.data;
          const userId = user?.user_id ?? null;
          console.log('✅ userId:', userId);

          if (userId) {
            const forYouRes = await api.get(`/user/${userId}/foryou`, {
              params: { limit: 20 }
            });
            console.log('✅ foryou response:', forYouRes.data);
            setUserBased(forYouRes.data?.user_based || []);
          }
        } catch (e) {
          console.warn('⚠️ Could not fetch personalised recommendations:', e);
        }

      } catch (err) {
        console.error('❌ Erreur chargement recommandations:', err);
        setError('Impossible de charger vos recommandations.');
      } finally {
        setLoading(false);
      }
    };
    fetchAll();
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
    <>
      <div className="header">
        <div>
          <h2>Pour Vous</h2>
          <p>Recommandations personnalisées</p>
        </div>
      </div>

      <div className="recommendations-container">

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

            {/* Personalised section — only if we got user_based data */}
            {userBased.length > 0 && (
              <RecommendationSlider
                title="Sélection pour vous"
                subtitle="Basé sur vos goûts et habitudes d'écoute"
                tracks={userBased}
                onCardClick={handleTrackClick}
              />
            )}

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
    </>
  );
}