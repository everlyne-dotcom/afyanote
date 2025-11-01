from fastapi import APIRouter, Form, HTTPException
from ..database import get_db_connection
import uuid
import hashlib

router = APIRouter()

@router.post("/doctors/register")
async def register_doctor(
    full_name: str = Form(...),
    email: str = Form(...),
    password: str = Form(...),
    license_number: str = Form(...),
    hospital_name: str = Form(...),
    department: str = Form(...),
    phone: str = Form(None)
):
    try:
        conn = get_db_connection()
        cursor = conn.cursor()
        
        # Hash password
        password_hash = hashlib.sha256(password.encode()).hexdigest()
        doctor_id = str(uuid.uuid4())
        
        cursor.execute("""
            INSERT INTO doctors (id, full_name, email, password_hash, license_number, 
                               hospital_name, department, phone)
            VALUES (%s, %s, %s, %s, %s, %s, %s, %s)
        """, (doctor_id, full_name, email, password_hash, license_number, 
              hospital_name, department, phone))
        
        conn.commit()
        cursor.close()
        conn.close()
        
        return {"message": "Doctor registered successfully", "doctor_id": doctor_id}
    
    except Exception as e:
        raise HTTPException(status_code=400, detail=str(e))

@router.post("/doctors/login")
async def login_doctor(
    login: str = Form(...),
    password: str = Form(...)
):
    try:
        conn = get_db_connection()
        cursor = conn.cursor(dictionary=True)
        
        password_hash = hashlib.sha256(password.encode()).hexdigest()
        
        cursor.execute("""
            SELECT id, full_name, is_verified FROM doctors 
            WHERE (email = %s OR license_number = %s) AND password_hash = %s
        """, (login, login, password_hash))
        
        doctor = cursor.fetchone()
        cursor.close()
        conn.close()
        
        if not doctor:
            raise HTTPException(status_code=401, detail="Invalid credentials")
        
        if not doctor['is_verified']:
            raise HTTPException(status_code=401, detail="Account not verified")
        
        return {
            "doctor_id": doctor['id'],
            "doctor_name": doctor['full_name']
        }
    
    except Exception as e:
        raise HTTPException(status_code=400, detail=str(e))

@router.get("/admin/pending-doctors")
async def get_pending_doctors():
    try:
        conn = get_db_connection()
        cursor = conn.cursor(dictionary=True)
        
        cursor.execute("SELECT * FROM doctors WHERE is_verified = FALSE")
        doctors = cursor.fetchall()
        
        cursor.close()
        conn.close()
        
        return doctors
    
    except Exception as e:
        raise HTTPException(status_code=400, detail=str(e))

@router.post("/admin/verify-doctor")
async def verify_doctor(
    doctor_id: str = Form(...),
    action: str = Form(...)
):
    try:
        conn = get_db_connection()
        cursor = conn.cursor()
        
        if action == "approve":
            cursor.execute("UPDATE doctors SET is_verified = TRUE WHERE id = %s", (doctor_id,))
        
        conn.commit()
        cursor.close()
        conn.close()
        
        return {"message": "Doctor verification updated"}
    
    except Exception as e:
        raise HTTPException(status_code=400, detail=str(e))