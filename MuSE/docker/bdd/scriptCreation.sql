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
	artist_member_name VARCHAR NOT NULL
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
	album_information VARCHAR,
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
	image_file TEXT,
	track_id INT REFERENCES _track(track_id),
	album_id INT REFERENCES _album(album_id),
	artist_id INT REFERENCES _artist(artist_id)
);

CREATE TABLE _user(
	user_id SERIAL PRIMARY KEY,
	user_name VARCHAR(255) NOT NULL,
	user_password VARCHAR(255) NOT NULL,
	user_email VARCHAR(255) NOT NULL,
    favorite_genre VARCHAR[],
    af_a REAL,
    af_d REAL,
    af_e REAL,
    af_i REAL,
    af_l REAL,
    af_s REAL,
    af_t REAL,
    af_v REAL,
    langue VARCHAR,
    role VARCHAR(20),
    favorite_genre_qcm_baptiste VARCHAR[256]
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

CREATE TABLE _track_user_like(
	track_id INT REFERENCES _track(track_id),
	user_id INT REFERENCES _user(user_id),
	PRIMARY KEY (track_id, user_id)
);

CREATE TABLE _track_user_dislike(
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
	genre_id INT REFERENCES _genre(genre_id),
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

-- Creation des vues

-- Vue 1: tracks, publisher, audio feature, images, temporal features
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


-- ALBUMS Vue
CREATE OR REPLACE VIEW sae5.V_albums AS
SELECT
    A.album_id,
    A.album_title AS "Title",
    A.album_date_release AS "Release Date",
    A.album_listens AS "Listens",
    A.album_favorites AS "Favorites",
    A.album_comments AS "Comments",
    A.album_url AS "URL",
    A.album_handle AS "Handle",
    A.album_information AS "Information",
    A.album_track AS "Numbers_Of_Tracks",
    P.prod_producer AS "Producer",
    P.prod_engineer AS "Engineer",
    T.type_name AS "Type",
    I.image_file AS "Image",
    ARRAY_AGG (
        DISTINCT Ar.artist_name
        ORDER BY Ar.artist_name
    ) AS "Array_Artists",
    jsonb_agg (
        jsonb_build_object(
            'title', Tr.track_title,
            'duration', Tr.track_duration,
            'listens', Tr.track_listens,
            'track_number', TI.track_number
        )
        ORDER BY TI.track_number
    ) FILTER (
        WHERE TI.track_id IS NOT NULL
    ) AS "Tracks_Details",
    MAX(
        CASE
            WHEN AA.artist_id IS NOT NULL
            AND (
                SELECT COUNT(DISTINCT artist_id)
                FROM sae5._album_artist
                WHERE album_id = A.album_id
            ) = 1 THEN AA.artist_id
            ELSE NULL
        END
    ) AS "ID_Principal_Artist"
FROM
    sae5._album A
    LEFT JOIN sae5._prod P ON A.prod_id = P.prod_id
    LEFT JOIN sae5._type T ON A.type_id = T.type_id
    LEFT JOIN sae5._image I ON A.album_id = I.album_id
    LEFT JOIN sae5._album_artist AA ON A.album_id = AA.album_id
    LEFT JOIN sae5._artist Ar ON AA.artist_id = Ar.artist_id
    LEFT JOIN sae5._track_info TI ON A.album_id = TI.album_id
    LEFT JOIN sae5._track Tr ON TI.track_id = Tr.track_id
GROUP BY
    A.album_id,
    P.prod_producer,
    P.prod_engineer,
    T.type_name,
    I.image_file
ORDER BY A.album_id;

-- USERS Vue
CREATE OR REPLACE VIEW sae5.V_users AS
SELECT
    UR.user_response_id AS "Response_ID",
    UR.user_response_gender AS "Gender",
    UR.user_response_age AS "Age",
    UR.user_response_status AS "Status",
    UR.user_response_why AS "Listening_Motivation",
    UR.user_response_frequency AS "Listening_Frequency",
    UR.user_response_avg_music_duration AS "Avg_Music_Duration_Seconds",
    UR.user_response_language_importance AS "Importance_of_Language",
    UR.user_response_music_importance AS "Importance_of_Music",
    UR.user_response_new_discover AS "Open_to_Discovery",
    UR.user_response_create_playlist AS "Creates_Playlists",
    UR.user_response_loop_listening AS "Loop_Listening_Habit",
    ARRAY_AGG (
        DISTINCT S.support_name
        ORDER BY S.support_name
    ) FILTER (
        WHERE S.support_name IS NOT NULL
    ) AS "Listening_Supports_Array",
    jsonb_agg (
        jsonb_build_object(
            'platform', P.platform_name,
            'device', D.device_name
        )
        ORDER BY P.platform_name, D.device_name
    ) FILTER (
        WHERE P.platform_name IS NOT NULL OR D.device_name IS NOT NULL
    ) AS "Platforms_Devices_Records"
FROM
    sae5._user_response UR
    LEFT JOIN sae5._user_response_support URS ON UR.user_response_id = URS.user_response_id
    LEFT JOIN sae5._support S ON URS.support_id = S.support_id
    LEFT JOIN sae5._device D ON UR.user_response_id = D.user_response_id
    LEFT JOIN sae5._platform P ON D.platform_id = P.platform_id
GROUP BY
    UR.user_response_id,
    UR.user_response_gender,
    UR.user_response_age,
    UR.user_response_status,
    UR.user_response_why,
    UR.user_response_frequency,
    UR.user_response_avg_music_duration,
    UR.user_response_language_importance,
    UR.user_response_music_importance,
    UR.user_response_new_discover,
    UR.user_response_create_playlist,
    UR.user_response_loop_listening
ORDER BY UR.user_response_id;

-- ARTISTS Vue
CREATE OR REPLACE VIEW sae5.V_artists AS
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
        WHERE i.artist_id = a.artist_id
        LIMIT 1
    ) AS artist_image_file,
    ARRAY(
        SELECT json_build_object(
            'album_id', al.album_id, 
            'album_title', al.album_title, 
            'album_date_release', al.album_date_release
        )
        FROM sae5._album al
        JOIN sae5._album_artist aa ON al.album_id = aa.album_id
        WHERE aa.artist_id = a.artist_id
    ) AS artist_albums
FROM sae5._artist a;

-- GENRE ARTISTS Vue
CREATE OR REPLACE VIEW sae5.V_genre_artists AS
SELECT
    g.genre_id,
    g.genre_name,
    g.genre_color,
    g.top_level,
    g.nb_track,
    ARRAY(
        SELECT json_build_object('artist_id', a.artist_id, 'artist_name', a.artist_name)
        FROM sae5._artist_genre ag
        JOIN sae5._artist a ON ag.artist_id = a.artist_id
        WHERE ag.genre_id = g.genre_id
    ) AS genre_artists,
    ARRAY(
        SELECT DISTINCT ON (l.language_id) json_build_object('language_id', l.language_id, 'language_name', l.language_name)
        FROM sae5._artist_genre ag
        JOIN sae5._artist_language al ON ag.artist_id = al.artist_id
        JOIN sae5._language l ON al.language_id = l.language_id
        WHERE ag.genre_id = g.genre_id
    ) AS genre_languages
FROM sae5._genre g;

-- ARTISTS RANKS Vue
CREATE OR REPLACE VIEW sae5.V_artists_ranks AS
SELECT 
    a.artist_id, 
    a.artist_name, 
    jsonb_agg(
        jsonb_build_object(
            'rank_id', r.rank_id,
            'rank_name', r.rank_name, 
            'artist_rank', ar.artist_rank
        )
    ) FILTER (WHERE ar.artist_id IS NOT NULL) AS artist_rankings
FROM sae5._artist a
LEFT JOIN sae5._artist_ranking ar ON a.artist_id = ar.artist_id
LEFT JOIN sae5._rank r ON ar.rank_id = r.rank_id
GROUP BY a.artist_id, a.artist_name;

-- GROUPS MEMBERS Vue
CREATE OR REPLACE VIEW sae5.V_groups_members AS
SELECT 
    am.artist_member_id, 
    am.artist_member_name, 
    jsonb_agg(
        jsonb_build_object(
            'artist_id', a.artist_id, 
            'artist_name', a.artist_name
        )
    ) FILTER (WHERE a.artist_id IS NOT NULL) AS member_artists
FROM sae5._artist_member am
LEFT JOIN sae5._artist_artist_member aam ON am.artist_member_id = aam.artist_member_id
LEFT JOIN sae5._artist a ON aam.artist_id = a.artist_id
GROUP BY am.artist_member_id, am.artist_member_name;

-- CRUD POUR VUES

-- CRUD pour V_albums 

-- INSERT
CREATE OR REPLACE FUNCTION V_albums_insert()
RETURNS trigger AS $$
DECLARE
    new_prod_id INT;
    new_type_id INT;
    new_album_id INT;
    artist_name_val VARCHAR;
    artist_id_val INT;
BEGIN
    -- 1) Créer prod
    INSERT INTO _prod(prod_producer, prod_engineer)
    VALUES(NEW."Producer", NEW."Engineer")
    RETURNING prod_id INTO new_prod_id;

    -- 2) Créer ou récupérer type
    SELECT type_id INTO new_type_id FROM _type WHERE type_name = NEW."Type";
    IF new_type_id IS NULL THEN
        INSERT INTO _type(type_name) VALUES(NEW."Type")
        RETURNING type_id INTO new_type_id;
    END IF;

    -- 3) Créer album
    INSERT INTO _album (
        album_title, album_date_release, album_listens, album_favorites,
        album_comments, album_url, album_handle, album_information,
        album_track, prod_id, type_id
    )
    VALUES (
        NEW."Title", NEW."Release Date", NEW."Listens", NEW."Favorites",
        NEW."Comments", NEW."URL", NEW."Handle", NEW."Information",
        NEW."Numbers_Of_Tracks", new_prod_id, new_type_id
    )
    RETURNING album_id INTO new_album_id;

    -- 4) Ajouter artists 
    IF NEW."Array_Artists" IS NOT NULL THEN
        FOREACH artist_name_val IN ARRAY NEW."Array_Artists"
        LOOP
            SELECT artist_id INTO artist_id_val FROM _artist WHERE artist_name = artist_name_val;
            IF artist_id_val IS NOT NULL THEN
                INSERT INTO _album_artist(album_id, artist_id)
                VALUES (new_album_id, artist_id_val);
            END IF;
        END LOOP;
    END IF;

    -- 5) Ajouter image
    IF NEW."Image" IS NOT NULL THEN
        INSERT INTO _image(album_id, image_file)
        VALUES (new_album_id, NEW."Image");
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_albums_insert
INSTEAD OF INSERT ON V_albums
FOR EACH ROW EXECUTE FUNCTION V_albums_insert();

