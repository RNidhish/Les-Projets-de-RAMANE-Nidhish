import re
import bcrypt
from fastapi import FastAPI, HTTPException, Depends, status, Response
from pydantic import BaseModel, EmailStr, Field
from enum import Enum
from BDD_API import *
from fonctions.token import *

class Role(str, Enum):
    USER = "user"
    ADMIN = "admin"

class User(BaseModel):
    user_id: int
    user_name: str
    user_email: EmailStr
    favorite_genre: list
    langue: str

class CreateUser(BaseModel):
    email: EmailStr
    pwd : str
    fv : list
    audio_feature_accousticness : float = Field(..., ge=0, le=1)
    audio_feature_danceability : float = Field(..., ge=0, le=1)
    audio_feature_energy : float = Field(..., ge=0, le=1)
    audio_feature_instrumentalness : float = Field(..., ge=0, le=1)
    audio_feature_liveness : float = Field(..., ge=0, le=1)
    audio_feature_speechiness : float = Field(..., ge=0, le=1)
    audio_feature_tempo : float
    audio_feature_valence : float = Field(..., ge=0, le=1)
    langue : str

class DeleteUser(BaseModel):
    id: int

class UpdateMDP(BaseModel):
    email: str
    current_psswd: str
    new_psswd: str

def user_get_user(user_id):
    return query(f"SELECT * FROM sae5._user WHERE user_id = {user_id}").fillna("No Data").to_dict(orient="records")
    
def user_get_all_user():
    df = query("SELECT * FROM sae5._user")

    df = df.fillna("No Data")

    return df.to_dict(orient="records")
    
def user_create_user(user : CreateUser):
    df_users = query("SELECT user_email FROM sae5._user")

    if not df_users[df_users["user_email"] == user.email].empty:
        raise HTTPException(status_code=400, detail="Email déjà utilisé")
    
    match = re.search("(.*)@(.*)",user.email)

    if not match : raise HTTPException(status_code = 400, detail= "Format Email invalide")
    name = match.group(1)

    password_bytes = user.pwd.encode('utf-8')
    hashed_bytes = bcrypt.hashpw(password_bytes, bcrypt.gensalt())
    
    hashed_str = hashed_bytes.decode('utf-8')

    execute_command("INSERT INTO sae5._User (user_email, user_password, user_name, role, favorite_genre, af_a, af_d, af_e, af_i, af_l, af_s, af_t, af_v, langue) VALUES (:Uemail, :Upwd, :Uname, :Role, :fv, :af_a, :af_d, :af_e, :af_i, :af_l, :af_s, :af_t, :af_v, :langue)",{"Uemail" : user.email, "Upwd" : hashed_str, "Uname" : name, "Role" : Role.USER, "fv": user.fv ,"af_a": user.audio_feature_accousticness, "af_d" : user.audio_feature_danceability, "af_e" : user.audio_feature_energy, "af_i" : user.audio_feature_instrumentalness, "af_l" : user.audio_feature_liveness, "af_s" : user.audio_feature_speechiness, "af_t": user.audio_feature_tempo, "af_v" : user.audio_feature_valence, "langue" : user.langue})
    
    return HTTPException(status_code = 201, detail = "UserCreate")

def user_update_mdp(mdp: UpdateMDP):
    df = query("SELECT user_password FROM sae5._user where user_email = :user_email", {"user_email": mdp.email})
    
    hashed_password_stored = df.iloc[0]["user_password"]
    if isinstance(hashed_password_stored, str):
        hashed_password_stored = hashed_password_stored.encode('utf-8')

    user_pwd_bytes = mdp.current_psswd.encode('utf-8')
    
    if bcrypt.checkpw(user_pwd_bytes, hashed_password_stored):

        password_bytes = mdp.new_psswd.encode('utf-8')
        hashed_bytes = bcrypt.hashpw(password_bytes, bcrypt.gensalt())
        hashed_str = hashed_bytes.decode('utf-8')

        execute_command("UPDATE sae5._user SET user_password = :password WHERE user_email = :email", {"password": hashed_str, "email": mdp.email})
        return Response("mot de passe changé", 200)

def user_delete_user(user_to_delete: DeleteUser):

    check_user = query("SELECT user_id FROM sae5._user WHERE user_id = :uid", {"uid": user_to_delete.id})
    if check_user.empty:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND, 
            detail=f"L'utilisateur avec l'ID {user_to_delete.id} n'existe pas."
        )
    
    try:
        # DELETE FROM _track_user_like
        execute_command("DELETE FROM sae5._track_user_like WHERE user_id = :uid", {"uid": user_to_delete.id})
        
        # delete the user
        execute_command("DELETE FROM sae5._user WHERE user_id = :uid", {"uid": user_to_delete.id})
        
        return {"detail": f"Utilisateur {user_to_delete.id} supprimé avec succès"}
    
    except Exception as e:
        raise HTTPException(
            status_code=status.HTTP_400_BAD_REQUEST,
            detail=f"Impossible de supprimer l'utilisateur. Erreur: {str(e)}"
        )

    
def user_update_user(user_to_update : User):
    check_user = query(
            "SELECT user_id FROM sae5._user WHERE user_id = :uid", 
            {"uid": user_to_update.user_id}
        )
    
    if check_user.empty:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND, 
            detail=f"L'utilisateur avec l'ID {user_to_update.user_id} n'existe pas."
        )
    
    try:
        execute_command("UPDATE sae5._user SET user_name = :NName, user_email = :NEmail, favorite_genre = :NFav, langue = :NLangue WHERE user_id = :uid", {"NName": user_to_update.user_name, "NEmail": user_to_update.user_email, "NFav": user_to_update.favorite_genre, "NLangue": user_to_update.langue, "uid": user_to_update.user_id})
        return {"detail": f"Utilisateur {user_to_update.user_id} mis à jour avec succès"}
    
    except Exception as e:
        raise HTTPException(
            status_code=status.HTTP_400_BAD_REQUEST,
            detail="Impossible de mettre à jour l'utilisateur. error = " + str(e)
        )