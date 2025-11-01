from ..database import db
from ..models.patient import Patient, Consultation

class MySQLStorage:
    def save_patient(self, patient):
        try:
            conn = db.get_connection()
            cursor = conn.cursor()
            cursor.execute(
                "INSERT INTO patients (id, name, phone, age, symptoms) VALUES (%s, %s, %s, %s, %s)",
                (patient.id, patient.name, patient.phone, patient.age, patient.symptoms)
            )
            cursor.close()
            conn.close()
            return patient.id
        except Exception as e:
            print(f"Error saving patient: {e}")
            return None
    
    def get_patient(self, patient_id):
        try:
            conn = db.get_connection()
            cursor = conn.cursor(dictionary=True)
            cursor.execute("SELECT * FROM patients WHERE id = %s", (patient_id,))
            result = cursor.fetchone()
            cursor.close()
            conn.close()
            return result
        except Exception as e:
            print(f"Error getting patient: {e}")
            return None
    
    def get_all_patients(self):
        try:
            conn = db.get_connection()
            cursor = conn.cursor(dictionary=True)
            cursor.execute("SELECT * FROM patients ORDER BY created_at DESC LIMIT 50")
            results = cursor.fetchall()
            cursor.close()
            conn.close()
            return results
        except Exception as e:
            print(f"Error getting patients: {e}")
            return []
    
    def save_consultation(self, consultation):
        try:
            conn = db.get_connection()
            cursor = conn.cursor()
            cursor.execute(
                "INSERT INTO consultations (id, patient_id, audio_file, transcript, combined_transcript, summary, prescription, pdf_path, symptoms, session_date, session_time) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                (consultation.id, consultation.patient_id, consultation.audio_file, consultation.transcript, consultation.transcript, consultation.summary, consultation.prescription, consultation.pdf_path, consultation.symptoms, consultation.session_datetime.date(), consultation.session_datetime.time())
            )
            cursor.close()
            conn.close()
            return consultation.id
        except Exception as e:
            print(f"Error saving consultation: {e}")
            return None
    
    def get_patient_history(self, patient_id):
        try:
            conn = db.get_connection()
            cursor = conn.cursor(dictionary=True)
            cursor.execute(
                "SELECT * FROM consultations WHERE patient_id = %s ORDER BY created_at DESC",
                (patient_id,)
            )
            results = cursor.fetchall()
            cursor.close()
            conn.close()
            return results
        except Exception as e:
            print(f"Error getting patient history: {e}")
            return []

storage = MySQLStorage()