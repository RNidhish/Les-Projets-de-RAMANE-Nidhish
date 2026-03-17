import api from './api';

// IMPORTANT : Utilise l'URL absolue pour sortir du conteneur React vers l'API
const API_URL = 'http://localhost:8000'; 

export const login = async (email, password) => {
  const response = await api.post(`${API_URL}/login`, {
    email: email,
    pwd: password // Ton backend attend "pwd"
  });

  // Stockage selon le format de réponse que tu as reçu
  if (response.data.access_token) {
    sessionStorage.setItem('token', response.data.access_token);
    sessionStorage.setItem('role', response.data.role);
  }

  return response.data;
};