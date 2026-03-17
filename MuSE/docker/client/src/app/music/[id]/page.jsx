import React, { useContext, useState, useEffect } from 'react';
import { useParams, navigate } from '../../../hooks/useNavigate';
import { getMusiqueDetail } from '../../../data/api';
import MusicDetail from '../../../components/MusicDetail';
import { MusicPlayerContext } from '../../../contexts/MusicPlayerContext';

export default function MusicDetailPage({ favorites, onToggleFavorite }) {
  const { setTrack } = useContext(MusicPlayerContext);
  const { id } = useParams();
  const [music, setMusic] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchDetail = async () => {
      try {
        setLoading(true);
        const data = await getMusiqueDetail(parseInt(id));
        console.log('Fetched musique detail:', data);
        setMusic(data);
        if (data) {
          setTrack({
            id: data.id,
            title: data.title,
            artist: data.artist,
            album: data.album,
            image_url: data.image_url,
            audioUrl: data.audio_url,
          });
        }
      } catch (error) {
        console.error('Failed to fetch musique detail:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchDetail();
  }, [id, setTrack]);

  if (loading) {
    return <div className="loading-container">Chargement</div>;
  }

  if (!music) {
    return (
      <div className="error-container">
        <p>Musique non trouvée</p>
        <button className="error-btn" onClick={() => navigate('/music')}>
          Retour aux musiques
        </button>
      </div>
    );
  }

  return (
    <MusicDetail
      music={music}
      onBack={() => navigate('/music')}
      favorites={favorites}
      onToggleFavorite={onToggleFavorite}
    />
  );
}