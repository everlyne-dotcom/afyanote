<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header('Location: login.php');
    exit;
}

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
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response && $http_code == 200) {
        $result = json_decode($response, true);
        echo "<script>alert('Patient Registered! ID: {$result['patient_id']}'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Registration failed'); window.location='dashboard.php';</script>";
    }
}
?>