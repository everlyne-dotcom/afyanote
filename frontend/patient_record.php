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
    <title>Patient Record - AfyaNote</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Patient Medical Record</h1>
        
        <div class="section">
            <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
            
            <?php
            if (isset($_GET['patient_id'])) {
                $patient_id = $_GET['patient_id'];
                $response = @file_get_contents("http://localhost:8000/api/patients/{$patient_id}/history");
                
                if ($response) {
                    $data = json_decode($response, true);
                    $patient = $data['patient'];
                    $consultations = $data['consultations'];
                    
                    echo "<div class='patient-info'>";
                    echo "<h2>{$patient['name']} - Medical History</h2>";
                    echo "<p><strong>Phone:</strong> {$patient['phone']}</p>";
                    echo "<p><strong>Age:</strong> " . ($patient['age'] ?: 'N/A') . "</p>";
                    echo "</div>";
                    
                    // Referral Section
                    echo "<div class='referral-section'>";
                    echo "<h3>🏥 Send Referral</h3>";
                    echo "<form method='POST' action='send_referral.php'>";
                    echo "<input type='hidden' name='patient_id' value='{$patient_id}'>";
                    echo "<select name='target_hospital' required>";
                    echo "<option value=''>Select Hospital</option>";
                    echo "<option value='Kenyatta National Hospital'>Kenyatta National Hospital</option>";
                    echo "<option value='Aga Khan Hospital'>Aga Khan Hospital</option>";
                    echo "<option value='Nairobi Hospital'>Nairobi Hospital</option>";
                    echo "</select>";
                    echo "<select name='target_department' required>";
                    echo "<option value=''>Select Department</option>";
                    echo "<option value='Cardiology'>Cardiology</option>";
                    echo "<option value='Neurology'>Neurology</option>";
                    echo "<option value='Oncology'>Oncology</option>";
                    echo "<option value='Orthopedics'>Orthopedics</option>";
                    echo "</select>";
                    echo "<textarea name='reason' placeholder='Reason for Referral' required></textarea>";
                    echo "<textarea name='summary' placeholder='Patient Summary & Tests'></textarea>";
                    echo "<button type='submit'>Send Referral</button>";
                    echo "</form>";
                    echo "</div>";
                    
                    echo "<h3>📋 Consultation History</h3>";
                    if (empty($consultations)) {
                        echo "<p>No consultations recorded yet.</p>";
                    } else {
                        foreach($consultations as $consultation) {
                            echo "<div class='consultation'>";
                            echo "<p><strong>Date:</strong> " . date('Y-m-d H:i:s', strtotime($consultation['created_at'])) . "</p>";
                            
                            if (!empty($consultation['doctor_transcript'])) {
                                echo "<p><strong>Doctor Notes:</strong></p>";
                                echo "<div class='transcript doctor-transcript'>{$consultation['doctor_transcript']}</div>";
                            }
                            
                            if (!empty($consultation['patient_transcript'])) {
                                echo "<p><strong>Patient Voice:</strong></p>";
                                echo "<div class='transcript patient-transcript'>{$consultation['patient_transcript']}</div>";
                            }
                            
                            if (!empty($consultation['summary'])) {
                                echo "<p><strong>Summary:</strong> {$consultation['summary']}</p>";
                            }
                            
                            if (!empty($consultation['prescription'])) {
                                echo "<p><strong>Prescription:</strong> {$consultation['prescription']}</p>";
                            }
                            
                            echo "</div>";
                        }
                    }
                } else {
                    echo "<p class='error'>Patient not found</p>";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>