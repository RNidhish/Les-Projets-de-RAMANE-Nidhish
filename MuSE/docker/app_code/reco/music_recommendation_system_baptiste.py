import pandas as pd
import os
import numpy as np
import ast
import re
from sqlalchemy import create_engine, text
from math import sqrt
from dotenv import load_dotenv

load_dotenv()

DB_USER = os.getenv("DB_USER_SYS")
DB_PASSWORD = os.getenv("DB_PASSWORD_SYS")
DB_HOST = os.getenv("DB_HOST")
DB_PORT = os.getenv("DB_PORT")
DB_NAME = os.getenv("DB_NAME")
SCHEMA_NAME = os.getenv("DB_SCHEMA")

DATABASE_URI = f'postgresql+psycopg2://{DB_USER}:{DB_PASSWORD}@{DB_HOST}:{DB_PORT}/{DB_NAME}'

engine = create_engine(DATABASE_URI)

REQUETTE = f"select * from {SCHEMA_NAME}._user_response"

def query(query, parametres = {}):
    with engine.connect() as connection:
        df = pd.read_sql(
            text(query),
            con=connection, 
            params=parametres)
    return df

def create_vector(df):
    vectors = {}
    vector = []
    bag_why = ["En faisant du sport", "En travaillant", "En transport", "En me relaxant"]
    bag_frequency = ["Pour me détendre", "Pour me concentrer", "Pour danser / chanter", "Pour passer le temps", "Pour me motiver"]
    bag_status = ["Étudiant(e)", "Salarié(e) / Indépendant(e) / Auto-entrepreneur", "Retraité(e)", "En recherche d’emploi"]
    for _,row in df.iterrows():
        if bag_why[0] in row['user_response_why']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_why[1] in row['user_response_why']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_why[2] in row['user_response_why']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_why[3] in row['user_response_why']:
            vector.append(1)
        else : 
            vector.append(0)
            
        if bag_frequency[0] in row['user_response_frequency']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_frequency[1] in row['user_response_frequency']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_frequency[2] in row['user_response_frequency']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_frequency[3] in row['user_response_frequency']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_frequency[4] in row['user_response_frequency']:
            vector.append(1)
        else : 
            vector.append(0)
            
        vector.append(row['user_response_avg_music_duration']/60)
        vector.append(int(row['user_response_language_importance']))
        vector.append(int(row['user_response_music_importance']))
        vector.append(int(row['user_response_new_discover']))
        vector.append(int(row['user_response_create_playlist']))
        vector.append(int(row['user_response_loop_listening']))
        
        if row['user_response_gender'] == 'homme':
            vector.append(1)
        else :
            vector.append(0)
            
        vector.append(row['user_response_age'])
        
        if bag_status[0] in row['user_response_status']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_status[1] in row['user_response_status']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_status[2] in row['user_response_status']:
            vector.append(1)
        else : 
            vector.append(0)
        if bag_status[3] in row['user_response_status']:
            vector.append(1)
        else : 
            vector.append(0)
            
        vectors[row['user_response_id']] = vector
        vector = []
        
    return vectors
        

def simcos(t1, t2):
    num, den1, den2 = 0, 0, 0
    for i in range(len(t1)):
        num += t1[i] * t2[i]
        den1 += t1[i] ** 2
        den2 += t2[i] ** 2
    
    return num / (sqrt(den1) * sqrt(den2))

def all_sim_cos(vector_dict):
    res = {}

    for i in vector_dict:
        res[i] = [] 

        for j in vector_dict:
            sim = simcos(vector_dict[i], vector_dict[j])
            res[i].append(sim)

    return res


