import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns

# 1. DATA LOADING AND CLEANING
print("1. DATA LOADING AND CLEANING")
print("=" * 50)

# Load the CSV file with proper header handling
try:
    df = pd.read_csv('raw_csv/tracks.csv', header=[0, 1], low_memory=False)
    # flatten multi-index columns if present
    if isinstance(df.columns, pd.MultiIndex):
        df.columns = ['_'.join([str(c) for c in col]).strip() for col in df.columns.values]
    else:
        df.columns = [str(c) for c in df.columns]
except Exception:
    # fallback if file doesn't have multi-index header
    df = pd.read_csv('raw_csv/tracks.csv', header=0, low_memory=False)
    df.columns = [str(c) for c in df.columns]

print(f"Data loaded: {df.shape[0]} rows, {df.shape[1]} columns")

# Remove completely empty columns
empty_cols = df.columns[df.isnull().all()].tolist()
df = df.drop(columns=empty_cols)
print(f" Empty columns removed: {len(empty_cols)}")

# Remove duplicate columns (based on identical data)
duplicate_cols = []
cols = df.columns.tolist()
for i in range(len(cols)):
    for j in range(i+1, len(cols)):
        if df[cols[i]].equals(df[cols[j]]):
            duplicate_cols.append(cols[j])
duplicate_cols = list(set(duplicate_cols))
if duplicate_cols:
    df = df.drop(columns=duplicate_cols)
print(f"Duplicate columns removed: {len(duplicate_cols)}")

# Identify and clean important columns
important_columns = {
    'track_track_id': 'track_id',
    'album_title': 'album_title',
    'artist_name': 'artist_name',
    'track_genre_top': 'genre_top',
    'track_genres': 'genres',
    'track_duration': 'duration',
    'track_listens': 'listens',
    'track_favorites': 'favorites',
    'track_interest': 'interest',
    'track_bit_rate': 'bit_rate',
    'track_title': 'track_title',
    'artist_location': 'location',
    'set_subset': 'subset',
    'artist_comments': 'artist_comments',
    'artist_favorites': 'artist_favorites',
    'album_comments': 'album_comments',
    'album_favorites': 'album_favorites',
    'album_listens': 'album_listens'
}

# Rename existing columns
existing_renames = {k: v for k, v in important_columns.items() if k in df.columns}
df = df.rename(columns=existing_renames)
print(f"Columns renamed: {len(existing_renames)}")

# 2. DATA TYPE CONVERSION AND CLEANING

print("\n2. DATA TYPE CONVERSION AND CLEANING")
print("=" * 50)

# Remove duplicates based on track_id
if 'track_id' in df.columns:
    rows_before = len(df)
    df = df.drop_duplicates(subset=['track_id'])
    print(f"Duplicate rows removed: {rows_before - len(df)}")

# Define numeric columns to clean
numeric_columns = ['duration', 'listens', 'favorites', 'interest', 'bit_rate',
                  'artist_comments', 'artist_favorites', 'album_comments',
                  'album_favorites', 'album_listens']
existing_numeric = [col for col in numeric_columns if col in df.columns]

print("Converting string numbers to numeric...")
for col in existing_numeric:
    df[col] = pd.to_numeric(df[col], errors='coerce')
    valid_values = df[col].notna().sum()
    print(f"  {col}: {valid_values} valid numeric values")

# Remove rows where essential data is missing
essential_columns = ['track_id', 'genre_top', 'duration', 'listens']
existing_essential = [col for col in essential_columns if col in df.columns]

rows_before = len(df)
if existing_essential:
    df = df.dropna(subset=existing_essential)
    print(f"Rows with missing essential data removed: {rows_before - len(df)}")
else:
    print("No essential columns found to drop NA from.")

# Remove outliers and invalid data
if 'duration' in df.columns:
    df = df[(df['duration'] >= 10) & (df['duration'] <= 3600)] 
if 'listens' in df.columns:
    df = df[df['listens'] >= 0]
if 'favorites' in df.columns:
    df = df[df['favorites'] >= 0]

print(f"Outliers and invalid data removed")
print(f"Final dataset: {df.shape[0]} tracks, {df.shape[1]} columns")

