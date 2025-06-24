import os
from dotenv import load_dotenv

load_dotenv()

class NotificationService:
    def __init__(self):
        self.account_sid = os.getenv('TWILIO_ACCOUNT_SID')
        self.auth_token = os.getenv('TWILIO_AUTH_TOKEN')
        self.whatsapp_from = os.getenv('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886')
        self.client = None
        
        # Only import Twilio if credentials are available
        if self.account_sid and self.auth_token:
            try:
                from twilio.rest import Client
                self.client = Client(self.account_sid, self.auth_token)
                print("✅ Twilio WhatsApp initialized")
            except ImportError:
                print("⚠️ Twilio not installed - WhatsApp disabled")
            except Exception as e:
                print(f"⚠️ Twilio initialization failed: {e}")
        else:
            print("⚠️ Twilio credentials not configured - WhatsApp disabled")
    
    def send_whatsapp_medication(self, phone, patient_name, prescription, session_date):
        message_body = f"🏥 *Medical Prescription*\n\nHello {patient_name},\n\nYour prescription from consultation on {session_date}:\n\n💊 *MEDICATION:*\n{prescription}\n\n⚠️ Please follow the prescribed dosage and instructions.\n\nFor any questions, contact your doctor."
        
        if not self.client:
            print(f"⚠️ Twilio not configured - Message would be sent to {phone}:")
            print(f"Message: {message_body}")
            print("-" * 50)
            return True  # Return True for testing purposes
        
        try:
            # Format phone number for WhatsApp
            to_whatsapp = f"whatsapp:{phone}" if not phone.startswith('whatsapp:') else phone
            
            message = self.client.messages.create(
                body=message_body,
                from_=self.whatsapp_from,
                to=to_whatsapp
            )
            
            print(f"✅ WhatsApp sent to {phone}: {message.sid}")
            return True
            
        except Exception as e:
            print(f"❌ WhatsApp failed to {phone}: {str(e)}")
            print(f"Message that failed: {message_body}")
            return False
    
    def send_patient_summary(self, phone, patient_name, prescription, summary, session_date):
        return self.send_whatsapp_medication(phone, patient_name, prescription, session_date)

notification_service = NotificationService()