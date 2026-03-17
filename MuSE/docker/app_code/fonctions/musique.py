import re
import bcrypt
from fastapi import FastAPI, HTTPException, Depends, status, Response
from datetime import datetime
from pydantic import BaseModel
from pydantic import BaseModel, EmailStr
from typing import List, Optional
from BDD_API import *
from fonctions.user import *
from fonctions.token import *
from api import *
from reco.content_based_system import get_cb_recommendations

class MusicCard(BaseModel):
    id: int
    title: str
    artist: str
    year: Optional[str] = "N/A"
    genre: Optional[str] = "Inconnu"
    image_url: Optional[str] = None
    is_liked: bool = False

class MusicDetail(BaseModel):
    id: int
    title: str
    artist: str
    artist_id: Optional[int] = None
    artist_image_url: Optional[str] = None
    genre: Optional[str] = "Inconnu"
    album_id: Optional[int] = None
    album_image_url: Optional[str] = None
    album: str
    year: str
    duration: str
    play_count: int
    like_count: int
    image_url: Optional[str] = None
    recommendations: List[MusicCard] = []

class CreateMusic(BaseModel):
    title: str
    duration: int
    artist_id: int
    genre_id: Optional[int] = None
    album_id: Optional[int] = None

class LikeMusic(BaseModel):
    user_id: int
    music_id: int

# fonction pour s'assurer du form de la durée d'une musique
def format_duration(seconds):
    if not seconds:
        return "0:00"
    try:
        seconds = int(float(seconds))
        m = seconds // 60
        s = seconds % 60
        return f"{m}:{s:02d}"
    except:
        return "0:00"
    

def musique_get_musiques(search: Optional[str] = None, user_id: Optional[int] = None, page: int = 1, page_size: int = 50):
    params = {}
    
    # Ajout de 'alb.album_date_release' et des JOINs nécessaires
    sql = """
        SELECT DISTINCT
            t.track_id as id,
            t.track_title as title,
            a.artist_name as artist,
            g.genre_name as genre,
            alb.album_date_release as year,  -- On récupère l'année ici
            img.image_file as image_url,
            CASE WHEN likes.user_id IS NOT NULL THEN TRUE ELSE FALSE END as is_liked
        FROM sae5._track t
        JOIN sae5._track_artist ta ON t.track_id = ta.track_id
        JOIN sae5._artist a ON ta.artist_id = a.artist_id
        LEFT JOIN sae5._track_genres tg ON t.track_id = tg.track_id
        LEFT JOIN sae5._genre g ON tg.genre_id = g.genre_id
        LEFT JOIN sae5._image img ON t.track_id = img.track_id
        LEFT JOIN sae5._track_user_like likes ON t.track_id = likes.track_id AND likes.user_id = :uid
        
        -- Nouveaux liens pour récupérer l'album et sa date
        LEFT JOIN sae5._track_info ti ON t.track_id = ti.track_id
        LEFT JOIN sae5._album alb ON ti.album_id = alb.album_id
    """
    params["uid"] = user_id
    
    # pagination
    offset = (page - 1) * page_size
    params["page_size"] = page_size
    params["offset"] = offset
    
    sql += " LIMIT :page_size OFFSET :offset"
    
    df = query(sql, params)
    
    results = []
    if not df.empty:
        df["is_liked"] = df["is_liked"].astype(bool)
        #si c'est nul on met inconnu
        df["genre"] = df["genre"].fillna("Inconnu")
        df["year"] = df["year"].fillna("N/A").astype(str)
        
        results = df.to_dict(orient="records")
        
    return results

