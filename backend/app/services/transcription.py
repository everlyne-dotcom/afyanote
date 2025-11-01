import openai
import os
from dotenv import load_dotenv
from reportlab.pdfgen import canvas
from reportlab.lib.pagesizes import letter
from datetime import datetime

load_dotenv()

class TranscriptionService:
    def __init__(self):
        api_key = os.getenv('OPENAI_API_KEY')
        if api_key:
            try:
                self.client = openai.OpenAI(api_key=api_key)
            except Exception as e:
                print(f"OpenAI client initialization failed: {e}")
                self.client = None
        else:
            print("OpenAI API key not found")
            self.client = None
    
    def transcribe_audio(self, audio_file_path):
        if not self.client:
            return "DOCTOR: Sample doctor consultation notes\nPATIENT: Sample patient symptoms and responses"
        
        try:
            with open(audio_file_path, "rb") as audio_file:
                transcript = self.client.audio.transcriptions.create(
                    model="whisper-1",
                    file=audio_file
                )
            
            # Use AI to identify and separate speakers
            speaker_separated = self.separate_speakers(transcript.text)
            
            return speaker_separated
        except Exception as e:
            return f"DOCTOR: Transcription failed - {str(e)}\nPATIENT: Unable to process audio"
    
    def separate_speakers(self, transcript):
        if not self.client:
            return f"DOCTOR: [Medical consultation]\nPATIENT: [Patient responses]\nRAW: {transcript[:200]}..."
        
        try:
            response = self.client.chat.completions.create(
                model="gpt-3.5-turbo",
                messages=[
                    {"role": "system", "content": "You are analyzing a medical consultation transcript. Separate the conversation into DOCTOR and PATIENT speakers. Format as:\nDOCTOR: [doctor's words]\nPATIENT: [patient's words]\n\nIdentify speakers based on medical terminology, questions about symptoms, prescriptions, and conversational context."},
                    {"role": "user", "content": f"Separate speakers in this medical consultation:\n\n{transcript}"}
                ],
                max_tokens=800
            )
            return response.choices[0].message.content
        except Exception as e:
            return f"MIXED SPEAKERS: {transcript}"
    
    def extract_prescription(self, transcript):
        if not self.client:
            return "Sample prescription: Take medication as directed by doctor"
        
        try:
            response = self.client.chat.completions.create(
                model="gpt-3.5-turbo",
                messages=[
                    {"role": "system", "content": "Extract only the prescription/medication details from what the DOCTOR said. Focus on medications, dosages, and instructions. Ignore patient responses."},
                    {"role": "user", "content": f"Extract prescription from doctor's words: {transcript}"}
                ],
                max_tokens=300
            )
            return response.choices[0].message.content
        except Exception as e:
            return "No prescription found"
    
    def extract_symptoms(self, transcript):
        if not self.client:
            return "Sample symptoms reported by patient"
        
        try:
            response = self.client.chat.completions.create(
                model="gpt-3.5-turbo",
                messages=[
                    {"role": "system", "content": "Extract only the symptoms mentioned by the PATIENT during consultation. Focus on what the patient reported feeling or experiencing. Ignore doctor's questions or responses."},
                    {"role": "user", "content": f"Extract patient symptoms from: {transcript}"}
                ],
                max_tokens=200
            )
            return response.choices[0].message.content
        except Exception as e:
            return "No symptoms recorded"
    
    def generate_summary(self, transcript):
        if not self.client:
            return "Sample consultation summary: Patient presented with symptoms, doctor provided treatment recommendations."
        
        try:
            response = self.client.chat.completions.create(
                model="gpt-3.5-turbo",
                messages=[
                    {"role": "system", "content": "Create a detailed medical consultation summary. Clearly distinguish between what the PATIENT reported (symptoms, concerns) and what the DOCTOR provided (diagnosis, treatment plan, instructions). Format professionally."},
                    {"role": "user", "content": f"Create consultation summary from this doctor-patient conversation: {transcript}"}
                ],
                max_tokens=400
            )
            return response.choices[0].message.content
        except Exception as e:
            return f"Summary generation failed: {str(e)}"
    
    def create_pdf_report(self, patient_data, transcript, prescription, summary, session_date):
        try:
            os.makedirs("reports", exist_ok=True)
            pdf_path = f"reports/{patient_data['id']}_{session_date.strftime('%Y%m%d_%H%M%S')}.pdf"
            
            c = canvas.Canvas(pdf_path, pagesize=letter)
            width, height = letter
            
            # Header
            c.setFont("Helvetica-Bold", 16)
            c.drawString(50, height-50, "Medical Consultation Report")
            
            # Patient Info
            c.setFont("Helvetica-Bold", 12)
            c.drawString(50, height-100, "Patient Information:")
            c.setFont("Helvetica", 10)
            c.drawString(50, height-120, f"Name: {patient_data['name']}")
            c.drawString(50, height-135, f"ID: {patient_data['id']}")
            c.drawString(50, height-150, f"Phone: {patient_data['phone']}")
            c.drawString(50, height-165, f"Session Date: {session_date.strftime('%Y-%m-%d %H:%M:%S')}")
            
            # Prescription
            c.setFont("Helvetica-Bold", 12)
            c.drawString(50, height-200, "Prescription:")
            c.setFont("Helvetica", 10)
            lines = prescription.split('\n')
            y_pos = height-220
            for line in lines[:10]:
                c.drawString(50, y_pos, line[:80])
                y_pos -= 15
            
            # Summary
            c.setFont("Helvetica-Bold", 12)
            c.drawString(50, y_pos-20, "Session Summary:")
            c.setFont("Helvetica", 10)
            summary_lines = summary.split('\n')
            y_pos -= 40
            for line in summary_lines[:15]:
                c.drawString(50, y_pos, line[:80])
                y_pos -= 15
            
            c.save()
            return pdf_path
        except Exception as e:
            return f"PDF creation failed: {str(e)}"

transcription_service = TranscriptionService()