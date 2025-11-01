# AfyaNote - Professional Medical Consultation System

Secure doctor-patient consultation platform with AI transcription, referral management, and WhatsApp integration.

## 🩺 Features

### **Doctor Authentication & Verification**
- Secure doctor registration with medical license verification
- Admin approval workflow for new doctors
- Session-based authentication with audit trails

### **Dual Audio Consultation**
- Separate doctor and patient audio recording
- AI-powered transcription with speaker diarization
- Real-time waveform visualization
- Automated consultation summaries and prescriptions

### **Patient Management**
- Patient registration and medical history tracking
- Consultation records with doctor attribution
- WhatsApp prescription notifications

### **Hospital Referral System**
- Inter-hospital patient referrals
- Department-specific routing
- Referral status tracking

### **Admin Dashboard**
- Doctor verification management
- Partner hospital configuration
- Referral tracking and analytics
- System monitoring and data sync status

## 🚀 Quick Setup

### 1. Database Setup
**Option A: phpMyAdmin (Recommended)**
1. Start XAMPP
2. Open `http://localhost/phpmyadmin`
3. Import `setup_database_v2.sql`

**Option B: Command Line**
```bash
mysql -u root -p < setup_database_v2.sql
```

### 2. Backend Setup
```bash
cd backend
pip install -r requirements.txt
python run.py
```

### 3. Frontend Setup
```bash
# Install XAMPP
# Copy frontend/ to htdocs/afyanote/
# Access: http://localhost/afyanote/
```

## ⚙️ Environment Variables
```env
OPENAI_API_KEY=your_openai_key
TWILIO_ACCOUNT_SID=your_twilio_sid
TWILIO_AUTH_TOKEN=your_twilio_token
TWILIO_WHATSAPP_FROM=whatsapp:+14155238886
MYSQL_HOST=localhost
MYSQL_USER=root
MYSQL_PASSWORD=
MYSQL_DATABASE=afyanote
```

## 📱 System Access

### **Doctor Portal**
- **Registration:** `http://localhost/afyanote/register_doctor.php`
- **Login:** `http://localhost/afyanote/login.php`
- **Dashboard:** `http://localhost/afyanote/dashboard.php`

### **Admin Panel**
- **Access:** `http://localhost/afyanote/admin_panel.php`
- **Features:** Doctor verification, hospital management, referral tracking

### **API Documentation**
- **Docs:** `http://localhost:8000/docs`
- **Status:** `http://localhost:8000`

## 🔄 Workflow

### **1. Doctor Onboarding**
1. Doctor registers with medical license
2. Admin verifies and approves doctor
3. Doctor can login and access system

### **2. Patient Consultation**
1. Doctor registers patient
2. Records dual audio consultation (doctor + patient)
3. AI processes and transcribes audio
4. System generates summary and prescription
5. WhatsApp notification sent to patient

### **3. Referral Process**
1. Doctor views patient history
2. Creates referral to partner hospital
3. Referral tracked through admin panel
4. Target hospital receives patient details

## 🛠️ API Endpoints

### **Authentication**
- `POST /api/doctors/register` - Doctor registration
- `POST /api/doctors/login` - Doctor login

### **Patient Management**
- `POST /api/patients` - Register patient
- `GET /api/patients` - List patients
- `GET /api/patients/{id}/history` - Patient history
- `POST /api/patients/{id}/consultation` - Upload consultation audio

### **Referrals**
- `POST /api/referrals` - Create referral
- `GET /api/admin/referrals` - List referrals

### **Admin**
- `GET /api/admin/pending-doctors` - Pending verifications
- `POST /api/admin/verify-doctor` - Approve/reject doctor

## 🔧 Technical Stack

- **Backend:** FastAPI (Python)
- **Frontend:** PHP with responsive CSS
- **Database:** MySQL
- **AI:** OpenAI Whisper (transcription)
- **Notifications:** Twilio WhatsApp API
- **Authentication:** Session-based with password hashing

## 📋 Demo Flow

1. **Admin Setup:** Access admin panel → Approve pending doctors
2. **Doctor Login:** Login with verified credentials
3. **Patient Registration:** Register new patient
4. **Consultation:** Record dual audio → AI transcription
5. **Referral:** Send patient to partner hospital
6. **Monitoring:** Track referrals and system status

## 🔒 Security Features

- Medical license verification
- Password hashing (SHA-256)
- Session management
- Admin approval workflow
- Audit trails for all medical actions
- Secure file upload handling