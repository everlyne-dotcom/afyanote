<!DOCTYPE html>
<html>
<head>
    <title>Doctor Registration - AfyaNote</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>🩺 Doctor Registration</h1>
        
        <div class="section">
            <h2>Create Your Account</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="full_name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Hospital/Institutional Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <input type="text" name="license_number" placeholder="Medical License Number" required>
                <input type="text" name="hospital_name" placeholder="Hospital Name" required>
                <input type="text" name="department" placeholder="Department" required>
                <input type="tel" name="phone" placeholder="Phone (Optional)">
                <input type="file" name="id_proof" accept=".pdf,.jpg,.jpeg,.png">
                <button type="submit">Register Doctor</button>
            </form>
            <p><a href="login.php">Already have an account? Login</a></p>
        </div>
    </div>

    <?php
    if ($_POST) {
        if ($_POST['password'] !== $_POST['confirm_password']) {
            echo "<script>alert('Passwords do not match');</script>";
        } else {
            $data = [
                'full_name' => $_POST['full_name'],
                'email' => $_POST['email'],
                'password' => $_POST['password'],
                'license_number' => $_POST['license_number'],
                'hospital_name' => $_POST['hospital_name'],
                'department' => $_POST['department'],
                'phone' => $_POST['phone'] ?: null
            ];
            
            $ch = curl_init('http://localhost:8000/api/doctors/register');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($response && $http_code == 200) {
                echo "<script>alert('Registration successful! Awaiting admin verification.'); window.location='login.php';</script>";
            } else {
                echo "<script>alert('Registration failed');</script>";
            }
        }
    }
    ?>
</body>
</html>