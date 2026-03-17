from pydantic import BaseModel
from typing import Optional, List
import pandas as pd
from BDD_API import query

from reco.trending_system import get_trending_api
from reco.top_rated_system import get_top_rated_api
from reco.hidden_gems_system import get_hidden_gems_api
from reco.latest_system import get_latest_api
from reco.mood_based_system import get_mood_by_time_api

class TrackCard(BaseModel):
    id: int
    title: str
    artist: str
    image_url: Optional[str] = None
    genre: Optional[str] = "Inconnu"
    extra_info: Optional[str] = None 

class MainPage(BaseModel):
    trending: List[TrackCard]
    top_rated: List[TrackCard]
    hidden_gems: List[TrackCard]
    latest: List[TrackCard]
    mood_based: List[TrackCard]
    current_mood_name: str

def fetch_track_cards(track_ids: list, type_mapping: dict = None) -> list:
    if not track_ids: return []
    
    sql = """
        SELECT DISTINCT
            t.track_id as id,
            t.track_title as title,
            a.artist_name as artist,
            COALESCE(
                (SELECT image_file FROM sae5._image WHERE track_id = t.track_id LIMIT 1),
                (SELECT image_file FROM sae5._image WHERE album_id = ti.album_id LIMIT 1)
            ) as image_url,
            g.genre_name as genre
        FROM sae5._track t
        LEFT JOIN sae5._track_artist ta ON t.track_id = ta.track_id
        LEFT JOIN sae5._artist a ON ta.artist_id = a.artist_id
        LEFT JOIN sae5._track_genres tg ON t.track_id = tg.track_id
        LEFT JOIN sae5._genre g ON tg.genre_id = g.genre_id
        LEFT JOIN sae5._track_info ti ON t.track_id = ti.track_id
        WHERE t.track_id IN :tids
    """
    df = query(sql, {"tids": tuple(track_ids)})
    df = df.drop_duplicates(subset=['id'])
    
    results = []
    for tid in track_ids:
        row = df[df['id'] == tid]
        if not row.empty:
            r = row.iloc[0]
            extra = type_mapping.get(tid) if type_mapping else None
            results.append({
                "id": int(tid),
                "title": r['title'],
                "artist": r['artist'] if pd.notna(r['artist']) else "Inconnu",
                "image_url": r['image_url'] if pd.notna(r['image_url']) else None,
                "genre": r['genre'] if pd.notna(r['genre']) else "Inconnu",
                "extra_info": str(extra) if extra else None
            })
    return results

def get_main_page(limit: int = 10):
    trending = fetch_track_cards(get_trending_api(limit))
    top_rated = fetch_track_cards(get_top_rated_api(limit))
    hidden_gems = fetch_track_cards(get_hidden_gems_api(limit))
    latest = fetch_track_cards(get_latest_api(limit))
    mood_ids, mood_name = get_mood_by_time_api(limit)
    mood_based = fetch_track_cards(mood_ids)
    
    return {
        "trending": trending,
        "top_rated": top_rated,
        "hidden_gems": hidden_gems,
        "latest": latest,
        "mood_based": mood_based,
        "current_mood_name": mood_name
    }