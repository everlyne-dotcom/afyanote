import React, { useState, useEffect } from 'react';
import axios from 'axios';

const API_BASE = 'http://localhost:8000/api';

function App() {
  const [patients, setPatients] = useState([]);
  const [formData, setFormData] = useState({ name: '', phone: '', age: '', symptoms: '' });
  const [audioFile, setAudioFile] = useState(null);
  const [selectedPatient, setSelectedPatient] = useState('');
  const [patientHistory, setPatientHistory] = useState(null);
  const [searchId, setSearchId] = useState('');

  useEffect(() => {
    fetchPatients();
  }, []);

  const fetchPatients = async () => {
    try {
      const response = await axios.get(`${API_BASE}/patients`);
      setPatients(response.data);
    } catch (error) {
      console.error('Error fetching patients:', error);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    const form = new FormData();
    Object.keys(formData).forEach(key => {
      if (formData[key]) form.append(key, formData[key]);
    });

    try {
      await axios.post(`${API_BASE}/patients`, form);
      setFormData({ name: '', phone: '', age: '', symptoms: '' });
      fetchPatients();
    } catch (error) {
      console.error('Error creating patient:', error);
    }
  };

  const handleAudioUpload = async () => {
    if (!audioFile || !selectedPatient) return;
    
    const form = new FormData();
    form.append('audio', audioFile);

    try {
      await axios.post(`${API_BASE}/patients/${selectedPatient}/audio`, form);
      fetchPatients();
      setAudioFile(null);
    } catch (error) {
      console.error('Error uploading audio:', error);
    }
  };

  const sendNotification = async (patientId) => {
    try {
      await axios.post(`${API_BASE}/patients/${patientId}/notify`);
      alert('WhatsApp sent!');
    } catch (error) {
      console.error('Error sending WhatsApp:', error);
    }
  };

  const searchPatientHistory = async () => {
    if (!searchId) return;
    try {
      const response = await axios.get(`${API_BASE}/patients/${searchId}/history`);
      setPatientHistory(response.data);
    } catch (error) {
      console.error('Error fetching patient history:', error);
      alert('Patient not found');
    }
  };



  return (
    <div style={{ padding: '20px', fontFamily: 'Arial' }}>
      <h1>AfyaNote - Patient Consultation System</h1>
      
      <div style={{ marginBottom: '30px', border: '1px solid #ccc', padding: '20px' }}>
        <h2>Patient Intake Form</h2>
        <form onSubmit={handleSubmit}>
          <input
            type="text"
            placeholder="Name"
            value={formData.name}
            onChange={(e) => setFormData({...formData, name: e.target.value})}
            required
            style={{ margin: '5px', padding: '8px', width: '200px' }}
          />
          <input
            type="tel"
            placeholder="Phone"
            value={formData.phone}
            onChange={(e) => setFormData({...formData, phone: e.target.value})}
            required
            style={{ margin: '5px', padding: '8px', width: '200px' }}
          />
          <input
            type="number"
            placeholder="Age"
            value={formData.age}
            onChange={(e) => setFormData({...formData, age: e.target.value})}
            style={{ margin: '5px', padding: '8px', width: '200px' }}
          />
          <input
            type="text"
            placeholder="Symptoms"
            value={formData.symptoms}
            onChange={(e) => setFormData({...formData, symptoms: e.target.value})}
            style={{ margin: '5px', padding: '8px', width: '200px' }}
          />
          <button type="submit" style={{ margin: '5px', padding: '8px 16px' }}>Register Patient</button>
        </form>
      </div>

      <div style={{ marginBottom: '30px', border: '1px solid #ccc', padding: '20px' }}>
        <h2>Doctor Audio Upload</h2>
        <select
          value={selectedPatient}
          onChange={(e) => setSelectedPatient(e.target.value)}
          style={{ margin: '5px', padding: '8px', width: '200px' }}
        >
          <option value="">Select Patient</option>
          {patients.map(patient => (
            <option key={patient.id} value={patient.id}>{patient.name} ({patient.id})</option>
          ))}
        </select>
        <input
          type="file"
          accept="audio/*"
          onChange={(e) => setAudioFile(e.target.files[0])}
          style={{ margin: '5px' }}
        />
        <button onClick={handleAudioUpload} style={{ margin: '5px', padding: '8px 16px' }}>Upload & Process Audio</button>
      </div>

      <div style={{ marginBottom: '30px', border: '1px solid #ccc', padding: '20px' }}>
        <h2>Patient History Search</h2>
        <input
          type="text"
          placeholder="Enter Patient ID"
          value={searchId}
          onChange={(e) => setSearchId(e.target.value)}
          style={{ margin: '5px', padding: '8px', width: '200px' }}
        />
        <button onClick={searchPatientHistory} style={{ margin: '5px', padding: '8px 16px' }}>Search History</button>
        
        {patientHistory && (
          <div style={{ marginTop: '20px', backgroundColor: '#f8f9fa', padding: '15px' }}>
            <h3>{patientHistory.patient.name} - Medical History</h3>
            <p>Phone: {patientHistory.patient.phone}</p>
            <p>Age: {patientHistory.patient.age || 'N/A'}</p>
            
            <h4>Consultation History:</h4>
            {patientHistory.consultations.map(consultation => (
              <div key={consultation.id} style={{ border: '1px solid #ddd', margin: '10px 0', padding: '10px' }}>
                <p><strong>Date:</strong> {new Date(consultation.created_at).toLocaleString()}</p>
                <p><strong>Summary:</strong> {consultation.summary}</p>
              </div>
            ))}
          </div>
        )}
      </div>

      <div style={{ border: '1px solid #ccc', padding: '20px' }}>
        <h2>Patient Dashboard</h2>
        {patients.map(patient => (
          <div key={patient.id} style={{ border: '1px solid #eee', margin: '10px 0', padding: '15px' }}>
            <h3>{patient.name} (ID: {patient.id})</h3>
            <p>Phone: {patient.phone}</p>
            <p>Age: {patient.age || 'N/A'}</p>
            <p>Symptoms: {patient.symptoms || 'N/A'}</p>
            <p>Created: {new Date(patient.created_at).toLocaleString()}</p>
            {patient.consultation_summary && (
              <div style={{ backgroundColor: '#f0f8ff', padding: '10px', margin: '10px 0' }}>
                <strong>Consultation Summary:</strong>
                <p>{patient.consultation_summary}</p>
              </div>
            )}
            <button 
              onClick={() => sendNotification(patient.id)}
              style={{ padding: '5px 10px', backgroundColor: '#007bff', color: 'white', border: 'none' }}
            >
              Send WhatsApp
            </button>
          </div>
        ))}
      </div>
    </div>
  );
}

export default App;