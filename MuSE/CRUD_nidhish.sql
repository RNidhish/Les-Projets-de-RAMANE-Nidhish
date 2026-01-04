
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
