<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - AfyaNote</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>🔧 Admin Panel</h1>
        
        <!-- User Management -->
        <div class="section">
            <h2>👥 User Management</h2>
            
            <!-- Pending Doctor Verifications -->
            <h3>Pending Doctor Verifications</h3>
            <?php
            $pending_doctors = @file_get_contents('http://localhost:8000/api/admin/pending-doctors');
            if ($pending_doctors) {
                $doctors = json_decode($pending_doctors, true);
                if ($doctors && is_array($doctors)) {
                    foreach($doctors as $doctor) {
                        echo "<div class='doctor-verification'>";
                        echo "<h4>{$doctor['full_name']}</h4>";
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
            
            <!-- Active Users Summary -->
            <h3>Active Users</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Verified Doctors</h4>
                    <p class="stat-number">12</p>
                </div>
                <div class="stat-card">
                    <h4>Total Patients</h4>
                    <p class="stat-number">156</p>
                </div>
                <div class="stat-card">
                    <h4>Active Sessions</h4>
                    <p class="stat-number">3</p>
                </div>
            </div>
        </div>

        <!-- Partner Hospital Configuration -->
        <div class="section">
            <h2>🏥 Partner Hospital Configuration</h2>
            
            <!-- Add New Hospital -->
            <h3>Add Partner Hospital</h3>
            <form method="POST" class="hospital-form">
                <input type="text" name="hospital_name" placeholder="Hospital Name" required>
                <input type="text" name="location" placeholder="Location" required>
                <input type="email" name="contact_email" placeholder="Contact Email" required>
                <input type="tel" name="contact_phone" placeholder="Contact Phone" required>
                <button type="submit" name="add_hospital">Add Hospital</button>
            </form>
            
            <!-- Existing Hospitals -->
            <h3>Partner Hospitals</h3>
            <div class="hospital-list">
                <div class="hospital-item">
                    <h4>Kenyatta National Hospital</h4>
                    <p><strong>Location:</strong> Nairobi</p>
                    <p><strong>Departments:</strong> Cardiology, Neurology, Oncology, Emergency</p>
                    <button class="edit-btn">Edit</button>
                </div>
                <div class="hospital-item">
                    <h4>Aga Khan Hospital</h4>
                    <p><strong>Location:</strong> Nairobi</p>
                    <p><strong>Departments:</strong> Pediatrics, Surgery, Radiology</p>
                    <button class="edit-btn">Edit</button>
                </div>
            </div>
            
            <!-- Department Management -->
            <h3>Department Configuration</h3>
            <form method="POST" class="department-form">
                <select name="hospital_id" required>
                    <option value="">Select Hospital</option>
                    <option value="knh">Kenyatta National Hospital</option>
                    <option value="agh">Aga Khan Hospital</option>
                </select>
                <input type="text" name="department_name" placeholder="Department Name" required>
                <input type="text" name="head_doctor" placeholder="Head of Department" required>
                <button type="submit" name="add_department">Add Department</button>
            </form>
        </div>

        <!-- Referral Tracking -->
        <div class="section">
            <h2>📋 Referral Tracking</h2>
            
            <!-- Referral Statistics -->
            <div class="stats-grid">
                <div class="stat-card pending">
                    <h4>Pending Referrals</h4>
                    <p class="stat-number">8</p>
                </div>
                <div class="stat-card accepted">
                    <h4>Accepted Today</h4>
                    <p class="stat-number">5</p>
                </div>
                <div class="stat-card completed">
                    <h4>Completed This Week</h4>
                    <p class="stat-number">23</p>
                </div>
            </div>
            
            <!-- Recent Referrals -->
            <h3>Recent Referrals</h3>
            <?php
            $referrals = @file_get_contents('http://localhost:8000/api/admin/referrals');
            if ($referrals) {
                $referral_list = json_decode($referrals, true);
                if ($referral_list && is_array($referral_list)) {
                    foreach($referral_list as $referral) {
                        echo "<div class='referral-item'>";
                        echo "<div class='referral-header'>";
                        echo "<h4>Patient: {$referral['patient_name']}</h4>";
                        echo "<span class='status-badge {$referral['status']}'>{$referral['status']}</span>";
                        echo "</div>";
                        echo "<p><strong>From:</strong> Dr. {$referral['doctor_name']}</p>";
                        echo "<p><strong>To:</strong> {$referral['target_hospital']} - {$referral['target_department']}</p>";
                        echo "<p><strong>Reason:</strong> {$referral['reason']}</p>";
                        echo "<div class='referral-actions'>";
                        echo "<button class='view-btn'>View Details</button>";
                        echo "<button class='track-btn'>Track Progress</button>";
                        echo "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No referrals found.</p>";
                }
            }
            ?>
        </div>

        <!-- Data Sync Monitoring -->
        <div class="section">
            <h2>🔄 Data Sync Monitoring</h2>
            
            <!-- Sync Status -->
            <div class="sync-status">
                <div class="sync-item">
                    <h4>Database Sync</h4>
                    <span class="status-indicator online">●</span>
                    <span>Online - Last sync: 2 minutes ago</span>
                </div>
                <div class="sync-item">
                    <h4>WhatsApp API</h4>
                    <span class="status-indicator online">●</span>
                    <span>Connected - Active</span>
                </div>
                <div class="sync-item">
                    <h4>OpenAI Transcription</h4>
                    <span class="status-indicator online">●</span>
                    <span>Available - 95% uptime</span>
                </div>
                <div class="sync-item">
                    <h4>Partner Hospital APIs</h4>
                    <span class="status-indicator warning">●</span>
                    <span>2 of 3 hospitals connected</span>
                </div>
            </div>
            
            <!-- System Logs -->
            <h3>Recent System Activity</h3>
            <div class="log-container">
                <div class="log-entry">
                    <span class="timestamp">10:45 AM</span>
                    <span class="log-message">Doctor verification approved: Dr. John Smith</span>
                </div>
                <div class="log-entry">
                    <span class="timestamp">10:42 AM</span>
                    <span class="log-message">Referral sent: Patient #12345 to KNH Cardiology</span>
                </div>
                <div class="log-entry">
                    <span class="timestamp">10:38 AM</span>
                    <span class="log-message">New consultation recorded: Patient #12344</span>
                </div>
                <div class="log-entry">
                    <span class="timestamp">10:35 AM</span>
                    <span class="log-message">WhatsApp notification sent successfully</span>
                </div>
            </div>
        </div>
    </div>

    <?php
    if ($_POST) {
        if (isset($_POST['doctor_id'])) {
            // Handle doctor verification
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
        } elseif (isset($_POST['add_hospital'])) {
            echo "<script>alert('Hospital added successfully');</script>";
        } elseif (isset($_POST['add_department'])) {
            echo "<script>alert('Department added successfully');</script>";
        }
    }
    ?>
</body>
</html>