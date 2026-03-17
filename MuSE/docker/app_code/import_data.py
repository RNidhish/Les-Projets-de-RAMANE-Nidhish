import pandas as pd
import os
import numpy as np
import ast
import re
from sqlalchemy import create_engine, text

# ==========================================
# CONFIGURATION DE L'ENVIRONNEMENT
# ==========================================
DB_USER = 'user'
DB_PASS = 'root'
DB_HOST = 'db'
DB_PORT = '5432'
DB_NAME = 'sae'
SCHEMA_NAME = 'sae5'

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

CLEAN_FOLDER = os.path.join(BASE_DIR, 'cleaned_datas') 
INPUT_FOLDER = os.path.join(BASE_DIR, 'Datas')
USER_DATA_FILE = os.path.join(CLEAN_FOLDER, 'clean_user_fr.csv')

DATABASE_URI = f'postgresql+psycopg2://{DB_USER}:{DB_PASS}@{DB_HOST}:{DB_PORT}/{DB_NAME}'

# ==========================================
# OUTILS ET FONCTIONS UTILITAIRES
# ==========================================

def parse_list(x):
    if isinstance(x, str):
        try:
            return ast.literal_eval(x)
        except:
            return []
    return x

def clean_list_string(s):
    # Traitement des chaînes représentant des listes pour extraction des données brutes
    if pd.isna(s) or s == '':
        return []
    try:
        return ast.literal_eval(s)
    except:
        return [x.strip() for x in str(s).split(',') if x.strip()]

def get_id_map(table_name, name_col, id_col, engine):
    # Récupération des clés primaires existantes pour mappage des relations étrangères
    try:
        df = pd.read_sql(f'SELECT {id_col}, {name_col} FROM "{SCHEMA_NAME}"."{table_name}"', engine)
        return dict(zip(df[name_col], df[id_col]))
    except Exception as e:
        print(f"   [Erreur] Échec récupération ID map pour {table_name}: {e}")
        return {}

def flatten_multiindex_columns(df):
    # Aplatissement des colonnes MultiIndex pour standardisation des DataFrames
    if isinstance(df.columns, pd.MultiIndex):
        df.columns = [
            '_'.join([str(c).strip() for c in col if str(c).strip() != '']).lower() 
            for col in df.columns.values
        ]
    return df

def clear_schema_data(engine):
    # Purge complète des tables pour initialisation d'un cycle d'importation propre
    print("--- Initialisation : Purge de la base de données ---")
    with engine.connect() as conn:
        trans = conn.begin()
        try:
            tables = [
                '_track_genres', '_track_info', '_track_artist', '_track', '_audio_feature', 
                '_album_artist', '_album', '_prod', '_type', '_artist_genre', '_artist', 
                '_genre', '_publisher', '_composer', '_image',
                '_track_tag', '_album_tag', '_artist_tag', '_tag',
                '_artist_artist_member', '_artist_member', '_genre_parent',
                '_track_language', '_language', '_license',
                '_temporal_feature_value', '_temporal_features', 
                '_track_ranking', '_rank', '_social_features_track', '_social_features',
                '_user', '_user_response', '_support', '_platform', '_device',
                '_user_response_support', '_favorite_level', '_track_user_like', '_track_user_dislike'
            ]
            for t in tables:
                # Utilisation de CASCADE pour nettoyer les dépendances
                conn.execute(text(f'TRUNCATE TABLE "{SCHEMA_NAME}"."{t}" CASCADE;'))
            trans.commit()
            print("Base de données purgée avec succès.")
        except Exception as e:
            trans.rollback()
            print(f"Attention : Erreur lors de la purge : {e}")

def update_sequences(engine):
    # Réinitialisation des séquences (AUTO_INCREMENT) pour cohérence post-insertion
    print("--- Maintenance : Mise à jour des séquences ---")
    with engine.connect() as conn:
        try:
            tables = [
                '_genre', '_artist', '_album', '_audio_feature', '_track', 
                '_publisher', '_composer', '_prod', '_type', '_image',
                '_tag', '_artist_member', '_language', '_temporal_features', 
                '_rank', '_social_features', '_user', '_user_response',
                '_support', '_platform'
            ]
            for t in tables:
                if t == '_temporal_features':
                    pk = t.strip('_') + "_number"
                else :
                    pk = t.strip('_') + "_id"
                # Synchronisation de la séquence avec le MAX(id)
                sql = f"""
                SELECT setval(
                    pg_get_serial_sequence('"{SCHEMA_NAME}"."{t}"', '{pk}'), 
                    COALESCE(max({pk}), 0) + 1, 
                    false
                ) FROM "{SCHEMA_NAME}"."{t}";
                """
                try:
                    conn.execute(text(sql))
                except Exception:
                    pass 
            conn.commit()
        except Exception as e:
            conn.rollback()
            print(f"Attention lors de la mise à jour des séquences : {e}")

def insert_dimension(df, col_name, table_name, pk_col, db_col_name, conn):
    # Gestion générique des tables de dimension : insertion des valeurs uniques et gestion des inconnus
    print(f"Traitement de la dimension : {table_name}...")
    if col_name not in df.columns:
        return df, 1
    
    unique_vals = df[[col_name]].dropna().drop_duplicates()
    unique_vals = unique_vals.rename(columns={col_name: db_col_name})
    
    # Injection de la valeur par défaut 'Unknown'
    try:
        conn.execute(text(f"INSERT INTO {SCHEMA_NAME}.{table_name} ({db_col_name}) VALUES ('Unknown') ON CONFLICT DO NOTHING"))
        conn.commit() 
    except Exception as e:
        conn.rollback()
        print(f"   -> Info: Insertion 'Unknown' ignorée ou échouée ({e})")

    # Chargement des nouvelles données dimensionnelles
    if not unique_vals.empty:
        unique_vals = unique_vals[unique_vals[db_col_name] != 'Unknown']
        unique_vals.to_sql(table_name, conn, schema=SCHEMA_NAME, if_exists='append', index=False)
        conn.commit()
            
    # Récupération des IDs pour jointure
    dim_df = pd.read_sql(f'SELECT * FROM {SCHEMA_NAME}.{table_name}', conn)
    
    unknown_row = dim_df[dim_df[db_col_name] == 'Unknown']
    if unknown_row.empty:
        # Sécurité : Forçage de l'insertion si absente
        conn.execute(text(f"INSERT INTO {SCHEMA_NAME}.{table_name} ({db_col_name}) VALUES ('Unknown')"))
        conn.commit()
        dim_df = pd.read_sql(f'SELECT * FROM {SCHEMA_NAME}.{table_name}', conn)
        unknown_row = dim_df[dim_df[db_col_name] == 'Unknown']
        
    unknown_id = unknown_row.iloc[0][pk_col]

    merged = df.merge(dim_df, left_on=col_name, right_on=db_col_name, how='left')
    return merged, unknown_id

