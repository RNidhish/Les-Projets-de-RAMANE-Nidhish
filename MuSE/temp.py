import pandas as pd
import os
import re
import time
from bs4 import BeautifulSoup
import numpy as np

# ==========================================
# CONFIGURATION DE L'ENVIRONNEMENT
# ==========================================
INPUT_FOLDER = '/home/ariane/Downloads/Datas' 
OUTPUT_FOLDER = './cleaned_datas'

# Stockage global des statistiques pour le rapport final
cleaning_stats = []

def create_folders():
    if not os.path.exists(OUTPUT_FOLDER):
        os.makedirs(OUTPUT_FOLDER)

# ==========================================
# UTILITAIRES DE LOGGING (NOUVEAU)
# ==========================================
def log_step(name, initial_count, final_df, start_time):
    """Enregistre les métriques clés pour le rapport de présentation"""
    end_time = time.time()
    duration = end_time - start_time
    
    final_count = len(final_df)
    rows_dropped = initial_count - final_count
    
    stats = {
        'Dataset': name,
        'Initial Rows': initial_count,
        'Final Rows': final_count,
        'Rows Dropped': rows_dropped,
        'Columns': final_df.shape[1],
        'Processing Time (s)': round(duration, 3)
    }
    cleaning_stats.append(stats)
    
    # Feedback immédiat dans la console
    print(f"   -> Résultat : {initial_count} lignes -> {final_count} lignes ({rows_dropped} supprimées) en {round(duration, 3)}s")

def print_final_report():
    """Génère un tableau récapitulatif pour la présentation"""
    print("\n" + "="*60)
    print("RAPPORT DE NETTOYAGE - SYNTHÈSE POUR PRÉSENTATION")
    print("="*60)
    
    df_stats = pd.DataFrame(cleaning_stats)
    
    # Calcul des totaux
    total_initial = df_stats['Initial Rows'].sum()
    total_final = df_stats['Final Rows'].sum()
    total_dropped = df_stats['Rows Dropped'].sum()
    total_time = df_stats['Processing Time (s)'].sum()
    
    # Affichage du tableau formaté
    print(df_stats.to_string(index=False))
    print("-" * 60)
    print(f"TOTAL   : {total_initial} -> {total_final} (Reduction: {total_dropped} rows)")
    print(f"TEMPS   : {round(total_time, 3)} secondes")
    print("="*60)
    
    # Sauvegarde du rapport pour usage ultérieur (Excel/CSV)
    df_stats.to_csv(os.path.join(OUTPUT_FOLDER, 'etl_cleaning_report.csv'), index=False)

# ==========================================
# FONCTIONS DE NETTOYAGE (ETL)
# ==========================================
def clean_html_tags(text):
    if pd.isna(text) or text == '':
        return None
    text = str(text).strip()
    try:
        soup_text = BeautifulSoup(text, "html.parser").get_text()
        clean_text = re.sub(r'<[^>]+>', '', soup_text)
        return " ".join(clean_text.split())
    except Exception:
        return re.sub(r'<[^>]+>', '', text).strip()

def flatten_multiindex_columns(df):
    if isinstance(df.columns, pd.MultiIndex):
        df.columns = [
            '_'.join([str(c).strip() for c in col if str(c).strip() != '']).lower() 
            for col in df.columns.values
        ]
    return df

def clean_dates(df, date_cols):
    for col in date_cols:
        if col in df.columns:
            df[col] = pd.to_datetime(df[col], errors='coerce').dt.date
    return df

def clean_integers(df, cols):
    for col in cols:
        if col in df.columns:
            df[col] = pd.to_numeric(df[col], errors='coerce').astype('Int64')
    return df

