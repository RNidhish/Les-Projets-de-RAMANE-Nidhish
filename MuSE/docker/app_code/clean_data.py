import pandas as pd
import os
import re
from bs4 import BeautifulSoup
import numpy as np
import urllib.parse
# ==========================================
# CONFIGURATION DE L'ENVIRONNEMENT
# ==========================================
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
INPUT_FOLDER = os.path.join(BASE_DIR, 'Datas')
OUTPUT_FOLDER = os.path.join(BASE_DIR, 'cleaned_datas')

def create_folders():
    # Création du répertoire de sortie pour les données nettoyées s'il n'existe pas
    if not os.path.exists(OUTPUT_FOLDER):
        os.makedirs(OUTPUT_FOLDER)

# ==========================================
# FONCTIONS DE NETTOYAGE (ETL)
# ==========================================
def clean_html_tags(text):
    # Nettoyage des balises HTML résiduelles dans les champs texte (bios, descriptions)
    if pd.isna(text) or text == '':
        return None
    text = str(text).strip()
    try:
        # Utilisation de BeautifulSoup pour extraire le texte pur
        soup_text = BeautifulSoup(text, "html.parser").get_text()
        clean_text = re.sub(r'<[^>]+>', '', soup_text)
        return " ".join(clean_text.split())
    except Exception:
        # Fallback regex en cas d'échec du parsing
        return re.sub(r'<[^>]+>', '', text).strip()

def flatten_multiindex_columns(df):
    # Aplatissement des en-têtes complexes (MultiIndex) pour faciliter l'export CSV et l'import SQL
    if isinstance(df.columns, pd.MultiIndex):
        df.columns = [
            '_'.join([str(c).strip() for c in col if str(c).strip() != '']).lower() 
            for col in df.columns.values
        ]
    return df

def clean_dates(df, date_cols):
    # Normalisation des dates au format standard, gestion des erreurs de conversion
    for col in date_cols:
        if col in df.columns:
            df[col] = pd.to_datetime(df[col], errors='coerce').dt.date
    return df

def clean_integers(df, cols):
    # Conversion forcée en entiers (Int64 supporte les valeurs nulles contrairement à int)
    for col in cols:
        if col in df.columns:
            df[col] = pd.to_numeric(df[col], errors='coerce').astype('Int64')
    return df

def fix_fma_image_url(old_url):
    """
    transforme les anciennes URL
    """
    if pd.isna(old_url) or not isinstance(old_url, str):
        return old_url
    
    img_type = None
    if 'images/artists/' in old_url:
        img_type = 'artist'
        folder = 'artists'
    elif 'images/albums/' in old_url:
        img_type = 'album'
        folder = 'albums'
    
    if img_type:
        filename = old_url.split('/')[-1]
        path_param = urllib.parse.quote(f"images/{folder}/{filename}")
        return f"https://freemusicarchive.org/image/?file={path_param}&width=290&height=290&type={img_type}"
    
    return old_url
