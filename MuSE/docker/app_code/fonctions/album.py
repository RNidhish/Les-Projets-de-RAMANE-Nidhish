import re
import bcrypt
import pandas as pd
from fastapi import FastAPI, HTTPException, Depends, status, Response
from datetime import datetime
from pydantic import BaseModel, EmailStr
from BDD_API import *
from typing import Optional, List
from fonctions.musique import format_duration

class AlbumCard(BaseModel):
    id: int
    title: str
    artist: str
    year: str
    image_url: Optional[str] = None

class TrackInAlbum(BaseModel):
    id: int
    title: str
    duration: str
    is_liked: bool
    genre: Optional[str] = "Inconnu"
    image_url: Optional[str] = None

class RecommendedAlbum(BaseModel):
    id: int
    title: str
    artist: str
    year: str
    image_url: Optional[str] = None
    
class AlbumDetail(BaseModel):
    id: int
    title: str
    artist: str
    artist_id: Optional[int] = None
    artist_image_url: Optional[str] = None
    year: str
    track_count: int
    total_duration: str
    image_url: Optional[str] = None
    tracks: List[TrackInAlbum]
    recommendations: List[RecommendedAlbum]
    
def album_get_albums(search: Optional[str] = None, page: int = 1, page_size: int = 50):
    params = {}
    sql = """
        SELECT DISTINCT
            a.album_id as id,
            a.album_title as title,
            art.artist_name as artist,
            a.album_date_release as year,
            (
                SELECT image_file 
                FROM sae5._image 
                WHERE album_id = a.album_id 
                LIMIT 1
            ) as image_url
        FROM sae5._album a
        LEFT JOIN sae5._album_artist aa ON a.album_id = aa.album_id
        LEFT JOIN sae5._artist art ON aa.artist_id = art.artist_id
    """
    
    # pagination
    offset = (page - 1) * page_size
    params["page_size"] = page_size
    params["offset"] = offset
    
    sql += " LIMIT :page_size OFFSET :offset"
    
    df = query(sql, params)
    
    results = []
    if not df.empty:
        # sa c'est si ya du Null dans year ou artist
        df["year"] = df["year"].fillna("N/A").astype(str)
        df["artist"] = df["artist"].fillna("Inconnu")
        results = df.to_dict(orient="records")
        
    return results

