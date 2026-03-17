import React from 'react';
import { navigate } from '../hooks/useNavigate';
import DefaultArtistImage from './DefaultArtistImage';
import LikeButton from './LikeButton';

const ArtisteCard = ({ artist, isFavorite, onToggleFavorite }) => {
  // Safety check
  if (!artist) {
    console.error('ArtisteCard: artist is undefined');
    return null;
  }

  const artistData = {
    id: artist.id || artist.artist_id,
    name: artist.name || artist.artist_name || 'Unknown Artist',
    nb_fan: artist.nb_fan ?? artist.artist_favourites,
    image_url: artist.image,
    like_count: artist.like_count ?? artist.artist_favourites
  };

  const handleCardClick = () => {
    if (artistData.id) {
      navigate(`/artists/${artistData.id}`);
    }
  };

  return (
    <div className="music-card" onClick={handleCardClick}>
      <DefaultArtistImage
        artist={artist}
        imageUrl={artistData.image_url}
        className="music-cover"
      />
      <div className="card-footer">
        <div className="card-info">
          <h3>{artistData.name}</h3>
          <p>{artistData.nb_fan != null ? `${artistData.nb_fan} Fans` : ''}</p>
          <div style={{ display: 'flex', alignItems: 'center', marginTop: '5px', gap: '8px' }}>
            {artist.genre && <span className="genre-tag">{artist.genre}</span>}
          </div>
        </div>
        {/* <LikeButton
          isFavorite={isFavorite}
          onToggle={(e) => {
            e.stopPropagation();
            if (onToggleFavorite && artistData.id) {
              onToggleFavorite(artistData.id);
            }
          }}
          likeCount={artistData.like_count}
          size="normal"
        /> */}
      </div>
    </div>
  );
};

export default ArtisteCard;