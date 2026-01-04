DROP SCHEMA iF EXISTS sae5 CASCADE;

CREATE SCHEMA sae5;
SET SCHEMA 'sae5';

CREATE TABLE _artist(
	artist_id SERIAL PRIMARY KEY,
	artist_name VARCHAR(255) NOT NULL,
	artist_favorites INT,
	artist_comments INT,
	artist_active_year_begin INT,
	artist_active_year_end INT,
	artist_website VARCHAR(500),
	artist_url VARCHAR(500),
	artist_handle VARCHAR(255),
	artist_bio VARCHAR,
	artist_longitude FLOAT,
	artist_latitude FLOAT,
	artist_wikipedia_page VARCHAR(255),
	artist_date_created DATE
);

CREATE TABLE _artist_member(
	artist_member_id SERIAL PRIMARY KEY,
	artist_member_name VARCHAR(255) NOT NULL
);
CREATE TABLE _prod(
	prod_id SERIAL PRIMARY KEY,
	prod_producer VARCHAR(255) NOT NULL,
	prod_engineer VARCHAR(255)
);

CREATE TABLE _type(
	type_id SERIAL PRIMARY KEY,
	type_name VARCHAR(255) NOT NULL
);

CREATE TABLE _album(
	album_id SERIAL PRIMARY KEY,
	album_title VARCHAR(255) NOT NULL, 
	album_date_release DATE,
	album_listens INT,
	album_favorites INT,
	album_comments INT,
	album_url VARCHAR(255),
	album_handle VARCHAR(255),
	album_information VARCHAR(255),
	album_track INT NOT NULL,
	prod_id INT REFERENCES _prod(prod_id) NOT NULL,
	type_id INT REFERENCES _type(type_id) NOT NULL
);

CREATE TABLE _audio_feature(
	audio_feature_id SERIAL PRIMARY KEY,
	audio_feature_accousticness REAL,
	audio_feature_danceability REAL,
	audio_feature_energy REAL,
	audio_feature_instrumentalness REAL,
	audio_feature_liveness REAL,
	audio_feature_speechiness REAL,
	audio_feature_tempo REAL,
	audio_feature_valence REAL
);

CREATE TABLE _publisher(
	publisher_id SERIAL PRIMARY KEY,
	publisher_name VARCHAR(255) NOT NULL
);

CREATE TABLE _composer(
	composer_id SERIAL PRIMARY KEY,
	composer_name VARCHAR(255) NOT NULL
);

CREATE TABLE _track(
	track_id SERIAL PRIMARY KEY,
	track_listens INT,
	track_favorites INT,
	track_interest REAL,
	track_comments INT,
	track_creation_date DATE,
	track_recording_date DATE,
	track_url VARCHAR(256),
	track_file VARCHAR(256),
	track_lyricist VARCHAR(256),
	track_title VARCHAR(256) NOT NULL,
	track_bit_rate INT,
	track_duration INT, -- nombre de secondes
	track_copyright_c VARCHAR(256),
	track_copyright_p VARCHAR(256),
	track_instrumental BOOLEAN,
	track_explicit_note TEXT,
	audio_feature_id INT REFERENCES _audio_feature(audio_feature_id) NOT NULL,
	publisher_id INT REFERENCES _publisher(publisher_id) NOT NULL,
	composer_id INT REFERENCES _composer(composer_id) NOT NULL
);


CREATE TABLE _tag(
	tag_id SERIAL PRIMARY KEY,
	tag_name VARCHAR(255) NOT NULL
);

CREATE TABLE _language(
	language_id SERIAL PRIMARY KEY,
	language_name VARCHAR(255) NOT NULL
);

CREATE TABLE _genre(
	genre_id SERIAL PRIMARY KEY,
	genre_name VARCHAR(255) NOT NULL,
	genre_color VARCHAR(255),
	genre_handle VARCHAR(255),
	top_level BOOLEAN,
	nb_track INT
);


CREATE TABLE _rank(
	rank_id SERIAL PRIMARY KEY,
	rank_name VARCHAR(255) NOT NULL
);

CREATE TABLE _social_features(
	social_features_id SERIAL PRIMARY KEY,
	social_features_name VARCHAR(255) NOT NULL
);


