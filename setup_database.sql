-- MySQL Database Setup for AfyaNote
-- Run this script to set up the database manually

CREATE DATABASE IF NOT EXISTS afyanote;
USE afyanote;

CREATE TABLE IF NOT EXISTS patients (
    id VARCHAR(8) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    age INT,
    symptoms TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS consultations (
    id VARCHAR(8) PRIMARY KEY,
    patient_id VARCHAR(8),
    audio_file VARCHAR(255),
    transcript TEXT,
    summary TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id)
);

-- Sample data for testing
INSERT INTO patients (id, name, phone, age, symptoms) VALUES 
('test123', 'John Doe', '+1234567890', 35, 'Headache and fever');

INSERT INTO consultations (id, patient_id, transcript, summary) VALUES 
('cons123', 'test123', 'Patient reports headache for 3 days', 'Mild headache, recommend rest and hydration');