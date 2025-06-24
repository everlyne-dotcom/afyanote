# Demo Instructions

## Setup (5 minutes)

1. **Install Backend Dependencies**
   ```bash
   cd backend
   pip install -r requirements.txt
   ```

2. **Set OpenAI API Key**
   Edit `backend/app/.env` and add your OpenAI API key

3. **Start Backend**
   ```bash
   python run.py
   ```

4. **Install Frontend Dependencies**
   ```bash
   cd frondend
   npm install
   ```

5. **Start Frontend**
   ```bash
   npm start
   ```

## Demo Flow (3 minutes)

1. **Patient Registration**
   - Open http://localhost:3000
   - Fill form: Name, Phone, Age, Symptoms
   - Click "Register Patient"
   - Note the unique patient ID generated

2. **Doctor Audio Upload**
   - Select patient from dropdown
   - Upload any audio file (MP3, WAV, etc.)
   - System transcribes and generates summary
   - Summary appears in dashboard

3. **Notifications & Integration**
   - Click "Send Notification" button
   - Check console for WhatsApp notification log
   - Make.com webhook is automatically triggered

## Key Features Demonstrated

✅ Unique patient ID generation  
✅ Patient data storage  
✅ Audio transcription (Whisper)  
✅ AI-generated consultation summaries (GPT)  
✅ Real-time dashboard updates  
✅ Notification system integration  
✅ Make.com webhook triggers  

## Production Notes

- Replace in-memory storage with Google Sheets/Supabase
- Implement actual WhatsApp Business API
- Add authentication and security
- Deploy to cloud platform