CREATE TABLE _image(
	image_id SERIAL PRIMARY KEY,
	image_file VARCHAR(255),
	track_id INT REFERENCES _track(track_id),
	album_id INT REFERENCES _album(album_id),
	artist_id INT REFERENCES _artist(artist_id)
);

CREATE TABLE _user(
	user_id SERIAL PRIMARY KEY,
	user_name VARCHAR(255) NOT NULL,
	user_password VARCHAR(255) NOT NULL,
	user_email VARCHAR(255) NOT NULL
);

CREATE TABLE _temporal_features(
	temporal_features_number SERIAL PRIMARY KEY
);


CREATE TABLE _user_response(
	user_response_id SERIAL PRIMARY KEY,
	user_response_why VARCHAR(256),
	user_response_frequency VARCHAR(256),
	user_response_avg_music_duration INT, --secondes
	user_response_language_importance BOOLEAN,
	user_response_music_importance BOOLEAN,
	user_response_new_discover BOOLEAN,
	user_response_create_playlist BOOLEAN,
	user_response_loop_listening BOOLEAN,
	user_response_gender VARCHAR(256),
	user_response_age INT,
	user_response_status VARCHAR(256)
);

CREATE TABLE _support(
	support_id SERIAL PRIMARY KEY,
	support_name VARCHAR(256)
);

CREATE TABLE _platform(
	platform_id SERIAL PRIMARY KEY,
	platform_name VARCHAR(256)
);

CREATE TABLE _license(
	license_id SERIAL PRIMARY KEY,
	license_title VARCHAR(256),
	license_url VARCHAR(256),
	image_id INT REFERENCES _image(image_id),
	track_id INT REFERENCES _track(track_id)
);


-- associations

-- track

CREATE TABLE _track_tag(
	track_id INT REFERENCES _track(track_id),
	tag_id INT REFERENCES _tag(tag_id),
	PRIMARY KEY (track_id, tag_id)
);

CREATE TABLE _track_language(
	track_id INT REFERENCES _track(track_id),
	language_id INT REFERENCES _language(language_id),
	PRIMARY KEY (track_id, language_id)
);

CREATE TABLE _track_artist(
	track_id INT REFERENCES _track(track_id),
	artist_id INT REFERENCES _artist(artist_id),
	PRIMARY KEY (track_id, artist_id)
);

CREATE TABLE _track_user(
	track_id INT REFERENCES _track(track_id),
	user_id INT REFERENCES _user(user_id),
	PRIMARY KEY (track_id, user_id)
);

CREATE TABLE _track_ranking(
	track_id INT REFERENCES _track(track_id),
	rank_id INT REFERENCES _rank(rank_id),
	track_rank INT,
	PRIMARY KEY (track_id, rank_id)
);
-- genre

CREATE TABLE _genre_parent(
	genre_id INT REFERENCES _genre(genre_id),
	genre_parent_id INT REFERENCES _genre(genre_id),
	PRIMARY KEY (genre_id, genre_parent_id)
);

-- album

CREATE TABLE _album_tag(
	album_id INT REFERENCES _album(album_id),
	tag_id INT REFERENCES _tag(tag_id),
	PRIMARY KEY (album_id, tag_id)
);

CREATE TABLE _album_artist(
	album_id INT REFERENCES _album(album_id),
	artist_id INT REFERENCES _artist(artist_id) NOT NULL,
	PRIMARY KEY (album_id, artist_id) 
);

-- artist

CREATE TABLE _artist_tag(
	artist_id INT REFERENCES _artist(artist_id),
	tag_id INT REFERENCES _tag(tag_id),
	PRIMARY KEY (artist_id, tag_id)
);

CREATE TABLE _artist_language(
	artist_id INT REFERENCES _artist(artist_id),
	language_id INT REFERENCES _language(language_id),
	PRIMARY KEY (artist_id, language_id)
);

CREATE TABLE _artist_genre(
	artist_id INT REFERENCES _artist(artist_id),
	genre_id INT REFERENCES _genre(genre_id),
	PRIMARY KEY (artist_id, genre_id)
);