def questionnaire():
    vecteur = []
    why = 0
    frequency = 0
    avg_duration = 0
    language_importance = ""
    music_importance = ""
    new_discover = ""
    create_playlist = ""
    loop_listening = ""
    gender = ""
    age = 0
    status = 0
        
    while why != 1 and why != 2 and why != 3 and why != 4 :
        print("En faisant du sport :    1")
        print("En travaillant :         2")
        print("En transport :           3")
        print("En me relaxant :         4") 
        why = int(input("Quand écoutez-vous de la musique ?"))
    
    while frequency != 1 and frequency != 2 and frequency != 3 and frequency != 4 and frequency != 5 :
        print("Pour vous détendre :     1")
        print("Pour vous motiver :      2")
        print("Pour danser/chanter :    3")
        print("Pour passer le temps :   4")
        print("Pour vous concentrer :   5")
        frequency = int(input("Pourquoi écoutez-vous de la musique ?"))
        
    while avg_duration != 1 and avg_duration != 2 and avg_duration != 3 and avg_duration != 4 and avg_duration != 5 :
        print("Moins d'une minute :             1")
        print("entre une et deux minutes :      2")
        print("entre deux et trois minutes :    3")
        print("entre trois et quatre minutes :  4")
        print("plus de quatre minutes :         5")
        avg_duration = int(input("Quelle est la durée moyenne des musiques que vous écoutez ?"))
        
    while language_importance.lower() != "oui" and language_importance.lower() != "non" :
        language_importance = input("Accordez-vous de l'importance aux paroles dans les musiques que vous écoutez ? (Oui/Non)")

    while music_importance.lower() != "oui" and music_importance.lower() != "non" :
        music_importance = input("Accordez-vous de l'importance à la musique dans les musiques que vous écoutez ? (Oui/Non)")
        
    while new_discover.lower() != "oui" and new_discover.lower() != "non":
        new_discover = input("Aimez-vous découvrir de nouvelles musiques ? (Oui/Non)")
        
    while create_playlist.lower() != "oui" and create_playlist.lower() != "non" :
        create_playlist = input("Avez vous tendance à créer des playlists ? (Oui/Non)")
        
    while loop_listening.lower() != "oui" and loop_listening.lower() != "non" :
        loop_listening = input("Avez-vous tendance à écouter des muiques en boucle ? (Oui/Non)")
        
    while gender != 0 and gender != 1:
        g = input("Quel est votre genre ? (Homme/Femme)")
        if g.lower() == "homme" :
            gender = 1
        elif g.lower() == "femme" :
            gender = 0
        else : gender = 2
        
    age = int(input("quel est votre âge ?"))
    
    while status != 1 and status != 2 and status != 3 and status != 4 :
        print("Étudiant(e) :                                        1")
        print("Salarié(e) / Indépendant(e) / Auto-entrepreneur :    2")
        print("En recherche d’emploi :                              3")
        print("Retraité :                                           4")
        status = int(input("Quel est votre status ?"))

    vecteur = [why, frequency, avg_duration, language_importance, music_importance, new_discover, create_playlist, loop_listening, gender, age, status]
    return vecteur

def exploit_response(vecteur):
    final_vect = []
    for i in range(1, 5):
        if vecteur[0] == i :
            final_vect.append(1)
        else: final_vect.append(0)

    for i in range(1, 6):
        if vecteur[1] == i :
            final_vect.append(1)
        else : final_vect.append(0)
        
    final_vect.append(vecteur[2])
    
    for i in range(3,8):
            
        if vecteur[i].lower() == 'oui':
            final_vect.append(1)
        else : 
            final_vect.append(0)
    
    final_vect.append(vecteur[8])
    final_vect.append(vecteur[9])
    
    for i in range(1, 5):
        if vecteur[10] == i :
            final_vect.append(1)
        else: final_vect.append(0)
    
    return final_vect



df = query(REQUETTE)
v = create_vector(df)
rep = questionnaire()
vecteur = exploit_response(rep)
v['new'] = vecteur

matrix = all_sim_cos(v)


df_matrix = pd.DataFrame(matrix)
df_matrix.index = [i for i in df_matrix.columns] # jsp pourquoi mais les id changent quand je relance la création donc je met ça pour fix
df_matrix.to_csv('matrix.csv')

idmax, max = df_matrix['new'].drop_duplicates().nlargest(2).idxmin(), df_matrix['new'].drop_duplicates().nlargest(2).iloc[-1] # prend le deuxième parceque le premier est lui-même

REQUETTE2 = f"select genre_id, genre_level from {SCHEMA_NAME}._favorite_level where user_response_id = {idmax}"
genre_reco = query(REQUETTE2)

try :
    genre_max = genre_reco.loc[genre_reco['genre_level'].idxmax(), 'genre_id']
except :
    print("Nous n'avons pas pu trouver de genre correspondant à votre profil")
else :
    print(query(f"select genre_name from {SCHEMA_NAME}._genre where genre_id = {genre_max}"))
