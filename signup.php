<?php
require_once("config.php");

if(isset($_POST['signup'])){
    $name = $_POST['fname'];
    $email = $_POST['email'];
    $pass = md5($_POST['pass']);
    $role = $_POST['role'];
    $phone = $_POST['phone'] ?? '';
    
    // Check if email already exists
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        $error = "Email already registered!";
    } else {
        $sql = "INSERT INTO users (name, email, password, role, phone) 
                VALUES ('$name', '$email', '$pass', '$role', '$phone')";
        
        if($conn->query($sql)){
            $user_id = $conn->insert_id;
            
            // If role is patient, create patient record
            if($role == 'patient'){
                $conn->query("INSERT INTO patients (user_id) VALUES ($user_id)");
            }
            
            header("Location: login.php");
            exit();
        } else {
            $error = "Signup failed: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
     <link rel="icon" href="../frontend/images/animation virus.png">
    <title>WellCare Signup</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #1a3a8f, #2d5be3);
        }
        .form-card {
            width: 360px;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .form-card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #1a3a8f;
        }
        .input-box {
            width: 100%;
            margin-bottom: 12px;
        }
        .input-box input,
        .input-box select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
        }
        .btn {
            width: 100%;
            padding: 10px;
            border: none;
            background: #1a3a8f;
            color: #fff;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn:hover {
            background: #2d5be3;
        }
        .link {
            text-align: center;
            margin-top: 10px;
            font-size: 13px;
        }
        .link a {
            color: #1a3a8f;
            text-decoration: none;
        }
        .error {
            background: #fce8e8;
            color: #e24b4a;
            padding: 10px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>Create Account</h2>
        
        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="input-box">
                <input type="text" name="fname" placeholder="Full Name" required>
            </div>
            <div class="input-box">
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="input-box">
                <input type="tel" name="phone" placeholder="Phone Number">
            </div>
            <div class="input-box">
                <input type="password" name="pass" placeholder="Password" required>
            </div>
            <div class="input-box">
                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="patient">Patient</option>
                    <option value="hospital">Hospital Staff</option>
                </select>
            </div>
            <button type="submit" name="signup" class="btn">Sign Up</button>
            <div class="link">
                Already have an account? <a href="login.php">Login</a>
            </div>
        </form>
    </div>
</body>
</html>