CREATE TABLE _artist_artist_member(
	artist_id INT REFERENCES _artist(artist_id),
	artist_member_id INT REFERENCES _artist_member(artist_member_id),
	PRIMARY KEY (artist_id, artist_member_id)
);

CREATE TABLE _artist_ranking(
	artist_id INT REFERENCES _artist(artist_id),
	rank_id INT REFERENCES _rank(rank_id),
	artist_rank INT,
	PRIMARY KEY(artist_id, rank_id)
);
-- user

CREATE TABLE _user_response_support(
	user_response_id INT REFERENCES _user_response(user_response_id),
	support_id INT REFERENCES _support(support_id),
	PRIMARY KEY (user_response_id, support_id)
);



--classes associations

CREATE TABLE _device(
	platform_id INT REFERENCES _platform(platform_id),
	user_response_id INT REFERENCES _user_response(user_response_id),
	device_name VARCHAR(256),
	PRIMARY KEY (platform_id, user_response_id) 
);

CREATE TABLE _favorite_level(
	user_response_id INT REFERENCES _user_response(user_response_id),
	genre_id INT REFERENCES _genre(genre_id),
	genre_level INT,
	PRIMARY KEY (user_response_id, genre_id)
);

CREATE TABLE _track_genres(
	track_id INT REFERENCES _track(track_id),
	genres INT[],
	PRIMARY KEY (track_id)
);

CREATE TABLE _temporal_feature_value(
	track_id INT REFERENCES _track(track_id),
	temporal_features_number INT REFERENCES _temporal_features(temporal_features_number),
	value REAL,
	PRIMARY KEY (track_id, temporal_features_number)
);

CREATE TABLE _track_info(
	track_id INT REFERENCES _track(track_id),
	album_id INT REFERENCES _album(album_id),
	track_number INT,
	track_disc_number INT,
	PRIMARY KEY (track_id, album_id)
);

CREATE TABLE _social_features_track(
	social_features_id INT REFERENCES _social_features(social_features_id),
	track_id INT REFERENCES _track(track_id),
	social_features_value INT,
	PRIMARY KEY (social_features_id, track_id) 
);

CREATE TABLE _social_features_artist(
	social_features_id INT REFERENCES _social_features(social_features_id),
	artist_id INT REFERENCES _artist(artist_id),
	social_features_value INT,
	PRIMARY KEY (social_features_id, artist_id) 
);

-- ============================================================================
-- CRÉATION DES VUES
-- ============================================================================

-- VUE 1: Informations complètes sur chaque track avec audio features, éditeur et images
CREATE OR REPLACE VIEW track_complete_info AS
SELECT 
    t.track_id,
    t.track_title,
    t.track_duration,
    t.track_listens,
    t.track_favorites,
    t.track_comments,
    t.track_interest,
    t.track_creation_date,
    t.track_recording_date,
    t.track_url,
    t.track_lyricist,
    t.track_bit_rate,
    t.track_instrumental,
    t.track_explicit_note,
    t.track_copyright_c,
    t.track_copyright_p,
    p.publisher_id,
    p.publisher_name,
    af.audio_feature_id,
    af.audio_feature_accousticness,
    af.audio_feature_danceability,
    af.audio_feature_energy,
    af.audio_feature_instrumentalness,
    af.audio_feature_liveness,
    af.audio_feature_speechiness,
    af.audio_feature_tempo,
    af.audio_feature_valence,
    json_agg(
        json_build_object(
            'image_id', img.image_id,
            'image_file', img.image_file
        ) ORDER BY img.image_id
    ) FILTER (WHERE img.image_id IS NOT NULL) AS images,
    json_agg(
        json_build_object(
            'feature_number', tfv.temporal_features_number,
            'value', tfv.value
        ) ORDER BY tfv.temporal_features_number
    ) FILTER (WHERE tfv.temporal_features_number IS NOT NULL) AS temporal_features
