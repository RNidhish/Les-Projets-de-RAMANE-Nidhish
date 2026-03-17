import os
import pandas as pd
from clean_data import run_cleaning;
from import_data import run_full_import;
from dotenv import load_dotenv
from sqlalchemy import create_engine, text

load_dotenv()

DB_USER = os.getenv("DB_USER")
DB_PASSWORD = os.getenv("DB_PASSWORD")
DB_HOST = os.getenv("DB_HOST")
DB_PORT = os.getenv("DB_PORT")
DB_NAME = os.getenv("DB_NAME")

DATABASE_URI = f'postgresql+psycopg2://{DB_USER}:{DB_PASSWORD}@{DB_HOST}:{DB_PORT}/{DB_NAME}'

engine = create_engine(DATABASE_URI)

table_ready_to_import = False

try:
    with engine.connect() as connection:
        res = connection.execute(text("SELECT EXISTS (SELECT FROM information_schema.tables WHERE table_name = '_user')"))
        table_exists = res.scalar()
        if table_exists:
            df = pd.read_sql(text("SELECT COUNT(*) FROM sae5._user"), con=connection)
            if df["count"][0] == 0:
                table_ready_to_import = True
except Exception as e:
    print(f"Erreur : {e}")

if table_ready_to_import:
    print("Table vide : lancement de l'import...")
    run_cleaning()
    run_full_import()