-- UPDATE
CREATE OR REPLACE FUNCTION V_albums_update()
RETURNS trigger AS $$
DECLARE
    artist_name_val VARCHAR;
    artist_id_val INT;
BEGIN
    -- 1) Update prod
    UPDATE _prod SET
        prod_producer = COALESCE(NEW."Producer", OLD."Producer"),
        prod_engineer = COALESCE(NEW."Engineer", OLD."Engineer")
    WHERE prod_id = (SELECT prod_id FROM _album WHERE album_id = OLD.album_id);

    -- 2) Update type
    UPDATE _type SET
        type_name = COALESCE(NEW."Type", OLD."Type")
    WHERE type_id = (SELECT type_id FROM _album WHERE album_id = OLD.album_id);

    -- 3) Update album
    UPDATE _album SET
        album_title = COALESCE(NEW."Title", OLD."Title"),
        album_date_release = COALESCE(NEW."Release Date", OLD."Release Date"),
        album_listens = COALESCE(NEW."Listens", OLD."Listens"),
        album_favorites = COALESCE(NEW."Favorites", OLD."Favorites"),
        album_comments = COALESCE(NEW."Comments", OLD."Comments"),
        album_url = COALESCE(NEW."URL", OLD."URL"),
        album_handle = COALESCE(NEW."Handle", OLD."Handle"),
        album_information = COALESCE(NEW."Information", OLD."Information"),
        album_track = COALESCE(NEW."Numbers_Of_Tracks", OLD."Numbers_Of_Tracks")
    WHERE album_id = OLD.album_id;

    -- 4) Replace artists 
    IF NEW."Array_Artists" IS NOT NULL THEN
        DELETE FROM _album_artist WHERE album_id = OLD.album_id;
        FOREACH artist_name_val IN ARRAY NEW."Array_Artists"
        LOOP
            SELECT artist_id INTO artist_id_val FROM _artist WHERE artist_name = artist_name_val;
            IF artist_id_val IS NOT NULL THEN
                INSERT INTO _album_artist(album_id, artist_id)
                VALUES (OLD.album_id, artist_id_val);
            END IF;
        END LOOP;
    END IF;

    -- 5) Replace image
    IF NEW."Image" IS NOT NULL THEN
        UPDATE _image SET
            image_file = NEW."Image"
        WHERE album_id = OLD.album_id;
        
        IF NOT FOUND THEN
            INSERT INTO _image(album_id, image_file)
            VALUES (OLD.album_id, NEW."Image");
        END IF;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_albums_update