# 3. SEPARATE QUALITATIVE AND QUANTITATIVE DATA

print("\n3. DATA SEPARATION - QUALITATIVE VS QUANTITATIVE")
print("=" * 50)

# Identify quantitative columns (numeric)
quantitative_columns = [col for col in df.columns if pd.api.types.is_numeric_dtype(df[col])]

print(f"Quantitative columns: {len(quantitative_columns)}")

# Identify qualitative columns (categorical/text)
qualitative_columns = []
text_columns = ['genre_top', 'track_title', 'artist_name', 'album_title', 'location', 'subset']
for col in text_columns:
    if col in df.columns:
        qualitative_columns.append(col)

# Add other categorical columns
for col in df.columns:
    if col not in quantitative_columns and col not in qualitative_columns:
        if df[col].dtype == 'object' and df[col].nunique() < 100:
            qualitative_columns.append(col)

print(f"Qualitative columns: {len(qualitative_columns)}")

# Create separate dataframes
df_quantitative = df[quantitative_columns].copy()
df_qualitative = df[qualitative_columns].copy()

print(f"Quantitative data: {df_quantitative.shape}")
print(f"Qualitative data: {df_qualitative.shape}")


# 4. EXPLORATORY DATA ANALYSIS - QUANTITATIVE

print("\n4. QUANTITATIVE DATA ANALYSIS")
print("=" * 50)

plt.style.use('default')
sns.set_palette("husl")

if len(df_quantitative.columns) > 0:
    print("\nBasic Statistics:")
    print(df_quantitative.describe().round(2))

# 5. EXPLORATORY DATA ANALYSIS - QUALITATIVE

print("\n5. QUALITATIVE DATA ANALYSIS")
print("=" * 50)

if 'genre_top' in df.columns:
    print("\nTop Music Genres:")
    genre_counts = df['genre_top'].value_counts().head(10)
    print(genre_counts)

    plt.figure(figsize=(12, 6))
    genre_counts.plot(kind='bar')
    plt.title('Top 10 Music Genres')
    plt.xlabel('Genre')
    plt.ylabel('Number of Tracks')
    plt.xticks(rotation=45)
    plt.grid(True, alpha=0.3)
    plt.tight_layout()
    plt.show()

if 'artist_name' in df.columns:
    top_artists = df['artist_name'].value_counts().head(10)
    plt.figure(figsize=(12, 6))
    top_artists.plot(kind='bar')
    plt.title('Top 10 Artists by Number of Tracks') 
    plt.xlabel('Artist')
    plt.ylabel('Number of Tracks')
    plt.xticks(rotation=45)
    plt.grid(True, alpha=0.3)
    plt.tight_layout()
    plt.show()


# GENRE ANALYSIS BY LISTENS - INDIVIDUAL PAGES

