import pandas as pd
import numpy as np
from numpy.linalg import norm
from sqlalchemy import create_engine, text
from tabulate import tabulate
import json
import random

DB_USER = 'user'
DB_PASS = 'root'
DB_HOST = 'db'
DB_PORT = '5432'
DB_NAME = 'sae'
SCHEMA_NAME = 'sae5'

DATABASE_URI = f'postgresql+psycopg2://{DB_USER}:{DB_PASS}@{DB_HOST}:{DB_PORT}/{DB_NAME}'
ENGINE = create_engine(DATABASE_URI)

WEIGHT_LIKE = 0.2
WEIGHT_DISLIKE = 0.6
WEIGHT_CHILD_GENRE = 0.8
WEIGHT_DISCOVERY = 0.4
WEIGHT_LANGUAGE_TOP8 = 0.6
WEIGHT_LANGUAGE_TOP3 = 0.8
WEIGHT_LOVE = 1.0

GLOBAL_VECTEURS_REF = None 
GLOBAL_TEMPO_BOUNDS = None 
GLOBAL_TRACKS_DF = None
GLOBAL_GENRE_HIERARCHY = None
GLOBAL_AFC_DATA = None

def query(sql_query, param={}):
    """Execute une requete SQL et retourne un DataFrame."""
    with ENGINE.connect() as connection:
        return pd.read_sql(text(sql_query), con=connection, params=param)

def SimCos(vec1, vec2):
    """Calcule la similarite cosinus."""
    if len(vec1) != len(vec2):
        raise ValueError(f"Erreur dimension: {len(vec1)} vs {len(vec2)}")

    dot = np.dot(vec1, vec2)
    n_a = norm(vec1)
    n_b = norm(vec2)
    
    if n_a == 0 or n_b == 0:
        return 0.0
    return dot / (n_a * n_b)

def get_reference_data():
    global GLOBAL_VECTEURS_REF, GLOBAL_TEMPO_BOUNDS, GLOBAL_GENRE_HIERARCHY, GLOBAL_AFC_DATA
    
    if GLOBAL_VECTEURS_REF is None:
        sql_genre = "select genre_name from sae5._genre g"
        vg = query(sql_genre)['genre_name'].values
        
        sql_af = "select af.audio_feature_accousticness, af.audio_feature_danceability, af.audio_feature_energy, af.audio_feature_instrumentalness, af.audio_feature_liveness, af.audio_feature_speechiness, af.audio_feature_valence, af.audio_feature_tempo from sae5._audio_feature af LIMIT 1"
        vaf = query(sql_af).columns.values
        
        sql_lang = "select language_name from sae5._language l"
        vl = query(sql_lang)["language_name"].values
        
        GLOBAL_VECTEURS_REF = (vg, vaf, vl)

    if GLOBAL_TEMPO_BOUNDS is None:
        sql_tempo = "select max(audio_feature_tempo) as vmax, min(audio_feature_tempo) as vmin from sae5._audio_feature;"
        df_tempo = query(sql_tempo)
        GLOBAL_TEMPO_BOUNDS = (df_tempo["vmin"][0], df_tempo["vmax"][0])
    
    if GLOBAL_GENRE_HIERARCHY is None:
        sql_hierarchy = """
        WITH RECURSIVE ArbreGenres AS (
            -- 1. ANCRE : Les Racines
            SELECT 
                g.genre_id, 
                g.genre_name, 
                NULL::int as parent_id,
                1 as niveau,
                CAST(g.genre_name AS TEXT) as chemin
            FROM sae5._genre g
            LEFT JOIN sae5._genre_parent gp ON g.genre_id = gp.genre_id
            WHERE gp.genre_id IS NULL 
        
            UNION ALL
        
            -- 2. RÉCURSION : Les Enfants
            SELECT 
                g_enfant.genre_id, 
                g_enfant.genre_name, 
                gp.genre_parent_id, 
                parent.niveau + 1,
                CAST(CONCAT(parent.chemin, ' > ', g_enfant.genre_name) AS TEXT)
            FROM sae5._genre g_enfant
            INNER JOIN sae5._genre_parent gp ON g_enfant.genre_id = gp.genre_id
            INNER JOIN ArbreGenres parent ON gp.genre_parent_id = parent.genre_id
        )
        SELECT * FROM ArbreGenres;
        """
        
        df_h = query(sql_hierarchy)
        
        hierarchy = {}
        
        for _, row in df_h.iterrows():
            chemin = row['chemin']
            current_genre = row['genre_name']
            
            parts = chemin.split(' > ')
            
            if len(parts) > 1:
                
                if parts[0] not in hierarchy:
                        hierarchy[parts] = []

                if current_genre not in hierarchy[parts[0]]:
                    hierarchy[parts[0]].append(current_genre)

            else:
                if current_genre not in hierarchy:
                    hierarchy[current_genre] = []
        
        GLOBAL_GENRE_HIERARCHY = hierarchy

        if GLOBAL_AFC_DATA is None:
            try:
                with open('afc_proximity.json', 'r', encoding='utf-8') as f:
                    GLOBAL_AFC_DATA = json.load(f)
                print("> Données AFC chargées avec succès.")
            except FileNotFoundError:
                print("> Attention : afc_proximity.json introuvable. Mode dégradé (poids par défaut).")
                GLOBAL_AFC_DATA = {}

    return GLOBAL_VECTEURS_REF, GLOBAL_TEMPO_BOUNDS, GLOBAL_GENRE_HIERARCHY, GLOBAL_AFC_DATA