INSTEAD OF UPDATE ON V_albums
FOR EACH ROW EXECUTE FUNCTION V_albums_update();

-- DELETE
CREATE OR REPLACE FUNCTION V_albums_delete()
RETURNS trigger AS $$
BEGIN
    DELETE FROM _album_artist WHERE album_id = OLD.album_id;
    DELETE FROM _image WHERE album_id = OLD.album_id;
    DELETE FROM _album WHERE album_id = OLD.album_id;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_albums_delete
INSTEAD OF DELETE ON V_albums
FOR EACH ROW EXECUTE FUNCTION V_albums_delete();

-- CRUD pour V_users 

-- INSERT
CREATE OR REPLACE FUNCTION V_users_insert()
RETURNS trigger AS $$
DECLARE
    new_user_response_id INT;
    support_name_val VARCHAR;
    platform_device JSONB;
    support_id_val INT;
    platform_id_val INT;
BEGIN
    -- 1) Créer user response
    INSERT INTO _user_response (
        user_response_gender, user_response_age, user_response_status,
        user_response_why, user_response_frequency, user_response_avg_music_duration,
        user_response_language_importance, user_response_music_importance,
        user_response_new_discover, user_response_create_playlist, user_response_loop_listening
    )
    VALUES (
        NEW."Gender", NEW."Age", NEW."Status",
        NEW."Listening_Motivation", NEW."Listening_Frequency", NEW."Avg_Music_Duration_Seconds",
        NEW."Importance_of_Language", NEW."Importance_of_Music",
        NEW."Open_to_Discovery", NEW."Creates_Playlists", NEW."Loop_Listening_Habit"
    )
    RETURNING user_response_id INTO new_user_response_id;

    -- 2) Ajouter supports 
    IF NEW."Listening_Supports_Array" IS NOT NULL THEN
        FOREACH support_name_val IN ARRAY NEW."Listening_Supports_Array"
        LOOP
            SELECT support_id INTO support_id_val FROM _support WHERE support_name = support_name_val;
            IF support_id_val IS NOT NULL THEN
                INSERT INTO _user_response_support(user_response_id, support_id)
                VALUES (new_user_response_id, support_id_val);
            END IF;
        END LOOP;
    END IF;

    -- 3) Ajouter platforms et devices 
    IF NEW."Platforms_Devices_Records" IS NOT NULL THEN
        FOR platform_device IN SELECT * FROM jsonb_array_elements(NEW."Platforms_Devices_Records")
        LOOP
            SELECT platform_id INTO platform_id_val FROM _platform WHERE platform_name = platform_device->>'platform';
            IF platform_id_val IS NOT NULL THEN
                INSERT INTO _device(user_response_id, platform_id, device_name)
                VALUES (new_user_response_id, platform_id_val, platform_device->>'device');
            END IF;
        END LOOP;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_users_insert
