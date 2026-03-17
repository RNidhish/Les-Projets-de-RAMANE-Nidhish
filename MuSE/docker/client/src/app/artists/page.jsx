import React, { useState, useEffect, useCallback } from 'react';
import { getArtistes } from '../../data/api';
import ArtisteCard from '../../components/ArtisteCard';
import SearchBar from '../../components/SearchBar';
import LoadMoreButton from '../../components/LoadMoreButton';

export default function ArtistListPage({
  favorites = new Set(),
  onToggleFavorite,
  isFilterOpen,
  setIsFilterOpen,
  filters = {
    genres: [],
    year: '',
    sortBy: 'recent'
  },
  setLocalArtists
}) {
  const [searchQuery, setSearchQuery] = useState('');
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState(1);
  const [hasMore, setHasMore] = useState(true);
  const [artists, setArtists] = useState([]);
  const [error, setError] = useState(null);

  // Fetch artist data from the API
  useEffect(() => {
    const fetchData = async () => {
      try {
        setLoading(true);
        setError(null);
        
        const data = await getArtistes({ page, pageSize: 50 });
        console.log('Données Artistes récupérées :', data);

        // Handle null/undefined
        if (data === null || data === undefined) {
          console.error('Received null or undefined data');
          setArtists([]);
          setHasMore(false);
          setError('No data received from server');
          return;
        }

        // Extract the actual artists array from various possible response structures
        let artistsArray = [];
        
        if (Array.isArray(data)) {
          artistsArray = data;
          //console.log('Data is direct array');
        } else if (typeof data === 'object') {
          if (Array.isArray(data.artists)) {
            artistsArray = data.artists;
            //console.log('Data has artists property');
          } else if (Array.isArray(data.data)) {
            artistsArray = data.data;
            //console.log('Data has data property');
          } else if (Array.isArray(data.items)) {
            artistsArray = data.items;
            //console.log('Data has items property');
          } else if (Array.isArray(data.results)) {
            artistsArray = data.results;
            //console.log('Data has results property');
          } else {
            console.error('Could not find array in response object:', Object.keys(data));
            setArtists([]);
            setHasMore(false);
            setError('Invalid data format from server');
            return;
          }
        } else {
          console.error('Data is neither array nor object:', data);
          setArtists([]);
          setHasMore(false);
          setError('Unexpected data type from server');
          return;
        }

        if (!Array.isArray(artistsArray)) {
          console.error('artistsArray is not an array:', artistsArray);
          setArtists([]);
          setHasMore(false);
          setError('Invalid data structure');
          return;
        }

        //console.log('Final artistsArray length:', artistsArray.length);
       // console.log('First artist:', artistsArray[0]);

        // NORMALIZE artist data to consistent field names
        const normalizedArtists = artistsArray.map((artist, index) => {
          // Handle different possible field name formats
          const normalized = {
            id: artist.artist_id,

            name: artist.artist_name,

            favorites: artist.artist_favorites,

            comments: artist.artist_comments,

            website: artist.artist_website === "No Data" ? null : artist.artist_website,

            url: artist.artist_url,

            handle: artist.artist_handle,

            bio: artist.artist_bio === "No Data" ? null : artist.artist_bio,

            location: {
              longitude: artist.artist_longitude === "No Data" ? null : parseFloat(artist.artist_longitude),
              latitude: artist.artist_latitude === "No Data" ? null : parseFloat(artist.artist_latitude),
            },

            wikipediaPage: artist.artist_wikipedia_page === "No Data" ? null : artist.artist_wikipedia_page,

            dateCreated: artist.artist_date_created,

            activeYearBegin: artist.artist_active_year_begin,

            activeYearEnd: artist.artist_active_year_begin,

            image: artist.image_url,

            genre: artist.genre,
          };

          return normalized;
        });

        //console.log('Normalized first artist:', normalizedArtists[0]);

        // Update pagination state
        const arrayLength = normalizedArtists.length;
        if (arrayLength < 50) {
          setHasMore(false);
        }

        // Update artists state
        if (page === 1) {
          setArtists(normalizedArtists);
          //console.log('Set initial artists:', normalizedArtists.length);
          if (setLocalArtists) setLocalArtists(normalizedArtists);
        } else {
          setArtists(prev => {
            const newArtists = [...prev, ...normalizedArtists];
            console.log('Appended artists. Total:', newArtists.length);
            if (setLocalArtists) setLocalArtists(newArtists);
            return newArtists;
          });
        }
        
      } catch (error) {
        console.error('Error in fetchData:', error);
        console.error('Error stack:', error.stack);
        setArtists([]);
        setHasMore(false);
        setError(error.message || 'Failed to fetch artists');
      } finally {
        setLoading(false);
      }
    };

    fetchData();
  }, [page, setLocalArtists]);

  // Real-time filtering
  const getFilteredArtists = useCallback(() => {
    if (!Array.isArray(artists) || artists.length === 0) {
      return [];
    }
    
    let result = [...artists];

    if (searchQuery) {
      result = result.filter(artist =>
        artist?.name?.toLowerCase().includes(searchQuery.toLowerCase()) ||
        artist?.genre?.toLowerCase().includes(searchQuery.toLowerCase())
      );
    }

    if (filters?.genres && filters.genres.length > 0) {
      result = result.filter(artist => 
        filters.genres.includes(artist.genre)
      );
    }

    if (filters?.year) {
      result = result.filter(artist => {
        const artistYear = artist?.activeYearBegin?.toString() || '';
        return artistYear.includes(filters.year);
      });
    }

    if (filters?.sortBy) {
      result.sort((a, b) => {
        switch (filters.sortBy) {
          case 'recent':
            return (b?.name || '').localeCompare(a?.name || '');
          case 'old':
            return (a?.name || '').localeCompare(b?.name || '');
          case 'a-z':
            return (a?.name || '').localeCompare(b?.name || '');
          case 'z-a':
            return (b?.name || '').localeCompare(a?.name || '');
          default:
            return 0;
        }
      });
    }

    // console.log('Filtered to', result.length, 'artists');
    return result;
  }, [artists, searchQuery, filters]);

  const filteredArtists = getFilteredArtists();

  const handleLoadMore = () => {
    if (!loading && hasMore) {
      console.log('Loading page', page + 1);
      setPage(prev => prev + 1);
    }
  };

  if (loading && page === 1) {
    return <div className="loading-container">Chargement des artistes...</div>;
  }

  if (error && page === 1) {
    return (
      <div className="error-container">
        <p>Erreur: {error}</p>
        <button onClick={() => window.location.reload()}>Réessayer</button>
      </div>
    );
  }

  return (
    <>
      <div className="header">
        <div>
          <h2>Artistes</h2>
          
        </div>
      </div>

      <SearchBar
        searchQuery={searchQuery}
        onSearchChange={setSearchQuery}
        onFilterClick={() => setIsFilterOpen(!isFilterOpen)}
        placeholder="Recherche par artiste ou genre"
      />

      {/* <pre>{JSON.stringify(filteredArtists, null, 2)}</pre> */}


      <div className="music-grid">
        {Array.isArray(filteredArtists) && filteredArtists.length > 0 ? (
          filteredArtists.map((artist, index) => {
            // Extra safety check
            if (!artist) {
              console.warn('Null artist at index', index);
              return null;
            }
            
            return (
              <ArtisteCard
                key={artist.id || `artist-${index}`}
                artist={artist}
                isFavorite={favorites.has(artist.id)}
                onToggleFavorite={onToggleFavorite}
              />
            );
          })
        ) : null}
        
        {!searchQuery && 
         !filters?.year && (
          <LoadMoreButton 
            loading={loading}
            hasMore={hasMore}
            onLoadMore={handleLoadMore}
          />
        )}
      </div>

      {(!filteredArtists || filteredArtists.length === 0) && !loading && (
        <div className="empty-state">
          <div className="empty-state-icon">🎤</div>
          <p>Aucun artiste trouvé</p>
          {error && <p style={{ fontSize: '12px', marginTop: '10px', color: '#f44' }}>{error}</p>}
        </div>
      )}
    </>
  );
}