def import_user_data(conn, user_data_path):
    """
    Import user data from clean_user_fr.csv into the database
    """
    print("--- Début de l'importation des données utilisateurs ---")
    
    try:
        # Read the cleaned user data
        print("1. Chargement des données utilisateurs...")
        df_users = pd.read_csv(user_data_path, encoding='utf-8')
        
        # Display basic info about the user data
        print(f"   -> {len(df_users)} utilisateurs trouvés")
        print(f"   -> Colonnes disponibles: {list(df_users.columns)}")
        
        # Clean column names by stripping whitespace
        df_users.columns = df_users.columns.str.strip()
        
        # ==========================================
        # 1. First, handle support types (CD, Radio, Vinyle, etc.)
        # ==========================================
        print("2. Traitement des supports d'écoute...")
        
        # Extract support types from the specific column
        support_column = '📀 Sur quel support écoutez-vous le plus souvent de la musique ?'
        if support_column in df_users.columns:
            # Split multiple values separated by commas
            all_supports = []
            for supports in df_users[support_column].dropna():
                if isinstance(supports, str):
                    # Split by comma and clean
                    split_supports = [s.strip() for s in supports.split(',')]
                    all_supports.extend(split_supports)
            
            # Create unique list of supports
            unique_supports = list(set(filter(None, all_supports)))
            
            # Insert supports into _support table
            if unique_supports:
                support_df = pd.DataFrame({'support_name': unique_supports})
                support_df.to_sql('_support', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                print(f"   -> {len(unique_supports)} supports insérés: {unique_supports}")
        
        # ==========================================
        # 2. Handle platforms (Spotify, Deezer, etc.)
        # ==========================================
        print("3. Traitement des plateformes...")
        
        # Extract platform information from the platform column
        platform_column = 'Lesquelles utilisez-vous le plus souvent ?'
        if platform_column in df_users.columns:
            all_platforms = []
            for platforms in df_users[platform_column].dropna():
                if isinstance(platforms, str):
                    # Split by comma and clean
                    split_platforms = [p.strip() for p in platforms.split(',')]
                    all_platforms.extend(split_platforms)
            
            unique_platforms = list(set(filter(None, all_platforms)))
            
            if unique_platforms:
                platform_df = pd.DataFrame({'platform_name': unique_platforms})
                platform_df.to_sql('_platform', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                print(f"   -> {len(unique_platforms)} plateformes insérées: {unique_platforms}")
        
        # ==========================================
        # 4. Insert user responses
        # ==========================================
        print("5. Insertion des réponses utilisateurs...")
        
        # Map CSV columns to database columns based on your data structure
        response_data = []
        
        # Gender mapping
        gender_mapping = {
            'Femme': 'Femme',
            'Homme': 'Homme',
            'Masculin': 'Homme',
            'Féminin': 'Femme',
            'Non spécifié': 'Non spécifié',
            'Autre': 'Autre'
        }
        
        # Age mapping
        age_mapping = {
            '20 ans ou -': 20,
            '21 - 35 ans': 28,  # Moyenne de la tranche
            '36 - 50': 43,      # Moyenne de la tranche
            '51 ou +': 60,      
            '51 ans et +': 60,  
            'Ne souhaite pas répondre': 25 # Valeur médiane
        }
        
        # Music duration mapping (convert to seconds)
        duration_mapping = {
            'Moins de 2 minutes': 90,  # 1.5 minutes = 90 seconds
            'Entre 2 et 4 minutes': 180,  # 3 minutes = 180 seconds
            'Plus de 4 minutes': 300,  # 5 minutes = 300 seconds
            'Ne souhaite pas répondre': 180  # Default
        }
        
        for idx, row in df_users.iterrows():
            response_entry = {}
            
            # Map the columns based on your CSV structure
            if 'À quel moment écoutez-vous de la musique ?' in df_users.columns:
                response_entry['user_response_why'] = str(row['À quel moment écoutez-vous de la musique ?']) if not pd.isna(row['À quel moment écoutez-vous de la musique ?']) else 'Non spécifié'
            
            if 'Pourquoi écoutez-vous de la musique ?' in df_users.columns:
                response_entry['user_response_frequency'] = str(row['Pourquoi écoutez-vous de la musique ?']) if not pd.isna(row['Pourquoi écoutez-vous de la musique ?']) else 'Non spécifié'
            
            if 'Quelle est la durée moyenne des musiques de vos playlists ?' in df_users.columns:
                duration_text = str(row['Quelle est la durée moyenne des musiques de vos playlists ?']) if not pd.isna(row['Quelle est la durée moyenne des musiques de vos playlists ?']) else 'Entre 2 et 4 minutes'
                response_entry['user_response_avg_music_duration'] = duration_mapping.get(duration_text, 180)
            
            if 'Quelle importance accordez-vous à la langue des paroles ?' in df_users.columns:
                lang_importance = str(row['Quelle importance accordez-vous à la langue des paroles ?']) if not pd.isna(row['Quelle importance accordez-vous à la langue des paroles ?']) else ''
                response_entry['user_response_language_importance'] = 'Je préfère la musique' in lang_importance or 'J\'aime comprendre les paroles' not in lang_importance
            
            if 'La musique occupe-t-elle une place importante dans votre vie ?' in df_users.columns:
                music_imp = str(row['La musique occupe-t-elle une place importante dans votre vie ?']) if not pd.isna(row['La musique occupe-t-elle une place importante dans votre vie ?']) else 'Non'
                response_entry['user_response_music_importance'] = music_imp.lower() == 'oui'
            
            if 'Aimez-vous découvrir de nouveaux artistes ?' in df_users.columns:
                new_discover = str(row['Aimez-vous découvrir de nouveaux artistes ?']) if not pd.isna(row['Aimez-vous découvrir de nouveaux artistes ?']) else 'Non'
                response_entry['user_response_new_discover'] = new_discover.lower() == 'oui'
            
            if 'Avez-vous déjà créé vos propres playlists ?' in df_users.columns:
                create_playlist = str(row['Avez-vous déjà créé vos propres playlists ?']) if not pd.isna(row['Avez-vous déjà créé vos propres playlists ?']) else 'Non'
                response_entry['user_response_create_playlist'] = create_playlist.lower() == 'oui'
            
            if 'Écoutez-vous souvent vos chansons préférées en boucle ?' in df_users.columns:
                loop_listening = str(row['Écoutez-vous souvent vos chansons préférées en boucle ?']) if not pd.isna(row['Écoutez-vous souvent vos chansons préférées en boucle ?']) else 'Non'
                response_entry['user_response_loop_listening'] = loop_listening.lower() == 'oui'
            
            if '🚹🚺 Genre' in df_users.columns:
                gender = str(row['🚹🚺 Genre']) if not pd.isna(row['🚹🚺 Genre']) else 'Non spécifié'
                response_entry['user_response_gender'] = gender_mapping.get(gender, 'Non spécifié')
            
            if '🧓 Dans quelle tranche d’âge vous situez-vous ?' in df_users.columns:
                age_text = str(row['🧓 Dans quelle tranche d’âge vous situez-vous ?']) if not pd.isna(row['🧓 Dans quelle tranche d’âge vous situez-vous ?']) else '20 ans ou -'
                response_entry['user_response_age'] = age_mapping.get(age_text, 20)
            
            if 'Situation ?' in df_users.columns:
                status = str(row['Situation ?']) if not pd.isna(row['Situation ?']) else 'Non spécifié'
                response_entry['user_response_status'] = status
            
            # Set defaults for any missing required fields
            if 'user_response_gender' not in response_entry:
                response_entry['user_response_gender'] = 'Non spécifié'
            if 'user_response_age' not in response_entry:
                response_entry['user_response_age'] = 20
            if 'user_response_status' not in response_entry:
                response_entry['user_response_status'] = 'Non spécifié'
            
            response_data.append(response_entry)
        
        # Insert responses
        if response_data:
            response_df = pd.DataFrame(response_data)
            response_df.to_sql('_user_response', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
            print(f"   -> {len(response_data)} réponses utilisateurs insérées")
            
            # Get response IDs for linking
            response_ids_df = pd.read_sql(f'SELECT user_response_id FROM "{SCHEMA_NAME}"."_user_response" ORDER BY user_response_id', conn)
            response_ids = response_ids_df['user_response_id'].tolist()
            print(f"   -> Total réponses en base: {len(response_ids)}")
        
        # ==========================================
        # 5. Link user responses to supports
        # ==========================================
        print("6. Création des associations supports...")
        
        if support_column in df_users.columns and response_ids:
            # Get support mapping
            support_map = get_id_map('_support', 'support_name', 'support_id', conn)
            
            # Create response-support associations
            support_associations = []
            for idx, row in df_users.iterrows():
                if idx < len(response_ids) and support_column in df_users.columns:
                    response_id = response_ids[idx]
                    supports = row[support_column]
                    
                    if pd.notna(supports) and isinstance(supports, str):
                        for support_name in [s.strip() for s in supports.split(',')]:
                            if support_name in support_map:
                                support_associations.append({
                                    'user_response_id': response_id,
                                    'support_id': support_map[support_name]
                                })
            
            if support_associations:
                support_assoc_df = pd.DataFrame(support_associations)
                support_assoc_df.to_sql('_user_response_support', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                print(f"   -> {len(support_associations)} associations support insérées")
        
        # ==========================================
        # 6. Link user responses to platforms/devices
        # ==========================================
        print("7. Création des associations plateformes et appareils...")
        
        if platform_column in df_users.columns and response_ids:
            # Get platform mapping
            platform_map = get_id_map('_platform', 'platform_name', 'platform_id', conn)
            
            # Get device information from column
            device_column = 'Par quel moyen écoutez-vous principalement de la musique ?'
            
            # Create device associations
            device_associations = []
            for idx, row in df_users.iterrows():
                if idx < len(response_ids):
                    response_id = response_ids[idx]
                    
                    # Get platforms
                    platforms = []
                    if platform_column in df_users.columns and pd.notna(row[platform_column]):
                        platforms = [p.strip() for p in str(row[platform_column]).split(',')]
                    
                    # Get device
                    device_name = ''
                    if device_column in df_users.columns and pd.notna(row[device_column]):
                        device_name = str(row[device_column])
                    
                    # Create associations for each platform
                    for platform_name in platforms:
                        if platform_name in platform_map:
                            device_associations.append({
                                'platform_id': platform_map[platform_name],
                                'user_response_id': response_id,
                                'device_name': device_name
                            })
            
            if device_associations:
                device_assoc_df = pd.DataFrame(device_associations)
                device_assoc_df.to_sql('_device', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                print(f"   -> {len(device_associations)} associations appareil insérées")
        
        # ==========================================
        # 7. Handle favorite music genres
        # ==========================================
        print("8. Traitement des genres musicaux préférés...")
        
        if response_ids:
            # Get genre mapping from database
            genre_map = get_id_map('_genre', 'genre_name', 'genre_id', conn)
            
            # Define genre columns from your CSV
            genre_columns = [
                'Quels genres de musique écoutez-vous le plus souvent ? (Cela n\'est pas nécessaire pour tous)  [Rock]',
                'Quels genres de musique écoutez-vous le plus souvent ? (Cela n\'est pas nécessaire pour tous)  [Jazz]',
                'Quels genres de musique écoutez-vous le plus souvent ? (Cela n\'est pas nécessaire pour tous)  [Hip-hop]',
                'Quels genres de musique écoutez-vous le plus souvent ? (Cela n\'est pas nécessaire pour tous)  [Rap]',
                'Quels genres de musique écoutez-vous le plus souvent ? (Cela n\'est pas nécessaire pour tous)  [Classique]',
                'Quels genres de musique écoutez-vous le plus souvent ? (Cela n\'est pas nécessaire pour tous)  [Electro]',
                'Quels genres de musique écoutez-vous le plus souvent ? (Cela n\'est pas nécessaire pour tous)  [Autres styles]'
            ]
            
            # Map CSV genre names to database genre names
            genre_name_mapping = {
                'Rock': 'Rock',
                'Jazz': 'Jazz',
                'Hip-hop': 'Hip Hop',
                'Rap': 'Rap',
                'Classique': 'Classical',
                'Electro': 'Electronic',
                'Autres styles': 'Other'
            }
            
            favorite_genres = []
            for idx, row in df_users.iterrows():
                if idx < len(response_ids):
                    response_id = response_ids[idx]
                    
                    for csv_col, db_genre_name in zip(genre_columns, genre_name_mapping.values()):
                        if csv_col in df_users.columns and pd.notna(row[csv_col]):
                            try:
                                rating = int(row[csv_col])
                                if rating > 0:  # Only include if user rated this genre
                                    # Try to find the genre in the database
                                    if db_genre_name in genre_map:
                                        favorite_genres.append({
                                            'user_response_id': response_id,
                                            'genre_id': genre_map[db_genre_name],
                                            'genre_level': rating
                                        })
                            except (ValueError, TypeError):
                                pass  # Skip non-numeric values
            
            if favorite_genres:
                favorite_df = pd.DataFrame(favorite_genres)
                favorite_df.to_sql('_favorite_level', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                print(f"   -> {len(favorite_genres)} préférences de genre insérées")
        
        conn.commit()
        print("Importation des données utilisateurs terminée avec succès!")
        
    except FileNotFoundError:
        print(f"   [Avertissement] Fichier utilisateur {user_data_path} non trouvé. Skipping user import.")
    except Exception as e:
        print(f"   [Erreur] Échec de l'importation des données utilisateurs: {e}")
        import traceback
        traceback.print_exc()
        conn.rollback()

def link_users_to_tracks(conn):
    """
    Associe les utilisateurs aux pistes basées sur leurs préférences de genre
    """
    print("--- Association des utilisateurs aux pistes ---")
    
    try:
        # 1. Récupérer tous les utilisateurs
        print("1. Récupération des utilisateurs...")
        users_df = pd.read_sql(f"SELECT user_id FROM \"{SCHEMA_NAME}\".\"_user\"", conn)
        
        if users_df.empty:
            print("   -> Aucun utilisateur trouvé")
            return
        
        # 2. Récupérer toutes les pistes (limité pour éviter trop d'associations)
        print("2. Récupération des pistes...")
        tracks_df = pd.read_sql(f"SELECT track_id FROM \"{SCHEMA_NAME}\".\"_track\" LIMIT 500", conn)
        
        if tracks_df.empty:
            print("   -> Aucune piste trouvée")
            return
        
        print(f"   -> {len(users_df)} utilisateurs et {len(tracks_df)} pistes disponibles")
        
        # 3. Créer des associations aléatoires (3-5 pistes par utilisateur)
        print("3. Création des associations utilisateur-piste...")
        associations = []
        
        for user_id in users_df['user_id']:
            # Sélectionner 3 à 5 pistes aléatoires pour cet utilisateur
            num_tracks = np.random.randint(3, 6)
            random_tracks = tracks_df.sample(min(num_tracks, len(tracks_df)))['track_id'].tolist()
            
            for track_id in random_tracks:
                associations.append({
                    'track_id': track_id,
                    'user_id': user_id
                })
        
        # 4. Insérer les associations
        if associations:
            associations_df = pd.DataFrame(associations)
            
            # Vérifier les doublons
            associations_df = associations_df.drop_duplicates(subset=['track_id', 'user_id'])
            
            # Vérifier si la table existe déjà (pour éviter erreur si vide)
            try:
                # Essayer de lire la table pour voir si elle existe
                pd.read_sql(f"SELECT 1 FROM \"{SCHEMA_NAME}\".\"_track_user_like\" LIMIT 1", conn)
            except:
                # Si la table n'existe pas, on passe car elle sera créée par le DDL
                print("   -> Table _track_user_like non trouvée, création nécessaire")
            
            # Insérer dans la table _track_user
            associations_df.to_sql('_track_user_like', conn, schema=SCHEMA_NAME, 
                                  if_exists='append', index=False)
            
            conn.commit()
            print(f"   -> {len(associations_df)} associations insérées dans _track_user_like")
        else:
            print("   -> Aucune association créée")
            
    except Exception as e:
        print(f"   [Erreur] Échec de l'association utilisateurs-pistes: {e}")
        import traceback
        traceback.print_exc()
        conn.rollback()

# ==========================================
# PROCESSUS PRINCIPAL D'IMPORTATION
# ==========================================
def run_full_import():
    engine = create_engine(DATABASE_URI)
    
    # Phase 1: Préparation
    clear_schema_data(engine)
    
    print("--- Chargement des fichiers CSV nettoyés ---")
    try:
        df_genres = pd.read_csv(os.path.join(CLEAN_FOLDER, 'clean_genres.csv'))
        df_artists = pd.read_csv(os.path.join(CLEAN_FOLDER, 'clean_artists.csv'))
        df_albums = pd.read_csv(os.path.join(CLEAN_FOLDER, 'clean_albums.csv'))
        df_features = pd.read_csv(os.path.join(CLEAN_FOLDER, 'clean_audio_features.csv'))
        df_tracks = pd.read_csv(os.path.join(CLEAN_FOLDER, 'clean_tracks.csv'), low_memory=False)
    except FileNotFoundError as e:
        print(f"Erreur Critique : Fichier manquant {e}. Vérifiez l'exécution du script de nettoyage.")
        return

    with engine.connect() as conn:
        
        # ---------------------------------------------------------
        # Phase 2: Entités Principales (Genres, Artistes, Albums)
        # ---------------------------------------------------------
        
        # Injection des Genres
        print("Exploitation de la table _genre...")
        genre_db = df_genres.rename(columns={'title': 'genre_name', '#tracks': 'nb_track'})
        genre_db = genre_db.drop_duplicates(subset=['genre_id'])
        
        valid_genre_cols = ['genre_id', 'genre_name', 'top_level', 'nb_track', 'genre_color', 'genre_handle']
        genre_db = genre_db[[c for c in valid_genre_cols if c in genre_db.columns]]
        genre_db.to_sql('_genre', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
        conn.commit()

        # Injection des Artistes
        print("Exploitation de la table _artist...")
        valid_artist_cols = [
            'artist_id', 'artist_name', 'artist_favorites', 'artist_comments',
            'artist_active_year_begin', 'artist_active_year_end', 'artist_website', 
            'artist_url', 'artist_handle', 'artist_bio', 'artist_longitude', 
            'artist_latitude', 'artist_wikipedia_page', 'artist_date_created'
        ]
        artist_db = df_artists[[c for c in valid_artist_cols if c in df_artists.columns]]
        artist_db = artist_db.drop_duplicates(subset=['artist_id'])
        artist_db.to_sql('_artist', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
        conn.commit()
        valid_artist_ids = set(artist_db['artist_id'].dropna().astype(int))

        # Gestion des Producteurs (Normalisation)
        print("Exploitation de la table _prod...")
        df_albums['album_producer'] = df_albums.get('album_producer', 'Unknown').fillna('Unknown')
        df_albums['album_engineer'] = df_albums.get('album_engineer', 'Unknown').fillna('Unknown')
        
        try:
            conn.execute(text(f"INSERT INTO {SCHEMA_NAME}._prod (prod_producer, prod_engineer) VALUES ('Unknown', 'Unknown')"))
            conn.commit()
        except:
            conn.rollback()
        
        prods = df_albums[['album_producer', 'album_engineer']].drop_duplicates()
        prods = prods.rename(columns={'album_producer': 'prod_producer', 'album_engineer': 'prod_engineer'})
        prods = prods[~((prods['prod_producer']=='Unknown') & (prods['prod_engineer']=='Unknown'))]
        
        if not prods.empty:
            prods.to_sql('_prod', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
            conn.commit()
        
        dim_prod = pd.read_sql(f'SELECT * FROM {SCHEMA_NAME}._prod', conn)
        
        unknown_prod_rows = dim_prod[(dim_prod['prod_producer'] == 'Unknown')]
        if unknown_prod_rows.empty:
            conn.execute(text(f"INSERT INTO {SCHEMA_NAME}._prod (prod_producer, prod_engineer) VALUES ('Unknown', 'Unknown')"))
            conn.commit()
            dim_prod = pd.read_sql(f'SELECT * FROM {SCHEMA_NAME}._prod', conn)
            unknown_prod_rows = dim_prod[(dim_prod['prod_producer'] == 'Unknown')]
            
        unknown_prod_id = unknown_prod_rows.iloc[0]['prod_id']

        # Gestion des Types d'Albums
        print("Exploitation de la table _type...")
        df_albums['album_type'] = df_albums.get('album_type', 'Unknown').fillna('Unknown')
        df_albums, unknown_type_id = insert_dimension(
            df_albums, 'album_type', '_type', 'type_id', 'type_name', conn
        )
        
        # Injection des Albums
        print("Exploitation de la table _album...")
        df_albums = df_albums.merge(dim_prod, left_on=['album_producer', 'album_engineer'], right_on=['prod_producer', 'prod_engineer'], how='left')
        
        df_albums['prod_id'] = df_albums['prod_id'].fillna(unknown_prod_id).astype(int)
        df_albums['type_id'] = df_albums['type_id'].fillna(unknown_type_id).astype(int)
        
        album_db = df_albums.rename(columns={
            'album_date_released': 'album_date_release', 
            'album_tracks': 'album_track'
        })
        
        valid_album_cols = [
            'album_id', 'album_title', 'album_date_release', 'album_listens', 
            'album_favorites', 'album_comments', 'album_url', 'album_handle', 
            'album_information', 'album_track', 'prod_id', 'type_id'
        ]
        album_db = album_db[[c for c in valid_album_cols if c in album_db.columns]]
        album_db = album_db.drop_duplicates(subset=['album_id'])
        album_db.to_sql('_album', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
        conn.commit()
        valid_album_ids = set(album_db['album_id'].dropna().astype(int))

        # Liaison Album-Artiste
        print("Exploitation de la table _album_artist (Table de liaison)...")
        if 'artist_name' in df_albums.columns:
            artist_lookup = df_artists[['artist_name', 'artist_id']].drop_duplicates(subset=['artist_name'])
            aa_db = df_albums[['album_id', 'artist_name']].merge(artist_lookup, on='artist_name', how='inner')
            aa_db = aa_db[['album_id', 'artist_id']].drop_duplicates()
            if not aa_db.empty:
                aa_db.to_sql('_album_artist', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()

        # Injection des Caractéristiques Audio
        print("Exploitation de la table _audio_feature...")
        feat_db = df_features.rename(columns={'audio_feature_acousticness': 'audio_feature_accousticness'})
        
        track_ids = set(df_tracks['track_id'].unique())
        feat_ids = set(feat_db['audio_feature_id'].unique())
        missing = list(track_ids - feat_ids)
        if missing:
            defaults = pd.DataFrame({'audio_feature_id': missing})
            feat_db = pd.concat([feat_db, defaults], ignore_index=True)

        valid_feat_cols = [
            'audio_feature_id', 'audio_feature_accousticness', 'audio_feature_danceability',
            'audio_feature_energy', 'audio_feature_instrumentalness', 'audio_feature_liveness',
            'audio_feature_speechiness', 'audio_feature_tempo', 'audio_feature_valence'
        ]
        feat_db = feat_db[[c for c in valid_feat_cols if c in feat_db.columns]]
        feat_db = feat_db.drop_duplicates(subset=['audio_feature_id'])
        feat_db.to_sql('_audio_feature', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
        conn.commit()

        # Dimensions Pistes : Éditeur et Compositeur
        print("Exploitation des dimensions Editeur/Compositeur...")
        df_tracks['track_publisher'] = df_tracks.get('track_publisher', 'Unknown').fillna('Unknown')
        df_tracks['track_composer'] = df_tracks.get('track_composer', 'Unknown').fillna('Unknown')
        
        df_tracks, unknown_pub_id = insert_dimension(
            df_tracks, 'track_publisher', '_publisher', 'publisher_id', 'publisher_name', conn
        )
        df_tracks, unknown_comp_id = insert_dimension(
            df_tracks, 'track_composer', '_composer', 'composer_id', 'composer_name', conn
        )

        # Injection des Pistes (Tracks)
        print("Exploitation de la table _track...")
        df_tracks['track_title'] = df_tracks['track_title'].fillna('Unknown Title')
        
        df_tracks['publisher_id'] = df_tracks['publisher_id'].fillna(unknown_pub_id).astype(int)
        df_tracks['composer_id'] = df_tracks['composer_id'].fillna(unknown_comp_id).astype(int)
        df_tracks['audio_feature_id'] = df_tracks['track_id'] 
        
        track_db = df_tracks.rename(columns={
            'track_date_created': 'track_creation_date',
            'track_date_recorded': 'track_recording_date',
            'track_license': 'track_copyright_c',
            'track_information': 'track_explicit_note'
        })
        
        valid_track_cols = [
            'track_id', 'track_listens', 'track_favorites', 'track_interest', 'track_comments',
            'track_creation_date', 'track_recording_date', 'track_url', 'track_file',
            'track_lyricist', 'track_title', 'track_bit_rate', 'track_duration',
            'track_copyright_c', 'track_copyright_p', 'track_instrumental', 'track_explicit_note',
            'audio_feature_id', 'publisher_id', 'composer_id'
        ]
        track_db = track_db[[c for c in valid_track_cols if c in track_db.columns]]
        track_db = track_db.drop_duplicates(subset=['track_id'])
        track_db.to_sql('_track', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
        conn.commit()

        # Infos complémentaires Pistes
        print("Exploitation de la table _track_info...")
        if 'album_id' in df_tracks.columns:
            ti = df_tracks[['track_id', 'album_id']].copy()
            if 'track_number' in df_tracks.columns:
                ti['track_number'] = pd.to_numeric(df_tracks['track_number'], errors='coerce')
            
            ti = ti.dropna(subset=['album_id'])
            ti['album_id'] = ti['album_id'].astype(int)
            ti = ti[ti['album_id'].isin(valid_album_ids)]
            ti = ti.drop_duplicates()
            if not ti.empty:
                ti.to_sql('_track_info', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()

        # Liaison Piste-Artiste
        print("Exploitation de la table _track_artist...")
        if 'artist_id' in df_tracks.columns:
            ta = df_tracks[['track_id', 'artist_id']].dropna()
            ta['artist_id'] = ta['artist_id'].astype(int)
            ta = ta[ta['artist_id'].isin(valid_artist_ids)]
            ta = ta.drop_duplicates()
            if not ta.empty:
                ta.to_sql('_track_artist', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()

        # Parsage et insertion des genres par piste (JSON/Array)
        print("Exploitation de la table _track_genres (Traitement JSON)...")
        if 'track_genres' in df_tracks.columns:
            tg_list = []
            for _, row in df_tracks.iterrows():
                try:
                    tg_list.append({'track_id': row['track_id'], 'genre_id': ast.literal_eval(row['track_genres'])[0], 'genres': ast.literal_eval(row['track_genres_all'])})
                except:
                    continue
            if tg_list:
                tg_df = pd.DataFrame(tg_list).drop_duplicates(subset=['track_id'])
                tg_df.to_sql('_track_genres', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()

        # Injection du genre principal par artiste (_artist_genre)
        print("Exploitation de la table _artist_genre (Calcul du genre principal)...")
        if 'artist_id' in df_tracks.columns and 'track_genres' in df_tracks.columns:
            if 'ta' in locals() and not ta.empty and 'tg_df' in locals() and not tg_df.empty:
                # On joint les artistes de chaque piste (ta) avec le genre de la piste (tg_df)
                artist_track_genres = ta.merge(tg_df[['track_id', 'genre_id']], on='track_id', how='inner')
                
                if not artist_track_genres.empty:
                    # Compte de la fréquence de chaque genre par artiste
                    genre_counts = artist_track_genres.groupby(['artist_id', 'genre_id']).size().reset_index(name='count')
                    
                    # Trie pour avoir les genres les plus fréquents en haut
                    genre_counts = genre_counts.sort_values(by=['artist_id', 'count'], ascending=[True, False])
                    
                    # Première ligne de chaque artiste uniquement
                    main_artist_genres = genre_counts.drop_duplicates(subset=['artist_id'], keep='first')
                    
                    artist_genre_db = main_artist_genres[['artist_id', 'genre_id']]
                    
                    if not artist_genre_db.empty:
                        artist_genre_db.to_sql('_artist_genre', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                        conn.commit()
                        print(f"   -> {len(artist_genre_db)} genres principaux d'artistes insérés dans _artist_genre.")

        # Injection des Images
        print("Exploitation de la table _image (Global)...")
        
        #Images des atistes
        if 'artist_image_file' in df_artists.columns:
            img_art = df_artists[['artist_id', 'artist_image_file']].dropna()
            img_art = img_art.rename(columns={'artist_image_file': 'image_file'})
            img_art = img_art[['artist_id', 'image_file']].drop_duplicates()
            
            if not img_art.empty:
                img_art.to_sql('_image', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                print(f"   -> {len(img_art)} images d'artistes insérées.")

        #Images des albums
        if 'album_image_file' in df_albums.columns:
            img_alb = df_albums[['album_id', 'album_image_file']].dropna()
            img_alb = img_alb.rename(columns={'album_image_file': 'image_file'})
            img_alb = img_alb[['album_id', 'image_file']].drop_duplicates()
            
            if not img_alb.empty:
                img_alb.to_sql('_image', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                print(f"   -> {len(img_alb)} images d'albums insérées.")

        #Images des tracks (on utilise la cover de l'album)
        if 'album_id' in df_tracks.columns and 'album_image_file' in df_albums.columns:
            track_album_link = df_tracks[['track_id', 'album_id']].dropna()
            album_covers = df_albums[['album_id', 'album_image_file']].dropna()
            merged_images = track_album_link.merge(album_covers, on='album_id', how='inner')
            merged_images = merged_images.rename(columns={'album_image_file': 'image_file'})
            img_tracks = merged_images[['track_id', 'image_file']].drop_duplicates()
            
            if not img_tracks.empty:
                img_tracks.to_sql('_image', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                print(f"   -> {len(img_tracks)} images de pistes insérées (via albums).")
        
        conn.commit()
        # Phase 3: Données Complémentaires (Tags, Social, Temporel)
        # ---------------------------------------------------------
        print("--- Début de l'importation des tables secondaires ---")

        # Traitement des Tags
        print("1. Exploitation des Tags (Métadonnées)...")
        tags_data = []
        
        # Tags Artistes
        if os.path.exists(os.path.join(INPUT_FOLDER, 'raw_artists.csv')):
            df_art = pd.read_csv(os.path.join(INPUT_FOLDER, 'raw_artists.csv'), usecols=['artist_id', 'tags'])
            df_art['tags'] = df_art['tags'].apply(clean_list_string)
            art_tags = df_art.explode('tags').dropna()
            art_tags['type'] = 'artist'
            tags_data.append(art_tags.rename(columns={'artist_id': 'id', 'tags': 'tag_name'}))

        # Tags Albums
        if os.path.exists(os.path.join(INPUT_FOLDER, 'raw_albums.csv')):
            df_alb = pd.read_csv(os.path.join(INPUT_FOLDER, 'raw_albums.csv'), usecols=['album_id', 'tags'])
            df_alb['tags'] = df_alb['tags'].apply(clean_list_string)
            alb_tags = df_alb.explode('tags').dropna()
            alb_tags['type'] = 'album'
            tags_data.append(alb_tags.rename(columns={'album_id': 'id', 'tags': 'tag_name'}))

        # Tags Pistes
        if os.path.exists(os.path.join(INPUT_FOLDER, 'tracks.csv')):
            try:
                df_trk = pd.read_csv(os.path.join(INPUT_FOLDER, 'tracks.csv'), index_col=0, header=[0, 1], low_memory=False)
                df_trk = flatten_multiindex_columns(df_trk)
                tag_col = next((c for c in df_trk.columns if 'track_tags' in c), None)
                if tag_col:
                    df_trk = df_trk[[tag_col]].reset_index().rename(columns={'track_id': 'id', tag_col: 'tag_name'})
                    df_trk['tag_name'] = df_trk['tag_name'].apply(clean_list_string)
                    trk_tags = df_trk.explode('tag_name').dropna()
                    trk_tags['type'] = 'track'
                    tags_data.append(trk_tags)
            except Exception as e:
                print(f"   [Warning] Lecture tags tracks échouée: {e}")

        if tags_data:
            all_tags_df = pd.concat(tags_data)
            unique_tags = all_tags_df[['tag_name']].drop_duplicates()
            
            existing_tags = pd.read_sql(f'SELECT tag_name FROM "{SCHEMA_NAME}"."_tag"', conn)
            unique_tags = unique_tags[~unique_tags['tag_name'].isin(existing_tags['tag_name'])]
            
            if not unique_tags.empty:
                unique_tags.to_sql('_tag', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()
            
            tag_map = get_id_map('_tag', 'tag_name', 'tag_id', engine)
            all_tags_df['tag_id'] = all_tags_df['tag_name'].map(tag_map)
            all_tags_df = all_tags_df.dropna(subset=['tag_id'])
            
            # Insertion des associations
            at = all_tags_df[all_tags_df['type'] == 'artist'][['id', 'tag_id']].rename(columns={'id': 'artist_id'}).drop_duplicates()
            valid_arts = pd.read_sql(f'SELECT artist_id FROM "{SCHEMA_NAME}"."_artist"', conn)['artist_id'].tolist()
            at = at[at['artist_id'].isin(valid_arts)]
            if not at.empty:
                at.to_sql('_artist_tag', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
            
            albt = all_tags_df[all_tags_df['type'] == 'album'][['id', 'tag_id']].rename(columns={'id': 'album_id'}).drop_duplicates()
            valid_albums = pd.read_sql(f'SELECT album_id FROM "{SCHEMA_NAME}"."_album"', conn)['album_id'].tolist()
            albt = albt[albt['album_id'].isin(valid_albums)]
            if not albt.empty:
                albt.to_sql('_album_tag', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
            
            tt = all_tags_df[all_tags_df['type'] == 'track'][['id', 'tag_id']].rename(columns={'id': 'track_id'}).drop_duplicates()
            valid_tracks = pd.read_sql(f'SELECT track_id FROM "{SCHEMA_NAME}"."_track"', conn)['track_id'].tolist()
            tt = tt[tt['track_id'].isin(valid_tracks)]
            if not tt.empty:
                tt.to_sql('_track_tag', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
            
            conn.commit()

        # Traitement des Membres du Groupe
        print("2. Exploitation des Membres d'Artistes...")
        if os.path.exists(os.path.join(INPUT_FOLDER, 'raw_artists.csv')):
            df_art = pd.read_csv(os.path.join(INPUT_FOLDER, 'raw_artists.csv'), usecols=['artist_id', 'artist_members'])
            df_art['member_name'] = df_art['artist_members'].astype(str).apply(lambda x: re.split(r'[,\n]', x) if pd.notnull(x) else [])
            
            members_df = df_art.explode('member_name')
            members_df['member_name'] = members_df['member_name'].str.strip()
            members_df = members_df[~members_df['member_name'].isin(['nan', '', None])]
            
            if not members_df.empty:
                unique_members = members_df[['member_name']].drop_duplicates().rename(columns={'member_name': 'artist_member_name'})
                existing_mems = pd.read_sql(f'SELECT artist_member_name FROM "{SCHEMA_NAME}"."_artist_member"', conn)
                unique_members = unique_members[~unique_members['artist_member_name'].isin(existing_mems['artist_member_name'])]
                
                if not unique_members.empty:
                    unique_members.to_sql('_artist_member', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                    conn.commit()
                
                member_map = get_id_map('_artist_member', 'artist_member_name', 'artist_member_id', engine)
                members_df['artist_member_id'] = members_df['member_name'].map(member_map)
                assoc = members_df[['artist_id', 'artist_member_id']].dropna().drop_duplicates()
                valid_arts = pd.read_sql(f'SELECT artist_id FROM "{SCHEMA_NAME}"."_artist"', conn)['artist_id'].tolist()
                assoc = assoc[assoc['artist_id'].isin(valid_arts)]
                
                if not assoc.empty:
                    assoc.to_sql('_artist_artist_member', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                    conn.commit()

        # Hiérarchie des Genres
        print("3. Exploitation de la Hiérarchie des Genres...")
        if os.path.exists(os.path.join(CLEAN_FOLDER, 'clean_genres.csv')):
            df_g = pd.read_csv(os.path.join(CLEAN_FOLDER, 'clean_genres.csv'))
            if 'parent' in df_g.columns:
                parents = df_g[['genre_id', 'parent']].dropna()
                parents = parents[parents['parent'] != 0]
                parents = parents.rename(columns={'parent': 'genre_parent_id'})
                
                # valid_ids = get_id_map('_genre', 'genre_id', 'genre_id', engine).values()
                # parents = parents[parents['genre_id'].isin(valid_ids) & parents['genre_parent_id'].isin(valid_ids)]

                print(parents)
                
                if not parents.empty:
                    parents.to_sql('_genre_parent', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                    conn.commit()

        # Traitement des Langues
        print("4. Exploitation des Langues...")
        if os.path.exists(os.path.join(CLEAN_FOLDER, 'clean_tracks.csv')):
            df_t = pd.read_csv(os.path.join(CLEAN_FOLDER, 'clean_tracks.csv'), usecols=['track_id', 'track_language_code'])
            langs = df_t[['track_language_code']].dropna().rename(columns={'track_language_code': 'language_name'}).drop_duplicates()
            
            existing_lang = pd.read_sql(f'SELECT language_name FROM "{SCHEMA_NAME}"."_language"', conn)
            langs = langs[~langs['language_name'].isin(existing_lang['language_name'])]
            
            if not langs.empty:
                langs.to_sql('_language', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()
                
            lang_map = get_id_map('_language', 'language_name', 'language_id', engine)
            df_t['language_id'] = df_t['track_language_code'].map(lang_map)
            
            valid_tracks = pd.read_sql(f'SELECT track_id FROM "{SCHEMA_NAME}"."_track"', conn)['track_id'].tolist()
            track_lang = df_t[df_t['track_id'].isin(valid_tracks)][['track_id', 'language_id']].dropna().drop_duplicates()
            
            if not track_lang.empty:
                track_lang.to_sql('_track_language', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()

        # Licences
        print("5. Exploitation des Licences...")
        if os.path.exists(os.path.join(INPUT_FOLDER, 'tracks.csv')):
            try:
                df_trk = pd.read_csv(os.path.join(INPUT_FOLDER, 'tracks.csv'), index_col=0, header=[0, 1], low_memory=False)
                df_trk = flatten_multiindex_columns(df_trk)
                
                cols = {'track_license': 'license_title'}
                for c in df_trk.columns:
                    if 'license' in c and 'url' in c:
                        cols[c] = 'license_url'
                
                if 'track_license' in df_trk.columns:
                    lic_df = df_trk[list(cols.keys())].reset_index().rename(columns={'track_id': 'track_id'})
                    lic_df = lic_df.rename(columns=cols)
                    if 'license_url' not in lic_df.columns:
                        lic_df['license_url'] = None
                        
                    valid_tracks = pd.read_sql(f'SELECT track_id FROM "{SCHEMA_NAME}"."_track"', conn)['track_id'].tolist()
                    lic_df = lic_df[lic_df['track_id'].isin(valid_tracks)].dropna(subset=['license_title'])
                    
                    if not lic_df.empty:
                        lic_df.to_sql('_license', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                        conn.commit()
            except Exception as e:
                print(f"   [Erreur] Traitement licences: {e}")

        # Données Echonest (Analytique)
        print("6. Exploitation des Données Echonest (Analytique)...")
        if os.path.exists(os.path.join(INPUT_FOLDER, 'echonest.csv')):
            try:
                df_echo = pd.read_csv(os.path.join(INPUT_FOLDER, 'echonest.csv'), index_col=0, header=[0, 1, 2], low_memory=False)
            except:
                df_echo = pd.read_csv(os.path.join(INPUT_FOLDER, 'echonest.csv'), index_col=0, header=[0, 1], low_memory=False)
            
            df_echo = flatten_multiindex_columns(df_echo).copy()
            df_echo.index.name = 'track_id'
            df_echo = df_echo.reset_index()
            
            valid_tracks = set(pd.read_sql(f'SELECT track_id FROM "{SCHEMA_NAME}"."_track"', conn)['track_id'])
            df_echo = df_echo[df_echo['track_id'].isin(valid_tracks)]

            # Caractéristiques Temporelles
            print("   -> Indicateurs Temporels...")
            temp_cols = [c for c in df_echo.columns if 'temporal_features' in c]
            if temp_cols:
                feature_nums = sorted(list(set([int(re.search(r'\d+', c).group()) for c in temp_cols if re.search(r'\d+', c)])))
                
                existing = pd.read_sql(f'SELECT temporal_features_number FROM "{SCHEMA_NAME}"."_temporal_features"', conn)
                existing_nums = set(existing['temporal_features_number'])
                
                new_nums = [n for n in feature_nums if n not in existing_nums]
                if new_nums:
                    pd.DataFrame({'temporal_features_number': new_nums}).to_sql('_temporal_features', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                    conn.commit()
                
                melted = df_echo[['track_id'] + temp_cols].melt(id_vars='track_id', var_name='feature_name', value_name='value')
                melted['temporal_features_number'] = melted['feature_name'].apply(lambda x: int(re.search(r'\d+', x).group()))
                to_insert = melted[['track_id', 'temporal_features_number', 'value']].dropna()
                
                # Insertion par lot pour optimisation
                chunk_size = 10000
                for i in range(0, len(to_insert), chunk_size):
                    to_insert.iloc[i:i+chunk_size].to_sql('_temporal_feature_value', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()

            # Classements (Ranks)
            print("   -> Indicateurs de Classement...")
            rank_cols = [c for c in df_echo.columns if 'rank' in c]
            if rank_cols:
                rank_col_map = {c: c.split('_')[-1] + "_rank" if 'rank' not in c.split('_')[-1] else c for c in rank_cols}
                clean_names = list(set(rank_col_map.values()))
                
                existing_ranks = pd.read_sql(f'SELECT rank_name FROM "{SCHEMA_NAME}"."_rank"', conn)
                new_ranks = [r for r in clean_names if r not in existing_ranks['rank_name'].values]
                if new_ranks:
                    pd.DataFrame({'rank_name': new_ranks}).to_sql('_rank', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                    conn.commit()
                
                rank_map = get_id_map('_rank', 'rank_name', 'rank_id', engine)
                
                melted_ranks = df_echo[['track_id'] + rank_cols].melt(id_vars='track_id', var_name='raw_col', value_name='track_rank')
                melted_ranks['rank_name'] = melted_ranks['raw_col'].map(rank_col_map)
                melted_ranks['rank_id'] = melted_ranks['rank_name'].map(rank_map)
                
                to_insert_r = melted_ranks[['track_id', 'rank_id', 'track_rank']].dropna()
                to_insert_r.to_sql('_track_ranking', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()

            # Caractéristiques Sociales
            print("   -> Indicateurs Sociaux (Social Features)...")
            social_targets = ['artist_discovery', 'artist_familiarity', 'artist_hotttnesss', 'song_currency', 'song_hotttnesss']
            found_social_cols = [c for c in df_echo.columns if any(s in c for s in social_targets)]
            
            if found_social_cols:
                clean_social_names = [c.replace('social_features_', '').replace('echonest_', '') for c in found_social_cols]
                clean_social_names = list(set(clean_social_names))
                
                existing_social = pd.read_sql(f'SELECT social_features_name FROM "{SCHEMA_NAME}"."_social_features"', conn)
                new_social = [s for s in clean_social_names if s not in existing_social['social_features_name'].values]
                if new_social:
                    pd.DataFrame({'social_features_name': new_social}).to_sql('_social_features', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                    conn.commit()
                
                social_map = get_id_map('_social_features', 'social_features_name', 'social_features_id', engine)
                
                melted_soc = df_echo[['track_id'] + found_social_cols].melt(id_vars='track_id', var_name='raw_col', value_name='val')
                melted_soc['name'] = melted_soc['raw_col'].apply(lambda x: x.replace('social_features_', '').replace('echonest_', ''))
                melted_soc['social_features_id'] = melted_soc['name'].map(social_map)
                
                # Normalisation pour PostgreSQL (évite les débordements d'entiers)
                raw_values = melted_soc['val'].fillna(0) * 10000
                melted_soc['social_features_value'] = np.clip(raw_values, -2147483648, 2147483647).astype(int)
                
                to_insert_s = melted_soc[['social_features_id', 'track_id', 'social_features_value']].dropna()
                to_insert_s.to_sql('_social_features_track', conn, schema=SCHEMA_NAME, if_exists='append', index=False)
                conn.commit()
        
        print("7. Exploitation du jeu de test pour le QCM")
        if os.path.exists(os.path.join(CLEAN_FOLDER, 'TestQcm.csv')):
            try:
                df_tq = pd.read_csv(os.path.join(CLEAN_FOLDER, 'TestQcm.csv'), index_col=0, header=0, low_memory=False)
                
                if 'favorite_genre' in df_tq.columns:
                    df_tq['favorite_genre'] = df_tq['favorite_genre'].apply(parse_list)

                df_tq.index.name = 'user_id'
                df_tq = df_tq.reset_index()

                df_tq.to_sql('_user',conn,schema=SCHEMA_NAME, if_exists='append', index=False, method='multi', chunksize=1000)
                conn.commit()
            except Exception as e:
                print(f"   [Erreur] Traitement testQcm: {e}")

        # ---------------------------------------------------------
        # NEW PHASE: Import user data
        # ---------------------------------------------------------
        if os.path.exists(USER_DATA_FILE):
            import_user_data(conn, USER_DATA_FILE)
            
            # ---------------------------------------------------------
            # PHASE: Link users to tracks based on preferences
            # ---------------------------------------------------------
            link_users_to_tracks(conn)
        else:
            print(f"   [Info] Fichier utilisateur {USER_DATA_FILE} non trouvé. Import ignoré.")

    # Finalisation
    update_sequences(engine)
    print("--- Fin de la procédure d'exploitation des données ---")

if __name__ == "__main__":
    run_full_import()