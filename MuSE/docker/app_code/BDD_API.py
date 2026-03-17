from dotenv import load_dotenv
from sqlalchemy import create_engine, text
import pandas as pd
import os

load_dotenv()

# configuration BDD
DB_USER = os.getenv("DB_USER_API")
DB_PASSWORD = os.getenv("DB_PASSWORD_API")
DB_HOST = os.getenv("DB_HOST")
DB_PORT = os.getenv("DB_PORT")
DB_NAME = os.getenv("DB_NAME")

DATABASE_URI = f'postgresql+psycopg2://{DB_USER}:{DB_PASSWORD}@{DB_HOST}:{DB_PORT}/{DB_NAME}'

def query(query, parametres = {}):
    engine = create_engine(DATABASE_URI)
    with engine.connect() as connection:
        df = pd.read_sql(
            text(query),
            con=connection, 
            params=parametres)
    return df

def execute_command(sql_query, parametres={}):
    engine = create_engine(DATABASE_URI)
    with engine.connect() as connection:
        connection.execute(text(sql_query), parametres)
        connection.commit()