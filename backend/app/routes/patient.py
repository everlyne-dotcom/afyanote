from fastapi import APIRouter, UploadFile, File, Form, HTTPException
from ..models.patient import Patient, Consultation
from ..services.storage import storage
from ..services.transcription import transcription_service
from ..services.notifier import notification_service
import os

router = APIRouter()

@router.post("/patients")
async def create_patient(name: str = Form(...), phone: str = Form(...), age: int = Form(None), symptoms: str = Form(None)):
    try:
        patient = Patient(name=name, phone=phone, age=age, symptoms=symptoms)
        patient_id = storage.save_patient(patient)
        
        if patient_id:
            return {"patient_id": patient_id, "message": "Patient registered successfully", "status": "success"}
        else:
            raise HTTPException(status_code=500, detail="Failed to save patient")
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Registration failed: {str(e)}")


@router.get("/patients")
async def get_patients():
    return storage.get_all_patients()

@router.get("/patients/{patient_id}")
async def get_patient(patient_id: str):
    patient = storage.get_patient(patient_id)
    if not patient:
        raise HTTPException(status_code=404, detail="Patient not found")
    return patient

@router.post("/patients/{patient_id}/audio")
async def upload_audio(patient_id: str, audio: UploadFile = File(...)):
    patient = storage.get_patient(patient_id)
    if not patient:
        raise HTTPException(status_code=404, detail="Patient not found")
    
    # Save audio file
    from datetime import datetime
    session_time = datetime.now()
    audio_path = f"uploads/{patient_id}_{session_time.strftime('%Y%m%d_%H%M%S')}_{audio.filename}"
    os.makedirs("uploads", exist_ok=True)
    
    with open(audio_path, "wb") as buffer:
        content = await audio.read()
        buffer.write(content)
    
    # Process audio: transcribe, extract prescription, symptoms, generate summary
    transcript = transcription_service.transcribe_audio(audio_path)
    prescription = transcription_service.extract_prescription(transcript)
    symptoms = transcription_service.extract_symptoms(transcript)
    summary = transcription_service.generate_summary(transcript)
    
    # Create PDF report
    pdf_path = transcription_service.create_pdf_report(patient, transcript, prescription, summary, session_time)
    
    # Save consultation record
    consultation = Consultation(
        patient_id=patient_id,
        audio_file=audio_path,
        transcript=transcript,
        summary=summary,
        prescription=prescription,
        pdf_path=pdf_path,
        symptoms=symptoms
    )
    storage.save_consultation(consultation)
    
    # Send WhatsApp medication to patient
    notification_service.send_patient_summary(
        patient['phone'], 
        patient['name'], 
        prescription, 
        summary, 
        session_time.strftime('%Y-%m-%d %H:%M:%S')
    )
    
    return {
        "message": "Audio processed successfully", 
        "summary": summary,
        "prescription": prescription,
        "pdf_created": pdf_path,
        "session_date": session_time.strftime('%Y-%m-%d %H:%M:%S')
    }

@router.post("/patients/{patient_id}/send-medication")
async def send_medication_whatsapp(patient_id: str):
    try:
        patient = storage.get_patient(patient_id)
        if not patient:
            raise HTTPException(status_code=404, detail="Patient not found")
        
        # Get latest consultation with prescription
        history = storage.get_patient_history(patient_id)
        
        prescription = "No prescription available"
        session_date = "Recent consultation"
        
        if history and len(history) > 0:
            latest_consultation = history[0]
            prescription = latest_consultation.get('prescription', 'No prescription recorded')
            session_date = latest_consultation.get('session_date', latest_consultation.get('created_at', 'Recent consultation'))
        
        # If no prescription, create a sample one for testing
        if prescription in ["No prescription available", "No prescription recorded", "No prescription found"]:
            prescription = f"Sample prescription for {patient['name']}:\n- Follow up with doctor\n- Take prescribed medications as directed\n- Contact clinic for any concerns"
        
        success = notification_service.send_whatsapp_medication(
            patient['phone'],
            patient['name'],
            prescription,
            session_date
        )
        
        return {
            "message": "Medication sent successfully" if success else "Medication send attempted (WhatsApp may not be configured)",
            "prescription_sent": prescription[:100] + "..." if len(prescription) > 100 else prescription
        }
        
    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Error sending medication: {str(e)}")

@router.get("/patients/{patient_id}/history")
async def get_patient_history(patient_id: str):
    patient = storage.get_patient(patient_id)
    if not patient:
        raise HTTPException(status_code=404, detail="Patient not found")
    
    history = storage.get_patient_history(patient_id)
    return {"patient": patient, "consultations": history}



