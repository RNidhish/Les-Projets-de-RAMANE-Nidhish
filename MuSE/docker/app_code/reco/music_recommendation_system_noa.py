import pandas as pd
import numpy as np
import os
from sqlalchemy import create_engine, text
from sklearn.feature_extraction.text import CountVectorizer
from sklearn.metrics.pairwise import cosine_similarity
import textwrap
from dotenv import load_dotenv


load_dotenv()

DB_USER = os.getenv("DB_USER_SYS")
DB_PASSWORD = os.getenv("DB_PASSWORD_SYS")
DB_HOST = os.getenv("DB_HOST")
DB_PORT = os.getenv("DB_PORT")
DB_NAME = os.getenv("DB_NAME")
SCHEMA_NAME = os.getenv("DB_SCHEMA")
DATABASE_URI = f'postgresql+psycopg2://{DB_USER}:{DB_PASSWORD}@{DB_HOST}:{DB_PORT}/{DB_NAME}'

class RecommendationSystem:
    def __init__(self):
        self.engine = create_engine(DATABASE_URI)
        self.df_metadata = None
        self.similarity_matrix = None
        self.indices = None

    def load_semantic_data(self):
        """
        Charge et toutes les métadonnées  pour chaque track.
        """
        print("Chargement des données (Tags, Producteurs, Compositeurs)")
        
        sql = f"""
        SELECT 
            t.track_id,
            t.track_title,
            t.track_listens,
            ar.artist_name,
            STRING_AGG(DISTINCT tag.tag_name, ' ') as tags,
            p.prod_producer as producer,
            c.composer_name as composer,
            STRING_AGG(DISTINCT am.artist_member_name, ' ') as members
            
        FROM {SCHEMA_NAME}._track t
        JOIN {SCHEMA_NAME}._track_artist ta ON t.track_id = ta.track_id
        JOIN {SCHEMA_NAME}._artist ar ON ta.artist_id = ar.artist_id
        
        LEFT JOIN {SCHEMA_NAME}._track_tag tt ON t.track_id = tt.track_id
        LEFT JOIN {SCHEMA_NAME}._tag tag ON tt.tag_id = tag.tag_id
        
        LEFT JOIN {SCHEMA_NAME}._track_info ti ON t.track_id = ti.track_id
        LEFT JOIN {SCHEMA_NAME}._album alb ON ti.album_id = alb.album_id
        LEFT JOIN {SCHEMA_NAME}._prod p ON alb.prod_id = p.prod_id
        
        LEFT JOIN {SCHEMA_NAME}._composer c ON t.composer_id = c.composer_id
        
        LEFT JOIN {SCHEMA_NAME}._artist_artist_member aam ON ar.artist_id = aam.artist_id
        LEFT JOIN {SCHEMA_NAME}._artist_member am ON aam.artist_member_id = am.artist_member_id
        
        GROUP BY t.track_id, t.track_title, t.track_listens, ar.artist_name, p.prod_producer, c.composer_name
        LIMIT 25000; 
        """
        
        df = pd.read_sql(text(sql), self.engine)
        
        #combine tout dans une seule colonne pour chaque musique
        def create_soup(x):
            soup = []
            if x['producer'] and x['producer'] != 'Unknown':
                soup.append(x['producer'].replace(" ", "").lower()) # ex: drdre
            if x['composer'] and x['composer'] != 'Unknown':
                soup.append(x['composer'].replace(" ", "").lower())
            if x['tags']:
                soup.append(str(x['tags']).lower())
            if x['members']:
                soup.append(str(x['members']).lower())
            soup.append(str(x['artist_name']).replace(" ", "").lower())
            
            return " ".join(soup)

        df['metadata_soup'] = df.apply(create_soup, axis=1)
        self.df_metadata = df.reset_index(drop=True)
        self.indices = pd.Series(self.df_metadata.index, index=self.df_metadata['track_id'])
        
        print(f"Données chargées pour {len(df)} pistes.")
        return self.df_metadata

    def build_similarity_matrix(self):
        if self.df_metadata is None:
            self.load_semantic_data()
            
        print("Calcul de la similarité")
        #utilise CountVectorizer pour transformer les mots en vecteurs
        count = CountVectorizer(stop_words='english')
        count_matrix = count.fit_transform(self.df_metadata['metadata_soup'])
        
        #calcul similarité cosinus sur ces mots-clés
        self.similarity_matrix = cosine_similarity(count_matrix, count_matrix)

    def recommend(self, track_id, n_recommendations=10):
        if self.similarity_matrix is None:
            self.build_similarity_matrix()
            
        if track_id not in self.indices:
            print("non trouve dans le jeu de données")
            return None
        
        idx = self.indices[track_id]
        sim_scores = list(enumerate(self.similarity_matrix[idx]))
        sim_scores = sorted(sim_scores, key=lambda x: x[1], reverse=True)
        sim_scores = sim_scores[1:n_recommendations+1]
        track_indices = [i[0] for i in sim_scores]
        scores = [i[1] for i in sim_scores]
        
        result = self.df_metadata.iloc[track_indices].copy()
        result['score'] = scores
        
        return result[['track_id', 'track_title', 'artist_name', 'tags', 'producer', 'score']]

if __name__ == "__main__":
    reco = RecommendationSystem()
    reco.load_semantic_data()
    
    # test sur une musique
    sample_id = reco.df_metadata.iloc[0]['track_id']
    title = reco.df_metadata.iloc[0]['track_title']
    print(f"\nRecommandations pour la musique : {title} (ID: {sample_id})\n")
    
    res = reco.recommend(sample_id)
    if res is not None:
        print(res.to_string(index=False))