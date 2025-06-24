<?php
if ($_POST) {
    $data = [
        'name' => $_POST['name'],
        'phone' => $_POST['phone'],
        'age' => $_POST['age'] ?: null,
        'symptoms' => $_POST['symptoms'] ?: null
    ];
    
    $ch = curl_init('http://localhost:8000/api/patients');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response && $http_code == 200) {
        $result = json_decode($response, true);
        if ($result && isset($result['patient_id'])) {
            echo "<script>alert('Patient Registered!\\nID: {$result['patient_id']}\\nName: {$_POST['name']}'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Registration failed - Invalid response'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Registration failed - Server error'); window.location='index.php';</script>";
    }
}
?>