def build_single_vector(row, ref_data, tempo_bounds, hierarchy = None, afc_data = None):
    vg, vaf, vl = ref_data
    vmin, vmax = tempo_bounds
    
    # genre
    current_genres = set(row["genre"]) if row["genre"] else set()

    children_of_liked = set()
    if hierarchy:
        for g in current_genres:
            for child in hierarchy.get(g, []):
                children_of_liked.add(child)

    v = []
    for g in vg:
        if g in current_genres:
            v.append(WEIGHT_LOVE)
        elif g in children_of_liked:
            v.append(WEIGHT_CHILD_GENRE)
        else:
            v.append(WEIGHT_DISCOVERY)
    # audio features
    for feature in vaf:
        val = float(row[feature])
        if feature == "audio_feature_tempo":
            norm_val = (val - vmin) / (vmax - vmin) if (vmax - vmin) != 0 else 0
            v.append(norm_val)
        else:
            v.append(val)
            
    # langue
    user_main_lang = row["langue"]
    
    # Initialisation des poids par défaut (0.4 pour tout le monde, 0 pour unknown)
    lang_weights = {l: WEIGHT_DISCOVERY for l in vl}

    # Application des poids AFC si les données sont fournies (cas Utilisateur)
    if afc_data is not None and current_genres:
        for g in current_genres:
            # On récupère la liste des langues proches (Top 8)
            proches = afc_data.get(g, [])
            
            for idx, l in enumerate(proches):
                if l in lang_weights:
                    if idx < 3: # Top 3 -> 0.8
                        lang_weights[l] = max(lang_weights[l], WEIGHT_LANGUAGE_TOP3)
                    else:      # Du Top 4 au Top 8 -> 0.6
                        lang_weights[l] = max(lang_weights[l], WEIGHT_LANGUAGE_TOP8)

    # La langue principale (favoris ou track) reste à 1.0 (Priorité absolue)
    if user_main_lang in lang_weights:
        lang_weights[user_main_lang] = WEIGHT_LOVE

    # Ajout des poids calculés dans le vecteur final
    for l in vl:
        v.append(lang_weights[l])
        
    return np.array(v, dtype=float)

