#!/usr/bin/env python3
import sys
import os
sys.path.append(os.path.join(os.path.dirname(__file__), 'backend'))

try:
    print("Testing imports...")
    from backend.app.main import app
    print("✅ Main app imported successfully")
    
    from backend.app.services.notifier import notification_service
    print("✅ Notification service imported successfully")
    
    from backend.app.database import db
    print("✅ Database imported successfully")
    
    print("All imports successful!")
    
except Exception as e:
    print(f"❌ Import error: {e}")
    import traceback
    traceback.print_exc()