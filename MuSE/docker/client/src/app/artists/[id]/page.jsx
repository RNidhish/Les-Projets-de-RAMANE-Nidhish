'use client';

import React, { useContext, useState, useEffect, useRef } from 'react';
import { useParams, navigate } from '../../../hooks/useNavigate';
import LikeButton from '../../../components/LikeButton';
import { getArtisteDetail } from '../../../data/api';
import DefaultArtistImage from '../../../components/DefaultArtistImage';
import { gradients } from '../../../data/musicData';
import { MusicPlayerContext } from '../../../contexts/MusicPlayerContext';

/* ── Reusable horizontal slider wrapper (same as MusicDetail) ── */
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

/* ── Sidebar thumbnail with fallback ── */
const SidebarImg = ({ imageUrl, gradient, fallbackChar = '♪' }) => {
  const [err, setErr] = useState(false);
  if (imageUrl && !err) {
    return (
      <img src={imageUrl} alt="" onError={() => setErr(true)}
        style={{ width: '100%', height: '100%', objectFit: 'cover', borderRadius: '6px' }} />
    );
  }
  return (
    <div style={{
      background: gradient, width: '100%', height: '100%', borderRadius: '6px',
      display: 'flex', alignItems: 'center', justifyContent: 'center',
      color: 'rgba(255,255,255,0.4)', fontSize: '28px'
    }}>{fallbackChar}</div>
  );
};

/* ── Slider card cover image with fallback ── */
const CardImg = ({ imageUrl, fallbackGradient, fallbackChar = '♪' }) => {
  const [err, setErr] = useState(false);
  if (imageUrl && !err) {
    return (
      <img src={imageUrl} alt="" onError={() => setErr(true)}
        style={{ width: '100%', height: '100%', objectFit: 'cover', borderRadius: 'inherit' }} />
    );
  }
  return (
    <div style={{
      background: fallbackGradient, width: '100%', height: '100%',
      borderRadius: 'inherit',
      display: 'flex', alignItems: 'center', justifyContent: 'center',
      color: 'rgba(255,255,255,0.4)', fontSize: '28px'
    }}>{fallbackChar}</div>
  );
};

