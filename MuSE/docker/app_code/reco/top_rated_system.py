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

class TopRatedRecommender:
    def __init__(self):
        self.engine = create_engine(DATABASE_URI)
        self.df_tracks = None
        
    def load_data(self):
        try:
            print("│ Chargement des musiques Mieux Notées en mémoire...")
            query = f"""
            SELECT track_id, track_listens, track_favorites 
            FROM {SCHEMA_NAME}._track 
            WHERE track_title IS NOT NULL
            ORDER BY track_favorites DESC LIMIT 50000
            """
            self.df_tracks = pd.read_sql(query, self.engine)
            self.df_tracks['rating_score'] = np.log1p(self.df_tracks['track_listens'].fillna(0)) * 0.5 + np.log1p(self.df_tracks['track_favorites'].fillna(0)) * 0.5
            return True
        except Exception as e:
            return False

GLOBAL_TOP_RATED = None

def get_top_rated_api(n=10):
    global GLOBAL_TOP_RATED
    if GLOBAL_TOP_RATED is None:
        GLOBAL_TOP_RATED = TopRatedRecommender()
        GLOBAL_TOP_RATED.load_data()
    if GLOBAL_TOP_RATED.df_tracks is None or GLOBAL_TOP_RATED.df_tracks.empty: return []
    return GLOBAL_TOP_RATED.df_tracks.nlargest(n, 'rating_score')['track_id'].tolist()