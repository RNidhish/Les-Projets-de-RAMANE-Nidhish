CREATE OR REPLACE VIEW sae5.artists AS
SELECT
    a.artist_id,
    a.artist_name,
    a.artist_favorites,
    a.artist_comments,
    a.artist_active_year_begin,
    a.artist_active_year_end,
    a.artist_website,
    a.artist_url,
    a.artist_handle,
    a.artist_bio,
    a.artist_longitude,
    a.artist_latitude,
    a.artist_wikipedia_page,
    a.artist_date_created,
    (
        SELECT i.image_file
        FROM sae5._image i
        WHERE
            i.artist_id = a.artist_id
        LIMIT 1
    ) AS artist_image_file,
    (
        SELECT ARRAY_AGG (
                ROW (
                    al.album_id, al.album_title, al.album_date_release
                )
            )
        FROM sae5._album al
        JOIN sae5._album_artist aa ON al.album_id = aa.album_id
        WHERE
            aa.artist_id = a.artist_id
    ) AS artist_albums
FROM sae5._artist a;

CREATE OR REPLACE VIEW sae5.genre_artists AS
SELECT
    g.genre_id,
    g.genre_name,
    g.genre_color,
    g.top_level,
    g.nb_track,
    (
        SELECT ARRAY_AGG (
                ROW (a.artist_id, a.artist_name)
            )
        FROM sae5._artist_genre ag
            JOIN sae5._artist a ON ag.artist_id = a.artist_id
        WHERE
            ag.genre_id = g.genre_id
    ) AS genre_artists,
    (
        SELECT ARRAY_AGG (
                DISTINCT ROW (
                    l.language_id, l.language_name
                )
            )
        FROM sae5._artist_genre ag
            JOIN sae5._artist_language al ON ag.artist_id = al.artist_id
            JOIN sae5._language l ON al.language_id = l.language_id
        WHERE
            ag.genre_id = g.genre_id
    ) AS genre_languages
FROM sae5._genre g;

CREATE OR REPLACE VIEW sae5.artists_ranks AS
SELECT a.artist_id, a.artist_name, (
        SELECT ARRAY_AGG (
                ROW (r.rank_name, ar.artist_rank)
            )
        FROM sae5._artist_ranking ar
            JOIN sae5._rank r ON ar.rank_id = r.rank_id
        WHERE
            ar.artist_id = a.artist_id
    ) AS artist_rankings
FROM sae5._artist a;

CREATE OR REPLACE VIEW sae5.groups_members AS
SELECT am.artist_member_id, am.artist_member_name, (
        SELECT ARRAY_AGG (
                ROW (a.artist_id, a.artist_name)
            )
        FROM sae5._artist_artist_member aam
            JOIN sae5._artist a ON aam.artist_id = a.artist_id
        WHERE
            aam.artist_member_id = am.artist_member_id
    ) AS member_artists
FROM sae5._artist_member am;