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

class LatestRecommender:
    def __init__(self):
        self.engine = create_engine(DATABASE_URI)
        self.df_tracks = None
        
    def load_data(self):
        try:
            print("│ Chargement des Dernières Nouveautés en mémoire...")
            query = f"""
            SELECT track_id, track_creation_date 
            FROM {SCHEMA_NAME}._track 
            WHERE track_title IS NOT NULL AND track_creation_date IS NOT NULL
            ORDER BY track_creation_date DESC LIMIT 5000
            """
            self.df_tracks = pd.read_sql(query, self.engine)
            return True
        except Exception as e:
            print(f"Erreur LatestRecommender: {e}")
            return False

GLOBAL_LATEST = None

def get_latest_api(n=10):
    global GLOBAL_LATEST
    if GLOBAL_LATEST is None:
        GLOBAL_LATEST = LatestRecommender()
        GLOBAL_LATEST.load_data()
        
    if GLOBAL_LATEST.df_tracks is None or GLOBAL_LATEST.df_tracks.empty: 
        return []
        
    # Retourne simplement les N premiers (ils sont déjà triés par date décroissante dans la requête)
    return GLOBAL_LATEST.df_tracks.head(n)['track_id'].tolist()