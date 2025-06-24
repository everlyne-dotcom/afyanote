<?php
if ($_POST && $_FILES['audio']) {
    $patient_id = $_POST['patient_id'];
    $audio_file = $_FILES['audio'];
    
    $ch = curl_init("http://localhost:8000/api/patients/{$patient_id}/audio");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        'audio' => new CURLFile($audio_file['tmp_name'], $audio_file['type'], $audio_file['name'])
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    if ($response) {
        $result = json_decode($response, true);
        echo "<script>alert('Audio processed successfully!\\nSummary: {$result['summary']}'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Audio upload failed'); window.location='index.php';</script>";
    }
}
?>