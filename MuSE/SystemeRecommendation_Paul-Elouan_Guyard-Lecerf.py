# Les commantaires present de ce code ont ete genere par IA

import pandas as pd
import numpy as np
from sklearn.preprocessing import StandardScaler
from sklearn.metrics.pairwise import cosine_similarity
from data_loader import get_music_database

class System5Trending:
    def __init__(self):
        self.df = get_music_database()
        # Les 8 variables réelles de votre table _audio_feature
        self.audio_vars = [
            'audio_feature_accousticness', 'audio_feature_danceability', 
            'audio_feature_energy', 'audio_feature_instrumentalness', 
            'audio_feature_liveness', 'audio_feature_speechiness', 
            'audio_feature_tempo', 'audio_feature_valence'
        ]

    def prepare_model(self):
        # 1. Standardisation des 8 features audio
        scaler = StandardScaler()
        scaled_audio = scaler.fit_transform(self.df[self.audio_vars])
        
        # 2. Variable binaire : Artiste dans le Top 10
        self.df['is_top_10'] = self.df['artist_rank'] <= 10
        
        # 3. Encodage One-Hot (Top 10 + Genres)
        top_encoded = pd.get_dummies(self.df['is_top_10'], prefix='top')
        genre_encoded = pd.get_dummies(self.df['genre_name'])
        
        # 4. Fusion dans la matrice de similarité
        self.matrix = np.hstack([scaled_audio, top_encoded.values, genre_encoded.values])

    def recommend(self, track_id, n=5):
        # Calcul de similarité cosinus 
        idx = self.df.index[self.df['track_id'] == track_id][0]
        sim_scores = cosine_similarity(self.matrix[idx].reshape(1, -1), self.matrix).flatten()
        self.df['similarity'] = sim_scores
        
        # Tri par Similarité ET par Intérêt (Trending)
        return self.df[self.df['track_id'] != track_id].sort_values(
            by=['similarity', 'track_interest'], 
            ascending=False
        ).head(n)
    
if __name__ == "__main__":
    # 1. Initialisation
    sys = System5Trending()
    sys.prepare_model()
    
    # 2. Sélection d'une musique de test
    test_id = sys.df['track_id'].iloc[0] 
    current_song = sys.df[sys.df['track_id'] == test_id].iloc[0]
    
    print(f"\nMusique actuelle : {current_song['track_title']} (Artiste: {current_song['artist_name']})")
    print(f"Genre: {current_song['genre_name']} | Intérêt: {current_song['track_interest']}")
    print("-" * 30)

    # 3. Calcul et affichage
    print("Calcul des recommandations en cours...")
    recommendations = sys.recommend(test_id, n=3)
    
    print("\nTOP 3 RECOMMANDATIONS (Similarité + Trending) :")
    for i, (idx, row) in enumerate(recommendations.iterrows(), 1):
        print(f"{i}. {row['track_title']} - {row['artist_name']}")
        print(f"   [Score Similarité: {row['similarity']:.4f} | Score Intérêt: {row['track_interest']}]")

# Output:

# /home/ariane/gits/sae_but3/bin/python /home/ariane/gits/sae_but3/SystemeRecommendation_Paul-Elouan_Guyard-Lecerf.py
# /home/ariane/gits/sae_but3/data_loader.py:53: FutureWarning: Downcasting object dtype arrays on .fillna, .ffill, .bfill is deprecated and will change in a future version. Call result.infer_objects(copy=False) instead. To opt-in to the future behavior, set `pd.set_option('future.no_silent_downcasting', True)`
#   df = df.fillna(0)

# Musique actuelle : Food (Artiste: AWOL)
# Genre: 0 | Intérêt: 4656.0
# ------------------------------
# Calcul des recommandations en cours...

# TOP 3 RECOMMANDATIONS (Similarité + Trending) :
# 1. The Letter feat. Mr. Nnaji - Produced by Drumatic - Mishoo the Drumkit
#    [Score Similarité: 0.9930 | Score Intérêt: 189.0]
# 2. Bitos - Niwouinwouin
#    [Score Similarité: 0.9905 | Score Intérêt: 1691.0]
# 3. Crazy?  Yes!  Dumb?  No! - The Mint Chicks
#    [Score Similarité: 0.9879 | Score Intérêt: 1733.0]