INSTEAD OF INSERT ON V_users
FOR EACH ROW EXECUTE FUNCTION V_users_insert();

-- UPDATE
CREATE OR REPLACE FUNCTION V_users_update()
RETURNS trigger AS $$
DECLARE
    support_name_val VARCHAR;
    platform_device JSONB;
    support_id_val INT;
    platform_id_val INT;
BEGIN
    -- 1) Update user response
    UPDATE _user_response SET
        user_response_gender = COALESCE(NEW."Gender", OLD."Gender"),
        user_response_age = COALESCE(NEW."Age", OLD."Age"),
        user_response_status = COALESCE(NEW."Status", OLD."Status"),
        user_response_why = COALESCE(NEW."Listening_Motivation", OLD."Listening_Motivation"),
        user_response_frequency = COALESCE(NEW."Listening_Frequency", OLD."Listening_Frequency"),
        user_response_avg_music_duration = COALESCE(NEW."Avg_Music_Duration_Seconds", OLD."Avg_Music_Duration_Seconds"),
        user_response_language_importance = COALESCE(NEW."Importance_of_Language", OLD."Importance_of_Language"),
        user_response_music_importance = COALESCE(NEW."Importance_of_Music", OLD."Importance_of_Music"),
        user_response_new_discover = COALESCE(NEW."Open_to_Discovery", OLD."Open_to_Discovery"),
        user_response_create_playlist = COALESCE(NEW."Creates_Playlists", OLD."Creates_Playlists"),
        user_response_loop_listening = COALESCE(NEW."Loop_Listening_Habit", OLD."Loop_Listening_Habit")
    WHERE user_response_id = OLD."Response_ID";

    -- 2) Replace supports 
    IF NEW."Listening_Supports_Array" IS NOT NULL THEN
        DELETE FROM _user_response_support WHERE user_response_id = OLD."Response_ID";
        FOREACH support_name_val IN ARRAY NEW."Listening_Supports_Array"
        LOOP
            SELECT support_id INTO support_id_val FROM _support WHERE support_name = support_name_val;
            IF support_id_val IS NOT NULL THEN
                INSERT INTO _user_response_support(user_response_id, support_id)
                VALUES (OLD."Response_ID", support_id_val);
            END IF;
        END LOOP;
    END IF;

    -- 3) Replace platforms et devices
    IF NEW."Platforms_Devices_Records" IS NOT NULL THEN
        DELETE FROM _device WHERE user_response_id = OLD."Response_ID";
        FOR platform_device IN SELECT * FROM jsonb_array_elements(NEW."Platforms_Devices_Records")
        LOOP
            SELECT platform_id INTO platform_id_val FROM _platform WHERE platform_name = platform_device->>'platform';
            IF platform_id_val IS NOT NULL THEN
                INSERT INTO _device(user_response_id, platform_id, device_name)
                VALUES (OLD."Response_ID", platform_id_val, platform_device->>'device');
            END IF;
        END LOOP;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_users_update