if 'genre_top' in df.columns and 'listens' in df.columns:
    genre_listens = df.groupby('genre_top')['listens'].sum().sort_values(ascending=False).head(10)

    print("\nTop 10 Music Genres by Total Listens:")
    for i, (genre, listens) in enumerate(genre_listens.items(), 1):
        print(f"{i:2d}. {genre:<30} {listens:>12,} listens")

    genre_avg_listens = df.groupby('genre_top')['listens'].mean().sort_values(ascending=False).head(10)

    print("\nTop 10 Music Genres by Average Listens Per Track:")
    for i, (genre, avg_listens) in enumerate(genre_avg_listens.items(), 1):
        print(f"{i:2d}. {genre:<30} {avg_listens:>12,.0f} avg listens per track")

    # Top genres by track count aligned to the same index as genre_listens
    genre_counts_top = df['genre_top'].value_counts().reindex(genre_listens.index).fillna(0)

    # Total Listens Bar Chart
    plt.figure(figsize=(14, 8))
    bars = plt.bar(range(len(genre_listens)), genre_listens.values,
                   color=plt.cm.viridis(np.linspace(0, 1, len(genre_listens))))
    plt.xlabel('Genre', fontsize=12, fontweight='bold')
    plt.ylabel('Total Listens', fontsize=12, fontweight='bold')
    plt.title('Top 10 Genres by Total Listens', fontsize=16, fontweight='bold', pad=20)
    plt.xticks(range(len(genre_listens)), genre_listens.index, rotation=45, ha='right', fontsize=10)
    plt.grid(True, alpha=0.3, axis='y')

    for bar, value in zip(bars, genre_listens.values):
        plt.text(bar.get_x() + bar.get_width()/2, bar.get_height() + max(genre_listens.values)*0.01,
                 f'{value:,}', ha='center', va='bottom', fontsize=10, fontweight='bold')

    plt.figtext(0.02, 0.02, f"Total listens across top 10 genres: {genre_listens.sum():,}", fontsize=10, style='italic')
    plt.figtext(0.02, 0.00, f"Most popular genre: {genre_listens.index[0]} ({genre_listens.iloc[0]:,} listens)", fontsize=10, style='italic')

    plt.tight_layout()
    plt.show()

    # Total Listens Pie Chart
    plt.figure(figsize=(12, 8))
    wedges, texts, autotexts = plt.pie(genre_listens.values, labels=genre_listens.index,
                                       autopct='%1.1f%%', startangle=90,
                                       colors=plt.cm.viridis(np.linspace(0, 1, len(genre_listens))),
                                       textprops={'fontsize': 10})

    for autotext in autotexts:
        autotext.set_fontsize(10)
        autotext.set_fontweight('bold')
        autotext.set_color('white')

    plt.title('Distribution of Total Listens Among Top 10 Genres', fontsize=16, fontweight='bold', pad=20)
    legend_labels = [f'{genre}: {value:,} listens' for genre, value in genre_listens.items()]
    plt.legend(wedges, legend_labels, title="Genres", loc="center left", bbox_to_anchor=(1, 0, 0.5, 1), fontsize=9)
    plt.tight_layout()
    plt.show()

# ARTISTS BY LISTENS

if 'artist_name' in df.columns and 'listens' in df.columns:
    artist_listens = df.groupby('artist_name')['listens'].sum().sort_values(ascending=False).head(10)

    print("\nTop 10 Artists by Total Listens:")
    for i, (artist, listens) in enumerate(artist_listens.items(), 1):
        print(f"{i:2d}. {artist:<30} {listens:>12,} listens")

    plt.figure(figsize=(14, 8))
    bars = plt.bar(range(len(artist_listens)), artist_listens.values,
                   color=plt.cm.Set3(np.linspace(0, 1, len(artist_listens))))
    plt.xlabel('Artist', fontsize=12, fontweight='bold')
    plt.ylabel('Total Listens', fontsize=12, fontweight='bold')
    plt.title('Top 10 Artists by Total Listens', fontsize=16, fontweight='bold', pad=20)
    plt.xticks(range(len(artist_listens)), artist_listens.index, rotation=45, ha='right', fontsize=10)
    plt.grid(True, alpha=0.3, axis='y')

    for bar, value in zip(bars, artist_listens.values):
        plt.text(bar.get_x() + bar.get_width()/2, bar.get_height() + max(artist_listens.values)*0.01,
                 f'{value:,}', ha='center', va='bottom', fontsize=10, fontweight='bold')

    plt.figtext(0.02, 0.02, f"Top artist: {artist_listens.index[0]} with {artist_listens.iloc[0]:,} listens", fontsize=10, style='italic')
    plt.figtext(0.02, 0.00, f"Total listens across top 10: {artist_listens.sum():,}", fontsize=10, style='italic')

    plt.tight_layout()
    plt.show()

    plt.figure(figsize=(12, 8))
    wedges, texts, autotexts = plt.pie(artist_listens.values, labels=artist_listens.index,
                                      autopct='%1.1f%%', startangle=90,
                                      colors=plt.cm.Set3(np.linspace(0, 1, len(artist_listens))),
                                      textprops={'fontsize': 9})
    for autotext in autotexts:
        autotext.set_fontsize(9)
        autotext.set_fontweight('bold')
        autotext.set_color('white')
    plt.title('Distribution of Listens Among Top 10 Artists', fontsize=16, fontweight='bold', pad=20)
    legend_labels = [f'{artist}: {value:,} listens' for artist, value in artist_listens.items()]
    plt.legend(wedges, legend_labels, title="Artists", loc="center left", bbox_to_anchor=(1, 0, 0.5, 1), fontsize=9)
    plt.tight_layout()
    plt.show()


