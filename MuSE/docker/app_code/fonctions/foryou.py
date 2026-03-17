from pydantic import BaseModel
from typing import List
from reco.music_recommendation_system_gabriel import recommandation

from fonctions.main_page import TrackCard, fetch_track_cards

class ForYouPage(BaseModel):
    user_based: List[TrackCard]

def get_foryou_page(user_id: int, limit: int = 10):
    df_reco = recommandation(user_id, nbT=limit)
    user_based = []
    
    if df_reco is not None and not df_reco.empty:
        ids_gab = df_reco["track_id"].tolist()
        mapping_gab = {row["track_id"]: row['Type'] for _, row in df_reco.iterrows()}
        user_based = fetch_track_cards(ids_gab, mapping_gab)
        
    return {
        "user_based": user_based
    }