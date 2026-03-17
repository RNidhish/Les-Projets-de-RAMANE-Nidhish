import React, { useContext } from 'react';
import { MusicPlayerContext } from '../contexts/MusicPlayerContext';
import DefaultMusicImage from './defaultMusicImage';

const MusicPlayer = () => {
  const {
    currentTrack,
    isPlaying,
    currentTime,
    duration,
    volume,
    isOpen,
    togglePlayPause,
    seekTo,
    changeVolume,
    togglePlayer,
  } = useContext(MusicPlayerContext);

  const formatTime = (time) => {
    if (isNaN(time)) return '0:00';
    const mins = Math.floor(time / 60);
    const secs = Math.floor(time % 60);
    return `${mins}:${secs.toString().padStart(2, '0')}`;
  };

  const handleProgressClick = (e) => {
    const bar = e.currentTarget;
    const rect = bar.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const percentage = x / rect.width;
    seekTo(percentage * duration);
  };

  return (
    <>
      <button className={`global-player-fab ${isOpen ? 'is-open' : ''}`} onClick={togglePlayer}>
        {isOpen ? 'Fermer le lecteur' : 'Ouvrir le lecteur'}
      </button>

      <div className={`global-player-modal ${isOpen ? 'is-open' : ''}`}>
        <div className="music-player">
          {currentTrack ? (
            <>
              <div className="player-cover-wrap">
                <DefaultMusicImage
                  music={{
                    ...currentTrack,
                    imageUrl: currentTrack.image_url,
                  }}
                  className="player-cover"
                />
              </div>

              <div className="player-info">
                <h3>{currentTrack.title || 'Titre inconnu'}</h3>
                <p>{currentTrack.artist || 'Artiste inconnu'}</p>
                <span className="player-album">{currentTrack.album || 'Album inconnu'}</span>
              </div>

              <div className="player-controls">
                <button onClick={togglePlayPause} className="player-btn">
                  {isPlaying ? '⏸ Pause' : '▶ Play'}
                </button>
              </div>

              <div className="player-progress">
                <span>{formatTime(currentTime)}</span>
                <div className="progress-bar" onClick={handleProgressClick}>
                  <div
                    className="progress-fill"
                    style={{ width: `${(currentTime / duration) * 100 || 0}%` }}
                  />
                </div>
                <span>{formatTime(duration)}</span>
              </div>

              <div className="player-volume">
                <label>🔊</label>
                <input
                  type="range"
                  min="0"
                  max="1"
                  step="0.01"
                  value={volume}
                  onChange={(e) => changeVolume(parseFloat(e.target.value))}
                  className="volume-slider"
                />
              </div>
            </>
          ) : (
            <div className="player-empty">
              <h3>Aucune musique sélectionnée</h3>
              <p>Cliquez sur une musique pour l'envoyer dans le lecteur global.</p>
            </div>
          )}
        </div>
      </div>
    </>
  );
};

export default MusicPlayer;