INSTEAD OF UPDATE ON V_users
FOR EACH ROW EXECUTE FUNCTION V_users_update();

-- DELETE
CREATE OR REPLACE FUNCTION V_users_delete()
RETURNS trigger AS $$
BEGIN
    DELETE FROM _device WHERE user_response_id = OLD."Response_ID";
    DELETE FROM _user_response_support WHERE user_response_id = OLD."Response_ID";
    DELETE FROM _user_response WHERE user_response_id = OLD."Response_ID";
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_users_delete
INSTEAD OF DELETE ON V_users
FOR EACH ROW EXECUTE FUNCTION V_users_delete();

-- CRUD pour V_artists

-- INSERT
CREATE OR REPLACE FUNCTION V_artists_insert()
RETURNS trigger AS $$
DECLARE
    new_artist_id INT;
BEGIN
    -- 1) Créer artist
    INSERT INTO _artist (
        artist_name, artist_favorites, artist_comments,
        artist_active_year_begin, artist_active_year_end,
        artist_website, artist_url, artist_handle, artist_bio,
        artist_longitude, artist_latitude, artist_wikipedia_page,
        artist_date_created
    )
    VALUES (
        NEW.artist_name, NEW.artist_favorites, NEW.artist_comments,
        NEW.artist_active_year_begin, NEW.artist_active_year_end,
        NEW.artist_website, NEW.artist_url, NEW.artist_handle, NEW.artist_bio,
        NEW.artist_longitude, NEW.artist_latitude, NEW.artist_wikipedia_page,
        CURRENT_DATE
    )
    RETURNING artist_id INTO new_artist_id;

    -- 2) Ajouter image
    IF NEW.artist_image_file IS NOT NULL THEN
        INSERT INTO _image(artist_id, image_file)
        VALUES (new_artist_id, NEW.artist_image_file);
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_artists_insert
INSTEAD OF INSERT ON V_artists
FOR EACH ROW EXECUTE FUNCTION V_artists_insert();