FROM _track t
LEFT JOIN _publisher p ON t.publisher_id = p.publisher_id
LEFT JOIN _audio_feature af ON t.audio_feature_id = af.audio_feature_id
LEFT JOIN _temporal_feature_value tfv ON t.track_id = tfv.track_id
LEFT JOIN _image img ON t.track_id = img.track_id
GROUP BY 
    t.track_id, p.publisher_id, p.publisher_name,
    af.audio_feature_id, af.audio_feature_accousticness,
    af.audio_feature_danceability, af.audio_feature_energy,
    af.audio_feature_instrumentalness, af.audio_feature_liveness,
    af.audio_feature_speechiness, af.audio_feature_tempo,
    af.audio_feature_valence;

-- create

CREATE OR REPLACE FUNCTION track_complete_info_insert()
RETURNS trigger AS $$
DECLARE
    new_audio_feature_id INT;
    new_track_id INT;
	new_publisher_id INT;
    img JSON;
    tf JSON;
BEGIN

	INSERT INTO _publisher(
		publisher_name
	)

	VALUES(
		NEW.publisher_name
	)
	RETURNING publisher_id INTO new_publisher_id;

    -- 1) Créer audio_feature si fourni
    INSERT INTO _audio_feature (
        audio_feature_accousticness,
        audio_feature_danceability,
        audio_feature_energy,
        audio_feature_instrumentalness,
        audio_feature_liveness,
        audio_feature_speechiness,
        audio_feature_tempo,
        audio_feature_valence
    )
    VALUES (
        NEW.audio_feature_accousticness,
        NEW.audio_feature_danceability,
        NEW.audio_feature_energy,
        NEW.audio_feature_instrumentalness,
        NEW.audio_feature_liveness,
        NEW.audio_feature_speechiness,
        NEW.audio_feature_tempo,
        NEW.audio_feature_valence
    )
    RETURNING audio_feature_id INTO new_audio_feature_id;

    -- 2) Créer track
    INSERT INTO _track (
        track_title, track_duration, track_listens, track_favorites,
        track_comments, track_interest, track_creation_date,
        track_recording_date, track_url, track_lyricist, track_bit_rate,
        track_instrumental, track_explicit_note, track_copyright_c,
        track_copyright_p, publisher_id, audio_feature_id
    )

    VALUES (
        NEW.track_title, NEW.track_duration, NEW.track_listens, NEW.track_favorites,
        NEW.track_comments, NEW.track_interest, NEW.track_creation_date,
        NEW.track_recording_date, NEW.track_url, NEW.track_lyricist, NEW.track_bit_rate,
        NEW.track_instrumental, NEW.track_explicit_note, NEW.track_copyright_c,
        NEW.track_copyright_p, new_audio_feature_id, new_publisher_id
    )
    RETURNING track_id INTO new_track_id;

    -- 3) Créer IMAGES (si JSON fourni)
    IF NEW.images IS NOT NULL THEN
        FOR img IN SELECT * FROM json_array_elements(NEW.images)
        LOOP
            INSERT INTO _image (track_id, image_file)
            VALUES (new_track_id, img->>'image_file');
        END LOOP;
    END IF;

    -- 4) Créer TEMPORAL FEATURES
    IF NEW.temporal_features IS NOT NULL THEN
        FOR tf IN SELECT * FROM json_array_elements(NEW.temporal_features)
        LOOP
            INSERT INTO _temporal_feature_value (track_id, temporal_features_number, value)
            VALUES (new_track_id, (tf->>'feature_number')::int, (tf->>'value')::float);
        END LOOP;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_track_insert
INSTEAD OF INSERT ON track_complete_info
FOR EACH ROW EXECUTE FUNCTION track_complete_info_insert();

-- update

CREATE OR REPLACE FUNCTION track_complete_info_update()
RETURNS trigger AS $$
DECLARE
    img JSON;
    tf JSON;
