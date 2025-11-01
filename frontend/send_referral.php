<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header('Location: login.php');
    exit;
}

if ($_POST) {
    $data = [
        'patient_id' => $_POST['patient_id'],
        'referring_doctor_id' => $_SESSION['doctor_id'],
        'target_hospital' => $_POST['target_hospital'],
        'target_department' => $_POST['target_department'],
        'reason' => $_POST['reason'],
        'summary' => $_POST['summary'] ?: null
    ];
    
    $ch = curl_init('http://localhost:8000/api/referrals');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response && $http_code == 200) {
        echo "<script>alert('Referral sent successfully!'); window.history.back();</script>";
    } else {
        echo "<script>alert('Referral failed'); window.history.back();</script>";
    }
}
?>