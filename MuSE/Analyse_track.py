import pandas as pd
import matplotlib.pyplot as plt
from sklearn.decomposition import PCA
import prince
import seaborn as sns
from adjustText import adjust_text

# Load the dataset
df = pd.read_csv("raw_csv/tracks.csv", nrows=3, header=None)
new_columns = [f"{a}_{b}".strip("_") for a, b in zip(df.iloc[0], df.iloc[1])]
new_columns[0] = df.iloc[2][0]
df = pd.read_csv("raw_csv/tracks.csv", skiprows=3, names=new_columns)

# Drop unnecessary columns
columns_drop = [
    'track_title','track_comments','track_date_created','track_date_recorded','track_license','track_composer',
    'track_lyricist','track_publisher','track_information','track_number','track_bit_rate',
    'album_title','album_date_released','album_type','album_information','album_producer',
    'album_engineer','album_comments','artist_name','artist_location','artist_latitude','artist_longitude',
    'artist_comments','artist_active_year_begin','artist_active_year_end','artist_associated_labels',
    'artist_bio','artist_website','artist_wikipedia_page','artist_related_projects','set_subset','set_split'
]
df = df.drop(columns=columns_drop, errors="ignore")

print(f"Cleaned data: {df.shape[0]} rows, {df.shape[1]} columns")

# Date conversion
df['album_date_created'] = pd.to_datetime(df['album_date_created'], errors='coerce')
df['artist_date_created'] = pd.to_datetime(df['artist_date_created'], errors='coerce')

# Numeric type cleaning
for col in ['track_listens', 'track_favorites', 'album_listens', 'album_favorites', 'artist_favorites', 'track_duration']:
    df[col] = pd.to_numeric(df[col], errors='coerce')

# Fill missing language codes
df['track_language_code'] = df['track_language_code'].fillna('unknown')

# 3. Simple analyses

## 1. Distribution of music genres
plt.figure(figsize=(10,5))
top_genres = df['track_genre_top'].value_counts().head(10)
sns.barplot(x=top_genres.values, y=top_genres.index, palette="viridis")
plt.title("Top 10 Music Genres")
plt.xlabel("Number of Tracks")
plt.ylabel("Genre")
plt.show()

# 4. Multivariate analysis (PCA + CA)

## 2. PCA correlation circle
quant_vars = ['track_listens', 'track_favorites', 'album_listens', 'album_favorites', 'artist_favorites']
X = df[quant_vars].dropna()
X_std = (X - X.mean()) / X.std()

pca = PCA(n_components=2)
pca_result = pca.fit_transform(X_std)

plt.figure(figsize=(7,7))
plt.axhline(0, color='grey', linestyle='--')
plt.axvline(0, color='grey', linestyle='--')

for i, var in enumerate(quant_vars):
    x = pca.components_[0, i]
    y = pca.components_[1, i]
    plt.arrow(0, 0, x, y, color='r', alpha=0.7, head_width=0.03)
    plt.text(x*1.15, y*1.15, var, color='black', fontsize=10)

circle = plt.Circle((0,0), 1, facecolor='none', edgecolor='b', linestyle='--')
plt.gca().add_artist(circle)

plt.xlim(-1.2, 1.2)
plt.ylim(-1.2, 1.2)
plt.xlabel(f"PC1 ({pca.explained_variance_ratio_[0]*100:.1f}%)")
plt.ylabel(f"PC2 ({pca.explained_variance_ratio_[1]*100:.1f}%)")
plt.title("Correlation Circle - PCA of Popularity Variables")
plt.show()

## 3. PCA 1: Global Popularity
plt.figure(figsize=(7,6))
plt.scatter(pca_result[:,0], pca_result[:,1], alpha=0.3)
plt.title("PCA - Popularity Variables (First Two Components)")
plt.xlabel(f"PC1 ({pca.explained_variance_ratio_[0]*100:.1f}%)")
plt.ylabel(f"PC2 ({pca.explained_variance_ratio_[1]*100:.1f}%)")
plt.show()

# Correspondence Analysis

## 4. CA - Genres × Languages
cross = pd.crosstab(df['track_genre_top'], df['track_language_code'])

afc = prince.CA(
    n_components=2,
    n_iter=10,
    copy=True,
    check_input=True,
    engine='sklearn',
    random_state=42
)

afc = afc.fit(cross)
rows = afc.row_coordinates(cross)
cols = afc.column_coordinates(cross)

plt.figure(figsize=(10,10))

plt.scatter(rows[0], rows[1], color='blue', label='Genres')
plt.scatter(cols[0], cols[1], color='red', label='Languages')

texts = []

# Labels for genres (rows)
for i, label in enumerate(rows.index):
    texts.append(plt.text(rows.iloc[i,0], rows.iloc[i,1], label, fontsize=8, color='blue'))

# Labels for languages (cols)
for i, label in enumerate(cols.index):
    texts.append(plt.text(cols.iloc[i,0], cols.iloc[i,1], label, fontsize=9, color='red'))

# Adjust label positions automatically
adjust_text(
    texts,
    arrowprops=dict(arrowstyle="-", color='gray', lw=0.5),
    expand_points=(1.2, 1.4),
    expand_text=(1.3, 1.4),
    force_points=0.3,
    force_text=0.5
)

plt.axhline(0, color='grey', linestyle='--')
plt.axvline(0, color='grey', linestyle='--')

plt.title("Correspondence Analysis (CA) - Relationship between Genres and Languages")
plt.xlabel("Component 1")
plt.ylabel("Component 2")
plt.legend()
plt.show()