BEGIN

	UPDATE _publisher SET
		publisher_name = COALESCE(NEW.publisher_name, OLD.publisher_name)
	WHERE publisher_id = OLD.publisher_id;

    UPDATE _audio_feature SET
        audio_feature_accousticness = COALESCE(NEW.audio_feature_accousticness, OLD.audio_feature_accousticness),
        audio_feature_danceability = COALESCE(NEW.audio_feature_danceability, OLD.audio_feature_danceability),
        audio_feature_energy = COALESCE(NEW.audio_feature_energy, OLD.audio_feature_energy),
        audio_feature_instrumentalness = COALESCE(NEW.audio_feature_instrumentalness, OLD.audio_feature_instrumentalness),
        audio_feature_liveness = COALESCE(NEW.audio_feature_liveness, OLD.audio_feature_liveness),
        audio_feature_speechiness = COALESCE(NEW.audio_feature_speechiness, OLD.audio_feature_speechiness),
        audio_feature_tempo = COALESCE(NEW.audio_feature_tempo, OLD.audio_feature_tempo),
        audio_feature_valence = COALESCE(NEW.audio_feature_valence, OLD.audio_feature_valence)
    WHERE audio_feature_id = OLD.audio_feature_id;
    
	-- 1) Update track
    UPDATE _track SET
        track_title = COALESCE(NEW.track_title, OLD.track_title),
        track_duration = COALESCE(NEW.track_duration, OLD.track_duration),
        track_listens = COALESCE(NEW.track_listens, OLD.track_listens),
        track_favorites = COALESCE(NEW.track_favorites, OLD.track_favorites),
        track_comments = COALESCE(NEW.track_comments, OLD.track_comments),
        track_interest = COALESCE(NEW.track_interest, OLD.track_interest),
        track_creation_date = COALESCE(NEW.track_creation_date, OLD.track_creation_date),
        track_recording_date = COALESCE(NEW.ttrack_recording_date, OLD.track_recording_date),
        track_url = COALESCE(NEW.track_url, OLD.track_url),
        track_lyricist = COALESCE(NEW.track_lyricist, OLD.ttrack_lyricist),
        track_bit_rate = COALESCE(NEW.track_bit_rate, OLD.track_bit_rate),
        track_instrumental = COALESCE(NEW.track_instrumental, OLD.track_instrumental),
        track_explicit_note = COALESCE(NEW.track_explicit_note, OLD.track_explicit_note),
        track_copyright_c = COALESCE(NEW.track_copyright_c, OLD.track_copyright_c),
        track_copyright_p = COALESCE(NEW.track_copyright_p, OLD.track_copyright_p),
		publisher_id = COALESCE(NEW.publisher_id, OLD.publisher_id),
		audio_feature_id = COALESCE(NEW.audio_feature_id, OLD.audio_feature_id)
    WHERE track_id = OLD.track_id;


    -- 3) Replace images
    DELETE FROM _image WHERE track_id = OLD.track_id;
    IF NEW.images IS NOT NULL THEN
        FOR img IN SELECT * FROM json_array_elements(NEW.images)
        LOOP
            INSERT INTO _image (track_id, image_file)
            VALUES (OLD.track_id, img->>'image_file');
        END LOOP;
    END IF;

    -- 4) Replace temporal features
    DELETE FROM _temporal_feature_value WHERE track_id = OLD.track_id;
    IF NEW.temporal_features IS NOT NULL THEN
        FOR tf IN SELECT * FROM json_array_elements(NEW.temporal_features)
        LOOP
            INSERT INTO _temporal_feature_value (track_id, temporal_features_number, value)
            VALUES (OLD.track_id, (tf->>'feature_number')::int, (tf->>'value')::float);
        END LOOP;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_track_update
INSTEAD OF UPDATE ON track_complete_info
FOR EACH ROW EXECUTE FUNCTION track_complete_info_update();

-- DELETE 
CREATE OR REPLACE FUNCTION track_complete_info_delete()
RETURNS trigger AS $$
BEGIN
    -- Supprimer les images associées
    DELETE FROM _image WHERE track_id = OLD.track_id;

    -- Supprimer les temporal features associées
    DELETE FROM _temporal_feature_value WHERE track_id = OLD.track_id;

    -- Supprimer le track lui-même
    DELETE FROM _track WHERE track_id = OLD.track_id;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_track_complete_info_delete
INSTEAD OF DELETE ON track_complete_info
FOR EACH ROW EXECUTE FUNCTION track_complete_info_delete();


