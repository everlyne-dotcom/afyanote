<?php
// Check if accessing admin panel
if (isset($_GET['admin'])) {
    header('Location: admin_panel.php');
    exit;
}
// Otherwise redirect to login system
header('Location: login.php');
exit;
?>
<!DOCTYPE html>
<html>
<head>
    <title>AfyaNote - Patient Consultation System</title>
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
                    const audioPlayback = document.getElementById('audio_playback');
                    audioPlayback.src = audioUrl;
                    audioPlayback.style.display = 'block';
                    document.getElementById('process_audio').disabled = false;
                };

                mediaRecorder.start();
                document.getElementById('start_recording').disabled = true;
                document.getElementById('stop_recording').disabled = false;
                document.getElementById('recording_status').innerHTML = '<span style="color:red;">● Recording in progress...</span>';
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

            try {
                document.getElementById('recording_status').innerHTML = 'Processing audio...';
                const response = await fetch(`http://localhost:8000/api/patients/${patientId}/audio`, {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    const result = await response.json();
                    alert(`Session processed successfully!\n\nSession Date: ${result.session_date}\n\nSummary: ${result.summary}\n\nPrescription: ${result.prescription}\n\nPDF Report: ${result.pdf_created ? 'Created' : 'Failed'}\n\nSummary sent to patient!`);
                    location.reload();
                } else {
                    alert('Audio processing failed');
                }
            } catch (error) {
                alert('Error processing audio: ' + error.message);
            }
        }
        
        function showLoading() {
            document.getElementById('register_btn').disabled = true;
            document.getElementById('register_btn').innerHTML = 'Registering...';
            document.getElementById('loading').style.display = 'block';
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>AfyaNote - Patient Consultation System</h1>

    <!-- Patient Registration -->
    <div class="section">
        <h2>Patient Intake Form</h2>
        <form method="POST" action="register.php" onsubmit="showLoading()">
            <input type="text" name="name" placeholder="Name" required>
            <input type="tel" name="phone" placeholder="Phone" required>
            <input type="number" name="age" placeholder="Age">
            <input type="text" name="symptoms" placeholder="Symptoms">
            <button type="submit" id="register_btn">Register Patient</button>
        </form>
        <div id="loading" class="loading" style="display:none;">⏳ Registering patient...</div>
    </div>

    <!-- Live Audio Recording -->
    <div class="section">
        <h2>Live Consultation Recording</h2>
        <select id="patient_select" required>
            <option value="">Select Patient</option>
            <?php
            try {
                $patients_data = @file_get_contents('http://localhost:8000/api/patients');
                if ($patients_data) {
                    $patients = json_decode($patients_data, true);
                    if ($patients && is_array($patients)) {
                        foreach($patients as $patient) {
                            echo "<option value='{$patient['id']}'>{$patient['name']} ({$patient['id']})</option>";
                        }
                    }
                } else {
                    echo "<option disabled>Backend not available</option>";
                }
            } catch (Exception $e) {
                echo "<option disabled>Error loading patients</option>";
            }
            ?>
        </select>
        <div id="recording_controls">
            <button id="start_recording" onclick="startRecording()">Start Recording</button>
            <button id="stop_recording" onclick="stopRecording()" disabled>Stop Recording</button>
            <button id="process_audio" onclick="processAudio()" disabled>Process Recording</button>
        </div>
        <div id="recording_status"></div>
        <audio id="audio_playback" controls style="display:none; margin-top:10px;"></audio>
    </div>

    <!-- Patient History Search -->
    <div class="section">
        <h2>Patient History Search</h2>
        <form method="GET" action="history.php">
            <input type="text" name="patient_id" placeholder="Enter Patient ID" required>
            <button type="submit">Search History</button>
        </form>
    </div>

    <!-- Patient Dashboard -->
    <div class="section">
        <h2>Patient Dashboard</h2>
        <?php
        try {
            $patients_data = @file_get_contents('http://localhost:8000/api/patients');
            if ($patients_data) {
                $patients = json_decode($patients_data, true);
                if ($patients && is_array($patients)) {
                    foreach($patients as $patient) {
                        echo "<div class='patient-card'>";
                        echo "<h3>{$patient['name']} (ID: {$patient['id']})</h3>";
                        echo "<p>Phone: {$patient['phone']}</p>";
                        echo "<p>Age: " . ($patient['age'] ?: 'N/A') . "</p>";
                        echo "<p>Symptoms: " . ($patient['symptoms'] ?: 'N/A') . "</p>";
                        echo "<p>Created: " . date('Y-m-d H:i:s', strtotime($patient['created_at'])) . "</p>";
                        echo "<form method='POST' action='send_medication.php' style='display:inline'>";
                        echo "<input type='hidden' name='patient_id' value='{$patient['id']}'>";
                        echo "<button type='submit' class='whatsapp-btn'>📱 Send Medication</button>";
                        echo "</form>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No patients found.</p>";
                }
            } else {
                echo "<p class='error'>⚠️ Backend server not available. Please start the backend server.</p>";
            }
        } catch (Exception $e) {
            echo "<p class='error'>Error loading patient data: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
    </div>
</body>
</html>