def load_tracks_vectors():
    global GLOBAL_TRACKS_DF
    if GLOBAL_TRACKS_DF is not None:
        return GLOBAL_TRACKS_DF

    print("Chargement et vectorisation des musiques en cours... (Cela ne se produit qu'une fois)")
    
    sql_query = """
    SELECT 
        t.track_id, 
        (SELECT array_agg(g.genre_name) 
         FROM sae5._genre g 
         WHERE g.genre_id = ANY(tg.genres)
        ) as genre, 
        af.*, 
        l.language_name as langue 
    FROM sae5._track t 
    JOIN sae5._audio_feature af ON t.audio_feature_id = af.audio_feature_id 
    JOIN sae5._track_genres tg ON t.track_id = tg.track_id 
    JOIN sae5._track_language tl ON t.track_id = tl.track_id 
    JOIN sae5._language l ON tl.language_id = l.language_id 
    WHERE af.audio_feature_accousticness IS NOT NULL;
    """
    
    df = query(sql_query)
    ref_data, tempo_bounds, hierarchy, afc_data = get_reference_data()
    
    data_list = []
    for _, row in df.iterrows():
        vec = build_single_vector(row, ref_data, tempo_bounds)
        data_list.append({
            "track_id": row["track_id"],
            "genre": row["genre"],
            "vecteur": vec
        })
        
    GLOBAL_TRACKS_DF = pd.DataFrame(data_list)
    print(f"Chargement termine : {len(GLOBAL_TRACKS_DF)} musiques pretes.")
    return GLOBAL_TRACKS_DF

def get_user_vector_static(user_id):
    sql_query = """
    SELECT user_id, favorite_genre as genre, 
           af_a as audio_feature_accousticness, af_d as audio_feature_danceability, 
           af_e as audio_feature_energy, af_i as audio_feature_instrumentalness, 
           af_l as audio_feature_liveness, af_s as audio_feature_speechiness, 
           af_v as audio_feature_valence, af_t as audio_feature_tempo, 
           langue 
    FROM sae5._user WHERE user_id = :user;
    """
    df = query(sql_query, param={"user": user_id})
    if df.empty:
        raise ValueError("Utilisateur non trouve")
    ref_data, tempo_bounds, hierarchy, afc_data = get_reference_data()
    return build_single_vector(df.iloc[0], ref_data, tempo_bounds, hierarchy, afc_data)

def ajouter_interaction(user_id, track_id, type_inter="DISLIKE"):
    """Ajoute une like/dislike dans la BDD."""
    table = "sae5._track_user_dislike" if type_inter == "DISLIKE" else "sae5._track_user_like"
    
    sql = f"INSERT INTO {table} (user_id, track_id) VALUES (:uid, :tid)"
    
    try:
        with ENGINE.begin() as connection:
            connection.execute(text(sql), {"uid": user_id, "tid": track_id})
        print(f"> Succes : Musique {track_id} ajoutee aux {type_inter}S.")
        return True
    except Exception as e:
        print(f"> Erreur lors de l'ajout : {e}")
        return False

def get_user_interactions(user_id):
    sql_likes = "SELECT track_id FROM sae5._track_user_like WHERE user_id = :uid"
    df_likes = query(sql_likes, param={"uid": user_id})
    list_likes = df_likes['track_id'].tolist() if not df_likes.empty else []

    sql_dislikes = "SELECT track_id FROM sae5._track_user_dislike WHERE user_id = :uid"
    df_dislikes = query(sql_dislikes, param={"uid": user_id})
    list_dislikes = df_dislikes['track_id'].tolist() if not df_dislikes.empty else []

    return list_likes, list_dislikes

