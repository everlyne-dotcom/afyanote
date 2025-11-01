<!DOCTYPE html>
<html>
<head>
    <title>Patient History - AfyaNote</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Patient History</h1>
        <div class="section">
            <a href="index.php" class="back-btn">← Back to Dashboard</a>
    
    <?php
    if (isset($_GET['patient_id'])) {
        $patient_id = $_GET['patient_id'];
        $response = file_get_contents("http://localhost:8000/api/patients/{$patient_id}/history");
        
        if ($response) {
            $data = json_decode($response, true);
            $patient = $data['patient'];
            $consultations = $data['consultations'];
            
            echo "<div class='history'>";
            echo "<h2>{$patient['name']} - Medical History</h2>";
            echo "<p>Phone: {$patient['phone']}</p>";
            echo "<p>Age: " . ($patient['age'] ?: 'N/A') . "</p>";
            
            echo "<h3>Consultation History:</h3>";
            if (empty($consultations)) {
                echo "<p>No consultations recorded yet.</p>";
            } else {
                foreach($consultations as $consultation) {
                    echo "<div class='consultation'>";
                    echo "<p><strong>Date:</strong> " . date('Y-m-d H:i:s', strtotime($consultation['created_at'])) . "</p>";
                    
                    if (!empty($consultation['speaker_transcript'])) {
                        echo "<p><strong>Conversation:</strong></p>";
                        echo "<div class='transcript'>{$consultation['speaker_transcript']}</div>";
                    }
                    
                    if (!empty($consultation['symptoms'])) {
                        echo "<p><strong>Patient Symptoms:</strong> {$consultation['symptoms']}</p>";
                    }
                    
                    if (!empty($consultation['prescription'])) {
                        echo "<p><strong>Doctor's Prescription:</strong> {$consultation['prescription']}</p>";
                    }
                    
                    if (!empty($consultation['summary'])) {
                        echo "<p><strong>Consultation Summary:</strong> {$consultation['summary']}</p>";
                    }
                    
                    echo "</div>";
                }
            }
            echo "</div>";
        } else {
            echo "<p>Patient not found</p>";
        }
    }
    ?>
        </div>
    </div>
</body>
</html>