-- VUE 2: Tracks avec genres et langues en arrays
CREATE OR REPLACE VIEW track_genres_languages AS
SELECT 
    t.track_id,
    t.track_title,
    t.track_duration,
    t.track_listens,
    t.track_favorites,
    t.track_url,
    tg.genres AS genre_ids,
    ARRAY_AGG(DISTINCT g.genre_name ORDER BY g.genre_name) 
        FILTER (WHERE g.genre_name IS NOT NULL) AS genre_names,
    ARRAY_AGG(DISTINCT l.language_id ORDER BY l.language_id) 
        FILTER (WHERE l.language_id IS NOT NULL) AS language_ids,
    ARRAY_AGG(DISTINCT l.language_name ORDER BY l.language_name) 
        FILTER (WHERE l.language_name IS NOT NULL) AS language_names
FROM _track t
LEFT JOIN _track_genres tg ON t.track_id = tg.track_id
LEFT JOIN _genre g ON g.genre_id = ANY(tg.genres)
LEFT JOIN _track_language tl ON t.track_id = tl.track_id
LEFT JOIN _language l ON tl.language_id = l.language_id
GROUP BY 
    t.track_id, t.track_title, t.track_duration, 
    t.track_listens, t.track_favorites, t.track_url, tg.genres;

CREATE OR REPLACE FUNCTION update_track_genres_languages()
RETURNS trigger AS $$
BEGIN
    -- 1. Update des attributs de track uniquement si ils sont fournis
    UPDATE _track
    SET
        track_title = COALESCE(NEW.track_title, OLD.track_title),
        track_duration = COALESCE(NEW.track_duration, OLD.track_duration),
        track_listens = COALESCE(NEW.track_listens, OLD.track_listens),
        track_favorites = COALESCE(NEW.track_favorites, OLD.track_favorites),
        track_url = COALESCE(NEW.track_url, OLD.track_url)
    WHERE track_id = OLD.track_id;

    -- 2. Remplacer les genres uniquement si NEW.genre_ids est non NULL
    IF NEW.genre_ids IS NOT NULL THEN
        -- Si la ligne existe, update; sinon insert
        IF EXISTS(SELECT 1 FROM _track_genres WHERE track_id = OLD.track_id) THEN
            UPDATE _track_genres
            SET genres = NEW.genre_ids
            WHERE track_id = OLD.track_id;
        ELSE
            INSERT INTO _track_genres(track_id, genres)
            VALUES (OLD.track_id, NEW.genre_ids);
        END IF;
    END IF;

    -- 3. Remplacer les langues uniquement si NEW.language_ids est non NULL
    IF NEW.language_ids IS NOT NULL THEN
        -- Supprimer les anciennes associations
        DELETE FROM _track_language
        WHERE track_id = OLD.track_id;

        -- Insérer les nouvelles langues si le tableau n'est pas vide
        IF array_length(NEW.language_ids, 1) > 0 THEN
            INSERT INTO _track_language(track_id, language_id)
            SELECT OLD.track_id, unnest(NEW.language_ids);
        END IF;
    END IF;

    RETURN NEW;
EXCEPTION
    WHEN OTHERS THEN
        RAISE EXCEPTION 'Erreur lors de la mise à jour du track %: %', OLD.track_id, SQLERRM;
END;
$$ LANGUAGE plpgsql;



CREATE TRIGGER track_genres_languages_update_trigger
INSTEAD OF UPDATE ON track_genres_languages
FOR EACH ROW
EXECUTE FUNCTION update_track_genres_languages();

CREATE OR REPLACE FUNCTION delete_track_genres_languages()
RETURNS trigger AS $$
BEGIN
    IF EXISTS(SELECT 1 FROM _track_genres WHERE track_id = OLD.track_id) THEN
        DELETE FROM _track_genres
        WHERE track_id = OLD.track_id;
    END IF;

    IF EXISTS(SELECT 1 FROM _track_language WHERE track_id = OLD.track_id) THEN
        DELETE FROM _track_language
        WHERE track_id = OLD.track_id;
    END IF;

    IF EXISTS(SELECT 1 FROM _track WHERE track_id = OLD.track_id) THEN
        DELETE FROM _track
        WHERE track_id = OLD.track_id;
    ELSE
        RAISE NOTICE 'Track % n''existe pas, aucune suppression effectuée.', OLD.track_id;
    END IF;

    RETURN OLD;
