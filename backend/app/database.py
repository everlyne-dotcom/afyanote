import mysql.connector
import os
from dotenv import load_dotenv

load_dotenv()

class Database:
    _initialized = False
    
    def __init__(self):
        self.config = {
            'host': os.getenv('MYSQL_HOST', 'localhost'),
            'user': os.getenv('MYSQL_USER', 'root'),
            'password': os.getenv('MYSQL_PASSWORD', ''),
            'database': os.getenv('MYSQL_DATABASE', 'afyanote'),
            'autocommit': True
        }
        if not Database._initialized:
            self.init_database()
            Database._initialized = True
    
    def get_connection(self):
        return mysql.connector.connect(**self.config)
    
    def init_database(self):
        try:
            # Create database if not exists
            temp_config = self.config.copy()
            temp_config.pop('database')
            conn = mysql.connector.connect(**temp_config)
            cursor = conn.cursor()
            cursor.execute(f"CREATE DATABASE IF NOT EXISTS {self.config['database']}")
            cursor.close()
            conn.close()
            
            # Create tables
            conn = self.get_connection()
            cursor = conn.cursor()
            
            cursor.execute("""
                CREATE TABLE IF NOT EXISTS patients (
                    id VARCHAR(8) PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    phone VARCHAR(20) NOT NULL,
                    age INT,
                    symptoms TEXT,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            """)
            
            cursor.execute("""
                CREATE TABLE IF NOT EXISTS consultations (
                    id VARCHAR(8) PRIMARY KEY,
                    patient_id VARCHAR(8),
                    audio_file VARCHAR(255),
                    transcript TEXT,
                    speaker_transcript TEXT,
                    summary TEXT,
                    prescription TEXT,
                    pdf_path VARCHAR(255),
                    symptoms TEXT,
                    session_date DATE,
                    session_time TIME,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (patient_id) REFERENCES patients(id)
                )
            """)
            
            cursor.close()
            conn.close()
        except Exception as e:
            print(f"Database initialization error: {e}")

db = Database()

def get_db_connection():
    return db.get_connection()