import React, { useState, useEffect, useCallback } from 'react';
import { navigate } from '../../hooks/useNavigate';
import { musicData } from '../../data/musicData';
import { getMusiques } from '../../data/api';
import MusicCard from '../../components/MusicCard';
import SearchBar from '../../components/SearchBar';
import LoadMoreButton from '../../components/LoadMoreButton';

export default function MusicListPage({ 
  favorites = new Set(), 
  onToggleFavorite, 
  isFilterOpen, 
  setIsFilterOpen,
  filters = {
    artists: [],
    albums: [],
    genres: [],
    year: '',
    sortBy: 'recent'
  },
  localMusic = [],
  setLocalMusic
}) {
  const [searchQuery, setSearchQuery] = useState('');
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState(1);
  const [hasMore, setHasMore] = useState(true);

  // Fetch musique donnée à partir de l'API
  useEffect(() => {
    const fetchData = async () => {
      try {
        setLoading(true);
        const data = await getMusiques({ page, pageSize: 50 });
        console.log('Données musicales récupérées :', data);
        
        // Si moins de 50 résultats, on a atteint la fin
        if (data.length < 50) {
          setHasMore(false);
        }
        
        // Ajouter les nouvelles données
        if (page === 1) {
          // Première page : remplacer
          musicData.length = 0;
          musicData.push(...data);
          setLocalMusic(data);
        } else {
          // Pages suivantes : ajouter
          musicData.push(...data);
          setLocalMusic(prev => [...prev, ...data]);
        }
      } catch (error) {
        console.error('Erreur lors de la récupération des musiques :', error);
      } finally {
        setLoading(false);
      }
    };

    fetchData();
  }, [page]); // Removed setLocalMusic from dependencies

  // Real-time filtering
  const getFilteredMusic = useCallback(() => {
    // Guard against undefined or non-array localMusic
    if (!Array.isArray(localMusic) || localMusic.length === 0) {
      return [];
    }
    
    let result = [...localMusic];

    // Apply search query
    if (searchQuery) {
      result = result.filter(music =>
        music.title?.toLowerCase().includes(searchQuery.toLowerCase()) ||
        music.artist?.toLowerCase().includes(searchQuery.toLowerCase()) ||
        music.genre?.toLowerCase().includes(searchQuery.toLowerCase()) ||
        music.album?.toLowerCase().includes(searchQuery.toLowerCase())
      );
    }

    // Apply artist filter
    if (filters?.artists && filters.artists.length > 0) {
      result = result.filter(music => 
        filters.artists.includes(music.artist)
      );
    }

    // Apply album filter
    if (filters?.albums && filters.albums.length > 0) {
      result = result.filter(music => 
        filters.albums.includes(music.album)
      );
    }

    // Apply genre filter
    if (filters?.genres && filters.genres.length > 0) {
      result = result.filter(music => 
        filters.genres.includes(music.genre)
      );
    }

    // Apply year filter
    if (filters?.year) {
      result = result.filter(music => {
        const musicYear = music.year?.toString() || 
                         music.release_date?.split('-')[0] || 
                         '';
        return musicYear.includes(filters.year);
      });
    }

    // Apply sorting
    if (filters?.sortBy) {
      result.sort((a, b) => {
        switch (filters.sortBy) {
          case 'recent':
            // Sort by year/release_date descending (newest first)
            const yearA = a.year || a.release_date?.split('-')[0] || '0';
            const yearB = b.year || b.release_date?.split('-')[0] || '0';
            return yearB.localeCompare(yearA);
          
          case 'old':
            // Sort by year/release_date ascending (oldest first)
            const yearA2 = a.year || a.release_date?.split('-')[0] || '0';
            const yearB2 = b.year || b.release_date?.split('-')[0] || '0';
            return yearA2.localeCompare(yearB2);
          
          case 'a-z':
            // Sort by title A to Z
            return (a.title || '').localeCompare(b.title || '');
          
          case 'z-a':
            // Sort by title Z to A
            return (b.title || '').localeCompare(a.title || '');
          
          default:
            return 0;
        }
      });
    }

    return result;
  }, [localMusic, searchQuery, filters]);

  const filteredMusic = getFilteredMusic();

  const handleLoadMore = () => {
    if (!loading && hasMore) {
      setPage(prev => prev + 1);
    }
  };

  if (loading && page === 1) {
    return <div className="loading-container">Chargement</div>;
  }

  return (
    <>
      <div className="header">
        <div>
          <h2>Musiques</h2>
        </div>
      </div>

      <SearchBar
        searchQuery={searchQuery}
        onSearchChange={setSearchQuery}
        onFilterClick={() => setIsFilterOpen(!isFilterOpen)}
      />

      <div className="music-grid">
        {filteredMusic.map((music) => (
          <MusicCard
            key={music.id}
            music={music}
            index={music.id}
            isFavorite={music.is_liked || favorites.has(music.id)}
            onToggleFavorite={onToggleFavorite}
            onClick={() => navigate(`/music/${music.id}`)}
          />
        ))}
        
        {/* LoadMore button as last item in grid - only shows when not searching/filtering */}
        {!searchQuery && 
         (!filters?.artists || filters.artists.length === 0) && 
         (!filters?.albums || filters.albums.length === 0) && 
         (!filters?.genres || filters.genres.length === 0) && 
         !filters?.year && (
          <LoadMoreButton 
            loading={loading}
            hasMore={hasMore}
            onLoadMore={handleLoadMore}
          />
        )}
      </div>

      {filteredMusic.length === 0 && !loading && (
        <div className="empty-state">
          <div className="empty-state-icon">🎵</div>
          <p>Aucune musique trouvée</p>
        </div>
      )}
    </>
  );
}