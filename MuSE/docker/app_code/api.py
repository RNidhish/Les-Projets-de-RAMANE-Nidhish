import os
from flask import Flask, jsonify

app = Flask(__name__)

DB_HOST = os.environ.get("DB_HOST", "localhost")
DB_USER = os.environ.get("DB_USER", "default_user")
DB_PASSWORD = os.environ.get("DB_PASSWORD", "default_password")
DB_NAME = os.environ.get("DB_NAME", "default_db")

@app.route('/', methods=['GET'])
def home():
    """Route de base pour vérifier que le serveur fonctionne."""
    return jsonify({
        "status": "Running",
        "service": "Application Python",
        "database_host": DB_HOST
    })

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)