from BDD_API import *

def get_info_qcm_f():
    genre = query("select g.genre_name from sae5._genre g left join sae5._genre_parent gp on g.genre_id = gp.genre_id where gp.genre_id is null;")
    langue = query("select language_name from sae5._language")
    return {"genres": genre["genre_name"].tolist(), "langues": langue["language_name"].tolist()}