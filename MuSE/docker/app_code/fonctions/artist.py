import re
import bcrypt
import math
import numpy as np
import pandas as pd
from fastapi import FastAPI, HTTPException, Depends, status, Response
from datetime import datetime
from pydantic import BaseModel, EmailStr
from typing import Optional, List
from BDD_API import *
from reco.artist_albums_system import get_top_albums_api
from reco.artist_tracks_system import get_top_tracks_api

class ArtistTopTrack(BaseModel):
    id: int
    title: str
    duration: str
    is_liked: bool
    image_url: Optional[str] = None

class ArtistTopAlbum(BaseModel):
    id: int
    title: str
    year: str
    image_url: Optional[str] = None

class PopularItem(BaseModel):
    id: int
    title: str
    image_url: Optional[str] = None

class ArtistDetail(BaseModel):
    artist_id: int
    artist_name: str
    artist_favorites: int
    artist_comments: int
    artist_active_year_begin: Optional[int] = None
    artist_active_year_end: Optional[int] = None
    artist_website: Optional[str] = None
    artist_url: Optional[str] = None
    artist_handle: Optional[str] = None
    artist_bio: Optional[str] = None
    artist_longitude: Optional[float] = None
    artist_latitude: Optional[float] = None
    artist_wikipedia_page: Optional[str] = None
    artist_date_created: datetime
    image_url: Optional[str] = None
    most_popular_track: Optional[PopularItem] = None
    most_popular_album: Optional[PopularItem] = None
    top_tracks: List[ArtistTopTrack] = []
    top_albums: List[ArtistTopAlbum] = []

def sanitize(obj):
    if isinstance(obj, float) and math.isnan(obj): return None
    if isinstance(obj, np.generic): return obj.item()
    if isinstance(obj, dict): return {k: sanitize(v) for k, v in obj.items()}
    if isinstance(obj, list): return [sanitize(v) for v in obj]
    return obj
    
def artist_get_artist(artist_id: int, user_id: Optional[int] = None):
    sql_artist = """
        SELECT 
            a.*,
            (SELECT image_file FROM sae5._image WHERE artist_id = a.artist_id LIMIT 1) as image_url
        FROM sae5._artist a
        WHERE a.artist_id = :artist_id
    """
    df_artist = query(sql_artist, {"artist_id": artist_id})
    if df_artist.empty:
        raise HTTPException(status_code=404, detail="Artiste introuvable")
    
    artist_data = df_artist.iloc[0].to_dict()
    
    # Updated: Fetch Most Popular Track with ID and Image
    sql_top_track = """
        SELECT t.track_id as id, t.track_title as title,
               COALESCE(
                   (SELECT image_file FROM sae5._image WHERE track_id = t.track_id LIMIT 1),
                   (SELECT image_file FROM sae5._image WHERE album_id = ti.album_id LIMIT 1)
               ) as image_url
        FROM sae5._track t
        JOIN sae5._track_artist ta ON t.track_id = ta.track_id
        LEFT JOIN sae5._track_info ti ON t.track_id = ti.track_id
        WHERE ta.artist_id = :artist_id 
        ORDER BY t.track_listens DESC NULLS LAST LIMIT 1
    """
    df_top_track = query(sql_top_track, {"artist_id": artist_id})
    artist_data["most_popular_track"] = df_top_track.iloc[0].to_dict() if not df_top_track.empty else None
    
    # Updated: Fetch Most Popular Album with ID and Image
    sql_top_album = """
        SELECT alb.album_id as id, alb.album_title as title,
               (SELECT image_file FROM sae5._image WHERE album_id = alb.album_id LIMIT 1) as image_url
        FROM sae5._track t
        JOIN sae5._track_artist ta ON t.track_id = ta.track_id
        JOIN sae5._track_info ti ON t.track_id = ti.track_id
        JOIN sae5._album alb ON ti.album_id = alb.album_id
        WHERE ta.artist_id = :artist_id 
        GROUP BY alb.album_id, alb.album_title
        ORDER BY SUM(t.track_listens) DESC NULLS LAST LIMIT 1
    """
    df_top_album = query(sql_top_album, {"artist_id": artist_id})
    artist_data["most_popular_album"] = df_top_album.iloc[0].to_dict() if not df_top_album.empty else None

    # reco
    top_albums_list = []
    album_ids = get_top_albums_api(artist_id, 6)
    if album_ids:
        sql_albums = """
            SELECT a.album_id as id, a.album_title as title, a.album_date_release as year,
                   (SELECT image_file FROM sae5._image WHERE album_id = a.album_id LIMIT 1) as image_url
            FROM sae5._album a WHERE a.album_id IN :aids
        """
        df_albums = query(sql_albums, {"aids": tuple(album_ids)})
        if not df_albums.empty:
            df_albums['year'] = df_albums['year'].fillna("N/A").astype(str)
            top_albums_list = df_albums.to_dict('records')
            top_albums_list.sort(key=lambda x: album_ids.index(x['id']))

    top_tracks_list = []
    track_ids = get_top_tracks_api(artist_id, 6)
    if track_ids:
        sql_tracks = """
            SELECT t.track_id as id, t.track_title as title, t.track_duration,
                   COALESCE(
                       (SELECT image_file FROM sae5._image WHERE track_id = t.track_id LIMIT 1),
                       (SELECT image_file FROM sae5._image WHERE album_id = ti.album_id LIMIT 1)
                   ) as image_url,
                   CASE WHEN l.user_id IS NOT NULL THEN TRUE ELSE FALSE END as is_liked
            FROM sae5._track t
            LEFT JOIN sae5._track_info ti ON t.track_id = ti.track_id
            LEFT JOIN sae5._track_user_like l ON t.track_id = l.track_id AND l.user_id = :uid
            WHERE t.track_id IN :tids
        """
        df_tracks = query(sql_tracks, {"tids": tuple(track_ids), "uid": user_id})
        if not df_tracks.empty:
            df_tracks['duration'] = df_tracks['track_duration'].apply(lambda x: f"{int(float(x)//60)}:{int(float(x)%60):02d}" if pd.notna(x) else "0:00")
            df_tracks['is_liked'] = df_tracks['is_liked'].astype(bool)
            df_tracks = df_tracks[['id', 'title', 'duration', 'is_liked', 'image_url']]
            top_tracks_list = df_tracks.to_dict('records')
            top_tracks_list.sort(key=lambda x: track_ids.index(x['id']))

    artist_data["top_albums"] = top_albums_list
    artist_data["top_tracks"] = top_tracks_list
    
    return sanitize(artist_data)