# ENGAGEMENT ANALYSIS - KEY INSIGHTS

print("\n7. ENGAGEMENT ANALYSIS - KEY INSIGHTS")
print("=" * 50)

if 'artist_comments' in df.columns and 'artist_favorites' in df.columns:
    corr_artist = df[['artist_comments', 'artist_favorites']].corr().iloc[0, 1]
    print(f"STRONGEST RELATIONSHIP: artist_comments ↔ artist_favorites = {corr_artist:.3f}")

    plt.figure(figsize=(12, 5))
    sample_size = min(1000, len(df))
    df_sample = df.sample(sample_size, random_state=42)

    plt.subplot(1, 2, 1)
    plt.scatter(df_sample['artist_comments'], df_sample['artist_favorites'],
                alpha=0.6, s=30)
    plt.xlabel('Artist Comments')
    plt.ylabel('Artist Favorites')
    plt.title(f'Artist Comments vs Favorites\nCorrelation: {corr_artist:.3f}')
    plt.grid(True, alpha=0.3)

    plt.subplot(1, 2, 2)
    df['artist_engagement'] = pd.cut(df['artist_comments'].fillna(0),
                                     bins=[-1, 0, 10, 50, 100, np.inf],
                                     labels=['None', 'Low', 'Medium', 'High', 'Very High'])
    engagement_avg_favorites = df.groupby('artist_engagement')['artist_favorites'].mean().fillna(0)
    engagement_avg_favorites.plot(kind='bar')
    plt.title('Average Favorites by Comment Engagement Level')
    plt.xlabel('Comment Engagement Level')
    plt.ylabel('Average Favorites')
    plt.xticks(rotation=45)
    plt.grid(True, alpha=0.3)

    plt.tight_layout()
    plt.show()


# ARTISTS BY FAVORITES

if 'artist_name' in df.columns and 'favorites' in df.columns:
    artist_favorites = df.groupby('artist_name')['favorites'].sum().sort_values(ascending=False).head(15)

    print("\n" + "=" * 50)
    print("TOP ARTISTS BY FAVORITES")
    print("=" * 50)
    print("\nTop 15 Artists by Total Favorites:")
    for i, (artist, favorites) in enumerate(artist_favorites.items(), 1):
        print(f"{i:2d}. {artist:<35} {favorites:>12,} favorites")

    plt.figure(figsize=(16, 10))
    bars = plt.bar(range(len(artist_favorites)), artist_favorites.values,
                   color=plt.cm.viridis(np.linspace(0, 1, len(artist_favorites))))
    plt.xlabel('Artist', fontsize=14, fontweight='bold')
    plt.ylabel('Total Favorites', fontsize=14, fontweight='bold')
    plt.title('Top 15 Artists by Total Favorites', fontsize=18, fontweight='bold', pad=20)
    plt.xticks(range(len(artist_favorites)), artist_favorites.index, rotation=45, ha='right', fontsize=11)
    plt.grid(True, alpha=0.3, axis='y')

    for bar, value in zip(bars, artist_favorites.values):
        plt.text(bar.get_x() + bar.get_width() / 2, bar.get_height() + max(artist_favorites.values) * 0.01,
                 f'{value:,}', ha='center', va='bottom', fontsize=10, fontweight='bold')

    plt.figtext(0.02, 0.02, f"Top artist: {artist_favorites.index[0]} with {artist_favorites.iloc[0]:,} favorites", fontsize=11, style='italic')
    plt.figtext(0.02, 0.00, f"Total favorites across top 15: {artist_favorites.sum():,}", fontsize=11, style='italic')
    plt.tight_layout()
    plt.show()

    plt.figure(figsize=(14, 10))
    wedges, texts, autotexts = plt.pie(artist_favorites.values, labels=artist_favorites.index,
                                      autopct='%1.1f%%', startangle=90,
                                      colors=plt.cm.plasma(np.linspace(0, 1, len(artist_favorites))),
                                      textprops={'fontsize': 10})
    for autotext in autotexts:
        autotext.set_fontsize(10)
        autotext.set_fontweight('bold')
        autotext.set_color('white')
    plt.title('Distribution of Favorites Among Top 15 Artists', fontsize=18, fontweight='bold', pad=20)
    legend_labels = [f'{artist}: {value:,} favorites' for artist, value in artist_favorites.items()]
    plt.legend(wedges, legend_labels, title="Artists", loc="center left", bbox_to_anchor=(1, 0, 0.5, 1), fontsize=10)
    plt.tight_layout()
    plt.show()