# ==========================================
# PROCESSUS PRINCIPAL DE NETTOYAGE
# ==========================================
def run_cleaning():
    create_folders()
    global_start = time.time()
    print("--- Démarrage de la séquence de nettoyage des données ---")
    
    # 1. TRAITEMENT DES GENRES
    print("\n[1/5] Traitement des Genres...")
    start_time = time.time()
    if os.path.exists(os.path.join(INPUT_FOLDER, 'genres.csv')):
        df_genres = pd.read_csv(os.path.join(INPUT_FOLDER, 'genres.csv'), low_memory=False)
        initial_count = len(df_genres) # Capture count before dropping
        
        df_genres = df_genres.drop_duplicates(subset=['genre_id'])

        if 'parent' in df_genres.columns:
            df_genres['parent'] = pd.to_numeric(df_genres['parent'], errors='coerce').fillna(0).astype(int)
            df_genres['top_level'] = (df_genres['parent'] == 0)

        if os.path.exists(os.path.join(INPUT_FOLDER, 'raw_genres.csv')):
            df_raw_genres = pd.read_csv(os.path.join(INPUT_FOLDER, 'raw_genres.csv'), low_memory=False)
            df_raw_genres = df_raw_genres.drop_duplicates(subset=['genre_id'])
            cols_to_merge = ['genre_id', 'genre_color', 'genre_handle']
            cols_to_merge = [c for c in cols_to_merge if c in df_raw_genres.columns]
            df_genres = df_genres.merge(df_raw_genres[cols_to_merge], on='genre_id', how='left')

        df_genres.to_csv(os.path.join(OUTPUT_FOLDER, 'clean_genres.csv'), index=False)
        log_step("Genres", initial_count, df_genres, start_time)

    # 2. TRAITEMENT DES ARTISTES
    print("[2/5] Traitement des Artistes...")
    start_time = time.time()
    if os.path.exists(os.path.join(INPUT_FOLDER, 'raw_artists.csv')):
        df_artists = pd.read_csv(os.path.join(INPUT_FOLDER, 'raw_artists.csv'), low_memory=False)
        initial_count = len(df_artists)

        if 'artist_id' in df_artists.columns:
            df_artists = df_artists.drop_duplicates(subset=['artist_id'])
        
        if 'artist_bio' in df_artists.columns:
            df_artists['artist_bio'] = df_artists['artist_bio'].apply(clean_html_tags)
        
        df_artists = clean_dates(df_artists, ['artist_date_created'])
        df_artists = clean_integers(df_artists, ['artist_active_year_begin', 'artist_active_year_end'])
        
        df_artists.to_csv(os.path.join(OUTPUT_FOLDER, 'clean_artists.csv'), index=False)
        log_step("Artists", initial_count, df_artists, start_time)

    # 3. TRAITEMENT DES ALBUMS
    print("[3/5] Traitement des Albums...")
    start_time = time.time()
    if os.path.exists(os.path.join(INPUT_FOLDER, 'raw_albums.csv')):
        df_albums = pd.read_csv(os.path.join(INPUT_FOLDER, 'raw_albums.csv'), low_memory=False)
        initial_count = len(df_albums)

        if 'album_id' in df_albums.columns:
            df_albums = df_albums.drop_duplicates(subset=['album_id'])

        if 'album_information' in df_albums.columns:
            df_albums['album_information'] = df_albums['album_information'].apply(clean_html_tags)
            
        df_albums = clean_dates(df_albums, ['album_date_released', 'album_date_created'])
        df_albums = clean_integers(df_albums, ['album_tracks', 'album_listens', 'album_favorites', 'album_comments'])
        
        df_albums.to_csv(os.path.join(OUTPUT_FOLDER, 'clean_albums.csv'), index=False)
        log_step("Albums", initial_count, df_albums, start_time)

    # 4. TRAITEMENT DES CARACTÉRISTIQUES AUDIO
    print("[4/5] Traitement Echonest Features...")
    start_time = time.time()
    if os.path.exists(os.path.join(INPUT_FOLDER, 'echonest.csv')):
        try:
            df_echo = pd.read_csv(os.path.join(INPUT_FOLDER, 'echonest.csv'), index_col=0, header=[0, 1, 2], low_memory=False)
        except:
            df_echo = pd.read_csv(os.path.join(INPUT_FOLDER, 'echonest.csv'), index_col=0, header=[0, 1], low_memory=False)
        
        # We need to calculate initial count AFTER reading but BEFORE dropping dups
        initial_count = len(df_echo)

        df_echo = flatten_multiindex_columns(df_echo)
        df_echo.reset_index(names=['audio_feature_id'], inplace=True)
        df_echo = df_echo.drop_duplicates(subset=['audio_feature_id'])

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
        log_step("Echonest", initial_count, df_echo, start_time)

    # 5. TRAITEMENT DES PISTES (TRACKS)
    print("[5/5] Traitement des Tracks...")
    start_time = time.time()
    if os.path.exists(os.path.join(INPUT_FOLDER, 'tracks.csv')):
        try:
            df_tracks = pd.read_csv(os.path.join(INPUT_FOLDER, 'tracks.csv'), index_col=0, header=[0, 1], low_memory=False)
        except:
            df_tracks = pd.read_csv(os.path.join(INPUT_FOLDER, 'tracks.csv'), index_col=0, header=[0, 1, 2], low_memory=False)
        
        initial_count = len(df_tracks)
            
        df_tracks = flatten_multiindex_columns(df_tracks)
        
        if 'track_information' in df_tracks.columns:
            df_tracks['track_information'] = df_tracks['track_information'].apply(clean_html_tags)

        df_tracks = clean_dates(df_tracks, ['track_date_created', 'track_date_recorded'])
        df_tracks = clean_integers(df_tracks, ['track_listens', 'track_favorites', 'track_comments', 'track_bit_rate', 'track_duration', 'track_number'])
        
        df_tracks.reset_index(names=['track_id'], inplace=True)
        df_tracks = df_tracks.drop_duplicates(subset=['track_id'])
        
        df_tracks.to_csv(os.path.join(OUTPUT_FOLDER, 'clean_tracks.csv'), index=False)
        log_step("Tracks", initial_count, df_tracks, start_time)

    # OUTPUT FINAL
    print_final_report()
    print(f"\nTemps total d'exécution : {round(time.time() - global_start, 2)} secondes")

if __name__ == "__main__":
    run_cleaning()