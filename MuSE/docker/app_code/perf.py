from RecommandationQcmGabriel import *
from music_recommendation_system import *
from recommandation_baptiste import *
import time
import numpy as np
import pandas as pd

start_time = time.perf_counter()

resultats = recommandation(1, 10) 
end_time = time.perf_counter()

latenceRecommandationQcmGabriel = (end_time - start_time) * 1000


recommender_B = MusicRecommendationSystem(max_tracks=1000)
data = recommender_B.load_data()
if data is None or data.empty:
    print("Erreur: Impossible de charger les données pour le Système B.")
    exit()

recommender_B.prepare_content_features() 

TRACK_ID_TEST = 2
N_RECOS = 10
N_REPETITIONS = 1

latences_B = []

for _ in range(N_REPETITIONS):
    start_time = time.perf_counter()
    
    recommendations_B = recommender_B.recommend_item_based(track_id=TRACK_ID_TEST, n_recommendations=N_RECOS)
    
    end_time = time.perf_counter()
    latences_B.append((end_time - start_time) * 1000)

latenceMoyenne_B = np.mean(latences_B)


MOCK_USER_RESPONSE = [
    1,
    2,
    3,
    'oui',
    'non',
    'oui',
    'oui',
    'non',
    1,
    30,
    2
]

def recommandation_qcm_seul(reponse_qcm_vector):
    """
    Simule l'exécution complète du système C (QCM -> Genre) 
    en utilisant un vecteur de réponses pré-enregistré.
    """
    df = query(REQUETTE)
    
    v = create_vector(df)
    
    vecteur_final_user = exploit_response(reponse_qcm_vector)
    
    v['new'] = vecteur_final_user

    matrix = all_sim_cos(v)
    
    df_matrix = pd.DataFrame(matrix)
    
    similar_scores = df_matrix['new'].drop_duplicates().nlargest(2)
    idmax = similar_scores.idxmin() 

    REQUETTE2 = f"select genre_id, genre_level from {SCHEMA_NAME}._favorite_level where user_response_id = {idmax}"
    genre_reco = query(REQUETTE2)

    if not genre_reco.empty:

        genre_max = genre_reco.loc[genre_reco['genre_level'].idxmax(), 'genre_id']
        return genre_max
    else:
        return None

latences_C_QCM = []

for _ in range(N_REPETITIONS):
    start_time = time.perf_counter()
    
    # Exécution du système C complet sans l'UI
    resultat_genre = recommandation_qcm_seul(MOCK_USER_RESPONSE)
    
    end_time = time.perf_counter()
    latences_C_QCM.append((end_time - start_time) * 1000)

latenceMoyenne_C_QCM = np.mean(latences_C_QCM)

print(f"Latence moyenne Gabriel (Item-based) sur {N_REPETITIONS} cycles: {latenceRecommandationQcmGabriel:.4f} ms")

print(f"Latence moyenne Nidhish (Item-to-Item) sur {N_REPETITIONS} cycles: {latenceMoyenne_B:.4f} ms")

print(f"Latence moyenne Baptiste (QCM -> Genre) sur {N_REPETITIONS} cycles: {latenceMoyenne_C_QCM:.4f} ms")