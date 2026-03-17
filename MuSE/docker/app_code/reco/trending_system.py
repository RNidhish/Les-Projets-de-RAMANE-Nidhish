import pandas as pd
import numpy as np
import os
from sqlalchemy import create_engine
import warnings
from dotenv import load_dotenv

warnings.filterwarnings('ignore')
load_dotenv()

DATABASE_URI = f'postgresql+psycopg2://{os.getenv("DB_USER_SYS")}:{os.getenv("DB_PASSWORD_SYS")}@{os.getenv("DB_HOST")}:{os.getenv("DB_PORT")}/{os.getenv("DB_NAME")}'
SCHEMA_NAME = os.getenv("DB_SCHEMA")

class TrendingRecommender:
    def __init__(self):
        self.engine = create_engine(DATABASE_URI)
        self.df_tracks = None
        
    def load_data(self):
        try:
            print("│ Chargement des musiques Tendances en mémoire...")
            query = f"""
            SELECT track_id, track_listens, track_favorites 
            FROM {SCHEMA_NAME}._track 
            WHERE track_title IS NOT NULL
            ORDER BY track_listens DESC LIMIT 50000
            """
            self.df_tracks = pd.read_sql(query, self.engine)
            self.df_tracks['trending_score'] = self.df_tracks['track_listens'].fillna(0) * 0.6 + self.df_tracks['track_favorites'].fillna(0) * 0.4
            return True
        except Exception as e:
            print(f"Erreur Trending: {e}")
            return False

GLOBAL_TRENDING = None

def get_trending_api(n=10):
    global GLOBAL_TRENDING
    if GLOBAL_TRENDING is None:
        GLOBAL_TRENDING = TrendingRecommender()
        GLOBAL_TRENDING.load_data()
    if GLOBAL_TRENDING.df_tracks is None or GLOBAL_TRENDING.df_tracks.empty: return []
    return GLOBAL_TRENDING.df_tracks.nlargest(n, 'trending_score')['track_id'].tolist()