-- UPDATE
CREATE OR REPLACE FUNCTION V_artists_update()
RETURNS trigger AS $$
BEGIN
    -- 1) Update artist
    UPDATE _artist SET
        artist_name = COALESCE(NEW.artist_name, OLD.artist_name),
        artist_favorites = COALESCE(NEW.artist_favorites, OLD.artist_favorites),
        artist_comments = COALESCE(NEW.artist_comments, OLD.artist_comments),
        artist_active_year_begin = COALESCE(NEW.artist_active_year_begin, OLD.artist_active_year_begin),
        artist_active_year_end = COALESCE(NEW.artist_active_year_end, OLD.artist_active_year_end),
        artist_website = COALESCE(NEW.artist_website, OLD.artist_website),
        artist_url = COALESCE(NEW.artist_url, OLD.artist_url),
        artist_handle = COALESCE(NEW.artist_handle, OLD.artist_handle),
        artist_bio = COALESCE(NEW.artist_bio, OLD.artist_bio),
        artist_longitude = COALESCE(NEW.artist_longitude, OLD.artist_longitude),
        artist_latitude = COALESCE(NEW.artist_latitude, OLD.artist_latitude),
        artist_wikipedia_page = COALESCE(NEW.artist_wikipedia_page, OLD.artist_wikipedia_page)
    WHERE artist_id = OLD.artist_id;

    -- 2) Update image
    IF NEW.artist_image_file IS NOT NULL THEN
        UPDATE _image SET
            image_file = NEW.artist_image_file
        WHERE artist_id = OLD.artist_id;
        
        IF NOT FOUND THEN
            INSERT INTO _image(artist_id, image_file)
            VALUES (OLD.artist_id, NEW.artist_image_file);
        END IF;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_artists_update
INSTEAD OF UPDATE ON V_artists
FOR EACH ROW EXECUTE FUNCTION V_artists_update();

-- DELETE
CREATE OR REPLACE FUNCTION V_artists_delete()
RETURNS trigger AS $$
BEGIN
    DELETE FROM _image WHERE artist_id = OLD.artist_id;
    DELETE FROM _artist WHERE artist_id = OLD.artist_id;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_artists_delete
INSTEAD OF DELETE ON V_artists
FOR EACH ROW EXECUTE FUNCTION V_artists_delete();

-- CRUD pour V_genre_artists

-- INSERT
CREATE OR REPLACE FUNCTION V_genre_artists_insert()
RETURNS trigger AS $$
DECLARE
    new_genre_id INT;
BEGIN
    INSERT INTO _genre (
        genre_name, genre_color, top_level, nb_track
    )
    VALUES (
        NEW.genre_name, 
        COALESCE(NEW.genre_color, '#000000'), 
        COALESCE(NEW.top_level, false), 
        COALESCE(NEW.nb_track, 0)
    )
    RETURNING genre_id INTO new_genre_id;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_genre_artists_insert
INSTEAD OF INSERT ON V_genre_artists
FOR EACH ROW EXECUTE FUNCTION V_genre_artists_insert();

-- UPDATE
CREATE OR REPLACE FUNCTION V_genre_artists_update()
RETURNS trigger AS $$
BEGIN
    UPDATE _genre
    SET
        genre_name = COALESCE(NEW.genre_name, OLD.genre_name),
        genre_color = COALESCE(NEW.genre_color, OLD.genre_color),
        top_level = COALESCE(NEW.top_level, OLD.top_level),
        nb_track = COALESCE(NEW.nb_track, OLD.nb_track)
    WHERE genre_id = OLD.genre_id;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_genre_artists_update
