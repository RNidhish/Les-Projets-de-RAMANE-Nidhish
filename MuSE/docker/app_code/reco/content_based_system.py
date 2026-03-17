# ==========================================
# CONTENT-BASED RECOMMENDATION SYSTEM (API Version)
# ==========================================

import pandas as pd
import numpy as np
import os
from sqlalchemy import create_engine
from sklearn.metrics.pairwise import cosine_similarity
from sklearn.preprocessing import StandardScaler
import warnings
from collections import Counter
from dotenv import load_dotenv

warnings.filterwarnings('ignore')
load_dotenv()

DB_USER = os.getenv("DB_USER_SYS")
DB_PASSWORD = os.getenv("DB_PASSWORD_SYS")
DB_HOST = os.getenv("DB_HOST")
DB_PORT = os.getenv("DB_PORT")
DB_NAME = os.getenv("DB_NAME")
SCHEMA_NAME = os.getenv("DB_SCHEMA")

DATABASE_URI = f'postgresql+psycopg2://{DB_USER}:{DB_PASSWORD}@{DB_HOST}:{DB_PORT}/{DB_NAME}'

class ContentBasedRecommender:
    def __init__(self, max_tracks=110000):
        self.engine = create_engine(DATABASE_URI)
        self.df_tracks = None
        self.features_normalized = None
        self.scaler = StandardScaler()
        self.max_tracks = max_tracks
        self.audio_features = [
            'audio_feature_accousticness', 'audio_feature_danceability', 
            'audio_feature_energy', 'audio_feature_instrumentalness',
            'audio_feature_liveness', 'audio_feature_speechiness',
            'audio_feature_tempo', 'audio_feature_valence'
        ]
    
    def load_data(self):
        limit_clause = f"LIMIT {self.max_tracks}" if self.max_tracks else ""
        try:
            query_tracks = f"""
            SELECT 
                t.track_id,
                af.audio_feature_accousticness, af.audio_feature_danceability,
                af.audio_feature_energy, af.audio_feature_instrumentalness,
                af.audio_feature_liveness, af.audio_feature_speechiness,
                af.audio_feature_tempo, af.audio_feature_valence,
                COALESCE(ARRAY_AGG(DISTINCT a.artist_name) FILTER (WHERE a.artist_name IS NOT NULL), ARRAY[]::text[]) as artist_names,
                COALESCE(ARRAY_AGG(DISTINCT g.genre_name) FILTER (WHERE g.genre_name IS NOT NULL), ARRAY[]::text[]) as genre_names
            FROM {SCHEMA_NAME}._track t
            LEFT JOIN {SCHEMA_NAME}._audio_feature af ON t.audio_feature_id = af.audio_feature_id
            LEFT JOIN {SCHEMA_NAME}._track_artist ta ON t.track_id = ta.track_id
            LEFT JOIN {SCHEMA_NAME}._artist a ON ta.artist_id = a.artist_id
            LEFT JOIN {SCHEMA_NAME}._track_genres tg ON t.track_id = tg.track_id
            LEFT JOIN {SCHEMA_NAME}._genre g ON g.genre_id = ANY(tg.genres)
            WHERE t.track_title IS NOT NULL
            GROUP BY t.track_id, af.audio_feature_id
            ORDER BY t.track_listens DESC
            {limit_clause}
            """
            self.df_tracks = pd.read_sql(query_tracks, self.engine)
            if len(self.df_tracks) == 0: return False
            
            for feat in self.audio_features:
                if feat in self.df_tracks.columns:
                    self.df_tracks[feat] = self.df_tracks[feat].fillna(self.df_tracks[feat].median())
            
            self.df_tracks['artist_names'] = self.df_tracks['artist_names'].apply(lambda x: x if isinstance(x, list) else [])
            self.df_tracks['genre_names'] = self.df_tracks['genre_names'].apply(lambda x: x if isinstance(x, list) else [])
            return True
        except Exception as e:
            print(f"Erreur chargement : {e}")
            return False
    
    def prepare_features(self):
        audio_matrix = self.df_tracks[self.audio_features].values
        audio_matrix_scaled = self.scaler.fit_transform(audio_matrix)
        artist_matrix = self._encode_artists()
        genre_matrix = self._encode_genres()
        self.features_normalized = np.hstack([audio_matrix_scaled, artist_matrix, genre_matrix])
        return self.features_normalized
    
    def _encode_artists(self, top_n=50):
        all_artists = [a for artists in self.df_tracks['artist_names'] if isinstance(artists, list) for a in artists]
        top_artists = [a for a, _ in Counter(all_artists).most_common(top_n)]
        matrix = np.zeros((len(self.df_tracks), len(top_artists)))
        for i, artists in enumerate(self.df_tracks['artist_names']):
            if isinstance(artists, list):
                for artist in artists:
                    if artist in top_artists: matrix[i, top_artists.index(artist)] = 1
        return matrix
    
    def _encode_genres(self, top_n=30):
        all_genres = [g for genres in self.df_tracks['genre_names'] if isinstance(genres, list) for g in genres]
        top_genres = [g for g, _ in Counter(all_genres).most_common(top_n)]
        matrix = np.zeros((len(self.df_tracks), len(top_genres)))
        for i, genres in enumerate(self.df_tracks['genre_names']):
            if isinstance(genres, list):
                for genre in genres:
                    if genre in top_genres: matrix[i, top_genres.index(genre)] = 1
        return matrix

GLOBAL_CB_RECOMMENDER = None

def get_cb_recommendations(track_id: int, n: int = 6):
    global GLOBAL_CB_RECOMMENDER
    if GLOBAL_CB_RECOMMENDER is None:
        print("initialisation...")
        GLOBAL_CB_RECOMMENDER = ContentBasedRecommender()
        if GLOBAL_CB_RECOMMENDER.load_data():
            GLOBAL_CB_RECOMMENDER.prepare_features()
            print("loaded")
        else:
            return []

    try:
        if track_id not in GLOBAL_CB_RECOMMENDER.df_tracks['track_id'].values:
            return []
        
        track_idx = GLOBAL_CB_RECOMMENDER.df_tracks[GLOBAL_CB_RECOMMENDER.df_tracks['track_id'] == track_id].index[0]
        track_features = GLOBAL_CB_RECOMMENDER.features_normalized[track_idx].reshape(1, -1)
        similarities = cosine_similarity(track_features, GLOBAL_CB_RECOMMENDER.features_normalized)[0]
        
        similar_indices = similarities.argsort()[::-1][1:n+1]
        
        reco_ids = GLOBAL_CB_RECOMMENDER.df_tracks.iloc[similar_indices]['track_id'].tolist()
        return reco_ids
    except Exception as e:
        print(f"Erreur Content-Based: {e}")
        return []