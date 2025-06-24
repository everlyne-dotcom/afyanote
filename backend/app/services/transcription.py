import openai
import os
from dotenv import load_dotenv
from reportlab.pdfgen import canvas
from reportlab.lib.pagesizes import letter
from datetime import datetime

load_dotenv()

class TranscriptionService:
    def __init__(self):
        openai.api_key = os.getenv('OPENAI_API_KEY')
    
    def transcribe_audio(self, audio_file_path):
        try:
            with open(audio_file_path, "rb") as audio_file:
                transcript = openai.audio.transcriptions.create(
                    model="whisper-1",
                    file=audio_file
                )
            return transcript.text
        except Exception as e:
            return f"Transcription failed: {str(e)}"
    
    def extract_prescription(self, transcript):
        try:
            response = openai.chat.completions.create(
                model="gpt-3.5-turbo",
                messages=[
                    {"role": "system", "content": "Extract only the prescription/medication details from the doctor's consultation. List medications, dosages, and instructions clearly."},
                    {"role": "user", "content": f"Extract prescription from: {transcript}"}
                ],
                max_tokens=300
            )
            return response.choices[0].message.content
        except Exception as e:
            return "No prescription found"
    
    def generate_summary(self, transcript):
        try:
            response = openai.chat.completions.create(
                model="gpt-3.5-turbo",
                messages=[
                    {"role": "system", "content": "Create a detailed medical consultation summary including: symptoms discussed, diagnosis, treatment plan, and follow-up instructions."},
                    {"role": "user", "content": f"Create consultation summary: {transcript}"}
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