def get_dynamic_user_vector(user_id, df_tracks_all):
    base_vector = get_user_vector_static(user_id)
    likes_ids, dislikes_ids = get_user_interactions(user_id)
    
    if not likes_ids and not dislikes_ids:
        return base_vector, [] 

    # 1. Calcul de la partie positive (Comportement vs Statique)
    df_likes = df_tracks_all[df_tracks_all['track_id'].isin(likes_ids)]
    if not df_likes.empty:
        vec_likes_mean = np.mean(np.stack(df_likes['vecteur'].values), axis=0)
        # Fusion 40/60
        final_vector = (base_vector * 0.4) + (vec_likes_mean * 0.6)
    else:
        final_vector = base_vector.copy()

    # 2. Application du Dislike avec modération
    df_dislikes = df_tracks_all[df_tracks_all['track_id'].isin(dislikes_ids)]
    if not df_dislikes.empty:
        vec_dislikes_mean = np.mean(np.stack(df_dislikes['vecteur'].values), axis=0)
        
        # On réduit l'impact : on ne soustrait que 30% du vecteur détesté
        # et on divise cet impact par le nombre de "Likes" pour stabiliser
        poids_malus = 0.3 / max(1, len(likes_ids) * 0.5) 
        final_vector -= (vec_dislikes_mean * poids_malus)

    # 3. Sécurité : On s'assure que les valeurs ne deviennent pas négatives
    final_vector = np.clip(final_vector, 0, 1.2)

    return final_vector, (likes_ids + dislikes_ids)

def recommandation(user_id, nbT=10):
    df_tracks = load_tracks_vectors()
    
    # 1. Récupérer le genre favori statique
    sql_user = "SELECT favorite_genre FROM sae5._user WHERE user_id = :uid"
    res_user = query(sql_user, {"uid": user_id})
    user_fav = res_user['favorite_genre'].values[0] if not res_user.empty else ""

    try:
        vec_user, exclusion_ids = get_dynamic_user_vector(user_id, df_tracks)
    except ValueError:
        return None

    df_candidates = df_tracks[~df_tracks['track_id'].isin(exclusion_ids)].copy()
    if df_candidates.empty: return None

    # 2. Calculer la similarité habituelle
    df_candidates['simCos'] = df_candidates['vecteur'].apply(lambda vec_track: SimCos(vec_user, vec_track))

    # 3. IDENTIFIER LES GENRES À ÉVITER POUR LA DÉCOUVERTE
    # On évite le genre favori ET les genres qui ont un score élevé dans le vecteur dynamique
    # 3. IDENTIFIER LES GENRES À ÉVITER POUR LA DÉCOUVERTE
    genres_dominants = set()
    
    # On gère le fait que user_fav puisse être une liste ou une string
    if isinstance(user_fav, list):
        genres_dominants.update(user_fav)
    else:
        genres_dominants.add(user_fav)

    # On ajoute les genres qui ont un score élevé dans le profil dynamique (> 0.5)
    vg, _, _ = GLOBAL_VECTEURS_REF
    for i, score in enumerate(vec_user[:len(vg)]):
        if score > 0.5:
            genres_dominants.add(vg[i])

    # On s'assure de retirer les valeurs None ou vides si elles existent
    genres_dominants.discard(None)
    genres_dominants.discard("")

    # 4. SÉPARATION DES CANDIDATS
    # Groupe A : Focus (contient au moins un genre dominant)
    mask_dominant = df_candidates['genre'].apply(lambda x: any(g in genres_dominants for g in x) if isinstance(x, list) else x in genres_dominants)
    
    df_focus_pool = df_candidates[mask_dominant]
    df_discovery_pool = df_candidates[~mask_dominant]

    # 5. SÉLECTION HYBRIDE (5 Focus + 5 Découverte)
    # On prend les 5 meilleurs du focus
    reco_focus = df_focus_pool.nlargest(5, 'simCos')
    
    # On prend les 5 meilleurs de la découverte (genres totalement différents mais qui plaisent à l'oreille)
    reco_discovery = df_discovery_pool.nlargest(5, 'simCos')

    # 6. ASSEMBLAGE ET TITRES
    df_final_reco = pd.concat([reco_focus, reco_discovery])
    
    ids_tracks = tuple(df_final_reco["track_id"].tolist())
    sql_query = "SELECT track_id, track_title FROM sae5._track WHERE track_id IN :id"
    df_titles = query(sql_query, param={"id": ids_tracks})
    
    df_final = pd.merge(df_final_reco[['track_id', 'simCos', 'genre']], df_titles, on='track_id')
    
    # Label pour le debug dans le menu
    df_final['Type'] = df_final['genre'].apply(lambda x: "FOCUS" if any(g in genres_dominants for g in x) else ""
    "DECOUVERTE")
    
    return df_final.sort_values(by="simCos", ascending=False)