# ALBUMS BY FAVORITES

if 'album_title' in df.columns and 'favorites' in df.columns:
    album_favorites = df.groupby('album_title')['favorites'].sum().sort_values(ascending=False).head(15)

    print("\n" + "=" * 50)
    print("TOP ALBUMS BY FAVORITES")
    print("=" * 50)
    print("\nTop 15 Albums by Total Favorites:")
    for i, (album, favorites) in enumerate(album_favorites.items(), 1):
        print(f"{i:2d}. {album:<40} {favorites:>12,} favorites")

    plt.figure(figsize=(16, 10))
    bars = plt.bar(range(len(album_favorites)), album_favorites.values,
                   color=plt.cm.coolwarm(np.linspace(0, 1, len(album_favorites))))
    plt.xlabel('Album', fontsize=14, fontweight='bold')
    plt.ylabel('Total Favorites', fontsize=14, fontweight='bold')
    plt.title('Top 15 Albums by Total Favorites', fontsize=18, fontweight='bold', pad=20)
    plt.xticks(range(len(album_favorites)), album_favorites.index, rotation=45, ha='right', fontsize=11)
    plt.grid(True, alpha=0.3, axis='y')

    for bar, value in zip(bars, album_favorites.values):
        plt.text(bar.get_x() + bar.get_width() / 2, bar.get_height() + max(album_favorites.values) * 0.01,
                 f'{value:,}', ha='center', va='bottom', fontsize=10, fontweight='bold')

    plt.tight_layout()
    plt.show()


# TRACKS BY FAVORITES

if 'track_title' in df.columns and 'favorites' in df.columns:
    track_favorites = df.nlargest(20, 'favorites')[['track_title', 'artist_name', 'favorites', 'listens']].reset_index(drop=True)

    print("\n" + "=" * 50)
    print("TOP TRACKS BY FAVORITES")
    print("=" * 50)
    print("\nTop 20 Tracks by Favorites:")
    for idx, row in track_favorites.iterrows():
        print(f"{idx+1:2d}. {row['track_title'][:35]:<35} - {str(row.get('artist_name',''))[:20]:<20} {int(row['favorites']):>8,} favorites")

    plt.figure(figsize=(16, 12))
    track_labels = [f"{title[:20]}... - {str(artist)[:15]}..." for title, artist in zip(track_favorites['track_title'], track_favorites['artist_name'])]
    bars = plt.barh(range(len(track_favorites)), track_favorites['favorites'],
                    color=plt.cm.rainbow(np.linspace(0, 1, len(track_favorites))))
    plt.xlabel('Number of Favorites', fontsize=14, fontweight='bold')
    plt.ylabel('Track', fontsize=14, fontweight='bold')
    plt.title('Top 20 Most Favorited Tracks', fontsize=18, fontweight='bold', pad=20)
    plt.yticks(range(len(track_favorites)), track_labels, fontsize=10)
    plt.gca().invert_yaxis()
    plt.grid(True, alpha=0.3, axis='x')

    for i, (bar, value) in enumerate(zip(bars, track_favorites['favorites'])):
        plt.text(bar.get_width() + max(track_favorites['favorites']) * 0.01,
                 bar.get_y() + bar.get_height() / 2, f'{int(value):,}',
                 va='center', fontsize=9, fontweight='bold')

    plt.tight_layout()
    plt.show()

# Save the cleaned dataset
df.to_csv('tracks_cleaned_final.csv', index=False)
