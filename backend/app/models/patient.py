from datetime import datetime
import uuid

class Patient:
    def __init__(self, name, phone, age=None, symptoms=None):
        self.id = str(uuid.uuid4())[:8]
        self.name = name
        self.phone = phone
        self.age = age
        self.symptoms = symptoms
        self.created_at = datetime.now().isoformat()
        self.consultation_summary = None
        self.audio_file = None
    
    def to_dict(self):
        return {
            'id': self.id,
            'name': self.name,
            'phone': self.phone,
            'age': self.age,
            'symptoms': self.symptoms,
            'created_at': self.created_at,
            'consultation_summary': self.consultation_summary,
            'audio_file': self.audio_file
        }

class Consultation:
    def __init__(self, patient_id, audio_file=None, transcript=None, summary=None, prescription=None, pdf_path=None, symptoms=None):
        self.id = str(uuid.uuid4())[:8]
        self.patient_id = patient_id
        self.audio_file = audio_file
        self.transcript = transcript
        self.combined_transcript = transcript  # Store combined transcript
        self.summary = summary
        self.prescription = prescription
        self.pdf_path = pdf_path
        self.symptoms = symptoms
        self.session_datetime = datetime.now()
        self.created_at = self.session_datetime.isoformat()
    
    def to_dict(self):
        return {
            'id': self.id,
            'patient_id': self.patient_id,
            'audio_file': self.audio_file,
            'transcript': self.transcript,
            'combined_transcript': self.combined_transcript,
            'summary': self.summary,
            'prescription': self.prescription,
            'pdf_path': self.pdf_path,
            'symptoms': self.symptoms,
            'session_date': self.session_datetime.strftime('%Y-%m-%d'),
            'session_time': self.session_datetime.strftime('%H:%M:%S'),
            'created_at': self.created_at
        }