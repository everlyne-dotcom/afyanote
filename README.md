# AfyaNote - Patient Consultation System

Minimal patient consultation system with WhatsApp notifications.

## Features

- Patient registration with unique ID
- Doctor audio upload & AI transcription  
- Patient consultation history
- WhatsApp notifications
- MySQL database storage

## Quick Setup

### 1. Database
```bash
mysql -u root -p < setup_database.sql
```

### 2. Backend
```bash
cd backend
pip install -r requirements.txt
python run.py
```

### 3. Frontend (PHP)
```bash
# Install XAMPP/WAMP
# Copy frontend/ to htdocs/afyanote/
# Access: http://localhost/afyanote/
```

## Environment Variables
```
OPENAI_API_KEY=your_openai_key
WHATSAPP_TOKEN=your_whatsapp_token
MYSQL_HOST=localhost
MYSQL_USER=root
MYSQL_PASSWORD=password
MYSQL_DATABASE=afyanote
```

## Usage

1. **Register Patient** - Web form creates unique ID
2. **Upload Audio** - Doctor records consultation
3. **View History** - Search patient ID for history
4. **Send WhatsApp** - Notify patients

## API Endpoints

- `POST /api/patients` - Register patient
- `GET /api/patients/{id}/history` - Get history
- `POST /api/patients/{id}/audio` - Upload audio
- `POST /api/patients/{id}/notify` - Send WhatsApp

## Demo Flow

1. Open http://localhost:3000
2. Register patient → Get unique ID
3. Upload doctor audio → AI transcription
4. Search patient history by ID
5. Send WhatsApp notifications