<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - AfyaNote</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>🔧 Admin Panel</h1>
        
        <!-- Pending Doctor Verifications -->
        <div class="section">
            <h2>Pending Doctor Verifications</h2>
            <?php
            $pending_doctors = @file_get_contents('http://localhost:8000/api/admin/pending-doctors');
            if ($pending_doctors) {
                $doctors = json_decode($pending_doctors, true);
                if ($doctors && is_array($doctors)) {
                    foreach($doctors as $doctor) {
                        echo "<div class='doctor-verification'>";
                        echo "<h3>{$doctor['full_name']}</h3>";
                        echo "<p><strong>Email:</strong> {$doctor['email']}</p>";
                        echo "<p><strong>License:</strong> {$doctor['license_number']}</p>";
                        echo "<p><strong>Hospital:</strong> {$doctor['hospital_name']}</p>";
                        echo "<p><strong>Department:</strong> {$doctor['department']}</p>";
                        echo "<div class='verification-actions'>";
                        echo "<form method='POST' style='display:inline'>";
                        echo "<input type='hidden' name='doctor_id' value='{$doctor['id']}'>";
                        echo "<input type='hidden' name='action' value='approve'>";
                        echo "<button type='submit' class='approve-btn'>✅ Approve</button>";
                        echo "</form>";
                        echo "<form method='POST' style='display:inline'>";
                        echo "<input type='hidden' name='doctor_id' value='{$doctor['id']}'>";
                        echo "<input type='hidden' name='action' value='reject'>";
                        echo "<button type='submit' class='reject-btn'>❌ Reject</button>";
                        echo "</form>";
                        echo "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No pending verifications.</p>";
                }
            } else {
                echo "<p class='error'>Unable to load pending doctors.</p>";
            }
            ?>
        </div>

        <!-- Referral Management -->
        <div class="section">
            <h2>Referral Management</h2>
            <?php
            $referrals = @file_get_contents('http://localhost:8000/api/admin/referrals');
            if ($referrals) {
                $referral_list = json_decode($referrals, true);
                if ($referral_list && is_array($referral_list)) {
                    foreach($referral_list as $referral) {
                        echo "<div class='referral-item'>";
                        echo "<p><strong>Patient:</strong> {$referral['patient_name']}</p>";
                        echo "<p><strong>From:</strong> Dr. {$referral['doctor_name']}</p>";
                        echo "<p><strong>To:</strong> {$referral['target_hospital']} - {$referral['target_department']}</p>";
                        echo "<p><strong>Status:</strong> {$referral['status']}</p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No referrals found.</p>";
                }
            }
            ?>
        </div>
    </div>

    <?php
    if ($_POST) {
        $data = [
            'doctor_id' => $_POST['doctor_id'],
            'action' => $_POST['action']
        ];
        
        $ch = curl_init('http://localhost:8000/api/admin/verify-doctor');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response && $http_code == 200) {
            echo "<script>alert('Doctor verification updated'); location.reload();</script>";
        } else {
            echo "<script>alert('Verification failed');</script>";
        }
    }
    ?>
</body>
</html>