# 🩺 AfyaNote

**AfyaNote** is a digital health records system designed to capture, transcribe, and securely store doctor-patient conversations. Built with accessibility and healthcare continuity in mind, AfyaNote ensures that no patient’s treatment is delayed due to missing paperwork—especially in referral scenarios like those observed in public hospitals.

## 🌍 Problem Statement

In many hospitals across Kenya and other developing regions, patients referred to other facilities often carry physical documents such as:
- MRI and X-ray scans
- NHIF approval slips
- Medical prescriptions and treatment histories

Loss or misplacement of any of these documents can lead to delayed or denied care. **AfyaNote** solves this by digitizing consultations and preserving essential medical records.

---

## ✅ Key Features

- 🎙️ **Voice Recording**: Record doctor-patient consultations offline or online.
- 🧠 **AI-Powered Transcription**: Convert speech to text in real-time or post-consultation.
- 🗂️ **Digital Medical Records**: Store diagnoses, prescriptions, and notes in a structured format.
- 🔐 **Secure Storage**: End-to-end encrypted storage of patient files.
- 🔎 **Search & Retrieval**: Quickly find past consultations or prescriptions.
- 🏥 **Referral Ready**: Easy export/share of key records to other hospitals.

---

## 🧑‍💻 Tech Stack

| Component         | Technology                        |
|------------------|------------------------------------|
| Frontend         | TBD (Web / Desktop UI)             |
| Backend          | Python (Flask / FastAPI)           |
| Voice Handling   | PyDub, SpeechRecognition, Whisper  |
| Database         | SQLite / PostgreSQL                |
| File Storage     | Local or AWS S3 (configurable)     |
| Security         | JWT Auth, AES Encryption           |

---

## 🏁 Getting Started

### 🔧 Installation

```bash
git clone https://github.com/<your-username>/afyanote.git
cd afyanote/backend

# Create virtual environment
python -m venv venv
source venv/bin/activate  # Windows: venv\Scripts\activate

# Install dependencies
pip install -r requirements.txt

# Run the backend
uvicorn main:app --reload
