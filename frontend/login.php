<!DOCTYPE html>
<html>
<head>
    <title>Doctor Login - AfyaNote</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>🩺 Doctor Login</h1>
        
        <div class="section">
            <h2>Access Your Account</h2>
            <form method="POST">
                <input type="text" name="login" placeholder="Email or License Number" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <p><a href="register_doctor.php">New doctor? Register here</a></p>
        </div>
    </div>

    <?php
    session_start();
    
    if ($_POST) {
        $data = [
            'login' => $_POST['login'],
            'password' => $_POST['password']
        ];
        
        $ch = curl_init('http://localhost:8000/api/doctors/login');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response && $http_code == 200) {
            $result = json_decode($response, true);
            $_SESSION['doctor_id'] = $result['doctor_id'];
            $_SESSION['doctor_name'] = $result['doctor_name'];
            header('Location: dashboard.php');
        } else {
            echo "<script>alert('Invalid credentials or account not verified');</script>";
        }
    }
    ?>
</body>
</html>