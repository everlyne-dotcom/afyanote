<?php
if ($_POST && $_POST['patient_id']) {
    $patient_id = $_POST['patient_id'];
    
    $ch = curl_init("http://localhost:8000/api/patients/{$patient_id}/send-medication");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response && $http_code == 200) {
        $result = json_decode($response, true);
        $message = isset($result['message']) ? $result['message'] : 'Medication sent';
        $prescription = isset($result['prescription_sent']) ? $result['prescription_sent'] : '';
        echo "<script>alert('✅ {$message}\\n\\nPrescription: {$prescription}'); window.location='index.php';</script>";
    } else {
        $error_msg = $response ? json_decode($response, true)['detail'] ?? 'Unknown error' : 'Server not responding';
        echo "<script>alert('❌ Failed to send medication: {$error_msg}'); window.location='index.php';</script>";
    }
}
?>