def artist_get_artists(page: int = 1, page_size: int = 50):
    params = {}

    sql = """
            SELECT 
                a.artist_id,
                a.artist_name, 
                a.artist_favorites, 
                a.artist_comments, 
                a.artist_website,
                a.artist_url,
                a.artist_handle,
                a.artist_bio,
                a.artist_longitude,
                a.artist_latitude,
                a.artist_wikipedia_page,
                a.artist_date_created,
                a.artist_active_year_begin,
                a.artist_active_year_end,
                (
                    SELECT image_file 
                    FROM sae5._image 
                    WHERE artist_id = a.artist_id 
                    LIMIT 1
                ) as image_url,
                (
                    SELECT genre_name 
                    FROM sae5._genre 
                    NATURAL JOIN sae5._artist_genre 
                    WHERE sae5._artist_genre.artist_id = a.artist_id
                ) as genre
            FROM sae5._artist a
        """

    # pagination
    offset = (page - 1) * page_size
    params["page_size"] = page_size
    params["offset"] = offset
    
    sql += " LIMIT :page_size OFFSET :offset"
    
    df = query(sql, params).fillna("No Data").to_dict(orient="records")
    df = sanitize(df)
    return df

def artist_create_artist(artist : ArtistDetail):
    df = execute_command("""INSERT INTO sae5._artist 
            (artist_id,
            artist_name, 
            artist_favorites, 
            artist_comments, 
            artist_active_year_begin,
            artist_active_year_end,
            artist_website,
            artist_url,
            artist_handle,
            artist_bio,
            artist_longitude,
            artist_latitude,
            artist_wikipedia_page,
            artist_date_created)
            VALUES(
            :artist_id,
            :artist_name, 
            :artist_favorites, 
            :artist_comments, 
            :artist_active_year_begin,
            :artist_active_year_end,
            :artist_website,
            :artist_url,
            :artist_handle,
            :artist_bio,
            :artist_longitude,
            :artist_latitude,
            :artist_wikipedia_page,
            :artist_date_created 
          )""",{"artist_id": artist.artist_id,
                "artist_name": artist.artist_name,
                "artist_favorites": artist.artist_favorites,
                "artist_comments": artist.artist_comments,
                "artist_active_year_begin": artist.artist_active_year_begin,
                "artist_active_year_end": artist.artist_active_year_end,
                "artist_website": artist.artist_website,
                "artist_url": artist.artist_url,
                "artist_handle": artist.artist_handle,
                "artist_bio": artist.artist_bio,
                "artist_longitude": artist.artist_longitude,
                "artist_latitude": artist.artist_latitude,
                "artist_wikipedia_page": artist.artist_wikipedia_page,
                "artist_date_created": artist.artist_date_created})
      
    return (Response(status_code=200))

def artist_delete_artist(artist_id : int):
    execute_command("""DELETE FROM sae5._artist WHERE artist_id = :artist_id""", {"artist_id": artist_id})

# À ajouter tout en bas du fichier
ArtistTopTrack.model_rebuild()
ArtistTopAlbum.model_rebuild()
PopularItem.model_rebuild()
ArtistDetail.model_rebuild()