import React, { useContext, useState, useRef } from 'react';
import { navigate } from '../hooks/useNavigate';
import { gradients } from '../data/musicData';
import LikeButton from './LikeButton';
import DefaultMusicImage from './defaultMusicImage';
import DefaultArtistImage from './DefaultArtistImage';
import { MusicPlayerContext } from '../contexts/MusicPlayerContext';

/* ── Reusable horizontal slider wrapper ── */
const RecommendedSlider = ({ title, subtitle, children }) => {
  const trackRef = useRef(null);

  const scroll = (dir) => {
    if (!trackRef.current) return;
    const amount = trackRef.current.clientWidth * 0.75;
    trackRef.current.scrollBy({ left: dir === 'left' ? -amount : amount, behavior: 'smooth' });
  };

  return (
    <div className="recommended-section">
      <div className="slider-header">
        <div>
          <h2 className="recommended-title">{title}</h2>
          <p className="recommended-subtitle">{subtitle}</p>
        </div>
        <div className="slider-nav">
          <button className="slider-btn" onClick={() => scroll('left')} aria-label="Précédent">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path d="M11 4L6 9L11 14" stroke="white" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
            </svg>
          </button>
          <button className="slider-btn" onClick={() => scroll('right')} aria-label="Suivant">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path d="M7 4L12 9L7 14" stroke="white" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
            </svg>
          </button>
        </div>
      </div>
      <div className="slider-track" ref={trackRef}>
        {children}
      </div>
    </div>
  );
};

/* Album cover in sidebar with real image + fallback */
const AlbumSidebarImg = ({ imageUrl, gradient }) => {
  const [err, setErr] = useState(false);
  if (imageUrl && !err) {
    return <img src={imageUrl} alt="" onError={() => setErr(true)} style={{ width: '100%', height: '100%', objectFit: 'cover', borderRadius: '6px' }} />;
  }
  return (
    <div style={{ background: gradient, width: '100%', height: '100%', borderRadius: '6px', display: 'flex', alignItems: 'center', justifyContent: 'center', color: 'rgba(255,255,255,0.4)', fontSize: '28px' }}>♪</div>
  );
};

const MusicDetail = ({ music, onBack, favorites, onToggleFavorite }) => {
  const gradient = gradients[music.id % gradients.length];
  const isFavorite = favorites.has(music.id);
  const recommendedMusic = music.recommendations || [];
  const { playTrack, setTrack } = useContext(MusicPlayerContext);

  const handlePlayCurrentTrack = () => {
    playTrack({
      id: music.id,
      title: music.title,
      artist: music.artist,
      album: music.album,
      image_url: music.image_url,
      audioUrl: music.audio_url,
    });
  };

  const handleRecommendedTrackClick = (recMusic) => {
    setTrack({
      id: recMusic.id,
      title: recMusic.title,
      artist: recMusic.artist,
      album: recMusic.album,
      image_url: recMusic.image_url,
      audioUrl: recMusic.audio_url,
    });
    navigate(`/music/${recMusic.id}`);
  };

  return (
    <div className="music-detail">
      <button className="back-button" onClick={onBack}>
        <span className="icon-arrow-left"></span>
      </button>

      <div className="detail-layout">
        <div className="detail-hero-card">
          <div className="hero-album">
            <DefaultMusicImage
              music={{ ...music, imageUrl: music.image_url }}
              className="hero-album-image"
            />
          </div>

          <div className="hero-info">
            <div className="hero-header">
              <div className="hero-favorite-container">
                <LikeButton
                  isFavorite={isFavorite}
                  onToggle={() => onToggleFavorite(music.id)}
                  likeCount={music.like_count}
                  size="large"
                />
              </div>
              <button className="detail-play-btn" onClick={handlePlayCurrentTrack}>
                Lire dans le lecteur
              </button>
            </div>

            <div className="hero-content">
              <p className="hero-label">Musique</p>
              <h1 className="hero-title">{music.title}</h1>
              <p className="hero-meta">
                {music.artist} • {music.year} • {music.duration} • {music.genre} • {music.play_count ? `${music.play_count.toLocaleString()} lectures` : '0 lectures'}
              </p>
            </div>
          </div>
        </div>

        <div className="detail-sidebar-column">
          <div
            className="sidebar-card-compact artist-card"
            onClick={() => music.artist_id && navigate(`/artists/${music.artist_id}`)}
            style={{ cursor: music.artist_id ? 'pointer' : 'default' }}
          >
            <div className="artist-avatar" style={{ overflow: 'hidden' }}>
              <DefaultArtistImage
                artist={{ name: music.artist, image_url: music.artist_image_url }}
                imageUrl={music.artist_image_url}
              />
            </div>
            <div className="artist-info">
              <p className="artist-label">Artiste</p>
              <h3 className="artist-name">{music.artist}</h3>
            </div>
          </div>

          <div
            className="sidebar-card-compact album-card"
            onClick={() => music.album_id && navigate(`/albums/${music.album_id}`)}
            style={{ cursor: music.album_id ? 'pointer' : 'default', transition: 'all 0.3s ease' }}
          >
            <div className="album-cover" style={{ overflow: 'hidden' }}>
              <AlbumSidebarImg imageUrl={music.album_image_url} gradient={gradient} />
            </div>
            <div className="album-info">
              <p className="album-label">Album</p>
              <h3 className="album-name">{music.album || 'Single'}</h3>
            </div>
          </div>
        </div>
      </div>

      {/* ── Recommendations slider ── */}
      {recommendedMusic.length > 0 && (
        <RecommendedSlider title="Recommandés" subtitle="Basé sur cette chanson">
          {recommendedMusic.map((recMusic) => {
            const isRecFavorite = favorites.has(recMusic.id);
            return (
              <div
                key={recMusic.id}
                className="recommended-card slider-card"
                onClick={() => handleRecommendedTrackClick(recMusic)}
              >
                <div className="recommended-cover">
                  <DefaultMusicImage
                    music={{ ...recMusic, imageUrl: recMusic.image_url }}
                    className="recommended-cover-image"
                  />
                </div>
                <div className="recommended-info">
                  <div className="recommended-content">
                    <p className="recommended-artist">{recMusic.title}</p>
                    <p className="recommended-track">{recMusic.artist}</p>
                    {recMusic.genre && <span className="genre-tag">{recMusic.genre}</span>}
                  </div>
                  <LikeButton
                    isFavorite={isRecFavorite}
                    onToggle={(e) => { e.stopPropagation(); onToggleFavorite(recMusic.id); }}
                    likeCount={recMusic.like_count}
                    size="small"
                  />
                </div>
              </div>
            );
          })}
        </RecommendedSlider>
      )}
    </div>
  );
};

export default MusicDetail;