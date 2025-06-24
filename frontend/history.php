<!DOCTYPE html>
<html>
<head>
    <title>Patient History - AfyaNote</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .history { background: #f8f9fa; padding: 15px; margin: 20px 0; }
        .consultation { border: 1px solid #ddd; margin: 10px 0; padding: 10px; }
        .back-btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Patient History</h1>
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
            foreach($consultations as $consultation) {
                echo "<div class='consultation'>";
                echo "<p><strong>Date:</strong> " . date('Y-m-d H:i:s', strtotime($consultation['created_at'])) . "</p>";
                echo "<p><strong>Summary:</strong> {$consultation['summary']}</p>";
                echo "</div>";
            }
            echo "</div>";
        } else {
            echo "<p>Patient not found</p>";
        }
    }
    ?>
</body>
</html>