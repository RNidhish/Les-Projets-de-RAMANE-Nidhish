import axios from 'axios';

// Utiliser une base URL commune pour toutes les requêtes API
const API_BASE_URL = 'http://localhost:8000';

const api = axios.create({
  baseURL: API_BASE_URL,
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
  }
});

api.interceptors.request.use((config) => {
  const token = sessionStorage.getItem('token');
  if (token) {
    // On ajoute le header Authorization avec le format "Bearer <token>"
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
}, (error) => {
  return Promise.reject(error);
});

export default api;

// Fetch tous les musiques avec pagination
export const getMusiques = async ({ page = 1, pageSize = 50 } = {}) => {
  try {
    const response = await api.get('/musiques', {
      params: {
        page,
        page_size: pageSize
      }
    });
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération des musiques :', error);
    return [];
  }
};

// Fetch les détails d'une musique par ID
export const getMusiqueDetail = async (musicId) => {
  try {
    const response = await api.get(`/musique/${musicId}`);
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération des détails de la musique :', error);
    return null;
  }
};

// Fetch les albums avec pagination
export const getAlbums = async ({ page = 1, pageSize = 50 } = {}) => {
  try {
    const response = await api.get('/albums', {
      params: {
        page,
        page_size: pageSize
      }
    });
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération des albums :', error);
    return [];
  }
};

// Fetch les détails d'un album par ID
export const getAlbumDetail = async (albumId) => {
  try {
    const response = await api.get(`/album/${albumId}`);
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération des détails de l\'album :', error);
    return null;
  }
};

// Fetch les artistes avec pagination
export const getArtistes = async ({ page = 1, pageSize = 50 } = {}) => {
  try {
    
    const response = await api.get('/artists', {
      params: {
        page,
        page_size: pageSize
      }
    });
        
    if (response.data === undefined || response.data === null) {
      console.warn('getArtistes: API returned null/undefined, returning empty array');
      return [];
    }
    
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération des artistes :', error);
    console.error('Error details:', {
      message: error.message,
      response: error.response?.data,
      status: error.response?.status
    });
    
    return [];
  }
};

// Fetch les détails d'un artiste par ID
export const getArtisteDetail = async (artisteId) => {
  try {
    const response = await api.get(`/artist/${artisteId}`);
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération des détails de l\'artiste :', error);
    return null;
  }
};

// Fetch tous les utilisateurs (admin only)
export const getAllUsers = async () => {
  try {
    const response = await api.get('/user');
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération des utilisateurs :', error);
    return [];
  }
};

// Fetch les détails d'un utilisateur par ID (admin only)
export const getUserDetail = async (userId) => {
  try {
    const response = await api.get(`/user/${userId}`);
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération des détails de l\'utilisateur :', error);
    return null;
  }
};

// Supprimer un utilisateur (admin only)
export const deleteUser = async (userId) => {
  try {
    console.log('Deleting user with ID:', userId);
    const response = await api.delete('/user', {
      data: { id: parseInt(userId) } 
    });
    console.log('Delete response:', response.data);
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la suppression de l\'utilisateur :', error);
    console.error('Error details:', error.response?.data);
    throw error;
  }
};

// Fetch la page principale (trending, top_rated, hidden_gems, latest, mood_based)
export const getMainPage = async ({ limit = 20 } = {}) => {
  try {
    const response = await api.get('/main', {
      params: { limit }
    });
    return response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération de la page principale :', error);
    return null;
  }
};