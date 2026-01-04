# ==========================================
# MUSIC RECOMMENDATION SYSTEM
# ==========================================

import pandas as pd
import numpy as np
from sqlalchemy import create_engine
from sklearn.metrics.pairwise import cosine_similarity
from sklearn.preprocessing import StandardScaler
import warnings
warnings.filterwarnings('ignore')
from datetime import datetime, timedelta
import textwrap
import json
from collections import Counter

# ==========================================
# CONFIGURATION
# ==========================================
DB_USER = 'user'
DB_PASS = 'root'
DB_HOST = 'db'
DB_PORT = '5432'
DB_NAME = 'sae'
SCHEMA_NAME = 'sae5'

DATABASE_URI = f'postgresql+psycopg2://{DB_USER}:{DB_PASS}@{DB_HOST}:{DB_PORT}/{DB_NAME}'

# ==========================================
# MAIN RECOMMENDATION SYSTEM
# ==========================================

class MusicRecommendationSystem:
    """
    SYSTÈME DE RECOMMANDATION MUSICALE
    """
    
    def __init__(self, max_tracks=None, verbose=True):
        """
        Args:
            max_tracks: Limite le nombre de pistes chargées
            verbose: Affiche les informations détaillées
        """
        self.engine = create_engine(DATABASE_URI)
        self.df_tracks = None
        self.df_albums = None
        self.features_normalized = None
        self.scaler = StandardScaler()
        self.max_tracks = max_tracks
        self.verbose = verbose
        self.selected_track = None
        
    def _print_header(self, title):
        """Affiche un en-tête stylisé"""
        width = 120
        print("\n" + "╔" + "═" * (width - 2) + "╗")
        print("║" + title.center(width - 2) + "║")
        print("╚" + "═" * (width - 2) + "╝")
    
    def _print_section(self, title):
        """Affiche une section"""
        width = 120
        print("\n┌─ " + title + " " + "─" * (width - len(title) - 5))
    
    def _format_duration(self, seconds):
        """Formate une durée en secondes vers MM:SS"""
        if pd.isna(seconds):
            return "N/A"
        minutes = int(seconds // 60)
        secs = int(seconds % 60)
        return f"{minutes:02d}:{secs:02d}"
    
    def _format_date(self, date_value):
        """Formate une date"""
        if pd.isna(date_value):
            return "N/A"
        try:
            if isinstance(date_value, str):
                date_obj = pd.to_datetime(date_value)
            else:
                date_obj = date_value
            return date_obj.strftime("%d/%m/%Y")
        except:
            return "N/A"
    
    def _format_number(self, num):
        """Formate un nombre avec séparateurs de milliers"""
        if pd.isna(num):
            return "N/A"
        return f"{int(num):,}".replace(",", " ")
    
    def load_data(self):
        """Chargement des données depuis PostgreSQL"""
        self._print_header("CHARGEMENT DES DONNÉES MUSICALES")
        
        limit_clause = f"LIMIT {self.max_tracks}" if self.max_tracks else ""
        
        try:
            print("\n│ Connexion à la base de données...")
            
            # Chargement des tracks
            query_tracks = f"""
            SELECT 
                t.track_id,
                t.track_title,
                t.track_listens,
                t.track_favorites,
                t.track_duration,
                t.track_instrumental,
                t.track_creation_date,
                ti.album_id,
                af.audio_feature_accousticness,
                af.audio_feature_danceability,
                af.audio_feature_energy,
                af.audio_feature_instrumentalness,
                af.audio_feature_liveness,
                af.audio_feature_speechiness,
                af.audio_feature_tempo,
                af.audio_feature_valence,
                COALESCE(
                    ARRAY_AGG(DISTINCT a.artist_name) FILTER (WHERE a.artist_name IS NOT NULL),
                    ARRAY[]::text[]
                ) as artist_names,
                COALESCE(
                    ARRAY_AGG(DISTINCT a.artist_id) FILTER (WHERE a.artist_id IS NOT NULL),
                    ARRAY[]::integer[]
                ) as artist_ids,
                COALESCE(
                    ARRAY_AGG(DISTINCT g.genre_name) FILTER (WHERE g.genre_name IS NOT NULL),
                    ARRAY[]::text[]
                ) as genre_names
            FROM {SCHEMA_NAME}._track t
            LEFT JOIN {SCHEMA_NAME}._audio_feature af ON t.audio_feature_id = af.audio_feature_id
            LEFT JOIN {SCHEMA_NAME}._track_artist ta ON t.track_id = ta.track_id
            LEFT JOIN {SCHEMA_NAME}._artist a ON ta.artist_id = a.artist_id
            LEFT JOIN {SCHEMA_NAME}._track_genres tg ON t.track_id = tg.track_id
            LEFT JOIN {SCHEMA_NAME}._genre g ON g.genre_id = ANY(tg.genres)
            LEFT JOIN {SCHEMA_NAME}._track_info ti ON t.track_id = ti.track_id
            WHERE t.track_title IS NOT NULL
            GROUP BY t.track_id, af.audio_feature_id, ti.album_id
            ORDER BY t.track_listens DESC
            {limit_clause}
            """
            
            print("│ Chargement des pistes musicales...")
            self.df_tracks = pd.read_sql(query_tracks, self.engine)
            
            # Chargement des albums
            query_albums = f"""
            SELECT 
                a.album_id,
                a.album_title,
                a.album_listens,
                a.album_favorites,
                a.album_date_release,
                COUNT(DISTINCT ti.track_id) as track_count,
                ARRAY_AGG(DISTINCT ar.artist_name) FILTER (WHERE ar.artist_name IS NOT NULL) as artist_names
            FROM {SCHEMA_NAME}._album a
            LEFT JOIN {SCHEMA_NAME}._track_info ti ON a.album_id = ti.album_id
            LEFT JOIN {SCHEMA_NAME}._album_artist aa ON a.album_id = aa.album_id
            LEFT JOIN {SCHEMA_NAME}._artist ar ON aa.artist_id = ar.artist_id
            WHERE a.album_title IS NOT NULL
            GROUP BY a.album_id
            ORDER BY a.album_listens DESC
            """
            
            print("│ Chargement des albums...")
            self.df_albums = pd.read_sql(query_albums, self.engine)
            
            if len(self.df_tracks) == 0:
                print("│ [ERREUR] Aucune piste trouvée dans la base de données!")
                return None
            
            # Nettoyage des données
            self._clean_data()
            
            # Affichage des statistiques
            self._display_statistics()
            
            return self.df_tracks
            
        except Exception as e:
            print(f"│ [ERREUR] Lors du chargement des données: {str(e)}")
            return None
    
    def _clean_data(self):
        """Nettoyage et préparation des données"""
        audio_features = [
            'audio_feature_accousticness',
            'audio_feature_danceability', 
            'audio_feature_energy',
            'audio_feature_instrumentalness',
            'audio_feature_liveness',
            'audio_feature_speechiness',
            'audio_feature_tempo',
            'audio_feature_valence'
        ]
        
        for feat in audio_features:
            if feat in self.df_tracks.columns:
                self.df_tracks[feat] = self.df_tracks[feat].fillna(self.df_tracks[feat].median())
        
        if 'artist_names' in self.df_tracks.columns:
            self.df_tracks['artist_names'] = self.df_tracks['artist_names'].apply(
                lambda x: x if isinstance(x, list) else []
            )
        
        if 'genre_names' in self.df_tracks.columns:
            self.df_tracks['genre_names'] = self.df_tracks['genre_names'].apply(
                lambda x: x if isinstance(x, list) else []
            )
        
        self.df_tracks['popularity'] = (
            self.df_tracks['track_listens'].fillna(0) * 0.7 +
            self.df_tracks['track_favorites'].fillna(0) * 0.3
        )
        
        # Calcul du rating score
        self.df_tracks['rating_score'] = (
            np.log1p(self.df_tracks['track_listens']) * 0.5 +
            np.log1p(self.df_tracks['track_favorites']) * 0.5
        )
        
        # Traitement des albums
        if self.df_albums is not None and len(self.df_albums) > 0:
            self.df_albums['rating_score'] = (
                np.log1p(self.df_albums['album_listens']) * 0.5 +
                np.log1p(self.df_albums['album_favorites']) * 0.5
            )
    
    def _display_statistics(self):
        """Affiche les statistiques des données chargées"""
        print("│")
        print(f"│ ✓ {len(self.df_tracks):,} pistes chargées avec succès")
        if self.df_albums is not None:
            print(f"│ ✓ {len(self.df_albums):,} albums chargés avec succès")
        
        self._print_section("STATISTIQUES DE LA BASE DE DONNÉES")
        
        print(f"│ {'Métrique':<35} │ {'Valeur':>25} │")
        print("│" + "─" * 37 + "┼" + "─" * 27 + "│")
        
        stats = [
            ('Tracks chargées', self._format_number(len(self.df_tracks))),
            ('Albums chargés', self._format_number(len(self.df_albums)) if self.df_albums is not None else '0'),
            ('Artistes uniques', self._format_number(self.df_tracks.explode('artist_names')['artist_names'].nunique())),
            ('Genres uniques', self._format_number(self.df_tracks.explode('genre_names')['genre_names'].nunique())),
            ('Écoutes totales', self._format_number(self.df_tracks['track_listens'].sum())),
            ('Favoris totaux', self._format_number(self.df_tracks['track_favorites'].sum())),
            ('Durée moyenne', self._format_duration(self.df_tracks['track_duration'].mean()))
        ]
        
        for metric, value in stats:
            print(f"│ {metric:<35} │ {value:>25} │")
        
        print("└" + "─" * 117)
    
    # ==========================================
    # RECOMMENDATION METHODS
    # ==========================================
    
    def recommend_item_based(self, track_id=None, n_recommendations=10):
        """Recommandation basée sur le contenu (similarité) - Basé uniquement sur caractéristiques audio, artistes et genres"""
        self._print_header("RECOMMANDATION CONTENT-BASED (SIMILARITÉ MUSICALE)")
        
        if track_id is None:
            # Sélectionner un track aléatoire
            track_id = self.df_tracks.sample(1).iloc[0]['track_id']
        
        try:
            # Trouver l'index du track
            track_idx = self.df_tracks[self.df_tracks['track_id'] == track_id].index[0]
            track_info = self.df_tracks.iloc[track_idx]
            self.selected_track = track_info
            
            # Afficher les infos du track
            self._display_track_info(track_info)
            
            print("\n│ Analyse des similarités musicales en cours...")
            print("│ (basé sur les caractéristiques audio, artistes et genres uniquement)")
            
            # Préparer les features pour la similarité (sans popularité)
            if self.features_normalized is None:
                self.prepare_content_features()
            
            # Calculer la similarité cosinus
            track_features = self.features_normalized[track_idx].reshape(1, -1)
            similarities = cosine_similarity(track_features, self.features_normalized)[0]
            
            # Obtenir les indices des tracks les plus similaires
            similarity_scores = list(enumerate(similarities))
            similarity_scores = sorted(similarity_scores, key=lambda x: x[1], reverse=True)
            
            # Exclure le track de référence lui-même et prendre les N meilleurs
            similarity_scores = similarity_scores[1:n_recommendations+1]
            
            track_indices = [i[0] for i in similarity_scores]
            scores = [i[1] for i in similarity_scores]
            
            # Créer le dataframe de recommandations
            recommendations = self.df_tracks.iloc[track_indices].copy()
            recommendations['similarity_score'] = scores
            recommendations['method'] = 'Content-Based (Audio Features)'
            
            # Afficher les recommandations
            self._display_track_list(recommendations, "RECOMMANDATIONS SIMILAIRES (BASÉ SUR LE CONTENU)")
            
            return recommendations
            
        except Exception as e:
            print(f"│ [ERREUR] {str(e)}")
            return pd.DataFrame()
    
    def prepare_features(self):
        """Préparation des features pour les recommandations (avec popularité)"""
        print("\n│ Préparation des caractéristiques audio...")
        
        audio_features = [
            'audio_feature_accousticness',
            'audio_feature_danceability', 
            'audio_feature_energy',
            'audio_feature_instrumentalness',
            'audio_feature_liveness',
            'audio_feature_speechiness',
            'audio_feature_tempo',
            'audio_feature_valence'
        ]
        
        feature_matrix = self.df_tracks[audio_features].values
        feature_matrix_scaled = self.scaler.fit_transform(feature_matrix)
        
        popularity = self.df_tracks['popularity'].values
        popularity_normalized = (popularity - popularity.min()) / (popularity.max() - popularity.min() + 1e-8)
        
        combined_features = np.hstack([
            feature_matrix_scaled,
            popularity_normalized.reshape(-1, 1)
        ])
        
        self.features_normalized = combined_features
        print(f"│ ✓ Features préparées: {combined_features.shape}")
        
        return combined_features
    
    def prepare_content_features(self):
        """Préparation des features basées uniquement sur le contenu (sans popularité)"""
        print("\n│ Préparation des caractéristiques de contenu pur...")
        
        # Caractéristiques audio de base
        audio_features = [
            'audio_feature_accousticness',
            'audio_feature_danceability', 
            'audio_feature_energy',
            'audio_feature_instrumentalness',
            'audio_feature_liveness',
            'audio_feature_speechiness',
            'audio_feature_tempo',
            'audio_feature_valence'
        ]
        
        # Créer une matrice de features audio
        audio_matrix = self.df_tracks[audio_features].values
        audio_matrix_scaled = self.scaler.fit_transform(audio_matrix)
        
        # Encodage des artistes (one-hot simplifié)
        print("│ Encodage des caractéristiques artistes et genres...")
        
        # Créer des features pour les artistes principaux
        all_artists = []
        for artists_list in self.df_tracks['artist_names']:
            if isinstance(artists_list, list) and len(artists_list) > 0:
                all_artists.extend(artists_list)
        
        # Prendre les artistes les plus communs
        artist_counts = Counter(all_artists)
        top_artists = [artist for artist, count in artist_counts.most_common(50) if artist]
        
        # Créer une matrice pour les artistes
        artist_matrix = np.zeros((len(self.df_tracks), len(top_artists)))
        for i, artists_list in enumerate(self.df_tracks['artist_names']):
            if isinstance(artists_list, list):
                for artist in artists_list:
                    if artist in top_artists:
                        idx = top_artists.index(artist)
                        artist_matrix[i, idx] = 1
        
        # Créer des features pour les genres
        all_genres = []
        for genres_list in self.df_tracks['genre_names']:
            if isinstance(genres_list, list) and len(genres_list) > 0:
                all_genres.extend(genres_list)
        
        genre_counts = Counter(all_genres)
        top_genres = [genre for genre, count in genre_counts.most_common(30) if genre]
        
        # Créer une matrice pour les genres
        genre_matrix = np.zeros((len(self.df_tracks), len(top_genres)))
        for i, genres_list in enumerate(self.df_tracks['genre_names']):
            if isinstance(genres_list, list):
                for genre in genres_list:
                    if genre in top_genres:
                        idx = top_genres.index(genre)
                        genre_matrix[i, idx] = 1
        
        # Combiner toutes les features (audio + artistes + genres)
        content_features = np.hstack([
            audio_matrix_scaled,
            artist_matrix,
            genre_matrix
        ])
        
        self.features_normalized = content_features
        print(f"│ ✓ Features de contenu préparées: {content_features.shape}")
        print(f"│   - Caractéristiques audio: {len(audio_features)}")
        print(f"│   - Artistes encodés: {len(top_artists)}")
        print(f"│   - Genres encodés: {len(top_genres)}")
        
        return content_features
    
    def get_trending_content(self, n_recommendations=10):
        """Pistes et albums tendances"""
        self._print_header("CONTENU TENDANCE")
        
        print("\n│ 1. PISTES TENDANCES")
        print("│" + "─" * 40)
        self.df_tracks['trending_score'] = (
            self.df_tracks['track_listens'] * 0.6 +
            self.df_tracks['track_favorites'] * 0.4
        )
        
        trending_tracks = self.df_tracks.nlargest(n_recommendations, 'trending_score').copy()
        trending_tracks['method'] = 'Trending Tracks'
        self._display_track_list(trending_tracks, "PISTES TENDANCES DU MOMENT", show_date=False, show_rating=False)
        
        print("\n│ 2. ALBUMS TENDANCES")
        print("│" + "─" * 40)
        if self.df_albums is not None and len(self.df_albums) > 0:
            self.df_albums['trending_score'] = (
                self.df_albums['album_listens'] * 0.6 +
                self.df_albums['album_favorites'] * 0.4
            )
            
            trending_albums = self.df_albums.nlargest(n_recommendations, 'trending_score').copy()
            self._display_album_list(trending_albums, "ALBUMS TENDANCES", show_date=False, show_rating=False)
        else:
            print("│ [ATTENTION] Aucune donnée d'album disponible")
        
        return trending_tracks
    
    def get_latest_content(self, n_recommendations=10):
        """Dernières pistes et albums sortis"""
        self._print_header("DERNIERS CONTENUS")
        
        print("\n│ 1. DERNIÈRES PISTES")
        print("│" + "─" * 40)
        if 'track_creation_date' in self.df_tracks.columns:
            self.df_tracks['track_creation_date'] = pd.to_datetime(
                self.df_tracks['track_creation_date'], 
                errors='coerce'
            )
            latest_tracks = self.df_tracks.sort_values('track_creation_date', ascending=False).head(n_recommendations).copy()
        else:
            latest_tracks = self.df_tracks.nlargest(n_recommendations, 'track_id').copy()
        
        latest_tracks['method'] = 'Latest Tracks'
        self._display_track_list(latest_tracks, "DERNIÈRES SORTIES", show_date=True, show_rating=False)
        
        print("\n│ 2. DERNIERS ALBUMS")
        print("│" + "─" * 40)
        if self.df_albums is not None and len(self.df_albums) > 0:
            if 'album_date_release' in self.df_albums.columns:
                self.df_albums['album_date_release'] = pd.to_datetime(
                    self.df_albums['album_date_release'],
                    errors='coerce'
                )
                latest_albums = self.df_albums.sort_values('album_date_release', ascending=False).head(n_recommendations).copy()
            else:
                latest_albums = self.df_albums.nlargest(n_recommendations, 'album_id').copy()
            
            self._display_album_list(latest_albums, "DERNIERS ALBUMS", show_date=True, show_rating=False)
        else:
            print("│ [ATTENTION] Aucune donnée d'album disponible")
        
        return latest_tracks
    
    def get_top_rated_content(self, n_recommendations=10):
        """Contenu le mieux noté"""
        self._print_header("CONTENU LE MIEUX NOTÉ")
        
        print("\n│ 1. PISTES LES MIEUX NOTÉES")
        print("│" + "─" * 40)
        top_tracks = self.df_tracks.nlargest(n_recommendations, 'rating_score').copy()
        top_tracks['method'] = 'Top Rated Tracks'
        self._display_track_list(top_tracks, "PISTES LES MIEUX NOTÉES", show_date=False, show_rating=True)
        
        print("\n│ 2. ALBUMS LES MIEUX NOTÉS")
        print("│" + "─" * 40)
        if self.df_albums is not None and len(self.df_albums) > 0:
            top_albums = self.df_albums.nlargest(n_recommendations, 'rating_score').copy()
            self._display_album_list(top_albums, "ALBUMS LES MIEUX NOTÉS", show_date=False, show_rating=True)
        else:
            print("│ [ATTENTION] Aucune donnée d'album disponible")
        
        print("\n│ 3. ARTISTES LES MIEUX NOTÉS")
        print("│" + "─" * 40)
        artists_exploded = self.df_tracks.explode('artist_names')
        
        artist_stats = artists_exploded.groupby('artist_names').agg({
            'track_listens': 'sum',
            'track_favorites': 'sum',
            'track_id': 'count'
        }).reset_index()
        
        artist_stats.columns = ['artist_name', 'total_listens', 'total_favorites', 'track_count']
        
        artist_stats['rating_score'] = (
            np.log1p(artist_stats['total_listens']) * 0.5 +
            np.log1p(artist_stats['total_favorites']) * 0.5
        )
        
        top_artists = artist_stats.nlargest(n_recommendations, 'rating_score')
        self._display_artist_list(top_artists, "ARTISTES LES MIEUX NOTÉS")
        
        return top_tracks
    
    def recommend_by_mood(self, mood_type=None, n_recommendations=10):
        """Recommandation basée sur l'humeur"""
        if mood_type is None:
            self._print_header("RECOMMANDATION PAR HUMEUR")
            print("\n│ Humeurs disponibles:")
            print("│ 1. Énergétique (Workout Boost)")
            print("│ 2. Détente (Chill Evening)")
            print("│ 3. Joyeux (Good Vibes)")
            print("│ 4. Mélancolique (Sad Songs)")
            print("│ 5. Concentration (Focus Mode)")
            print("│ 6. Fête (Party Mode)")
            print("│ 7. Selon l'heure actuelle")
            print("│")
            
            mood_choice = input("│ Choisissez une humeur (1-7): ").strip()
            
            mood_map = {
                '1': 'energetic',
                '2': 'chill',
                '3': 'happy',
                '4': 'sad',
                '5': 'focus',
                '6': 'party',
                '7': 'time'
            }
            
            if mood_choice in mood_map:
                mood_type = mood_map[mood_choice]
            else:
                print("│ [ERREUR] Choix invalide!")
                return pd.DataFrame()
        
        if mood_type == 'time':
            return self.recommend_by_time_of_day(n_recommendations)
        
        # Définir les critères selon le mood
        mood_criteria = {
            "energetic": {
                "energy": (0.7, 1.0),
                "valence": (0.6, 1.0),
                "danceability": (0.6, 1.0),
                "tempo": (120, 200),
                "name": "ÉNERGÉTIQUE - WORKOUT BOOST"
            },
            "chill": {
                "energy": (0.0, 0.4),
                "valence": (0.3, 0.7),
                "accousticness": (0.5, 1.0),
                "tempo": (60, 100),
                "name": "DÉTENTE - CHILL EVENING"
            },
            "happy": {
                "valence": (0.7, 1.0),
                "danceability": (0.5, 1.0),
                "energy": (0.5, 0.9),
                "name": "JOYEUX - GOOD VIBES"
            },
            "sad": {
                "valence": (0.0, 0.4),
                "energy": (0.0, 0.5),
                "accousticness": (0.4, 1.0),
                "name": "MÉLANCOLIQUE - SAD SONGS"
            },
            "focus": {
                "instrumentalness": (0.5, 1.0),
                "energy": (0.3, 0.6),
                "speechiness": (0.0, 0.2),
                "name": "CONCENTRATION - FOCUS MODE"
            },
            "party": {
                "danceability": (0.7, 1.0),
                "energy": (0.7, 1.0),
                "valence": (0.6, 1.0),
                "name": "FÊTE - PARTY MODE"
            }
        }
        
        if mood_type not in mood_criteria:
            print(f"│ [ATTENTION] Humeur '{mood_type}' non reconnue")
            return pd.DataFrame()
        
        criteria = mood_criteria[mood_type]
        mood_name = criteria.pop("name")
        
        self._print_header(f"RECOMMANDATION PAR HUMEUR : {mood_name}")
        print(f"\n│ Analyse des pistes pour l'humeur : {mood_type}")
        print("│")
        
        # Filtrer selon les critères
        filtered = self.df_tracks.copy()
        
        for feature, (min_val, max_val) in criteria.items():
            feature_col = f'audio_feature_{feature}'
            if feature_col in filtered.columns:
                filtered = filtered[
                    (filtered[feature_col] >= min_val) & 
                    (filtered[feature_col] <= max_val)
                ]
        
        if len(filtered) == 0:
            print("│ [ATTENTION] Aucune piste correspondant à cette humeur")
            return pd.DataFrame()
        
        # Calculer un score mood basé uniquement sur les caractéristiques audio
        filtered['mood_score'] = 0
        for feature in criteria.keys():
            feature_col = f'audio_feature_{feature}'
            if feature_col in filtered.columns:
                filtered['mood_score'] += filtered[feature_col]
        
        # Pas d'ajout de popularité comme demandé
        recommendations = filtered.nlargest(n_recommendations, 'mood_score')
        recommendations['method'] = f'Mood: {mood_type}'
        
        self._display_track_list(recommendations, mood_name, show_date=False, show_rating=False)
        
        return recommendations
    
    def recommend_by_time_of_day(self, n_recommendations=10):
        """Recommandation selon l'heure de la journée"""
        self._print_header("RECOMMANDATION TEMPORELLE")
        
        current_hour = datetime.now().hour
        
        # Déterminer la période de la journée
        if 5 <= current_hour < 12:
            period = "morning"
            period_name = "MATIN - MOTIVATION"
            mood = "energetic"
        elif 12 <= current_hour < 17:
            period = "afternoon"
            period_name = "APRÈS-MIDI - CONCENTRATION"
            mood = "focus"
        elif 17 <= current_hour < 22:
            period = "evening"
            period_name = "SOIRÉE - DÉTENTE"
            mood = "chill"
        else:
            period = "night"
            period_name = "NUIT - VIBES NOCTURNES"
            mood = "sad"
        
        print(f"\n│ Période détectée : {period_name}")
        print(f"│ Heure actuelle  : {current_hour:02d}h")
        print("│")
        
        # Utiliser la recommandation par mood
        recommendations = self.recommend_by_mood(mood, n_recommendations)
        if recommendations is not None and len(recommendations) > 0:
            recommendations['method'] = f'Time: {period}'
        
        return recommendations
    
    def recommend_hidden_gems(self, n_recommendations=10, similarity_track_id=None):
        """Découverte de pépites cachées basées sur la similarité"""
        self._print_header("PÉPITES CACHÉES")
        
        print("\n│ Recherche de trésors musicaux méconnus...")
        print("│")
        
        # Définir le seuil de popularité (30% inférieur)
        popularity_threshold = self.df_tracks['track_listens'].quantile(0.3)
        hidden = self.df_tracks[self.df_tracks['track_listens'] < popularity_threshold].copy()
        
        if len(hidden) == 0:
            print("│ [ATTENTION] Aucune pépite cachée trouvée")
            return pd.DataFrame()
        
        if similarity_track_id is not None:
            # Basé sur une piste de référence
            if self.features_normalized is None:
                self.prepare_content_features()
            
            try:
                track_idx = self.df_tracks[self.df_tracks['track_id'] == similarity_track_id].index[0]
                track_info = self.df_tracks.iloc[track_idx]
                self.selected_track = track_info
                
                self._display_track_info(track_info)
                
                track_features = self.features_normalized[track_idx].reshape(1, -1)
                similarities = cosine_similarity(track_features, self.features_normalized)[0]
                
                hidden['similarity_score'] = similarities[hidden.index]
                # Score basé uniquement sur similarité de contenu
                hidden['gem_score'] = hidden['similarity_score'] * 0.8
                
                recommendations = hidden.nlargest(n_recommendations, 'gem_score')
            except:
                print("│ [ATTENTION] Erreur lors du calcul de similarité")
                return pd.DataFrame()
        else:
            # Basé sur le ratio qualité/popularité
            hidden['gem_score'] = (
                hidden['audio_feature_energy'] * 0.3 +
                hidden['audio_feature_valence'] * 0.3 +
                hidden['audio_feature_danceability'] * 0.4
            )
            
            recommendations = hidden.nlargest(n_recommendations, 'gem_score')
        
        recommendations['method'] = 'Hidden Gems'
        
        self._display_track_list(recommendations, "PÉPITES CACHÉES À DÉCOUVRIR", show_date=False, show_rating=True)
        
        return recommendations
    
    def search_artist_tracks(self, artist_name=None, n_recommendations=10):
        """Recherche les meilleures pistes d'un artiste"""
        self._print_header("RECHERCHE PAR ARTISTE - PISTES")
        
        if artist_name is None:
            all_artists = self.df_tracks.explode('artist_names')
            top_artists = all_artists['artist_names'].value_counts().head(20).index.tolist()
            artist_name = np.random.choice(top_artists)
        
        print(f"\n│ Recherche des pistes de : {artist_name}")
        print("│")
        
        # Trouver toutes les pistes de l'artiste
        artist_tracks = self.df_tracks[
            self.df_tracks['artist_names'].apply(
                lambda x: artist_name.lower() in [a.lower() for a in x] if isinstance(x, list) else False
            )
        ].copy()
        
        if len(artist_tracks) == 0:
            print(f"│ [ATTENTION] Aucune piste trouvée pour l'artiste : {artist_name}")
            return pd.DataFrame()
        
        # Afficher les statistiques de l'artiste
        self._display_artist_stats(artist_tracks, artist_name)
        
        # Top pistes - utiliser rating_score (basé sur écoutes et favoris)
        top_tracks = artist_tracks.nlargest(n_recommendations, 'rating_score')
        top_tracks['method'] = f'Artist: {artist_name}'
        
        self._display_track_list(top_tracks, f"TOP PISTES DE {artist_name.upper()}")
        
        return top_tracks
    
    def search_artist_albums(self, artist_name=None, n_recommendations=10):
        """Recherche les meilleurs albums d'un artiste"""
        self._print_header("RECHERCHE PAR ARTISTE - ALBUMS")
        
        if self.df_albums is None or len(self.df_albums) == 0:
            print("\n│ [ATTENTION] Aucune donnée d'album disponible")
            return pd.DataFrame()
        
        if artist_name is None:
            all_artists = self.df_albums.explode('artist_names')
            top_artists = all_artists['artist_names'].value_counts().head(20).index.tolist()
            artist_name = np.random.choice(top_artists)
        
        print(f"\n│ Recherche des albums de : {artist_name}")
        print("│")
        
        artist_albums = self.df_albums[
            self.df_albums['artist_names'].apply(
                lambda x: artist_name.lower() in [a.lower() for a in x] if isinstance(x, list) else False
            )
        ].copy()
        
        if len(artist_albums) == 0:
            print(f"│ [ATTENTION] Aucun album trouvé pour l'artiste : {artist_name}")
            return pd.DataFrame()
        
        top_albums = artist_albums.nlargest(n_recommendations, 'rating_score')
        
        self._display_album_list(top_albums, f"ALBUMS DE {artist_name.upper()}")
        
        return top_albums
    
    # ==========================================
    # DISPLAY METHODS
    # ==========================================
    
    def _display_track_info(self, track_info):
        """Affiche les informations d'un track"""
        width = 120
        print("\n╔" + "═" * (width - 2) + "╗")
        print("║" + "FICHE DÉTAILLÉE DU TRACK".center(width - 2) + "║")
        print("╠" + "═" * (width - 2) + "╣")
        
        title = textwrap.shorten(str(track_info['track_title']), width=80, placeholder="...")
        
        # Information générale
        print("║")
        print("║  INFORMATIONS GÉNÉRALES")
        print("║  " + "─" * (width - 4))
        print(f"║  Titre      : {title}")
        print(f"║  ID Track   : {track_info['track_id']}")
        
        artists = track_info.get('artist_names', [])
        if isinstance(artists, list) and artists:
            print(f"║  Artiste(s) : {', '.join(artists[:3])}")
            if len(artists) > 3:
                print(f"║                + {len(artists)-3} autre(s) artiste(s)")
        else:
            print(f"║  Artiste(s) : Non disponible")
        
        genres = track_info.get('genre_names', [])
        if isinstance(genres, list) and genres:
            print(f"║  Genre(s)   : {', '.join(genres[:3])}")
            if len(genres) > 3:
                print(f"║                + {len(genres)-3} autre(s) genre(s)")
        else:
            print(f"║  Genre(s)   : Non disponible")
        
        # Statistiques
        print("║")
        print("║  STATISTIQUES")
        print("║  " + "─" * (width - 4))
        print(f"║  Écoutes    : {self._format_number(track_info.get('track_listens', 0)):>15}")
        print(f"║  Favoris    : {self._format_number(track_info.get('track_favorites', 0)):>15}")
        print(f"║  Durée      : {self._format_duration(track_info.get('track_duration', 0)):>15}")
        
        # Caractéristiques audio
        print("║")
        print("║  CARACTÉRISTIQUES AUDIO")
        print("║  " + "─" * (width - 4))
        if 'audio_feature_danceability' in track_info:
            print(f"║  Danceabilité    : {track_info['audio_feature_danceability']:>6.1%}")
        if 'audio_feature_energy' in track_info:
            print(f"║  Énergie         : {track_info['audio_feature_energy']:>6.1%}")
        if 'audio_feature_valence' in track_info:
            valence = track_info['audio_feature_valence']
            mood = "Positif" if valence > 0.6 else "Neutre" if valence > 0.4 else "Mélancolique"
            print(f"║  Valence (Mood)  : {valence:>6.1%} ({mood})")
        if 'audio_feature_accousticness' in track_info:
            print(f"║  Acousticité     : {track_info['audio_feature_accousticness']:>6.1%}")
        
        print("╚" + "═" * (width - 2) + "╝")
    
    def _display_artist_stats(self, artist_tracks, artist_name):
        """Affiche les statistiques d'un artiste"""
        width = 120
        print("╔" + "═" * (width - 2) + "╗")
        print("║" + f"PROFIL ARTISTE : {artist_name.upper()}".center(width - 2) + "║")
        print("╠" + "═" * (width - 2) + "╣")
        print("║")
        print(f"║  Nombre de pistes      : {len(artist_tracks):>10,}")
        print(f"║  Total écoutes         : {self._format_number(artist_tracks['track_listens'].sum()):>20}")
        print(f"║  Total favoris         : {self._format_number(artist_tracks['track_favorites'].sum()):>20}")
        print(f"║  Écoutes moyennes      : {self._format_number(artist_tracks['track_listens'].mean()):>20}")
        print("║")
        print("╚" + "═" * (width - 2) + "╝")
    
    def _display_track_list(self, tracks, title, show_date=False, show_rating=False):
        """Affiche une liste de pistes avec options d'affichage"""
        if len(tracks) == 0:
            print("│ [ATTENTION] Aucune piste à afficher")
            return
        
        width = 120
        print("\n╔" + "═" * (width - 2) + "╗")
        print("║" + title.center(width - 2) + "║")
        print("╠" + "═" * (width - 2) + "╣")
        print("║")
        
        # En-tête adaptatif selon les options
        if show_date and show_rating:
            print(f"║  {'#':<4} │ {'Titre':<35} │ {'Artiste':<22} │ {'Date':>12} │ {'Note':>8} │ {'Écoutes':>12} │")
            print("║  " + "─" * 4 + "┼" + "─" * 37 + "┼" + "─" * 24 + "┼" + "─" * 14 + "┼" + "─" * 10 + "┼" + "─" * 14 + "│")
        elif show_date:
            print(f"║  {'#':<4} │ {'Titre':<38} │ {'Artiste':<25} │ {'Date sortie':>14} │ {'Écoutes':>12} │")
            print("║  " + "─" * 4 + "┼" + "─" * 40 + "┼" + "─" * 27 + "┼" + "─" * 16 + "┼" + "─" * 14 + "│")
        elif show_rating:
            print(f"║  {'#':<4} │ {'Titre':<38} │ {'Artiste':<25} │ {'Note':>10} │ {'Écoutes':>12} │")
            print("║  " + "─" * 4 + "┼" + "─" * 40 + "┼" + "─" * 27 + "┼" + "─" * 12 + "┼" + "─" * 14 + "│")
        else:
            print(f"║  {'#':<4} │ {'Titre':<45} │ {'Artiste':<30} │ {'Écoutes':>12} │")
            print("║  " + "─" * 4 + "┼" + "─" * 47 + "┼" + "─" * 32 + "┼" + "─" * 14 + "│")
        
        for idx, (_, row) in enumerate(tracks.head(20).iterrows(), 1):
            # Titre
            if show_date or show_rating:
                if show_date and show_rating:
                    title_str = textwrap.shorten(str(row['track_title']), width=33, placeholder="...")
                else:
                    title_str = textwrap.shorten(str(row['track_title']), width=36, placeholder="...")
            else:
                title_str = textwrap.shorten(str(row['track_title']), width=43, placeholder="...")
            
            # Artiste
            artists = row.get('artist_names', [])
            if isinstance(artists, list) and artists:
                if show_date or show_rating:
                    if show_date and show_rating:
                        artist_str = textwrap.shorten(", ".join(artists[:2]), width=20, placeholder="...")
                    else:
                        artist_str = textwrap.shorten(", ".join(artists[:2]), width=23, placeholder="...")
                else:
                    artist_str = textwrap.shorten(", ".join(artists[:2]), width=28, placeholder="...")
            else:
                artist_str = "N/A"
            
            # Écoutes
            listens = self._format_number(row.get('track_listens', 0))
            
            # Affichage selon les options
            if show_date and show_rating:
                date_str = self._format_date(row.get('track_creation_date', None))
                rating = row.get('rating_score', 0)
                rating_str = f"{rating:.2f}/10" if rating > 0 else "N/A"
                print(f"║  {idx:<4} │ {title_str:<35} │ {artist_str:<22} │ {date_str:>12} │ {rating_str:>8} │ {listens:>12} │")
            elif show_date:
                date_str = self._format_date(row.get('track_creation_date', None))
                print(f"║  {idx:<4} │ {title_str:<38} │ {artist_str:<25} │ {date_str:>14} │ {listens:>12} │")
            elif show_rating:
                rating = row.get('rating_score', 0)
                rating_str = f"{rating:.2f}/10" if rating > 0 else "N/A"
                print(f"║  {idx:<4} │ {title_str:<38} │ {artist_str:<25} │ {rating_str:>10} │ {listens:>12} │")
            else:
                print(f"║  {idx:<4} │ {title_str:<45} │ {artist_str:<30} │ {listens:>12} │")
        
        print("║")
        print("╚" + "═" * (width - 2) + "╝")
    
    def _display_album_list(self, albums, title, show_date=False, show_rating=False):
        """Affiche une liste d'albums avec options d'affichage"""
        if len(albums) == 0:
            print("│ [ATTENTION] Aucun album à afficher")
            return
        
        width = 120
        print("\n╔" + "═" * (width - 2) + "╗")
        print("║" + title.center(width - 2) + "║")
        print("╠" + "═" * (width - 2) + "╣")
        print("║")
        
        # En-tête adaptatif selon les options
        if show_date and show_rating:
            print(f"║  {'#':<4} │ {'Titre':<32} │ {'Artiste':<22} │ {'Date':>12} │ {'Note':>8} │ {'Écoutes':>12} │")
            print("║  " + "─" * 4 + "┼" + "─" * 34 + "┼" + "─" * 24 + "┼" + "─" * 14 + "┼" + "─" * 10 + "┼" + "─" * 14 + "│")
        elif show_date:
            print(f"║  {'#':<4} │ {'Titre':<38} │ {'Artiste':<25} │ {'Date sortie':>14} │ {'Écoutes':>12} │")
            print("║  " + "─" * 4 + "┼" + "─" * 40 + "┼" + "─" * 27 + "┼" + "─" * 16 + "┼" + "─" * 14 + "│")
        elif show_rating:
            print(f"║  {'#':<4} │ {'Titre':<38} │ {'Artiste':<25} │ {'Note':>10} │ {'Écoutes':>12} │")
            print("║  " + "─" * 4 + "┼" + "─" * 40 + "┼" + "─" * 27 + "┼" + "─" * 12 + "┼" + "─" * 14 + "│")
        else:
            print(f"║  {'#':<4} │ {'Titre':<45} │ {'Artiste':<30} │ {'Écoutes':>12} │")
            print("║  " + "─" * 4 + "┼" + "─" * 47 + "┼" + "─" * 32 + "┼" + "─" * 14 + "│")
        
        for idx, (_, row) in enumerate(albums.head(20).iterrows(), 1):
            # Titre
            if show_date or show_rating:
                if show_date and show_rating:
                    title_str = textwrap.shorten(str(row['album_title']), width=30, placeholder="...")
                else:
                    title_str = textwrap.shorten(str(row['album_title']), width=36, placeholder="...")
            else:
                title_str = textwrap.shorten(str(row['album_title']), width=43, placeholder="...")
            
            # Artiste
            artists = row.get('artist_names', [])
            if isinstance(artists, list) and artists:
                if show_date or show_rating:
                    if show_date and show_rating:
                        artist_str = textwrap.shorten(", ".join(artists[:2]), width=20, placeholder="...")
                    else:
                        artist_str = textwrap.shorten(", ".join(artists[:2]), width=23, placeholder="...")
                else:
                    artist_str = textwrap.shorten(", ".join(artists[:2]), width=28, placeholder="...")
            else:
                artist_str = "N/A"
            
            # Écoutes
            listens = self._format_number(row.get('album_listens', 0))
            
            # Affichage selon les options
            if show_date and show_rating:
                date_str = self._format_date(row.get('album_date_release', None))
                rating = row.get('rating_score', 0)
                rating_str = f"{rating:.2f}/10" if rating > 0 else "N/A"
                print(f"║  {idx:<4} │ {title_str:<32} │ {artist_str:<22} │ {date_str:>12} │ {rating_str:>8} │ {listens:>12} │")
            elif show_date:
                date_str = self._format_date(row.get('album_date_release', None))
                print(f"║  {idx:<4} │ {title_str:<38} │ {artist_str:<25} │ {date_str:>14} │ {listens:>12} │")
            elif show_rating:
                rating = row.get('rating_score', 0)
                rating_str = f"{rating:.2f}/10" if rating > 0 else "N/A"
                print(f"║  {idx:<4} │ {title_str:<38} │ {artist_str:<25} │ {rating_str:>10} │ {listens:>12} │")
            else:
                print(f"║  {idx:<4} │ {title_str:<45} │ {artist_str:<30} │ {listens:>12} │")
        
        print("║")
        print("╚" + "═" * (width - 2) + "╝")
    
    def _display_artist_list(self, artists, title):
        """Affiche une liste d'artistes"""
        if len(artists) == 0:
            print("│ [ATTENTION] Aucun artiste à afficher")
            return
        
        width = 120
        print("\n╔" + "═" * (width - 2) + "╗")
        print("║" + title.center(width - 2) + "║")
        print("╠" + "═" * (width - 2) + "╣")
        print("║")
        print(f"║  {'#':<4} │ {'Artiste':<50} │ {'Tracks':>10} │ {'Écoutes':>15} │ {'Favoris':>15} │")
        print("║  " + "─" * 4 + "┼" + "─" * 52 + "┼" + "─" * 12 + "┼" + "─" * 17 + "┼" + "─" * 17 + "│")
        
        for idx, (_, row) in enumerate(artists.head(20).iterrows(), 1):
            artist_name = textwrap.shorten(str(row['artist_name']), width=48, placeholder="...")
            track_count = row.get('track_count', 0)
            listens = self._format_number(row.get('total_listens', 0))
            favorites = self._format_number(row.get('total_favorites', 0))
            
            print(f"║  {idx:<4} │ {artist_name:<50} │ {track_count:>10} │ {listens:>15} │ {favorites:>15} │")
        
        print("║")
        print("╚" + "═" * (width - 2) + "╝")

# ==========================================
# USER INTERFACE FUNCTIONS
# ==========================================

def display_welcome():
    """Affiche l'écran d'accueil"""
    width = 120
    print("\n╔" + "═" * (width - 2) + "╗")
    print("║" + "SYSTÈME DE RECOMMANDATION MUSICALE".center(width - 2) + "║")
    print("║" + "Version 1.0".center(width - 2) + "║")
    print("╚" + "═" * (width - 2) + "╝")

def display_menu():
    """Display menu with consolidated options"""
    width = 120
    print("\n╔" + "═" * (width - 2) + "╗")
    print("║" + "MENU PRINCIPAL".center(width - 2) + "║")
    print("╠" + "═" * (width - 2) + "╣")
    print("║                                                                                                                      ║")
    print("║  1.  Recommandation par similarité (Content-Based)                                                                  ║")
    print("║  2.  Contenu tendance (pistes & albums)                                                                            ║")
    print("║  3.  Derniers contenus (pistes & albums)                                                                           ║")
    print("║  4.  Contenu le mieux noté (pistes, albums & artistes)                                                             ║")
    print("║  5.  Recommandation par humeur                                                                                     ║")
    print("║  6.  Pépites cachées                                                                                               ║")
    print("║  7.  Recherche par artiste - Pistes                                                                                ║")
    print("║  8.  Recherche par artiste - Albums                                                                                ║")
    print("║                                                                                                                      ║")
    print("║  9.  Quitter                                                                                                       ║")
    print("║                                                                                                                      ║")
    print("╚" + "═" * (width - 2) + "╝")

# ==========================================
# MAIN FUNCTION
# ==========================================

def main():
    """Main function"""
    display_welcome()
    
    print("\n│ Initialisation du système de recommandation...")
    recommender = MusicRecommendationSystem(max_tracks=110000, verbose=True)
    
    data = recommender.load_data()
    if data is None or data.empty:
        print("\n│ [ERREUR] Impossible de continuer sans données!")
        return
    
    while True:
        try:
            display_menu()
            choice = input("\n│ Choisissez une option (1-9): ").strip()
            
            if choice == '1':
                print("\n" + "─" * 120)
                use_random = input("│ Utiliser un track aléatoire? (o/n): ").lower()
                if use_random == 'o':
                    recommender.recommend_item_based(n_recommendations=10)
                else:
                    track_id = input("│ Entrez l'ID du track: ").strip()
                    try:
                        track_id = int(track_id)
                        recommender.recommend_item_based(track_id=track_id, n_recommendations=10)
                    except:
                        print("│ [ERREUR] ID invalide!")
            
            elif choice == '2':
                recommender.get_trending_content(n_recommendations=10)
            
            elif choice == '3':
                recommender.get_latest_content(n_recommendations=10)
            
            elif choice == '4':
                recommender.get_top_rated_content(n_recommendations=10)
            
            elif choice == '5':
                recommender.recommend_by_mood(n_recommendations=10)
            
            elif choice == '6':
                print("\n" + "─" * 120)
                use_similarity = input("│ Basé sur une piste spécifique? (o/n): ").lower()
                if use_similarity == 'o':
                    track_id = input("│ Entrez l'ID du track de référence: ").strip()
                    try:
                        track_id = int(track_id)
                        recommender.recommend_hidden_gems(n_recommendations=10, similarity_track_id=track_id)
                    except:
                        print("│ [ERREUR] ID invalide!")
                else:
                    recommender.recommend_hidden_gems(n_recommendations=10)
            
            elif choice == '7':
                print("\n" + "─" * 120)
                artist_input = input("│ Entrez le nom de l'artiste (ou laissez vide pour aléatoire): ").strip()
                artist = artist_input if artist_input else None
                recommender.search_artist_tracks(artist_name=artist, n_recommendations=10)
            
            elif choice == '8':
                print("\n" + "─" * 120)
                artist_input = input("│ Entrez le nom de l'artiste (ou laissez vide pour aléatoire): ").strip()
                artist = artist_input if artist_input else None
                recommender.search_artist_albums(artist_name=artist, n_recommendations=10)
            
            elif choice == '9':
                width = 120
                print("\n╔" + "═" * (width - 2) + "╗")
                print("║" + "Merci d'avoir utilisé le système de recommandation musicale!".center(width - 2) + "║")
                print("║" + "À bientôt!".center(width - 2) + "║")
                print("╚" + "═" * (width - 2) + "╝\n")
                break
            
            else:
                print("\n│ [ERREUR] Option invalide! Veuillez choisir un nombre entre 1 et 9.")
            
            # Pause pour voir les résultats
            if choice != '9':
                input("\n│ Appuyez sur Entrée pour continuer...")
        
        except KeyboardInterrupt:
            print("\n\n│ Programme interrompu par l'utilisateur.")
            print("│ Au revoir!\n")
            break
        except Exception as e:
            print(f"\n│ [ERREUR] Une erreur est survenue: {str(e)}")
            input("\n│ Appuyez sur Entrée pour continuer...")

# ==========================================
# MAIN ENTRY POINT
# ==========================================

if __name__ == "__main__":
    main()