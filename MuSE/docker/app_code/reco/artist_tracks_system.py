# ==========================================
# ARTIST TRACKS RECOMMENDATION SYSTEM (API Version)
# ==========================================

import pandas as pd
import numpy as np
import os
from sqlalchemy import create_engine
import warnings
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

class ArtistTracksRecommender:
    def __init__(self, max_tracks=110000):
        self.engine = create_engine(DATABASE_URI)
        self.df_tracks = None
        self.max_tracks = max_tracks
        
    def load_data(self):
        try:
            print("│ Chargement des musiques de l'artiste en mémoire...")
            query_tracks = f"""
            SELECT 
                t.track_id,
                t.track_listens,
                t.track_favorites,
                ARRAY_AGG(DISTINCT ta.artist_id) FILTER (WHERE ta.artist_id IS NOT NULL) as artist_ids
            FROM {SCHEMA_NAME}._track t
            LEFT JOIN {SCHEMA_NAME}._track_artist ta ON t.track_id = ta.track_id
            GROUP BY t.track_id
            LIMIT {self.max_tracks if self.max_tracks else 'ALL'}
            """
            self.df_tracks = pd.read_sql(query_tracks, self.engine)
            
            self.df_tracks['artist_ids'] = self.df_tracks['artist_ids'].apply(
                lambda x: x if isinstance(x, list) else []
            )
            
            # Calcul du score de popularité
            self.df_tracks['popularity_score'] = (
                np.log1p(self.df_tracks['track_listens'].fillna(0)) * 0.7 +
                np.log1p(self.df_tracks['track_favorites'].fillna(0)) * 0.3
            )
            return True
        except Exception as e:
            print(f"Erreur chargement ArtistTracks: {e}")
            return False

GLOBAL_ARTIST_TRACKS = None

def get_top_tracks_api(artist_id: int, n: int = 6):
    """Retourne les IDs des meilleures musiques d'un artiste donné."""
    global GLOBAL_ARTIST_TRACKS
    if GLOBAL_ARTIST_TRACKS is None:
        GLOBAL_ARTIST_TRACKS = ArtistTracksRecommender()
        GLOBAL_ARTIST_TRACKS.load_data()
        
    if GLOBAL_ARTIST_TRACKS.df_tracks is None:
        return []
        
    # On filtre les musiques où l'artiste apparait
    mask = GLOBAL_ARTIST_TRACKS.df_tracks['artist_ids'].apply(lambda x: artist_id in x)
    tracks = GLOBAL_ARTIST_TRACKS.df_tracks[mask]
    
    if tracks.empty:
        return []
        
    top_tracks = tracks.nlargest(n, 'popularity_score')
    return top_tracks['track_id'].tolist()