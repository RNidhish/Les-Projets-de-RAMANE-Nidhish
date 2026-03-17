import React, { useState } from 'react';
import { Disc } from 'lucide-react';
import { gradients } from '../data/musicData';

const AlbumCard = ({ album, onClick }) => {
  const [hasError, setHasError] = useState(false);
  const gradient = gradients[album.id % gradients.length];

  return (
    <div className="music-card" onClick={onClick}>
      <div className="card-image" style={{ background: gradient, overflow: 'hidden' }}>
        {album.image_url && !hasError ? (
          <img
            src={album.image_url}
            alt={album.title}
            onError={() => setHasError(true)}
            style={{ width: '100%', height: '100%', objectFit: 'cover' }}
          />
        ) : (
          <div style={{
            width: '100%', height: '100%',
            display: 'flex', alignItems: 'center', justifyContent: 'center',
            color: 'rgba(255,255,255,0.5)'
          }}>
            <Disc size="45%" />
          </div>
        )}
      </div>

      <div className="card-footer">
        <div className="card-info">
          <h3>{album.title || 'Unknown Title'}</h3>
          <p>{album.artist || 'Unknown Artist'}</p>
          <div style={{ display: 'flex', alignItems: 'center', marginTop: '5px', gap: '8px' }}>
            {album.year && <span className="genre-tag">{album.year}</span>}
          </div>
        </div>
      </div>
    </div>
  );
};

export default AlbumCard;