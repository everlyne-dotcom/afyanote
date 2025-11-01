<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard - AfyaNote</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        let mediaRecorder;
        let audioChunks = [];
        let recordedBlob;

        async function startRecording() {
            const patientId = document.getElementById('patient_select').value;
            if (!patientId) {
                alert('Please select a patient first');
                return;
            }

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                audioChunks = [];

                mediaRecorder.ondataavailable = event => {
                    audioChunks.push(event.data);
                };

                mediaRecorder.onstop = () => {
                    recordedBlob = new Blob(audioChunks, { type: 'audio/wav' });
                    const audioUrl = URL.createObjectURL(recordedBlob);
                    document.getElementById('audio_playback').src = audioUrl;
                    document.getElementById('audio_playback').style.display = 'block';
                    document.getElementById('process_audio').disabled = false;
                };

                mediaRecorder.start();
                document.getElementById('start_recording').disabled = true;
                document.getElementById('stop_recording').disabled = false;
                document.getElementById('recording_status').innerHTML = '<span style="color:red;">● Recording consultation...</span>';
            } catch (error) {
                alert('Error accessing microphone: ' + error.message);
            }
        }

        function stopRecording() {
            if (mediaRecorder && mediaRecorder.state === 'recording') {
                mediaRecorder.stop();
                mediaRecorder.stream.getTracks().forEach(track => track.stop());
                document.getElementById('start_recording').disabled = false;
                document.getElementById('stop_recording').disabled = true;
                document.getElementById('recording_status').innerHTML = '<span style="color:green;">Recording completed</span>';
            }
        }

        async function processAudio() {
            const patientId = document.getElementById('patient_select').value;
            if (!recordedBlob) {
                alert('No recording available');
                return;
            }

            const formData = new FormData();
            formData.append('audio', recordedBlob, 'consultation.wav');
            formData.append('doctor_id', '<?php echo $_SESSION['doctor_id']; ?>');

            try {
                document.getElementById('recording_status').innerHTML = 'Processing audio...';
                const response = await fetch(`http://localhost:8000/api/patients/${patientId}/consultation`, {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    const result = await response.json();
                    alert(`Consultation processed successfully!`);
                    location.reload();
                } else {
                    alert('Audio processing failed');
                }
            } catch (error) {
                alert('Error processing audio: ' + error.message);
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Welcome, Dr. <?php echo $_SESSION['doctor_name']; ?></h1>
        
        <!-- Patient Registration -->
        <div class="section">
            <h2>Patient Registration</h2>
            <form method="POST" action="register_patient.php">
                <input type="text" name="name" placeholder="Patient Name" required>
                <input type="tel" name="phone" placeholder="Phone Number" required>
                <input type="number" name="age" placeholder="Age">
                <input type="text" name="symptoms" placeholder="Initial Symptoms">
                <button type="submit">Register Patient</button>
            </form>
        </div>

        <!-- Dual Audio Consultation -->
        <div class="section">
            <h2>🎙️ New Consultation (Dual Audio)</h2>
            <select id="patient_select" required>
                <option value="">Select Patient</option>
                <?php
                $patients_data = @file_get_contents('http://localhost:8000/api/patients');
                if ($patients_data) {
                    $patients = json_decode($patients_data, true);
                    if ($patients && is_array($patients)) {
                        foreach($patients as $patient) {
                            echo "<option value='{$patient['id']}'>{$patient['name']} ({$patient['id']})</option>";
                        }
                    }
                }
                ?>
            </select>
            
            <div class="dual-audio-panel">
                <div class="audio-channel">
                    <h4>🎙️ Doctor Audio</h4>
                    <div class="waveform-placeholder">Live Waveform</div>
                </div>
                <div class="audio-channel">
                    <h4>🎙️ Patient Audio</h4>
                    <div class="waveform-placeholder">Live Waveform</div>
                </div>
            </div>
            
            <div id="recording_controls">
                <button id="start_recording" onclick="startRecording()">Start Recording</button>
                <button id="stop_recording" onclick="stopRecording()" disabled>Stop Recording</button>
                <button id="process_audio" onclick="processAudio()" disabled>Process & Transcribe</button>
            </div>
            <div id="recording_status"></div>
            <audio id="audio_playback" controls style="display:none;"></audio>
        </div>

        <!-- Patient Records -->
        <div class="section">
            <h2>Patient Records</h2>
            <form method="GET" action="patient_record.php">
                <input type="text" name="patient_id" placeholder="Enter Patient ID" required>
                <button type="submit">View Record</button>
            </form>
        </div>

        <div class="section">
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</body>
</html>