def musique_get_musique_detail(music_id: int):
    sql_main = """
        SELECT 
            t.track_id,
            t.track_title as title,
            a.artist_name as artist,
            a.artist_id,
            (
                SELECT image_file
                FROM sae5._image
                WHERE artist_id = a.artist_id
                LIMIT 1
            ) as artist_image_url,
            g.genre_name as genre,
            alb.album_id,
            alb.album_title as album,
            alb.album_date_release as year,
            t.track_duration,
            t.track_listens as play_count,
            t.track_favorites as like_count,
            img.image_file as image_url,
            (
                SELECT image_file
                FROM sae5._image
                WHERE album_id = alb.album_id
                LIMIT 1
            ) as album_image_url
        FROM sae5._track t
        LEFT JOIN sae5._track_artist ta ON t.track_id = ta.track_id
        LEFT JOIN sae5._artist a ON ta.artist_id = a.artist_id
        LEFT JOIN sae5._track_genres tg ON t.track_id = tg.track_id
        LEFT JOIN sae5._genre g ON tg.genre_id = g.genre_id
        LEFT JOIN sae5._track_info ti ON t.track_id = ti.track_id
        LEFT JOIN sae5._album alb ON ti.album_id = alb.album_id
        LEFT JOIN sae5._image img ON t.track_id = img.track_id
        WHERE t.track_id = :mid
        LIMIT 1
    """
    df_main = query(sql_main, {"mid": music_id})
    
    if df_main.empty:
        raise HTTPException(status_code=404, detail="Musique introuvable")
    
    row = df_main.iloc[0]
    current_genre = row["genre"] if row["genre"] else "Inconnu"
    
    # recos
    reco_ids = get_cb_recommendations(music_id, n=6)
    
    df_reco = pd.DataFrame()
    
    if reco_ids:
        sql_reco = """
            SELECT DISTINCT
                t.track_id as id,
                t.track_title as title,
                a.artist_name as artist,
                g.genre_name as genre,
                -- On ajoute le COALESCE pour garantir une image (Track ou Album)
                COALESCE(
                    (SELECT image_file FROM sae5._image WHERE track_id = t.track_id LIMIT 1),
                    (SELECT image_file FROM sae5._image WHERE album_id = ti.album_id LIMIT 1)
                ) as image_url,
                FALSE as is_liked
            FROM sae5._track t
            LEFT JOIN sae5._track_artist ta ON t.track_id = ta.track_id
            LEFT JOIN sae5._artist a ON ta.artist_id = a.artist_id
            LEFT JOIN sae5._track_genres tg ON t.track_id = tg.track_id
            LEFT JOIN sae5._genre g ON tg.genre_id = g.genre_id
            LEFT JOIN sae5._track_info ti ON t.track_id = ti.track_id
            WHERE t.track_id IN :rids
        """
        df_reco = query(sql_reco, {"rids": tuple(reco_ids)})
        
    if len(df_reco) < 6:
        sql_random = """
            SELECT t.track_id as id, t.track_title as title, a.artist_name as artist, 
                   'Inconnu' as genre, img.image_file as image_url, FALSE as is_liked
            FROM sae5._track t
            LEFT JOIN sae5._track_artist ta ON t.track_id = ta.track_id
            LEFT JOIN sae5._artist a ON ta.artist_id = a.artist_id
            LEFT JOIN sae5._image img ON t.track_id = img.track_id
            WHERE t.track_id != :mid
            ORDER BY RANDOM()
            LIMIT 6
        """
        df_random = query(sql_random, {"mid": music_id})
        df_reco = pd.concat([df_reco, df_random]).drop_duplicates(subset=['id']).head(6)
        
    # Nettoyage
    df_reco["genre"] = df_reco["genre"].fillna("Inconnu")

    album_id_val = int(row["album_id"]) if pd.notna(row["album_id"]) else None
    artist_id_val = int(row["artist_id"]) if pd.notna(row["artist_id"]) else None

    return {
        "id": int(row["track_id"]),
        "title": row["title"],
        "artist": row["artist"] if row["artist"] else "Inconnu",
        "artist_id": artist_id_val,
        "artist_image_url": row["artist_image_url"] if row["artist_image_url"] else None,
        "genre": current_genre,
        "album_id": album_id_val,
        "album": row["album"] if row["album"] else "Single",
        "album_image_url": row["album_image_url"] if row["album_image_url"] else None,
        "year": str(row["year"]) if row["year"] else "N/A",
        "duration": format_duration(row["track_duration"]),
        "play_count": int(row["play_count"] or 0),
        "like_count": int(row["like_count"] or 0),
        "image_url": row["image_url"] if pd.notna(row["image_url"]) else None,
        "recommendations": df_reco.to_dict(orient="records")
    }

