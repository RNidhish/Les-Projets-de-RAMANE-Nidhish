import React, { useState, useEffect } from 'react';
import { useParams, navigate } from '../../../hooks/useNavigate';
import { getAlbumDetail } from '../../../data/api';
import AlbumDetail from '../../../components/AlbumDetail';

export default function AlbumDetailPage({ favorites, onToggleFavorite }) {
  const { id } = useParams();
  const [album, setAlbum] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchDetail = async () => {
      try {
        setLoading(true);
        const data = await getAlbumDetail(parseInt(id));
        console.log('Fetched album detail:', data);
        setAlbum(data);
      } catch (error) {
        console.error('Failed to fetch album detail:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchDetail();
  }, [id]);

  if (loading) {
    return <div className="loading-container">Chargement</div>;
  }

  if (!album) {
    return (
      <div className="error-container">
        <p>Album non trouvé</p>
        <button className="error-btn" onClick={() => navigate('/albums')}>
          Retour aux albums
        </button>
      </div>
    );
  }

  return (
    <AlbumDetail
      album={album}
      onBack={() => navigate('/albums')}
      favorites={favorites}
      onToggleFavorite={onToggleFavorite}
    />
  );
}