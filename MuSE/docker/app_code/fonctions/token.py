import os
import jwt
import bcrypt
from datetime import datetime, timedelta, timezone
from fastapi.security import OAuth2PasswordBearer
from fastapi import FastAPI, HTTPException, Depends, status, Response
from dotenv import load_dotenv
from BDD_API import *
from pydantic import BaseModel, EmailStr

load_dotenv()

SECRET_KEY = os.getenv("SECRET_KEY")
ALGORITHM = os.getenv("ALGORITHM", "HS256")
oauth2_scheme = OAuth2PasswordBearer(tokenUrl="login")

class LogUser(BaseModel):
    email: EmailStr
    pwd : str

def get_current_user(token: str = Depends(oauth2_scheme)):
    try:
        # On décode le token
        payload = jwt.decode(token, SECRET_KEY, algorithms=[ALGORITHM])
        id: int = payload.get("key")
        email: str = payload.get("sub")
        role: str = payload.get("role")
        if email is None:
            raise HTTPException(status_code=401, detail="Token invalide")
        return {"id": id, "email": email, "role": role}
    except jwt.PyJWTError:
        raise HTTPException(status_code=401, detail="Session expirée ou invalide")

def RoleChecker(allowed_roles: list):
    def mapper(current_user: dict = Depends(get_current_user)):
        if current_user["role"] not in allowed_roles:
            raise HTTPException(
                status_code=status.HTTP_403_FORBIDDEN, 
                detail="Accès refusé."
            )
        return current_user
    return mapper

def token_log_user(user : LogUser) :
    df = query("SELECT user_password FROM sae5._user WHERE user_email = :UEmail", {"UEmail": user.email})

    if df.empty:
        raise HTTPException(status_code=400, detail="Email ou Mot de passe incorrect")

    hashed_password_stored = df.iloc[0]["user_password"]
    if isinstance(hashed_password_stored, str):
        hashed_password_stored = hashed_password_stored.encode('utf-8')

    user_pwd_bytes = user.pwd.encode('utf-8')
    
    if not bcrypt.checkpw(user_pwd_bytes, hashed_password_stored):
        raise HTTPException(status_code=400, detail="Email ou Mot de passe incorrect")

    info = query("SELECT user_id, user_name, user_email, favorite_genre, af_a, af_d, af_e, af_i, af_l, af_s, af_t, af_v, langue, role FROM sae5._user WHERE user_email = :UEmail", {"UEmail": user.email})
    
    info = info.fillna(0)

    user_data = info.iloc[0]

    # 2. Création du Token avec le role dedans
    access_token_expires = timedelta(minutes=3600)
    to_encode = {
        "key": int(user_data["user_id"]),
        "sub": str(user_data["user_email"]), 
        "role": str(user_data["role"]), 
        "name": str(user_data["user_name"]),
        "exp": datetime.now(timezone.utc) + access_token_expires
    }

    encoded_jwt = jwt.encode(to_encode, SECRET_KEY, algorithm=ALGORITHM)
    
    return {"access_token": encoded_jwt, "token_type": "bearer", "role": user_data["role"]}