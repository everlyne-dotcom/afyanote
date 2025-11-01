CREATE DATABASE IF NOT EXISTS afyanote;
USE afyanote;

-- Drop existing tables if they exist
DROP TABLE IF EXISTS verification_logs;
DROP TABLE IF EXISTS referrals;
DROP TABLE IF EXISTS consultations;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS patients;

-- Doctors table for registration and authentication
CREATE TABLE doctors (
    id VARCHAR(36) PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    license_number VARCHAR(100) UNIQUE NOT NULL,
    hospital_name VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    id_proof_path VARCHAR(500),
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Updated patients table
CREATE TABLE patients (
    id VARCHAR(36) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    age INT,
    symptoms TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Updated consultations table with doctor tracking
CREATE TABLE consultations (
    id VARCHAR(36) PRIMARY KEY,
    patient_id VARCHAR(36) NOT NULL,
    doctor_id VARCHAR(36) NOT NULL,
    doctor_transcript TEXT,
    patient_transcript TEXT,
    combined_transcript TEXT,
    summary TEXT,
    prescription TEXT,
    audio_path VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id)
);

-- Referrals table
CREATE TABLE referrals (
    id VARCHAR(36) PRIMARY KEY,
    patient_id VARCHAR(36) NOT NULL,
    referring_doctor_id VARCHAR(36) NOT NULL,
    target_hospital VARCHAR(255) NOT NULL,
    target_department VARCHAR(100) NOT NULL,
    reason TEXT NOT NULL,
    summary TEXT,
    attachments TEXT,
    status ENUM('pending', 'accepted', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (referring_doctor_id) REFERENCES doctors(id)
);

-- Admin verification logs
CREATE TABLE verification_logs (
    id VARCHAR(36) PRIMARY KEY,
    doctor_id VARCHAR(36) NOT NULL,
    admin_action ENUM('approved', 'rejected') NOT NULL,
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id)
);