CREATE OR REPLACE VIEW sae5.albums AS
SELECT
    -- Informations de l'Album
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
    ARRAY_AGG (
        ROW (
            Tr.track_title,
            Tr.track_duration,
            Tr.track_listens
        )
        ORDER BY TI.track_number
    ) FILTER (
        WHERE
            TI.track_id IS NOT NULL
    ) AS "Tracks_Details",
    MAX(
        CASE
            WHEN AA.artist_id IS NOT NULL
            AND (
                SELECT COUNT(DISTINCT artist_id)
                FROM sae5._album_artist
                WHERE
                    album_id = A.album_id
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

CREATE OR REPLACE VIEW sae5.users AS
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
        WHERE
            S.support_name IS NOT NULL
    ) AS "Listening_Supports_Array",
    ARRAY_AGG (
        ROW (
            P.platform_name,
            D.device_name
        )
        ORDER BY P.platform_name, D.device_name
    ) FILTER (
        WHERE
            P.platform_name IS NOT NULL
            OR D.device_name IS NOT NULL
    ) AS "Platforms_Devices_Records_Array"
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