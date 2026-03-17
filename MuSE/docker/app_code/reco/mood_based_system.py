import pandas as pd
import numpy as np
import os
from sqlalchemy import create_engine
from datetime import datetime
import warnings
from dotenv import load_dotenv

warnings.filterwarnings('ignore')
load_dotenv()

DATABASE_URI = f'postgresql+psycopg2://{os.getenv("DB_USER_SYS")}:{os.getenv("DB_PASSWORD_SYS")}@{os.getenv("DB_HOST")}:{os.getenv("DB_PORT")}/{os.getenv("DB_NAME")}'
SCHEMA_NAME = os.getenv("DB_SCHEMA")

class MoodBasedRecommender:
    def __init__(self):
        self.engine = create_engine(DATABASE_URI)
        self.df_tracks = None
        self.mood_criteria = {
            "energetic": {
                "name": "🏃 Énergétique (Matin)",
                "features": {"audio_feature_energy": (0.7, 1.0), "audio_feature_valence": (0.6, 1.0)}
            },
            "focus": {
                "name": "🎯 Concentration (Après-Midi)",
                "features": {"audio_feature_instrumentalness": (0.5, 1.0), "audio_feature_energy": (0.3, 0.6)}
            },
            "chill": {
                "name": "😌 Détente (Soirée)",
                "features": {"audio_feature_energy": (0.0, 0.4), "audio_feature_valence": (0.3, 0.7)}
            },
            "sad": {
                "name": "🌙 Nuit Calme",
                "features": {"audio_feature_valence": (0.0, 0.4), "audio_feature_energy": (0.0, 0.5)}
            }
        }
        
    def load_data(self):
        try:
            print("│ Chargement des musiques par Humeur en mémoire...")
            query = f"""
            SELECT 
                t.track_id, t.track_listens,
                af.audio_feature_energy, af.audio_feature_valence, af.audio_feature_instrumentalness
            FROM {SCHEMA_NAME}._track t
            JOIN {SCHEMA_NAME}._audio_feature af ON t.audio_feature_id = af.audio_feature_id
            WHERE t.track_title IS NOT NULL
            """
            self.df_tracks = pd.read_sql(query, self.engine)
            return True
        except Exception as e:
            print(f"Erreur MoodBasedRecommender: {e}")
            return False

GLOBAL_MOOD = None

def get_mood_by_time_api(n=10):
    """Détermine le mood selon l'heure et renvoie les IDs et le nom du mood"""
    global GLOBAL_MOOD
    if GLOBAL_MOOD is None:
        GLOBAL_MOOD = MoodBasedRecommender()
        GLOBAL_MOOD.load_data()
        
    if GLOBAL_MOOD.df_tracks is None or GLOBAL_MOOD.df_tracks.empty: 
        return [], "Aucun"

    current_hour = datetime.now().hour
    if 5 <= current_hour < 12: mood = "energetic"
    elif 12 <= current_hour < 17: mood = "focus"
    elif 17 <= current_hour < 22: mood = "chill"
    else: mood = "sad"
    
    criteria = GLOBAL_MOOD.mood_criteria[mood]
    filtered = GLOBAL_MOOD.df_tracks.copy()
    
    # Filtrage
    for feature, (min_val, max_val) in criteria["features"].items():
        filtered = filtered[(filtered[feature] >= min_val) & (filtered[feature] <= max_val)]
        
    if filtered.empty: return [], criteria["name"]
    
    # On ajoute une touche de popularité pour que les recommandations soient bonnes
    filtered['score'] = filtered['track_listens'].fillna(0)
    top_tracks = filtered.nlargest(n, 'score')
    
    return top_tracks['track_id'].tolist(), criteria["name"]