def debug_user_profile(user_id, df_tracks_all):
    vec_user, _ = get_dynamic_user_vector(user_id, df_tracks_all)
    vg, vaf, vl = GLOBAL_VECTEURS_REF
    
    # On associe les noms de genres aux valeurs du vecteur
    genre_scores = list(zip(vg, vec_user[:len(vg)]))
    # On ne garde que ceux qui ont un score > 0
    active_genres = sorted([idx for idx in genre_scores if idx[1] > 0], key=lambda x: x[1], reverse=True)
    
    print(f"\nProfil Genre de l'utilisateur {user_id}:")
    for g, score in active_genres[:10]:
        print(f"  - {g}: {score:.2f}")

def menu_interactif():
    print("\nInitialisation du systeme...")
    load_tracks_vectors()
    
    while True:
        sql_query = "SELECT user_id, user_name, favorite_genre, langue FROM sae5._user ORDER BY user_id ASC"
        df_users = query(sql_query)
        ids_valides = df_users['user_id'].tolist()

        print("\n" + "="*60)
        print(" SYSTEME DE RECOMMANDATION - LIVE DEMO")
        print("="*60)
        print(tabulate(df_users, headers='keys', tablefmt='psql', showindex=False))

        try:
            choix_raw = input("\nEntrez ID Utilisateur (-1 pour quitter) : ")
            choix_user = int(choix_raw) 
        except ValueError: continue 

        if choix_user == -1: break
        if choix_user not in ids_valides: continue

        nb_reco = 10
        nom_user = df_users.loc[df_users['user_id'] == choix_user, 'user_name'].values[0]

        while True:
            print(f"\nCalcul des recommandations pour {nom_user}...")

            debug_user_profile(choix_user, GLOBAL_TRACKS_DF)
            
            resultats = recommandation(choix_user, nbT=nb_reco)
            
            if resultats is not None and not resultats.empty:
                print(f"\nTOP {nb_reco} RECOMMANDATIONS (Triees par pertinence) :")
                
                display_df = resultats.copy()
                display_df.insert(0, 'Rang', range(1, len(display_df) + 1))
                cols_to_show = ['Rang', 'track_id', 'track_title', 'genre'] 
                
                print(tabulate(display_df[cols_to_show], headers='keys', tablefmt='psql', showindex=False, floatfmt=".4f"))
                
                print("\nCOMMANDES DISPONIBLES :")
                print("  [Entree]     : Retour au menu principal")
                print("  L <id>       : Liker une musique (ex: L 104)")
                print("  D <id>       : Disliker une musique (ex: D 104)")
                
                action = input("Votre choix : ").strip().upper()
                
                if action == "":
                    break 

                try:
                    parts = action.split()
                    if len(parts) == 2 and parts[0] in ['L', 'D']:
                        cmd_type = parts[0]
                        track_id_action = int(parts[1])
                        
                        inter_type = "LIKE" if cmd_type == 'L' else "DISLIKE"
                        ajouter_interaction(choix_user, track_id_action, inter_type)
                        
                        print("Mise a jour du profil en cours...")
                    else:
                        print("Commande non reconnue. Utilisez 'L 12' ou 'D 12'.")

                except ValueError:
                    print("Erreur : L'ID doit etre un nombre.")
            
            else:
                print("\nPlus aucune recommandation disponible.")
                input("Appuyez sur Entree pour revenir au menu...")
                break

if __name__ == "__main__":
    try:
        menu_interactif()
    except KeyboardInterrupt:
        print("\nArret du programme.")