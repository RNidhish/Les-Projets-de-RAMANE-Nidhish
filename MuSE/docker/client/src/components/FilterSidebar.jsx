import React, { useState, useEffect, useCallback, useRef } from 'react';

const FilterSidebar = ({ isOpen, onFiltersChange, musicData = [], pageType = 'music' }) => {
  const [selectedArtists, setSelectedArtists] = useState([]);
  const [selectedAlbums, setSelectedAlbums] = useState([]);
  const [selectedGenres, setSelectedGenres] = useState([]);
  const [selectedRoles, setSelectedRoles] = useState([]);
  const [yearInput, setYearInput] = useState('');
  const [sortBy, setSortBy] = useState('recent');

  const onFiltersChangeRef = useRef(onFiltersChange);
  useEffect(() => {
    onFiltersChangeRef.current = onFiltersChange;
  }, [onFiltersChange]);

  // Extract unique artists, albums, and genres from music data (not applicable for users pageType)
  const artists = (pageType !== 'artists' && pageType !== 'users')
    ? [...new Set(musicData.map(m => m.artist).filter(Boolean))].sort()
    : [];
  // For albums page, extract album titles; for music page, extract album property
  const albums = pageType === 'albums'
    ? [...new Set(musicData.map(m => m.title).filter(Boolean))].sort()
    : pageType === 'music'
      ? [...new Set(musicData.map(m => m.album).filter(Boolean))].sort()
      : [];
  
  // For genres - if artists page has no data, use common genres
  let genres = [];
  if (pageType === 'music' || pageType === 'artists') {
    if (musicData && musicData.length > 0) {
      genres = [...new Set(musicData.map(m => m.genre).filter(Boolean))].sort();
    }
  }

  // Apply filters in real-time — onFiltersChange intentionally excluded from
  useEffect(() => {
    onFiltersChangeRef.current({
      artists: selectedArtists,
      albums: selectedAlbums,
      genres: selectedGenres,
      roles: selectedRoles,
      year: yearInput,
      sortBy: sortBy
    });
  }, [selectedArtists, selectedAlbums, selectedGenres, selectedRoles, yearInput, sortBy]);

  const toggleArtist = useCallback((artist) => {
    setSelectedArtists(prev =>
      prev.includes(artist)
        ? prev.filter(a => a !== artist)
        : [...prev, artist]
    );
  }, []);

  const toggleAlbum = useCallback((album) => {
    setSelectedAlbums(prev =>
      prev.includes(album)
        ? prev.filter(a => a !== album)
        : [...prev, album]
    );
  }, []);

  const toggleGenre = useCallback((genre) => {
    setSelectedGenres(prev =>
      prev.includes(genre)
        ? prev.filter(g => g !== genre)
        : [...prev, genre]
    );
  }, []);

  const toggleRole = useCallback((role) => {
    setSelectedRoles(prev =>
      prev.includes(role)
        ? prev.filter(r => r !== role)
        : [...prev, role]
    );
  }, []);

  const handleReset = useCallback(() => {
    setSelectedArtists([]);
    setSelectedAlbums([]);
    setSelectedGenres([]);
    setSelectedRoles([]);
    setYearInput('');
    setSortBy('recent');
  }, []);

  const sortOptions = pageType === 'users'
    ? [
        { value: 'recent', label: 'Plus récent' },
        { value: 'a-z',    label: 'A → Z' },
        { value: 'z-a',    label: 'Z → A' }
      ]
    : [
        { value: 'recent', label: 'Plus récent' },
        { value: 'old',    label: 'Plus ancien' },
        { value: 'a-z',    label: 'A → Z' },
        { value: 'z-a',    label: 'Z → A' }
      ];

  return (
    <aside className={`filter-sidebar ${isOpen ? 'open' : ''}`}>
      {/* Header similar to logo section */}
      <div className="logo">
        <h1>Filtres</h1>
        <p>Affinez votre recherche</p>
      </div>

      {/* Filter sections similar to nav-menu */}
      <div className="filter-menu">
        {/* Sort Section */}
        <div className="filter-section">
          <h3 className="filter-section-title">Trier par</h3>
          <div className="filter-options">
            {sortOptions.map((option) => (
              <div
                key={option.value}
                className={`nav-item ${sortBy === option.value ? 'active' : ''}`}
                onClick={() => setSortBy(option.value)}
              >
                <span className="filter-checkbox">
                  {sortBy === option.value && '✓'}
                </span>
                <span>{option.label}</span>
              </div>
            ))}
          </div>
        </div>

        {/* Rôle Section - Only show on users page */}
        {pageType === 'users' && (
          <div className="filter-section">
            <h3 className="filter-section-title">
              Rôle
              {selectedRoles.length > 0 && (
                <span className="filter-count">{selectedRoles.length}</span>
              )}
            </h3>
            <div className="filter-options">
              {['user', 'admin'].map((role) => (
                <div
                  key={role}
                  className={`nav-item ${selectedRoles.includes(role) ? 'active' : ''}`}
                  onClick={() => toggleRole(role)}
                >
                  <span className="filter-checkbox">
                    {selectedRoles.includes(role) && '✓'}
                  </span>
                  <span>{role.charAt(0).toUpperCase() + role.slice(1)}</span>
                </div>
              ))}
            </div>
          </div>
        )}

        {/* Genre Section - Only show on music page */}
        {(pageType === 'music' || pageType === 'artists') && (
          <div className="filter-section">
            <h3 className="filter-section-title">
              Genre
              {selectedGenres.length > 0 && (
                <span className="filter-count">{selectedGenres.length}</span>
              )}
            </h3>
            <div className="filter-options">
              {genres.map((genre) => (
                <div
                  key={genre}
                  className={`nav-item ${selectedGenres.includes(genre) ? 'active' : ''}`}
                  onClick={() => toggleGenre(genre)}
                >
                  <span className="filter-checkbox">
                    {selectedGenres.includes(genre) && '✓'}
                  </span>
                  <span>{genre}</span>
                </div>
              ))}
            </div>
          </div>
        )}

        {/* Artist Section - Show only on music page */}
        {pageType === 'music' && (
          <div className="filter-section">
            <h3 className="filter-section-title">
              Artiste
              {selectedArtists.length > 0 && (
                <span className="filter-count">{selectedArtists.length}</span>
              )}
            </h3>
            <div className="filter-options">
              {artists.map((artist) => (
                <div
                  key={artist}
                  className={`nav-item ${selectedArtists.includes(artist) ? 'active' : ''}`}
                  onClick={() => toggleArtist(artist)}
                >
                  <span className="filter-checkbox">
                    {selectedArtists.includes(artist) && '✓'}
                  </span>
                  <span>{artist}</span>
                </div>
              ))}
            </div>
          </div>
        )}

        {/* Year Section with Input - Show on all pages except users */}
        {pageType !== 'users' && (
        <div className="filter-section">
          <h3 className="filter-section-title">Année</h3>
          <div className="year-input-container">
            <input
              type="text"
              className="year-input"
              placeholder="Ex: 2024"
              value={yearInput}
              onChange={(e) => setYearInput(e.target.value)}
              maxLength="4"
            />
          </div>
        </div>
        )}

        {/* Album Section - Only show on music and albums page */}
        {(pageType === 'music' || pageType === 'albums') && (
          <div className="filter-section">
            <h3 className="filter-section-title">
              Album
              {selectedAlbums.length > 0 && (
                <span className="filter-count">{selectedAlbums.length}</span>
              )}
            </h3>
            <div className="filter-options">
              {albums.map((album) => (
                <div
                  key={album}
                  className={`nav-item ${selectedAlbums.includes(album) ? 'active' : ''}`}
                  onClick={() => toggleAlbum(album)}
                >
                  <span className="filter-checkbox">
                    {selectedAlbums.includes(album) && '✓'}
                  </span>
                  <span>{album}</span>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>

      {/* Reset button similar to profile-section */}
      <div className="profile-section">
        <div
          className="profile-item"
          onClick={handleReset}
          style={{ cursor: 'pointer' }}
        >
          <span className="nav-icon">↻</span>
          <span>Réinitialiser</span>
        </div>
      </div>
    </aside>
  );
};

export default FilterSidebar;