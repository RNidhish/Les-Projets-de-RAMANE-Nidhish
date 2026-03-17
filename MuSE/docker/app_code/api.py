import os
import re
import bcrypt
from fastapi import FastAPI, HTTPException, Depends, status, Response
from fastapi.middleware.cors import CORSMiddleware
import pandas as pd
from passlib.context import CryptContext
from BDD_API import *
from pydantic import BaseModel, EmailStr
from enum import Enum
from typing import List, Optional

from fonctions.user import *
from fonctions.token import *
from fonctions.artist import *
from fonctions.musique import MusicCard, MusicDetail, CreateMusic, LikeMusic, musique_create_track, musique_delete_track, musique_get_musique_detail, musique_get_musiques, musique_like_track
from fonctions.album import album_get_albums, album_get_album_detail, AlbumCard, AlbumDetail
from fonctions.QCMGabriel import get_info_qcm_f
from fonctions.foryou import get_foryou_page, ForYouPage
from fonctions.main_page import get_main_page, MainPage

class Role(str, Enum):
    USER = "user"
    ADMIN = "admin"

app = FastAPI(title="Muse")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["http://localhost:3000"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

##### ROUTES

@app.get("/")
async def home():
    """Route de base pour vérifier que le serveur fonctionne."""
    return {
        "status": "Running",
        "service": "Application Python",
        "database_host": DB_HOST
    }
    
@app.post("/register", tags=["Connexion"])
def Create_user(user : CreateUser):
    return user_create_user(user)

@app.post("/login", tags=["Connexion"])
def Log_user(user : LogUser) :
    return token_log_user(user)

# User
@app.get("/user/me", tags=["User"])
def get_user_me(user: dict = Depends(RoleChecker([Role.USER, Role.ADMIN]))):
    return user_get_user(user["id"])

@app.get("/user/{user_id}", tags=["User"]) 
def get_user(user_id, user: dict = Depends(RoleChecker([Role.ADMIN]))):
    return user_get_user(user_id)    

@app.get("/user", tags=["User"])
def get_all_user(admin: dict = Depends(RoleChecker([Role.ADMIN]))):
    return user_get_all_user()


@app.put("/user", tags=["User"])
def Update_user(user : User) :
    return user_update_user(user)

@app.put("/user/mdp", tags=["User"])
def update_mdp(mdp: UpdateMDP):
    return user_update_mdp(mdp)

@app.delete("/user", tags=["User"])
def Delete_user(
    user_to_delete: DeleteUser, 
    admin: dict = Depends(RoleChecker([Role.ADMIN])) 
):
    return user_delete_user(user_to_delete=user_to_delete)
# Tracks

@app.get("/musiques", response_model=List[MusicCard], tags=["Music"])
def get_musiques(search: Optional[str] = None, user_id: Optional[int] = None,page: int = 1, page_size: int = 50):
    return musique_get_musiques(search, user_id, page, page_size)

@app.get("/musique/{music_id}", response_model=MusicDetail, tags=["Music"])
def get_musique_detail(music_id: int):
    return musique_get_musique_detail(music_id)

@app.post("/musique", status_code=201, tags=["Music"])
def create_track(track: CreateMusic, current_user: User = Depends(RoleChecker([Role.ADMIN]))):
    return musique_create_track(track)

@app.delete("/musique/{music_id}", status_code=204, tags=["Music"])
def delete_track(music_id: int, current_user: User = Depends(RoleChecker([Role.ADMIN]))):
    return musique_delete_track(music_id)

@app.post("/musique/like", tags=["Music"])
def like_track(like: LikeMusic):
    return musique_like_track(user_id=like.user_id, music_id=like.music_id)

# Artists
@app.get("/artist/{artist_id}", tags=["Artist"])
def get_artist(artist_id : int):
    return artist_get_artist(artist_id)

@app.get("/artists", tags=["Artist"])
def get_artists(page: int = 1, page_size: int = 50):
    return artist_get_artists(page, page_size)

@app.post("/artist", tags=["Artist"])
def create_artist(artist : ArtistDetail):
    return artist_create_artist(artist)

@app.delete("/artist/{artist_id}", tags=["Artist"])
def delete_artist(artist_id : int):
    return artist_delete_artist(artist_id)

@app.get("/albums", response_model=List[AlbumCard], tags=["Album"])
def get_albums(search: Optional[str] = None, page: int = 1, page_size: int = 50):
    return album_get_albums(search, page, page_size)


@app.get("/album/{album_id}", response_model=AlbumDetail, tags=["Album"])
def get_album_detail(album_id: int, user_id: Optional[int] = None):
    return album_get_album_detail(album_id, user_id)

# INFO QCM Gabriel

@app.get("/registerInfo", tags=["Connexion"])
def get_info_qcm():
    return get_info_qcm_f()

# recos
@app.get("/main", response_model=MainPage, tags=["Recommandation"])
def get_main_recommendations(limit: int = 20):
    return get_main_page(limit)


@app.get("/user/{user_id}/foryou", response_model=ForYouPage, tags=["Recommandation"])
def get_user_foryou(user_id: int, limit: int = 20):
    return get_foryou_page(user_id, limit)

if __name__ == "__main__":
    import uvicorn
    # On lance le serveur via uvicorn (standard pour FastAPI)
    uvicorn.run("api:app", host="0.0.0.0", port=8000, reload=True)