def album_get_album_detail(album_id: int, user_id: Optional[int] = None):
    sql_main = """
        SELECT 
            a.album_id,
            a.album_title as title,
            a.album_date_release as year,
            a.album_track as track_count_db,
            art.artist_name as artist,
            art.artist_id,
            (
                SELECT image_file 
                FROM sae5._image 
                WHERE album_id = a.album_id 
                LIMIT 1
            ) as image_url,
            (
                SELECT image_file 
                FROM sae5._image 
                WHERE artist_id = art.artist_id 
                LIMIT 1
            ) as artist_image_url
        FROM sae5._album a
        LEFT JOIN sae5._album_artist aa ON a.album_id = aa.album_id
        LEFT JOIN sae5._artist art ON aa.artist_id = art.artist_id
        WHERE a.album_id = :aid
    """
    df_main = query(sql_main, {"aid": album_id})
    
    if df_main.empty:
        raise HTTPException(status_code=404, detail="Album introuvable")
    
    row = df_main.iloc[0]
    sql_tracks = """
        SELECT 
            t.track_id as id,
            t.track_title as title,
            t.track_duration as duration_seconds,
            g.genre_name as genre,
            -- si pas d'image on  prends la cover 
            COALESCE(
                (SELECT image_file FROM sae5._image WHERE track_id = t.track_id LIMIT 1),
                (SELECT image_file FROM sae5._image WHERE album_id = :aid LIMIT 1)
            ) as image_url,
            CASE WHEN l.user_id IS NOT NULL THEN TRUE ELSE FALSE END as is_liked
        FROM sae5._track_info ti
        JOIN sae5._track t ON ti.track_id = t.track_id
        LEFT JOIN sae5._track_user_like l ON t.track_id = l.track_id AND l.user_id = :uid
        LEFT JOIN sae5._track_genres tg ON t.track_id = tg.track_id
        LEFT JOIN sae5._genre g ON tg.genre_id = g.genre_id
        WHERE ti.album_id = :aid
        ORDER BY t.track_id ASC
    """
    df_tracks = query(sql_tracks, {"aid": album_id, "uid": user_id})
    
    tracks_list = []
    total_seconds = 0
    
    if not df_tracks.empty:
        # calcul de la durée de l'album entier
        total_seconds = df_tracks["duration_seconds"].sum()
        df_tracks["duration"] = df_tracks["duration_seconds"].apply(format_duration)
        df_tracks["is_liked"] = df_tracks["is_liked"].astype(bool)
        
        # On remplace les NaN par des valeurs par défaut ou None (qui fera un vrai "null" en JSON)
        df_tracks["genre"] = df_tracks["genre"].fillna("Inconnu")
        df_tracks["image_url"] = df_tracks["image_url"].where(pd.notna(df_tracks["image_url"]), None)
        
        tracks_list = df_tracks[["id", "title", "duration", "is_liked", "genre", "image_url"]].to_dict(orient="records")

    # formatage de la duree
    total_duration_fmt = format_duration(total_seconds)

    # recommandations 
    artist_id_val = row["artist_id"]
    valid_artist = False
    
    if pd.notna(artist_id_val):
        artist_id_val = int(artist_id_val)
        valid_artist = True
    else:
        artist_id_val = None

    df_reco = pd.DataFrame(columns=["id", "title", "artist", "year", "image_url"])
    
    if valid_artist:
        sql_reco = """
            SELECT DISTINCT
                a.album_id as id,
                a.album_title as title,
                art.artist_name as artist,
                a.album_date_release as year,
                (
                    SELECT image_file 
                    FROM sae5._image 
                    WHERE album_id = a.album_id 
                    LIMIT 1
                ) as image_url
            FROM sae5._album a
            LEFT JOIN sae5._album_artist aa ON a.album_id = aa.album_id
            LEFT JOIN sae5._artist art ON aa.artist_id = art.artist_id
            WHERE art.artist_id = :art_id AND a.album_id != :aid
            LIMIT 6
        """
        df_reco = query(sql_reco, {"art_id": artist_id_val, "aid": album_id})

    # Si pas assez de résultats, on complète avec de l'aléatoire
    if len(df_reco) < 6:
        sql_random = """
            SELECT a.album_id as id, a.album_title as title, 'Artistes Divers' as artist, 
                   a.album_date_release as year, 
                   (
                       SELECT image_file 
                       FROM sae5._image 
                       WHERE album_id = a.album_id 
                       LIMIT 1
                   ) as image_url
            FROM sae5._album a
            WHERE a.album_id != :aid
            ORDER BY RANDOM()
            LIMIT 6
        """
        df_random = query(sql_random, {"aid": album_id})
        df_reco = pd.concat([df_reco, df_random]).drop_duplicates(subset=['id']).head(6)

    # clean
    df_reco["year"] = df_reco["year"].fillna("N/A").astype(str)
    
    return {
        "id": int(row["album_id"]),
        "title": row["title"],
        "artist": row["artist"] if row["artist"] else "Inconnu",
        "artist_id": artist_id_val,
        "artist_image_url": row["artist_image_url"] if pd.notna(row["artist_image_url"]) else None,
        "year": str(row["year"]) if row["year"] else "N/A",
        "track_count": len(tracks_list),
        "total_duration": total_duration_fmt,
        "image_url": row["image_url"] if pd.notna(row["image_url"]) else None,
        "tracks": tracks_list,
        "recommendations": df_reco.to_dict(orient="records")
    }
    