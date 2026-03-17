import React, { useEffect, useState } from 'react';
import { Music, Mic2, Disc, Radio, Guitar, Drum, Piano } from 'lucide-react';
import { gradients } from '../data/musicData';

const DefaultMusicImage = ({ music, className = "" }) => {
  const stringToHash = (str) => {
    if (!str) return 0;
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
      // Get the character code (ASCII/Unicode)
      const char = str.charCodeAt(i);
      // Standard hashing math: bit shift and subtract
      hash = ((hash << 5) - hash) + char;
      // Convert to 32bit integer
      hash |= 0;
    }
    hash = Math.abs(hash) / 500;
    hash = Math.floor(hash);
    return hash;
  };

  const genreInt = stringToHash(music?.genre || music?.title || 'music');

  const [hasError, setHasError] = useState(false);
  const gradient = gradients[genreInt % gradients.length];
  const imageUrl = music?.imageUrl || null;

  // If the track changes, retry loading its cover instead of keeping previous error state.
  useEffect(() => {
    setHasError(false);
  }, [imageUrl, music?.id, music?.title]);

  const getGenreIcon = (genre) => {
    const g = genre?.toLowerCase() || '';
    if (g.includes('rock') || g.includes('metal')) return <Guitar size="40%" />;
    if (g.includes('pop')) return <Mic2 size="40%" />;
    if (g.includes('jazz') || g.includes('blues')) return <Piano size="40%" />;
    if (g.includes('electro') || g.includes('dance')) return <Radio size="40%" />;
    if (g.includes('hip') || g.includes('rap')) return <Drum size="40%" />;
    if (g.includes('album')) return <Disc size="40%" />;
    return <Music size="40%" />;
  };

  if (imageUrl && !hasError) {
    return (
      <img
        src={imageUrl}
        alt={music?.title || 'Music'}
        className={className}
        onError={() => setHasError(true)}
        style={{ width: '100%', height: '100%', objectFit: 'cover' }}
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
        aspectRatio: 1 / 1,
        borderRadius: '20px',
        color: 'rgba(255,255,255,0.6)'
      }}
    >
      {getGenreIcon(music?.genre)}
    </div>
  );
};

export default DefaultMusicImage;
