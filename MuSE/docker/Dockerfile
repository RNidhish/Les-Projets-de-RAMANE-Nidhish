FROM python:3

WORKDIR /usr/src/app

COPY requirements.txt ./
RUN pip install --no-cache-dir -r requirements.txt

COPY app_code/ .

# Exécute clean_data.py, puis, si la première commande réussit (&&), lance Gunicorn.
CMD sh -c "python /usr/src/app/peuplement.py && uvicorn api:app --host 0.0.0.0 --port 8000 --reload"