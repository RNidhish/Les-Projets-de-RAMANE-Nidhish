import React, { useState, useEffect } from 'react';
import { navigate } from '../../../hooks/useNavigate';
import api from '../../../data/api';
import UserCard from '../../../components/UserCard';
import SearchBar from '../../../components/SearchBar';

export default function UsersPage({
  isFilterOpen,
  setIsFilterOpen,
  filters = {},
  onFiltersChange,
}) {
  const [loading, setLoading] = useState(true);
  const [searchQuery, setSearchQuery] = useState('');
  const [userRole, setUserRole] = useState(null);
  const [roleChecked, setRoleChecked] = useState(false);
  // USE INTERNAL STATE instead of parent state
  const [users, setUsers] = useState([]);

  useEffect(() => {
    const role = sessionStorage.getItem('role');
    setUserRole(role);
    setRoleChecked(true);

    if (role !== 'admin') {
      navigate('/');
      return;
    }

    fetchUsers();
  }, []);

  const fetchUsers = async () => {
    try {
      setLoading(true);
      const response = await api.get('/user');
      const data = response.data || [];
      console.log('Users fetched:', data);
      // Set internal state directly
      setUsers(data);
    } catch (error) {
      console.error('Error fetching users:', error);
      setUsers([]);
    } finally {
      setLoading(false);
    }
  };

  // Wait until role has been checked before rendering anything
  if (!roleChecked) {
    return <div className="loading-container">Chargement...</div>;
  }

  // Redirect was called, render nothing while navigating
  if (userRole !== 'admin') {
    return null;
  }

  // Filter + sort pipeline driven by FilterSidebar filters
  const selectedRoles = filters?.roles || [];
  const sortBy = filters?.sortBy || 'recent';

  const filteredUsers = users
    .filter(user => {
      // Search filter
      if (searchQuery) {
        const q = searchQuery.toLowerCase();
        const name = (user.user_name || '').toLowerCase();
        const email = (user.user_email || '').toLowerCase();
        const role = (user.role || '').toLowerCase();
        if (!name.includes(q) && !email.includes(q) && !role.includes(q)) {
          return false;
        }
      }
      
      // Role filter
      if (selectedRoles.length > 0) {
        const role = (user.role || 'user').toLowerCase();
        if (!selectedRoles.includes(role)) {
          return false;
        }
      }
      
      return true;
    })
    .sort((a, b) => {
      const nameA = (a.user_name || '').toLowerCase();
      const nameB = (b.user_name || '').toLowerCase();
      if (sortBy === 'a-z') return nameA.localeCompare(nameB);
      if (sortBy === 'z-a') return nameB.localeCompare(nameA);
      return 0;
    });


  if (loading) {
    return <div className="loading-container">Chargement des utilisateurs...</div>;
  }

  return (
    <>
      <div className="header">
        <div>
          <h2>Gestion des utilisateurs</h2>
          <p>{filteredUsers.length} utilisateur{filteredUsers.length > 1 ? 's' : ''}</p>
        </div>
      </div>

      <SearchBar
        searchQuery={searchQuery}
        onSearchChange={setSearchQuery}
        onFilterClick={() => setIsFilterOpen(!isFilterOpen)}
        placeholder="Rechercher un utilisateur..."
      />

      <div className="users-grid">
        {filteredUsers.map(user => (
          <UserCard
            key={user.user_id || user.id}
            user={user}
            onClick={() => navigate(`/pourvous/${user.user_id || user.id}`)}
          />
        ))}
      </div>

      {filteredUsers.length === 0 && !loading && (
        <div className="empty-state">
          <div className="empty-state-icon">👤</div>
          <p>Aucun utilisateur trouvé</p>
          <p style={{ fontSize: '12px', marginTop: '10px', color: '#888' }}>
            Total users loaded: {users.length}
          </p>
        </div>
      )}
    </>
  );
}