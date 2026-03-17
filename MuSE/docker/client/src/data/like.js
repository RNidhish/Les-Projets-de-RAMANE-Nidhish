import api from './api'

export const like = async(musicId, userId) => {
    const response = await api.post('/musique/like', {
        user_id : userId,
        music_id : musicId
    });
    return response
};