/* ── Main component ── */
const ArtistDetailPage = ({ favorites = [], onToggleFavorite }) => {
  const { setTrack } = useContext(MusicPlayerContext);
  const { id } = useParams();
  const [artist, setArtist] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchArtist = async () => {
      setLoading(true);
      try {
        const foundArtist = await getArtisteDetail(id);
        if (foundArtist) {
          setArtist(Array.isArray(foundArtist) ? foundArtist[0] : foundArtist);
        } else {
          setArtist(null);
        }
      } catch (error) {
        console.error("Erreur lors de la récupération des détails de l'artiste :", error);
        setArtist(null);
      } finally {
        setLoading(false);
      }
    };
    if (id) fetchArtist();
  }, [id]);

  if (loading) return <div className="loading-container">Chargement...</div>;

  if (!artist) {
    return (
      <div className="error-container">
        <p>Artiste non trouvé</p>
        <button className="error-btn" onClick={() => navigate('/')}>Retour</button>
      </div>
    );
  }

  const displayName  = artist.name || artist.artist_name || 'Artiste Inconnu';
  const displayImage = artist.image_url || artist.artist_url || artist.url || artist.picture_medium || artist.picture_xl;
  const displayStats = artist.stats || (
    (artist.nb_fan || artist.artist_favourites || artist.artist_favorites)
      ? `${(artist.nb_fan || artist.artist_favourites || artist.artist_favorites).toLocaleString()} Fans`
      : ''
  );

  const topAlbums    = Array.isArray(artist?.top_albums) ? artist.top_albums : [];
  const topTracks    = Array.isArray(artist?.top_tracks) ? artist.top_tracks : [];
  const popularTrack = artist?.most_popular_track?.id ? artist.most_popular_track : null;
  const popularAlbum = artist?.most_popular_album?.id ? artist.most_popular_album : null;
  const fallbackGrad = gradients[parseInt(id) % gradients.length] || gradients[0];
  const handleTrackNavigation = (track) => {
    setTrack({
      id: track.id,
      title: track.title,
      artist: track.artist || displayName,
      album: track.album,
      image_url: track.image_url || displayImage,
      audioUrl: track.audio_url,
    });
    navigate(`/music/${track.id}`);
  };

  return (
    <div className="music-detail">
      <button className="back-button" onClick={() => navigate('/artists')}>
        <span className="icon-arrow-left"></span>
      </button>

      {/* ── Hero — identical structure to MusicDetail ── */}
      <div className="detail-layout">
        <div className="detail-hero-card">
          {/* Artist photo in the album-art slot */}
          <div className="hero-album" style={{ overflow: 'hidden', borderRadius: '20px' }}>
            <DefaultArtistImage
              artist={artist}
              imageUrl={displayImage}
              className="hero-album-image"
            />
          </div>

          <div className="hero-info">
            <div className="hero-content">
              <p className="hero-label">Artiste</p>
              <h1 className="hero-title">{displayName}</h1>
              <p className="hero-meta">{displayStats}</p>
            </div>
          </div>
        </div>

        {/* ── Sidebar cards — same as artist-card / album-card in MusicDetail ── */}
        <div className="detail-sidebar-column">
          {popularTrack && (
            <div
              className="sidebar-card-compact artist-card"
              onClick={() => handleTrackNavigation(popularTrack)}
              style={{ cursor: 'pointer' }}
            >
              <div className="artist-avatar" style={{ overflow: 'hidden' }}>
                <SidebarImg
                  imageUrl={popularTrack.image_url || displayImage}
                  gradient={fallbackGrad}
                  fallbackChar="♪"
                />
              </div>
              <div className="artist-info">
                <p className="artist-label">Titre Populaire</p>
                <h3 className="artist-name">{popularTrack.title}</h3>
              </div>
            </div>
          )}

          {popularAlbum && (
            <div
              className="sidebar-card-compact album-card"
              onClick={() => navigate(`/albums/${popularAlbum.id}`)}
              style={{ cursor: 'pointer', transition: 'all 0.3s ease' }}
            >
              <div className="album-cover" style={{ overflow: 'hidden' }}>
                <SidebarImg
                  imageUrl={popularAlbum.image_url || displayImage}
                  gradient={fallbackGrad}
                  fallbackChar="◉"
                />
              </div>
              <div className="album-info">
                <p className="album-label">Album Populaire</p>
                <h3 className="album-name">{popularAlbum.title}</h3>
              </div>
            </div>
          )}
        </div>
      </div>

      {/* ── Top Albums slider ── */}
      {topAlbums.length > 0 && (
        <RecommendedSlider
          title="Meilleurs Albums"
          subtitle={`Les meilleurs projets de ${displayName}`}
        >
          {topAlbums.map((album) => {
            const grad = gradients[album.id % gradients.length];
            return (
              <div
                key={`album-${album.id}`}
                className="recommended-card slider-card"
                onClick={() => navigate(`/albums/${album.id}`)}
              >
                <div className="recommended-cover">
                  <CardImg imageUrl={album.image_url} fallbackGradient={grad} fallbackChar="◉" />
                </div>
                <div className="recommended-info">
                  <div className="recommended-content">
                    <p className="recommended-artist">{album.title}</p>
                    <p className="recommended-track">{displayName}</p>
                    {album.year && album.year !== 'N/A' && (
                      <span className="genre-tag">{album.year}</span>
                    )}
                  </div>
                </div>
              </div>
            );
          })}
        </RecommendedSlider>
      )}

      {/* ── Top Tracks slider ── */}
      {topTracks.length > 0 && (
        <RecommendedSlider
          title="Meilleurs Titres"
          subtitle="Les morceaux les plus écoutés"
        >
          {topTracks.map((track) => {
            const grad = gradients[(track.id || 0) % gradients.length];
            const isRecFavorite = Array.isArray(favorites)
              ? favorites.includes(track.id)
              : !!track.is_liked;
            return (
              <div
                key={`track-${track.id}`}
                className="recommended-card slider-card"
                onClick={() => handleTrackNavigation(track)}
              >
                <div className="recommended-cover">
                  <CardImg imageUrl={track.image_url} fallbackGradient={grad} fallbackChar="♪" />
                </div>
                <div className="recommended-info">
                  <div className="recommended-content">
                    <p className="recommended-artist">{track.title}</p>
                    <p className="recommended-track">{displayName}</p>
                    {track.genre && <span className="genre-tag">{track.genre}</span>}
                  </div>
                  <LikeButton
                    isFavorite={isRecFavorite}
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
    </div>
  );
};

export default ArtistDetailPage;