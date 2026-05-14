<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "wellcare");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(!isset($_SESSION['user_role'])) {
    header("Location: patient.php");
    exit();
}

$doctors = mysqli_query($conn, "SELECT * FROM doctors WHERE status != 'unavailable'");

if(isset($_POST['book'])) {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $type = $_POST['type'];
    $patient_id = $_SESSION['patient_db_id'];
    
    $query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, type, status) 
              VALUES ($patient_id, $doctor_id, '$date', '$time', '$type', 'pending')";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Appointment booked successfully!'); window.location.href='patient.php';</script>";
    } else {
        $error = "Failed to book appointment";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment - WellCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1a3a8f, #2d5be3);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h2 { color: #1a3a8f; margin-bottom: 24px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; color: #666; font-size: 13px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
        button { width: 100%; padding: 12px; background: #1a3a8f; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; }
        button:hover { background: #2d5be3; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #1a3a8f; text-decoration: none; }
        .error { background: #fce8e8; color: #e24b4a; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📅 Book New Appointment</h2>
        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Select Doctor</label>
                <select name="doctor_id" required>
                    <option value="">Choose Doctor</option>
                    <?php while($doc = mysqli_fetch_assoc($doctors)): ?>
                        <option value="<?php echo $doc['id']; ?>"><?php echo $doc['name']; ?> - <?php echo $doc['specialization']; ?> (PKR <?php echo $doc['fee']; ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="date" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label>Time Slot</label>
                <select name="time" required>
                    <option value="">Select Time</option>
                    <option value="09:00:00">09:00 AM</option>
                    <option value="11:00:00">11:00 AM</option>
                    <option value="14:00:00">02:00 PM</option>
                    <option value="16:00:00">04:00 PM</option>
                </select>
            </div>
            <div class="form-group">
                <label>Appointment Type</label>
                <select name="type" required>
                    <option value="COVID-19 Consultation">COVID-19 Consultation</option>
                    <option value="Follow-up">Follow-up</option>
                    <option value="Test Result Review">Test Result Review</option>
                    <option value="General Checkup">General Checkup</option>
                </select>
            </div>
            <button type="submit" name="book">Confirm Booking</button>
        </form>
        <div class="back"><a href="patient.php">← Back to Dashboard</a></div>
    </div>
</body>
</html>