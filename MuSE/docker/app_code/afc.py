# ATTENTION : Ce script ne peut pas être exécuté dans le conteneur à cause de l'incompatibilité de Python 3.14 avec prince/altair.
# je conseille de l'exécuter localement (Python 3.11 ou 3.12) et hors du dossier du conteneur pour éviter les problèmes de chemins de fichiers.

import pandas as pd
import prince
import json
import numpy as np
from scipy.spatial.distance import cdist

df_raw = pd.read_csv("./Datas/tracks.csv", nrows=3, header=None)
new_columns = [f"{a}_{b}".strip("_") for a, b in zip(df_raw.iloc[0], df_raw.iloc[1])]
new_columns[0] = df_raw.iloc[2][0]
df = pd.read_csv("./Datas/tracks.csv", skiprows=3, names=new_columns)

df = df[['track_genre_top', 'track_language_code']].dropna()

cross = pd.crosstab(df['track_genre_top'], df['track_language_code'])

if 'unknown' in cross.columns:
    cross = cross.drop(columns=['unknown'])

afc = prince.CA(n_components=min(5, len(cross.columns) - 1), engine='sklearn')
afc = afc.fit(cross)

genre_coords = afc.row_coordinates(cross)
lang_coords = afc.column_coordinates(cross)

distances = cdist(genre_coords, lang_coords, metric='euclidean')

afc_proximity = {}
for i, genre_name in enumerate(genre_coords.index):
    sorted_indices = np.argsort(distances[i])
    afc_proximity[genre_name] = [lang_coords.index[idx] for idx in sorted_indices[:8]]

with open('afc_proximity.json', 'w', encoding='utf-8') as f:
    json.dump(afc_proximity, f, ensure_ascii=False, indent=4)

print("Succès : Fichier 'afc_proximity.json' généré avec le Top 8.")