import React, { useState } from 'react';
import { Mic2 } from 'lucide-react';
import { gradients } from '../data/musicData';

const DefaultArtistImage = ({ artist, imageUrl, className = "" }) => {
  const stringToHash = (str) => {
    if (!str) return 0;
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
      const char = str.charCodeAt(i);
      hash = ((hash << 5) - hash) + char;
      hash |= 0;
    }
    hash = Math.abs(hash);
    return hash;
  };

  const nameHash = stringToHash(artist?.name || artist?.artist_name);

  const [hasError, setHasError] = useState(false);
  const gradient = gradients[nameHash % gradients.length];

  const finalImageUrl = imageUrl || artist?.imageUrl || artist?.image_url || artist?.url;

  if (finalImageUrl && !hasError) {
    return (
      <img
        src={finalImageUrl}
        alt={artist?.name || artist?.artist_name || 'Artist'}
        className={className}
        onError={() => setHasError(true)}
        style={{ width: '100%', height: '100%', objectFit: 'cover', borderRadius: '7%' }}
      />
    );
  }

  return (
    <div
      className={className}
      style={{
        background: gradient,
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
        width: '100%',
        aspectRatio: '1/1',
        borderRadius: '7%',
        color: 'rgba(255,255,255,0.6)'
      }}
    >
      <Mic2 size="40%" />
    </div>
  );
};

export default DefaultArtistImage;