# ==========================================
# PROCESSUS PRINCIPAL DE NETTOYAGE
# ==========================================
def run_cleaning():
    create_folders()
    print("--- Démarrage de la séquence de nettoyage des données ---")

    # 1. TRAITEMENT DES GENRES
    print("Exploitation des données Genres...")
    if os.path.exists(os.path.join(INPUT_FOLDER, 'genres.csv')):
        df_genres = pd.read_csv(os.path.join(INPUT_FOLDER, 'genres.csv'), low_memory=False)
        
        # Déduplication basée sur l'identifiant unique
        df_genres = df_genres.drop_duplicates(subset=['genre_id'])

        # Normalisation de la hiérarchie parent/enfant
        if 'parent' in df_genres.columns:
            df_genres['parent'] = pd.to_numeric(df_genres['parent'], errors='coerce').fillna(0).astype(int)
            df_genres['top_level'] = (df_genres['parent'] == 0)

        # Enrichissement avec les métadonnées brutes (couleurs, handles) si disponibles
        if os.path.exists(os.path.join(INPUT_FOLDER, 'raw_genres.csv')):
            df_raw_genres = pd.read_csv(os.path.join(INPUT_FOLDER, 'raw_genres.csv'), low_memory=False)
            
            # Prévention de l'explosion de cardinalité lors de la jointure
            df_raw_genres = df_raw_genres.drop_duplicates(subset=['genre_id'])
            
            cols_to_merge = ['genre_id', 'genre_color', 'genre_handle']
            cols_to_merge = [c for c in cols_to_merge if c in df_raw_genres.columns]
            df_genres = df_genres.merge(df_raw_genres[cols_to_merge], on='genre_id', how='left')

        df_genres.to_csv(os.path.join(OUTPUT_FOLDER, 'clean_genres.csv'), index=False)

    # 2. TRAITEMENT DES ARTISTES
    print("Exploitation des données Artistes...")
    if os.path.exists(os.path.join(INPUT_FOLDER, 'raw_artists.csv')):
        df_artists = pd.read_csv(os.path.join(INPUT_FOLDER, 'raw_artists.csv'), low_memory=False)
        
        # Déduplication des profils artistes
        if 'artist_id' in df_artists.columns:
            df_artists = df_artists.drop_duplicates(subset=['artist_id'])
        
        # Nettoyage du contenu HTML dans les biographies
        if 'artist_bio' in df_artists.columns:
            df_artists['artist_bio'] = df_artists['artist_bio'].apply(clean_html_tags)
        
        if 'artist_image_file' in df_artists.columns:
            df_artists['artist_image_file'] = df_artists['artist_image_file'].apply(fix_fma_image_url)
        
        # Standardisation des formats temporels et numériques
        df_artists = clean_dates(df_artists, ['artist_date_created'])
        df_artists = clean_integers(df_artists, ['artist_active_year_begin', 'artist_active_year_end'])
        
        df_artists.to_csv(os.path.join(OUTPUT_FOLDER, 'clean_artists.csv'), index=False)

    # 3. TRAITEMENT DES ALBUMS
    print("Exploitation des données Albums...")
    if os.path.exists(os.path.join(INPUT_FOLDER, 'raw_albums.csv')):
        df_albums = pd.read_csv(os.path.join(INPUT_FOLDER, 'raw_albums.csv'), low_memory=False)

        if 'album_id' in df_albums.columns:
            df_albums = df_albums.drop_duplicates(subset=['album_id'])

        if 'album_image_file' in df_albums.columns:
            df_albums['album_image_file'] = df_albums['album_image_file'].apply(fix_fma_image_url)
            
        df_albums = clean_dates(df_albums, ['album_date_released', 'album_date_created'])
        df_albums = clean_integers(df_albums, ['album_tracks', 'album_listens', 'album_favorites', 'album_comments'])
        
        df_albums.to_csv(os.path.join(OUTPUT_FOLDER, 'clean_albums.csv'), index=False)

    # 4. TRAITEMENT DES CARACTÉRISTIQUES AUDIO (ECHONEST)
    print("Exploitation des caractéristiques audio (Echonest)...")
    if os.path.exists(os.path.join(INPUT_FOLDER, 'echonest.csv')):
        try:
            # Gestion des en-têtes multiples (MultiIndex) souvent présents dans ce dataset
            df_echo = pd.read_csv(os.path.join(INPUT_FOLDER, 'echonest.csv'), index_col=0, header=[0, 1, 2], low_memory=False)
        except:
            df_echo = pd.read_csv(os.path.join(INPUT_FOLDER, 'echonest.csv'), index_col=0, header=[0, 1], low_memory=False)
            
        df_echo = flatten_multiindex_columns(df_echo)
        df_echo.reset_index(names=['audio_feature_id'], inplace=True)
        
        # Déduplication des features par piste
        df_echo = df_echo.drop_duplicates(subset=['audio_feature_id'])

        # Mappage et normalisation des noms de colonnes techniques
        target_cols = {'audio_feature_id': 'audio_feature_id'}
        for col in df_echo.columns:
            if 'audio_features_acousticness' in col: target_cols[col] = 'audio_feature_accousticness'
            elif 'audio_features_danceability' in col: target_cols[col] = 'audio_feature_danceability'
            elif 'audio_features_energy' in col: target_cols[col] = 'audio_feature_energy'
            elif 'audio_features_instrumentalness' in col: target_cols[col] = 'audio_feature_instrumentalness'
            elif 'audio_features_liveness' in col: target_cols[col] = 'audio_feature_liveness'
            elif 'audio_features_speechiness' in col: target_cols[col] = 'audio_feature_speechiness'
            elif 'audio_features_tempo' in col: target_cols[col] = 'audio_feature_tempo'
            elif 'audio_features_valence' in col: target_cols[col] = 'audio_feature_valence'

        df_echo = df_echo[list(target_cols.keys())].rename(columns=target_cols)
        df_echo.to_csv(os.path.join(OUTPUT_FOLDER, 'clean_audio_features.csv'), index=False)

    # 5. TRAITEMENT DES PISTES (TRACKS)
    print("Exploitation des données Pistes (Tracks)...")
    if os.path.exists(os.path.join(INPUT_FOLDER, 'tracks.csv')):
        try:
            df_tracks = pd.read_csv(os.path.join(INPUT_FOLDER, 'tracks.csv'), index_col=0, header=[0, 1], low_memory=False)
        except:
            df_tracks = pd.read_csv(os.path.join(INPUT_FOLDER, 'tracks.csv'), index_col=0, header=[0, 1, 2], low_memory=False)
            
        df_tracks = flatten_multiindex_columns(df_tracks)
        
        if 'track_image_file' in df_tracks.columns:
            df_tracks['track_image_file'] = df_tracks['track_image_file'].apply(fix_fma_image_url)
        
        if 'track_information' in df_tracks.columns:
            df_tracks['track_information'] = df_tracks['track_information'].apply(clean_html_tags)

        df_tracks = clean_dates(df_tracks, ['track_date_created', 'track_date_recorded'])
        df_tracks = clean_integers(df_tracks, ['track_listens', 'track_favorites', 'track_comments', 'track_bit_rate', 'track_duration', 'track_number'])
        
        df_tracks.reset_index(names=['track_id'], inplace=True)
        
        df_tracks = df_tracks.drop_duplicates(subset=['track_id'])
        
        df_tracks.to_csv(os.path.join(OUTPUT_FOLDER, 'clean_tracks.csv'), index=False)

    # Vérification de présence du fichier utilisateur (souvent manuel ou externe)
    user_file = os.path.join(OUTPUT_FOLDER, 'clean_user_fr.csv')
    if not os.path.exists(user_file):
        print(f"Note : '{user_file}' est absent. L'import des utilisateurs sera ignoré.")

    print(f"--- Fin du nettoyage. Données exportées vers : {OUTPUT_FOLDER} ---")

if __name__ == "__main__":
    run_cleaning()