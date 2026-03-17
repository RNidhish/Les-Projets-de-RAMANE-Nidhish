# ==========================================
# ARTIST ALBUMS RECOMMENDATION SYSTEM (API Version)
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

class ArtistAlbumsRecommender:
    def __init__(self, max_tracks=110000):
        self.engine = create_engine(DATABASE_URI)
        self.df_albums = None
        
    def load_data(self):
        try:
            print("│ Chargement des albums de l'artiste en mémoire...")
            query_albums = f"""
            SELECT 
                a.album_id,
                a.album_listens,
                a.album_favorites,
                ARRAY_AGG(DISTINCT aa.artist_id) FILTER (WHERE aa.artist_id IS NOT NULL) as artist_ids
            FROM {SCHEMA_NAME}._album a
            LEFT JOIN {SCHEMA_NAME}._album_artist aa ON a.album_id = aa.album_id
            GROUP BY a.album_id
            """
            self.df_albums = pd.read_sql(query_albums, self.engine)
            
            self.df_albums['artist_ids'] = self.df_albums['artist_ids'].apply(
                lambda x: x if isinstance(x, list) else []
            )
            
            # Calcul du score de popularité
            self.df_albums['popularity_score'] = (
                np.log1p(self.df_albums['album_listens'].fillna(0)) * 0.7 +
                np.log1p(self.df_albums['album_favorites'].fillna(0)) * 0.3
            )
            return True
        except Exception as e:
            print(f"Erreur chargement ArtistAlbums: {e}")
            return False

GLOBAL_ARTIST_ALBUMS = None

def get_top_albums_api(artist_id: int, n: int = 6):
    """Retourne les IDs des meilleurs albums d'un artiste donné."""
    global GLOBAL_ARTIST_ALBUMS
    if GLOBAL_ARTIST_ALBUMS is None:
        GLOBAL_ARTIST_ALBUMS = ArtistAlbumsRecommender()
        GLOBAL_ARTIST_ALBUMS.load_data()
        
    if GLOBAL_ARTIST_ALBUMS.df_albums is None:
        return []
        
    # On filtre les albums où l'artiste apparait
    mask = GLOBAL_ARTIST_ALBUMS.df_albums['artist_ids'].apply(lambda x: artist_id in x)
    albums = GLOBAL_ARTIST_ALBUMS.df_albums[mask]
    
    if albums.empty:
        return []
        
    top_albums = albums.nlargest(n, 'popularity_score')
    return top_albums['album_id'].tolist()