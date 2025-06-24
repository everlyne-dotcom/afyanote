<?php
if ($_POST && $_POST['patient_id']) {
    $patient_id = $_POST['patient_id'];
    
    $ch = curl_init("http://localhost:8000/api/patients/{$patient_id}/notify");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    if ($response) {
        echo "<script>alert('WhatsApp notification sent!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Notification failed'); window.location='index.php';</script>";
    }
}
?>