def musique_create_track(track: CreateMusic, current_user: User = Depends(RoleChecker([Role.ADMIN]))):
    sql_track = """
        INSERT INTO sae5._track (track_title, track_duration, track_creation_date, track_listens, track_favorites)
        VALUES (:title, :duration, NOW(), 0, 0)
        RETURNING track_id
    """
    
    engine = create_engine(DATABASE_URI)
    with engine.connect() as connection:
        # On fait une transaction pour tout faire d'un coup
        trans = connection.begin() 
        try:
            # insert la musique
            result = connection.execute(text(sql_track), {
                "title": track.title, 
                "duration": track.duration
            })
            new_track_id = result.fetchone()[0] # on récupère l'id génerer par Postgre
            
            # on lie avec l'artiste (table _track_artist)
            sql_link_artist = "INSERT INTO sae5._track_artist (track_id, artist_id) VALUES (:tid, :aid)"
            connection.execute(text(sql_link_artist), {"tid": new_track_id, "aid": track.artist_id})
            
            # si on la, lien avec genre
            if track.genre_id:
                sql_link_genre = "INSERT INTO sae5._track_genres (track_id, genre_id) VALUES (:tid, :gid)"
                connection.execute(text(sql_link_genre), {"tid": new_track_id, "gid": track.genre_id})

            # si on la, lien avec album (_track_info lie track et album)
            if track.album_id:
                sql_link_album = "INSERT INTO sae5._track_info (track_id, album_id) VALUES (:tid, :alid)"
                connection.execute(text(sql_link_album), {"tid": new_track_id, "alid": track.album_id})

            trans.commit()
            return {"message": "musique insérée", "id": new_track_id}
            
        except Exception as e:
            trans.rollback()
            raise HTTPException(status_code=400, detail=f"erreur lors de l'insertion : {str(e)}")


def musique_delete_track(music_id: int, current_user: User = Depends(RoleChecker([Role.ADMIN]))):
    check = query("SELECT track_id FROM sae5._track WHERE track_id = :mid", {"mid": music_id})
    if check.empty:
        raise HTTPException(status_code=404, detail="Musique introuvable")
    queries = [
        "DELETE FROM sae5._track_artist WHERE track_id = :mid",
        "DELETE FROM sae5._track_genres WHERE track_id = :mid",
        "DELETE FROM sae5._track_info WHERE track_id = :mid",
        "DELETE FROM sae5._track_user_like WHERE track_id = :mid",
        "DELETE FROM sae5._image WHERE track_id = :mid",
        "DELETE FROM sae5._track WHERE track_id = :mid"
    ]

    engine = create_engine(DATABASE_URI)
    with engine.connect() as connection:
        trans = connection.begin()
        try:
            for sql in queries:
                connection.execute(text(sql), {"mid": music_id})
            trans.commit()
        except Exception as e:
            trans.rollback()
            raise HTTPException(status_code=500, detail=f"Erreur serveur lors de la suppression : {str(e)}")
            
    return Response(status_code=204)
    
def musique_like_track(music_id, user_id):
    try:
        verif = query("""SELECT user_id, track_id FROM sae5._track_user_like WHERE user_id = :user AND track_id = :music""", {"music": music_id, "user": user_id})
        if verif.empty:
            sql = """INSERT INTO sae5._track_user_like (user_id, track_id) VALUES(:user, :music)"""
            execute_command(sql, {"music": music_id, "user": user_id})
            return Response(f"musique {music_id} liké par user {user_id}", status_code=200)

        else:
            sql = """DELETE FROM sae5._track_user_like WHERE user_id = :user AND track_id = :music"""
            execute_command(sql, {"music": music_id, "user": user_id})
            return Response(f"musique {music_id} n'est plus liké par user {user_id}", status_code=200)

    except Exception as e:
        return HTTPException(205, e)