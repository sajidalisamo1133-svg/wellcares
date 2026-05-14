<?php
session_start();
require_once("config.php");

// Redirect if already logged in
if(isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    if($user['role'] == 'admin'){
        header("Location: ../backend/admin.php");
    } elseif($user['role'] == 'hospital'){
        header("Location: ../backend/user.php");
    } else {
        header("Location: ../backend/patient.php");
    }
    exit();
}

$error = '';

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = md5($_POST['password']);
    
    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass' AND status='active'");
    
    if($res && $res->num_rows > 0){
        $user = $res->fetch_assoc();
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        
        // Get patient id if role is patient
        if($user['role'] == 'patient'){
            $pat_res = $conn->query("SELECT id, patient_id FROM patients WHERE user_id = ".$user['id']);
            if($pat_res && $pat_res->num_rows > 0){
                $pat_data = $pat_res->fetch_assoc();
                $_SESSION['patient_db_id'] = $pat_data['id'];
                $_SESSION['patient_id'] = $pat_data['patient_id'];
            }
        }
        
        if($user['role'] == 'admin'){
            header("Location: ../backend/admin.php");
        } elseif($user['role'] == 'hospital'){
            header("Location: ../backend/user.php");
        } else {
            header("Location: ../backend/patient.php");
        }
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" href="../frontend/images/animation virus.png">
       <link
  href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css"
  rel="stylesheet"
/>
    <title>WellCare Login</title>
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
        .login-box {
            width: 380px;
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #1a3a8f;
            font-size: 28px;
        }
        .input-box {
            margin-bottom: 15px;
        }
        .input-box input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: all 0.3s;
        }
        .input-box input:focus {
            border-color: #2d5be3;
            box-shadow: 0 0 5px rgba(45,91,227,0.3);
        }
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            background: #1a3a8f;
            color: #fff;
            font-weight: bold;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #2d5be3;
            transform: translateY(-1px);
        }
        .link {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
        }
        .link a {
            color: #1a3a8f;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
        .error {
            background: #fce8e8;
            color: #e24b4a;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
        }
        .demo-info {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
        .demo-info p {
            margin: 5px 0;
        }
        .demo-info strong {
            color: #1a3a8f;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>WellCare Login</h2>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="input-box">
                <input type="email" name="email" placeholder="Email Address" required autofocus>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="login" class="btn">Login <i class="ri-logout-box-r-line"></i></button>
            <p class="link">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </p>
        </form>
    </div>
</body>
</html>