EXCEPTION
    WHEN OTHERS THEN
        RAISE EXCEPTION 'Erreur lors de la suppression du track %: %', OLD.track_id, SQLERRM;
END;
$$ LANGUAGE plpgsql;

CREATE OR REPLACE TRIGGER track_genres_languages_delete_trigger
INSTEAD OF DELETE ON track_genres_languages
FOR EACH ROW
EXECUTE FUNCTION delete_track_genres_languages();


-- VUE 3: Tracks avec tous leurs classements en JSON array
CREATE OR REPLACE VIEW track_rankings AS
SELECT 
    t.track_id,
    t.track_title,
    t.track_listens,
    t.track_favorites,
    json_agg(
        json_build_object(
            'rank_id', r.rank_id,
            'rank_name', r.rank_name,
            'position', tr.track_rank
        ) ORDER BY tr.track_rank
    ) AS rankings
FROM _track t
INNER JOIN _track_ranking tr ON t.track_id = tr.track_id
INNER JOIN _rank r ON tr.rank_id = r.rank_id
GROUP BY t.track_id, t.track_title, t.track_listens, t.track_favorites;

CREATE OR REPLACE FUNCTION update_track_rankings()
RETURNS trigger AS $$
DECLARE
    r json;
BEGIN
    -- 1. Update des colonnes de _track
    UPDATE _track
    SET
        track_title = COALESCE(NEW.track_title, OLD.track_title),
        track_listens = COALESCE(NEW.track_listens, OLD.track_listens),
        track_favorites = COALESCE(NEW.track_favorites, OLD.track_favorites)
    WHERE track_id = OLD.track_id;

    -- 2. Update des rankings si le JSON est fourni
    IF NEW.rankings IS NOT NULL THEN
        -- Supprimer les anciens rankings
        DELETE FROM _track_ranking
        WHERE track_id = OLD.track_id;

        -- Ajouter les nouveaux rankings depuis le JSON
        FOR r IN SELECT * FROM json_array_elements(NEW.rankings) LOOP
            INSERT INTO _track_ranking(track_id, rank_id, track_rank)
            VALUES (
                OLD.track_id,
                (r->>'rank_id')::int,
                (r->>'position')::int
            );
        END LOOP;
    END IF;

    RETURN NEW;
EXCEPTION
    WHEN OTHERS THEN
        RAISE EXCEPTION 'Erreur lors de la mise à jour du track %: %', OLD.track_id, SQLERRM;
END;
$$ LANGUAGE plpgsql;

CREATE OR REPLACE TRIGGER track_rankings_update_trigger
INSTEAD OF UPDATE ON track_rankings
FOR EACH ROW
EXECUTE FUNCTION update_track_rankings();

CREATE OR REPLACE FUNCTION delete_track_rankings()
RETURNS trigger AS $$
BEGIN
    -- Supprimer les rankings
    DELETE FROM _track_ranking
    WHERE track_id = OLD.track_id;

    -- Supprimer le track
    DELETE FROM _track
    WHERE track_id = OLD.track_id;

    RETURN OLD;
EXCEPTION
    WHEN OTHERS THEN
        RAISE EXCEPTION 'Erreur lors de la suppression du track %: %', OLD.track_id, SQLERRM;
END;
$$ LANGUAGE plpgsql;

CREATE OR REPLACE TRIGGER track_rankings_delete_trigger
INSTEAD OF DELETE ON track_rankings
FOR EACH ROW
EXECUTE FUNCTION delete_track_rankings();


-- VUE 4: Focus audio features
CREATE OR REPLACE VIEW track_audio_features AS
SELECT 
    t.track_id,
    t.track_title,
    t.track_duration,
    t.track_instrumental,
    af.audio_feature_id,
    af.audio_feature_accousticness,
    af.audio_feature_danceability,
    af.audio_feature_energy,
    af.audio_feature_instrumentalness,
    af.audio_feature_liveness,
    af.audio_feature_speechiness,
    af.audio_feature_tempo,
    af.audio_feature_valence
