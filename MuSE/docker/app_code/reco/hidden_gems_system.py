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

class HiddenGemsRecommender:
    def __init__(self):
        self.engine = create_engine(DATABASE_URI)
        self.df_tracks = None
        
    def load_data(self):
        try:
            print("│ Chargement des Pépites Cachées en mémoire...")
            query = f"""
            SELECT t.track_id, t.track_listens, af.audio_feature_energy, af.audio_feature_valence, af.audio_feature_danceability, af.audio_feature_accousticness
            FROM {SCHEMA_NAME}._track t
            JOIN {SCHEMA_NAME}._audio_feature af ON t.audio_feature_id = af.audio_feature_id
            WHERE t.track_title IS NOT NULL
            """
            self.df_tracks = pd.read_sql(query, self.engine)
            
            for col in ['audio_feature_energy', 'audio_feature_valence', 'audio_feature_danceability', 'audio_feature_accousticness']:
                self.df_tracks[col] = self.df_tracks[col].fillna(self.df_tracks[col].median())
                
            self.df_tracks['quality_score'] = (
                self.df_tracks['audio_feature_energy'] * 0.3 +
                self.df_tracks['audio_feature_valence'] * 0.3 +
                self.df_tracks['audio_feature_danceability'] * 0.2 +
                (1 - self.df_tracks['audio_feature_accousticness']) * 0.2
            )
            return True
        except Exception as e:
            return False

GLOBAL_HIDDEN_GEMS = None

def get_hidden_gems_api(n=10):
    global GLOBAL_HIDDEN_GEMS
    if GLOBAL_HIDDEN_GEMS is None:
        GLOBAL_HIDDEN_GEMS = HiddenGemsRecommender()
        GLOBAL_HIDDEN_GEMS.load_data()
        
    if GLOBAL_HIDDEN_GEMS.df_tracks is None or GLOBAL_HIDDEN_GEMS.df_tracks.empty: return []
    
    df = GLOBAL_HIDDEN_GEMS.df_tracks
    popularity_threshold = df['track_listens'].quantile(0.3)
    candidates = df[df['track_listens'] < popularity_threshold].copy()
    
    if candidates.empty: return []
    
    candidates['hidden_score'] = candidates['quality_score'] * 0.7 + (1 / np.log1p(candidates['track_listens'] + 1)) * 0.3
    return candidates.nlargest(n, 'hidden_score')['track_id'].tolist()