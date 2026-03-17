import React, { useState, useEffect, useCallback } from 'react';
import './style_global.css';

import { musicData } from './data/musicData';

import Sidebar from './components/Sidebar';
import FilterSidebar from './components/FilterSidebar';
import Toast from './components/Toast';
import MusicPlayer from './components/MusicPlayer';
import { MusicPlayerProvider } from './contexts/MusicPlayerContext';

import MusicListPage from './app/music/page';
import MusicDetailPage from './app/music/[id]/page';
import ArtistsPage from './app/artists/page';
import ArtistDetailPage from './app/artists/[id]/page';
import AlbumsPage from './app/albums/page';
import AlbumDetailPage from './app/albums/[id]/page';
import PourVousPage from './app/pourvous/page';
import UserDetailPage from './app/pourvous/[id]/page';
import LoginPage from './app/login/page';
import SignupPage from './app/signup/page';
import SignupArtistPage from './app/signupArtist/page';
import ProfilePage from './app/profile/page';   
import ContactPage from './app/Contact';
import HomePage from './app/page';

// Custom Router
function useRouter() {
  const [currentPath, setCurrentPath] = useState(window.location.pathname);

  useEffect(() => {
    const onLocationChange = () => setCurrentPath(window.location.pathname);
    window.addEventListener('popstate', onLocationChange);
    return () => window.removeEventListener('popstate', onLocationChange);
  }, []);

  const navigate = (path) => {
    window.history.pushState({}, '', path);
    setCurrentPath(path);
  };

  return { currentPath, navigate };
}

// Route matcher
function matchRoute(pattern, path) {
  const patternParts = pattern.split('/').filter(Boolean);
  const pathParts = path.split('/').filter(Boolean);

  if (patternParts.length !== pathParts.length) return null;

  const params = {};
  for (let i = 0; i < patternParts.length; i++) {
    if (patternParts[i].startsWith(':')) {
      params[patternParts[i].slice(1)] = pathParts[i];
    } else if (patternParts[i] !== pathParts[i]) {
      return null;
    }
  }
  return params;
}

export default function App() {
  const { currentPath } = useRouter();
  const [favorites, setFavorites] = useState(new Set());
  const [toast, setToast] = useState(null);
  const [isFilterOpen, setIsFilterOpen] = useState(false);
  const [filters, setFilters] = useState({
    artists: [],
    albums: [],
    genres: [],
    roles: [],
    year: '',
    sortBy: 'recent'
  });
  const [localMusic, setLocalMusic] = useState([]);
  const [localAlbums, setLocalAlbums] = useState([]);
  const [localArtists, setLocalArtists] = useState([]);

  // Reset only filters and sidebar state on route change — never touch localData
  useEffect(() => {
    setIsFilterOpen(false);
    setFilters({
      artists: [],
      albums: [],
      genres: [],
      roles: [],
      year: '',
      sortBy: 'recent'
    });
  }, [currentPath]);

  const toggleFavorite = (id) => {
    const music = musicData.find(m => m.id === id);
    const newFavorites = new Set(favorites);

    if (newFavorites.has(id)) {
      newFavorites.delete(id);
      setToast({ message: `"${music?.title || 'Item'}" retiré des favoris`, type: 'removed' });
    } else {
      newFavorites.add(id);
      setToast({ message: `"${music?.title || 'Item'}" ajouté aux favoris`, type: 'added' });
    }
    setFavorites(newFavorites);
  };

  const handleFiltersChange = useCallback((newFilters) => setFilters(newFilters), []);
  
  // Wrap state setters in useCallback to ensure stable references
  const handleSetLocalMusic = useCallback((data) => {
    //console.log('Setting localMusic:', data.length);
    setLocalMusic(data);
  }, []);
  
  const handleSetLocalAlbums = useCallback((data) => {
    //console.log('Setting localAlbums:', data.length); 
    setLocalAlbums(data);
  }, []);

  const handleSetLocalArtists = useCallback((data) => {
    setLocalArtists(data);
  }, []);

  const sharedProps = {
    favorites,
    onToggleFavorite: toggleFavorite,
    isFilterOpen,
    setIsFilterOpen,
    filters,
    onFiltersChange: handleFiltersChange,
    localMusic,
    setLocalMusic: handleSetLocalMusic,
    localAlbums,
    setLocalAlbums: handleSetLocalAlbums,
    localArtists,
    setLocalArtists: handleSetLocalArtists,
  };

  const renderRoute = () => {
    // ── Auth──
    if (currentPath === '/login')         return <LoginPage />;
    if (currentPath === '/signup')        return <SignupPage />;
    if (currentPath === '/signupArtist')  return <SignupArtistPage />;
    if (currentPath === '/profile')       return <ProfilePage />;
    if (currentPath === '/contact')       return <ContactPage />;

    // ── Routes with sidebar layout ──
    let content;

    if (currentPath === '/')                         content = <HomePage {...sharedProps} />;
    else if (currentPath === '/music')               content = <MusicListPage {...sharedProps} />;
    else if (matchRoute('/music/:id', currentPath))  content = <MusicDetailPage {...sharedProps} />;
    else if (currentPath === '/albums')              content = <AlbumsPage {...sharedProps} />;
    else if (matchRoute('/albums/:id', currentPath)) content = <AlbumDetailPage {...sharedProps} />;
    else if (currentPath === '/artists')             content = <ArtistsPage {...sharedProps} />;
    else if (matchRoute('/artists/:id', currentPath))content = <ArtistDetailPage {...sharedProps} />;
    else if (currentPath === '/pourvous')            content = <PourVousPage {...sharedProps} />;
    else if (matchRoute('/pourvous/:id', currentPath))content = <UserDetailPage {...sharedProps} />;
    else                                             content = <HomePage {...sharedProps} />;

    return (
      <>
        <div className="container">
          <Sidebar />
          <main className="main-content">{content}</main>
          {(currentPath === '/music' || currentPath === '/albums') && (
            <FilterSidebar
              isOpen={isFilterOpen}
              onFiltersChange={handleFiltersChange}
              musicData={currentPath === '/music' ? localMusic : localAlbums}
              pageType={currentPath === '/music' ? 'music' : 'albums'}
            />
          )}
          {currentPath === '/artists' && (
            <FilterSidebar
              isOpen={isFilterOpen}
              onFiltersChange={handleFiltersChange}
              musicData={localArtists}
              pageType="artists"
            />
          )}
          {currentPath === '/pourvous' && (
            <FilterSidebar
              isOpen={isFilterOpen}
              onFiltersChange={handleFiltersChange}
              musicData={[]} // Users FilterSidebar doesn't need user data
              pageType="users"
            />
          )}
        </div>
        {toast && (
          <Toast
            message={toast.message}
            type={toast.type}
            onClose={() => setToast(null)}
          />
        )}
      </>
    );
  };

  return (
    <MusicPlayerProvider>
      <>
        {renderRoute()}
        <MusicPlayer />
      </>
    </MusicPlayerProvider>
  );
}

// Export navigate function for use in other components
export const navigate = (path) => {
  window.history.pushState({}, '', path);
  window.dispatchEvent(new PopStateEvent('popstate'));
};