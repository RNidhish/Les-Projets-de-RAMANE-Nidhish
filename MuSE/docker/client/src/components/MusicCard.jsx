import React, { useContext } from 'react';
import DefaultMusicImage from './defaultMusicImage';
import LikeButton from './LikeButton';
import { MusicPlayerContext } from '../contexts/MusicPlayerContext';

const MusicCard = ({ music, index, isFavorite, onToggleFavorite, onClick }) => {
  const { setTrack } = useContext(MusicPlayerContext);

  if (!music) return null;

  const handleCardClick = () => {
    setTrack({
      id: music.id,
      title: music.title,
      artist: music.artist,
      album: music.album,
      image_url: music.image_url,
      audioUrl: music.audio_url,
    });

    if (onClick) {
      onClick();
    }
  };

  return (
    <div className="music-card" onClick={handleCardClick} style={{ cursor: 'pointer' }}>
      <DefaultMusicImage 
        music={{
          ...music,
          imageUrl: music.image_url,
        }} 
        className="music-cover"
      />
      
      <div className="card-footer">
        <div className="card-info">
          <h3>{music.title || 'Titre Inconnu'}</h3>
          <p>{music.artist || 'Artiste Inconnu'}</p>
          
          <div style={{ display: 'flex', alignItems: 'center', marginTop: '5px', gap: '8px' }}>
            {music.genre && music.genre !== 'Inconnu' && (
              <span className="genre-tag">{music.genre}</span>
            )}
            {music.year && music.year !== 'N/A' && (
              <span className="genre-tag">{music.year}</span>
            )}
          </div>
        </div>
        
        <LikeButton
          isFavorite={isFavorite}
          onToggle={(e) => {
            e.stopPropagation();
            onToggleFavorite(music.id);
          }}
          likeCount={music.like_count || 0}
          size="normal"
        />
      </div>
    </div>
  );
};

export default MusicCard;