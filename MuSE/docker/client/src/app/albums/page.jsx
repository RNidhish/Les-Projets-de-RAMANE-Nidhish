import React, { useState, useEffect, useCallback } from 'react';
import { navigate } from '../../hooks/useNavigate';
import { getAlbums } from '../../data/api';
import AlbumCard from '../../components/AlbumCard';
import SearchBar from '../../components/SearchBar';
import LoadMoreButton from '../../components/LoadMoreButton';

export default function AlbumsPage({ 
  isFilterOpen, 
  setIsFilterOpen,
  filters = {
    artists: [],
    albums: [],
    genres: [],
    year: '',
    sortBy: 'recent'
  },
  localAlbums = [],
  setLocalAlbums
}) {
  const [searchQuery, setSearchQuery] = useState('');
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState(1);
  const [hasMore, setHasMore] = useState(true);

  // Fetch albums data from API
  useEffect(() => {
    const fetchData = async () => {
      try {
        setLoading(true);
        const data = await getAlbums({ page, pageSize: 50 });
        console.log('Données albums récupérées :', data);
        
        // Si moins de 50 résultats, on a atteint la fin
        if (data.length < 50) {
          setHasMore(false);
        }
        
        // Ajouter les nouvelles données
        if (page === 1) {
          // Première page : remplacer
          setLocalAlbums(data);
        } else {
          // Pages suivantes : ajouter
          setLocalAlbums(prev => [...prev, ...data]);
        }
      } catch (error) {
        console.error('Erreur lors de la récupération des albums :', error);
      } finally {
        setLoading(false);
      }
    };

    fetchData();
  }, [page]); // Removed setLocalAlbums from dependencies

  // Real-time filtering
  const getFilteredAlbums = useCallback(() => {
    // Guard against undefined or non-array localAlbums
    if (!Array.isArray(localAlbums) || localAlbums.length === 0) {
      return [];
    }
    
    let result = [...localAlbums];

    // Apply search query
    if (searchQuery) {
      result = result.filter(album =>
        album.title?.toLowerCase().includes(searchQuery.toLowerCase()) ||
        album.artist?.toLowerCase().includes(searchQuery.toLowerCase()) ||
        album.year?.toString().includes(searchQuery)
      );
    }

    // Apply artist filter
    if (filters?.artists && filters.artists.length > 0) {
      result = result.filter(album => 
        filters.artists.includes(album.artist)
      );
    }

    // Apply genre filter
    if (filters?.genres && filters.genres.length > 0) {
      result = result.filter(album => 
        filters.genres.includes(album.genre)
      );
    }

    // Apply year filter
    if (filters?.year) {
      result = result.filter(album => {
        const albumYear = album.year?.toString() || '';
        return albumYear.includes(filters.year);
      });
    }

    // Apply album filter (filter by album title)
    if (filters?.albums && filters.albums.length > 0) {
      result = result.filter(album => 
        filters.albums.includes(album.title)
      );
    }

    // Apply sorting
    if (filters?.sortBy) {
      result.sort((a, b) => {
        switch (filters.sortBy) {
          case 'recent':
            // Sort by year descending (newest first)
            const yearA = a.year?.toString() || '0';
            const yearB = b.year?.toString() || '0';
            return yearB.localeCompare(yearA);
          
          case 'old':
            // Sort by year ascending (oldest first)
            const yearA2 = a.year?.toString() || '0';
            const yearB2 = b.year?.toString() || '0';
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
  }, [localAlbums, searchQuery, filters]);

  const filteredAlbums = getFilteredAlbums();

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
          <h2>Albums</h2>
        </div>
      </div>

      <SearchBar
        searchQuery={searchQuery}
        onSearchChange={setSearchQuery}
        onFilterClick={() => setIsFilterOpen(!isFilterOpen)}
      />

      <div className="music-grid">
        {filteredAlbums.map((album) => (
          <AlbumCard
            key={album.id}
            album={album}
            onClick={() => navigate(`/albums/${album.id}`)}
          />
        ))}
        
        {/* LoadMore button as last item in grid - only shows when not searching/filtering */}
        {!searchQuery && 
         (!filters?.artists || filters.artists.length === 0) && 
         (!filters?.genres || filters.genres.length === 0) && 
         !filters?.year && (
          <LoadMoreButton 
            loading={loading}
            hasMore={hasMore}
            onLoadMore={handleLoadMore}
          />
        )}
      </div>

      {filteredAlbums.length === 0 && !loading && (
        <div className="empty-state">
          <div className="empty-state-icon">🎵</div>
          <p>Aucun album trouvée</p>
        </div>
      )}
    </>
  );
}