FROM _track t
LEFT JOIN _audio_feature af ON t.audio_feature_id = af.audio_feature_id;

CREATE OR REPLACE FUNCTION track_audio_features_insert()
RETURNS trigger AS $$
DECLARE
    new_audio_feature_id INT;
    new_track_id INT;
BEGIN
    -- 1. Insérer dans _audio_feature
    INSERT INTO _audio_feature (
        audio_feature_accousticness, audio_feature_danceability, audio_feature_energy,
        audio_feature_instrumentalness, audio_feature_liveness, audio_feature_speechiness,
        audio_feature_tempo, audio_feature_valence
    )
    VALUES (
        NEW.audio_feature_accousticness, NEW.audio_feature_danceability, NEW.audio_feature_energy,
        NEW.audio_feature_instrumentalness, NEW.audio_feature_liveness, NEW.audio_feature_speechiness,
        NEW.audio_feature_tempo, NEW.audio_feature_valence
    )
    RETURNING audio_feature_id INTO new_audio_feature_id;

    -- 2. Insérer dans _track en utilisant l'ID de la feature audio
    INSERT INTO _track (
        track_title, track_duration, track_instrumental, audio_feature_id
    )
    VALUES (
        NEW.track_title, NEW.track_duration, NEW.track_instrumental, new_audio_feature_id
    )
    RETURNING track_id INTO new_track_id;

    -- Mise à jour des colonnes de la NEW ROW pour le retour
    NEW.track_id := new_track_id;
    NEW.audio_feature_id := new_audio_feature_id;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_track_audio_features_insert
INSTEAD OF INSERT ON track_audio_features
FOR EACH ROW EXECUTE FUNCTION track_audio_features_insert();

CREATE OR REPLACE FUNCTION track_audio_features_update()
RETURNS trigger AS $$
BEGIN
    -- 1. Mettre à jour _track (utilise OLD.track_id)
    UPDATE _track SET
        track_title = COALESCE(NEW.track_title, OLD.track_title),
        track_duration = COALESCE(NEW.track_duration, OLD.track_duration),
        track_instrumental = COALESCE(NEW.track_instrumental, OLD.track_instrumental)
    WHERE track_id = OLD.track_id;

    -- 2. Mettre à jour _audio_feature (utilise OLD.audio_feature_id)
    UPDATE _audio_feature SET
        audio_feature_accousticness = COALESCE(NEW.audio_feature_accousticness, OLD.audio_feature_accousticness),
        audio_feature_danceability = COALESCE(NEW.audio_feature_danceability, OLD.audio_feature_danceability),
        audio_feature_energy = COALESCE(NEW.audio_feature_energy, OLD.audio_feature_energy),
        audio_feature_instrumentalness = COALESCE(NEW.audio_feature_instrumentalness, OLD.audio_feature_instrumentalness),
        audio_feature_liveness = COALESCE(NEW.audio_feature_liveness, OLD.audio_feature_liveness),
        audio_feature_speechiness = COALESCE(NEW.audio_feature_speechiness, OLD.audio_feature_speechiness),
        audio_feature_tempo = COALESCE(NEW.audio_feature_tempo, OLD.audio_feature_tempo),
        audio_feature_valence = COALESCE(NEW.audio_feature_valence, OLD.audio_feature_valence)
    WHERE audio_feature_id = OLD.audio_feature_id;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_track_audio_features_update
INSTEAD OF UPDATE ON track_audio_features
FOR EACH ROW EXECUTE FUNCTION track_audio_features_update();

CREATE OR REPLACE FUNCTION track_audio_features_delete()
RETURNS trigger AS $$
DECLARE
    af_id INT := OLD.audio_feature_id;
BEGIN
    -- 1. Supprimer le track
    DELETE FROM _track WHERE track_id = OLD.track_id;
    
    -- 2. Supprimer la feature audio associée (si elle n'est pas utilisée par d'autres tracks, ce qui est le cas dans votre schéma)
    DELETE FROM _audio_feature WHERE audio_feature_id = af_id;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_track_audio_features_delete
INSTEAD OF DELETE ON track_audio_features
FOR EACH ROW EXECUTE FUNCTION track_audio_features_delete();