INSTEAD OF UPDATE ON V_genre_artists
FOR EACH ROW EXECUTE FUNCTION V_genre_artists_update();

-- DELETE
CREATE OR REPLACE FUNCTION V_genre_artists_delete()
RETURNS trigger AS $$
BEGIN
    DELETE FROM _artist_genre WHERE genre_id = OLD.genre_id;
    DELETE FROM _genre_parent WHERE genre_id = OLD.genre_id OR genre_parent_id = OLD.genre_id;
    DELETE FROM _genre WHERE genre_id = OLD.genre_id;
    
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_genre_artists_delete
INSTEAD OF DELETE ON V_genre_artists
FOR EACH ROW EXECUTE FUNCTION V_genre_artists_delete();

-- CRUD pour V_artists_ranks

-- INSERT
CREATE OR REPLACE FUNCTION V_artists_ranks_insert()
RETURNS trigger AS $$
DECLARE
    ranking JSONB;
    rank_id_val INT;
BEGIN
    -- 1) Créer artist si nécessaire
    IF NOT EXISTS (SELECT 1 FROM _artist WHERE artist_id = NEW.artist_id) THEN
        INSERT INTO _artist (artist_id, artist_name)
        VALUES (NEW.artist_id, NEW.artist_name);
    END IF;

    -- 2) Ajouter rankings
    IF NEW.artist_rankings IS NOT NULL THEN
        FOR ranking IN SELECT * FROM jsonb_array_elements(NEW.artist_rankings)
        LOOP
            -- Récupérer le rank_id depuis rank_name si rank_id n'est pas fourni
            IF ranking->>'rank_id' IS NOT NULL THEN
                rank_id_val := (ranking->>'rank_id')::int;
            ELSE
                SELECT rank_id INTO rank_id_val 
                FROM _rank 
                WHERE rank_name = ranking->>'rank_name';
            END IF;

            IF rank_id_val IS NOT NULL THEN
                INSERT INTO _artist_ranking(artist_id, rank_id, artist_rank)
                VALUES (
                    NEW.artist_id,
                    rank_id_val,
                    (ranking->>'artist_rank')::int
                );
            END IF;
        END LOOP;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_artists_ranks_insert
INSTEAD OF INSERT ON V_artists_ranks
FOR EACH ROW EXECUTE FUNCTION V_artists_ranks_insert();

-- UPDATE
CREATE OR REPLACE FUNCTION V_artists_ranks_update()
RETURNS trigger AS $$
DECLARE
    ranking JSONB;
    rank_id_val INT;
BEGIN
    -- 1) Update artist name
    UPDATE _artist 
    SET artist_name = COALESCE(NEW.artist_name, OLD.artist_name)
    WHERE artist_id = OLD.artist_id;

    -- 2) Replace rankings
    IF NEW.artist_rankings IS NOT NULL THEN
        DELETE FROM _artist_ranking WHERE artist_id = OLD.artist_id;
        
        FOR ranking IN SELECT * FROM jsonb_array_elements(NEW.artist_rankings)
        LOOP
            -- Récupérer le rank_id depuis rank_name si rank_id n'est pas fourni
            IF ranking->>'rank_id' IS NOT NULL THEN
                rank_id_val := (ranking->>'rank_id')::int;
            ELSE
                SELECT rank_id INTO rank_id_val 
                FROM _rank 
                WHERE rank_name = ranking->>'rank_name';
            END IF;

            IF rank_id_val IS NOT NULL THEN
                INSERT INTO _artist_ranking(artist_id, rank_id, artist_rank)
                VALUES (
                    OLD.artist_id,
                    rank_id_val,
                    (ranking->>'artist_rank')::int
                );
            END IF;
        END LOOP;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_artists_ranks_update
INSTEAD OF UPDATE ON V_artists_ranks
FOR EACH ROW EXECUTE FUNCTION V_artists_ranks_update();

