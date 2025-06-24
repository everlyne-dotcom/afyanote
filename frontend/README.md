# PHP Frontend for AfyaNote

## Setup

### 1. Install XAMPP/WAMP
- Download XAMPP: https://www.apachefriends.org/
- Install and start Apache and MySQL

### 2. Copy Files
```bash
# Copy frontend folder to htdocs
cp -r frontend/ C:/xampp/htdocs/afyanote/
```

### 3. Access Application
- Open: http://localhost/afyanote/
- Backend must be running on port 8000

## Features

- **Patient Registration** - Form to register new patients
- **Audio Upload** - Doctor can upload consultation audio
- **Patient History** - Search and view patient consultation history
- **WhatsApp Notifications** - Send notifications to patients
- **Dashboard** - View all registered patients

## Files

- `index.php` - Main dashboard page
- `register.php` - Patient registration handler
- `upload.php` - Audio upload handler
- `history.php` - Patient history display
- `notify.php` - WhatsApp notification handler

## Requirements

- PHP 7.4+
- cURL extension enabled
- Backend API running on localhost:8000