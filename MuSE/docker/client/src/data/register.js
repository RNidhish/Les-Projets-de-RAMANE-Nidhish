import api from './api';

/**
 * Envoie toutes les données du profil au backend
 * @param {Object} userData - L'objet contenant email, pwd, fv, audio_features, etc.
 */
export const register = async (userData) => {
  const response = await api.post('/register', userData);
  
  // Si ton backend renvoie un token dès l'inscription :
  if (response.data.access_token) {
    sessionStorage.setItem('token', response.data.access_token);
  }

  return response.data;
};

/**
 * Récupère les genres et langues disponibles pour le questionnaire
 */
export const getRegisterInfo = async () => {
  try {
    const response = await api.get('/registerInfo');
    return response.data;
  } catch (error) {
    console.error('Erreur registerInfo:', error);
    return { genres: [], langues: [] };
  }
};