-- DELETE
CREATE OR REPLACE FUNCTION V_artists_ranks_delete()
RETURNS trigger AS $$
BEGIN
    DELETE FROM _artist_ranking WHERE artist_id = OLD.artist_id;
    DELETE FROM _artist WHERE artist_id = OLD.artist_id;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_artists_ranks_delete
INSTEAD OF DELETE ON V_artists_ranks
FOR EACH ROW EXECUTE FUNCTION V_artists_ranks_delete();

-- CRUD pour V_groups_members

-- INSERT
CREATE OR REPLACE FUNCTION V_groups_members_insert()
RETURNS trigger AS $$
DECLARE
    new_artist_member_id INT;
    artist_data JSONB;
BEGIN
    -- 1) Créer artist member
    INSERT INTO _artist_member (artist_member_name)
    VALUES (NEW.artist_member_name)
    RETURNING artist_member_id INTO new_artist_member_id;

    -- 2) Ajouter artists
    IF NEW.member_artists IS NOT NULL THEN
        FOR artist_data IN SELECT * FROM jsonb_array_elements(NEW.member_artists)
        LOOP
            IF (artist_data->>'artist_id')::int IS NOT NULL THEN
                INSERT INTO _artist_artist_member(artist_id, artist_member_id)
                VALUES ((artist_data->>'artist_id')::int, new_artist_member_id);
            END IF;
        END LOOP;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_groups_members_insert
INSTEAD OF INSERT ON V_groups_members
FOR EACH ROW EXECUTE FUNCTION V_groups_members_insert();

-- UPDATE
CREATE OR REPLACE FUNCTION V_groups_members_update()
RETURNS trigger AS $$
DECLARE
    artist_data JSONB;
BEGIN
    -- 1) Update artist member
    UPDATE _artist_member
    SET artist_member_name = COALESCE(NEW.artist_member_name, OLD.artist_member_name)
    WHERE artist_member_id = OLD.artist_member_id;

    -- 2) Replace artists
    IF NEW.member_artists IS NOT NULL THEN
        DELETE FROM _artist_artist_member WHERE artist_member_id = OLD.artist_member_id;
        
        FOR artist_data IN SELECT * FROM jsonb_array_elements(NEW.member_artists)
        LOOP
            IF (artist_data->>'artist_id')::int IS NOT NULL THEN
                INSERT INTO _artist_artist_member(artist_id, artist_member_id)
                VALUES ((artist_data->>'artist_id')::int, OLD.artist_member_id);
            END IF;
        END LOOP;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_groups_members_update
INSTEAD OF UPDATE ON V_groups_members
FOR EACH ROW EXECUTE FUNCTION V_groups_members_update();

-- DELETE
CREATE OR REPLACE FUNCTION V_groups_members_delete()
RETURNS trigger AS $$
BEGIN
    DELETE FROM _artist_artist_member WHERE artist_member_id = OLD.artist_member_id;
    DELETE FROM _artist_member WHERE artist_member_id = OLD.artist_member_id;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_V_groups_members_delete
INSTEAD OF DELETE ON V_groups_members
FOR EACH ROW EXECUTE FUNCTION V_groups_members_delete();


-- API USER
DROP USER IF EXISTS api_user;
CREATE USER api_user WITH PASSWORD 'TemaLeMotDePasse312';
GRANT CONNECT ON DATABASE sae TO api_user;
GRANT USAGE ON SCHEMA sae5 TO api_user;
GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA sae5 TO api_user;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA sae5 TO api_user;

ALTER DEFAULT PRIVILEGES IN SCHEMA sae5 
GRANT SELECT, INSERT, UPDATE, DELETE ON TABLES TO api_user;

ALTER DEFAULT PRIVILEGES IN SCHEMA sae5 
GRANT USAGE, SELECT ON SEQUENCES TO api_user;

-- RECOMMANDATION USER
DROP USER IF EXISTS recommandation_user;
CREATE USER recommandation_user WITH PASSWORD 'TemaLeMotDePasse112';
GRANT CONNECT ON DATABASE sae TO recommandation_user;
GRANT USAGE ON SCHEMA sae5 TO recommandation_user;
GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA sae5 TO recommandation_user;