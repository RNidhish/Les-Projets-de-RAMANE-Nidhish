import React, { useContext, useState, useRef } from 'react';
import { navigate } from '../hooks/useNavigate';
import { gradients } from '../data/musicData';
import LikeButton from './LikeButton';
import DefaultArtistImage from './DefaultArtistImage';
import { Disc, Music } from 'lucide-react';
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

const HeroAlbumImg = ({ imageUrl, gradient }) => {
  const [err, setErr] = useState(false);
  if (imageUrl && !err) {
    return (
      <img src={imageUrl} alt="" onError={() => setErr(true)}
        style={{ width: '100%', height: '100%', objectFit: 'cover', borderRadius: '12px' }} />
    );
  }
  return (
    <div style={{ background: gradient, width: '100%', height: '100%', borderRadius: '12px',
      display: 'flex', alignItems: 'center', justifyContent: 'center', color: 'rgba(255,255,255,0.5)' }}>
      <Disc size="45%" />
    </div>
  );
};

const TrackImg = ({ imageUrl, gradient }) => {
  const [err, setErr] = useState(false);
  if (imageUrl && !err) {
    return (
      <img src={imageUrl} alt="" onError={() => setErr(true)}
        style={{ width: '100%', height: '100%', objectFit: 'cover' }} />
    );
  }
  return (
    <div style={{ background: gradient, width: '100%', height: '100%',
      display: 'flex', alignItems: 'center', justifyContent: 'center', color: 'rgba(255,255,255,0.5)' }}>
      <Music size="40%" />
    </div>
  );
};

const AlbumImg = ({ imageUrl, gradient }) => {
  const [err, setErr] = useState(false);
  if (imageUrl && !err) {
    return (
      <img src={imageUrl} alt="" onError={() => setErr(true)}
        style={{ width: '100%', height: '100%', objectFit: 'cover' }} />
    );
  }
  return (
    <div style={{ background: gradient, width: '100%', height: '100%',
      display: 'flex', alignItems: 'center', justifyContent: 'center', color: 'rgba(255,255,255,0.5)' }}>
      <Disc size="40%" />
    </div>
  );
};

/* ── Main component ── */
const AlbumDetail = ({ album, onBack, favorites, onToggleFavorite }) => {
  const { setTrack } = useContext(MusicPlayerContext);
  const gradient = gradients[album.id % gradients.length];
  const tracks = album.tracks || [];
  const recommendedAlbums = album.recommendations || [];

  return (
    <div className="music-detail">
      <button className="back-button" onClick={onBack}>
        <span className="icon-arrow-left"></span>
      </button>

      <div className="detail-layout">
        {/* ── Hero card ── */}
        <div className="detail-hero-card">
          <div className="hero-album" style={{ overflow: 'hidden' }}>
            <HeroAlbumImg imageUrl={album.image_url} gradient={gradient} />
          </div>
          <div className="hero-info">
            <div className="hero-content">
              <p className="hero-label">Album</p>
              <h1 className="hero-title">{album.title}</h1>
              <p className="hero-meta">
                {album.artist} • {album.year} • {album.track_count} titres • {album.total_duration}
              </p>
            </div>
          </div>
        </div>

        {/* ── Sidebar ── */}
        <div className="detail-sidebar-column">
          <div
            className="sidebar-card-compact artist-card"
            onClick={() => album.artist_id && navigate(`/artists/${album.artist_id}`)}
            style={{ cursor: album.artist_id ? 'pointer' : 'default' }}
          >
            <div className="artist-avatar" style={{ overflow: 'hidden' }}>
              <DefaultArtistImage
                artist={{ name: album.artist }}
                imageUrl={album.artist_image_url}
              />
            </div>
            <div className="artist-info">
              <p className="artist-label">Artiste</p>
              <h3 className="artist-name">{album.artist}</h3>
            </div>
          </div>

          <div className="sidebar-card-compact album-card">
            <div className="album-cover" style={{ overflow: 'hidden' }}>
              <AlbumImg imageUrl={album.image_url} gradient={gradient} />
            </div>
            <div className="album-info">
              <p className="album-label">Musiques</p>
              <h3 className="album-name">{album.track_count} morceaux</h3>
            </div>
          </div>
        </div>
      </div>

      {/* ── Tracks slider ── */}
      {tracks.length > 0 && (
        <RecommendedSlider title="Musiques" subtitle="Musiques de cet album">
          {tracks.map((track) => {
            const isTrackFavorite = track.is_liked || favorites.has(track.id);
            const trackGradient = gradients[(track.id || 0) % gradients.length];
            return (
              <div
                key={track.id}
                className="recommended-card slider-card"
                onClick={() => {
                  setTrack({
                    id: track.id,
                    title: track.title,
                    artist: album.artist,
                    album: album.title,
                    image_url: track.image_url,
                    audioUrl: track.audio_url,
                  });
                  navigate(`/music/${track.id}`);
                }}
              >
                <div className="recommended-cover">
                  <div className="recommended-cover-image" style={{ overflow: 'hidden' }}>
                    <TrackImg imageUrl={track.image_url} gradient={trackGradient} />
                  </div>
                </div>
                <div className="recommended-info">
                  <div className="recommended-content">
                    <p className="recommended-artist">{track.title}</p>
                    <p className="recommended-track">{album.artist}</p>
                    {track.genre && <span className="year-tag">{track.genre}</span>}
                  </div>
                  <LikeButton
                    isFavorite={isTrackFavorite}
                    onToggle={(e) => { e.stopPropagation(); onToggleFavorite(track.id); }}
                    likeCount={track.like_count}
                    size="small"
                  />
                </div>
              </div>
            );
          })}
        </RecommendedSlider>
      )}

      {/* ── Recommended albums slider ── */}
      {recommendedAlbums.length > 0 && (
        <RecommendedSlider title="Recommandés" subtitle="Basé sur cet album">
          {recommendedAlbums.map((recAlbum) => {
            const recGradient = gradients[recAlbum.id % gradients.length];
            return (
              <div
                key={recAlbum.id}
                className="recommended-card slider-card"
                onClick={() => navigate(`/albums/${recAlbum.id}`)}
              >
                <div className="recommended-cover">
                  <div className="recommended-cover-image" style={{ overflow: 'hidden' }}>
                    <AlbumImg imageUrl={recAlbum.image_url} gradient={recGradient} />
                  </div>
                </div>
                <div className="recommended-info">
                  <div className="recommended-content">
                    <p className="recommended-artist">{recAlbum.title}</p>
                    <p className="recommended-track">{recAlbum.artist}</p>
                    {recAlbum.year && <span className="year-tag">{recAlbum.year}</span>}
                  </div>
                </div>
              </div>
            );
          })}
        </RecommendedSlider>
      )}
    </div>
  );
};

export default AlbumDetail;