 <?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "wellcare");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle logout
if(isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}

// Check if user is logged in from login page
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'hospital') {
    header("Location: ../login.php");
    exit();
}

// Get current logged in user info
$current_user_name = $_SESSION['user_name'];
$current_user_email = $_SESSION['user_email'];
$current_user_id = $_SESSION['user_id'];
$current_user_phone = $_SESSION['user_phone'] ?? '';

// Get user avatar initial
$user_initial = strtoupper(substr($current_user_name, 0, 2));

// Get hospital data
$hospital_result = mysqli_query($conn, "SELECT * FROM users WHERE id = $current_user_id");
$hospital_data = mysqli_fetch_assoc($hospital_result);

// Get all appointments
$appointments = mysqli_query($conn, "
    SELECT a.*, 
           u.name as patient_name, 
           u.email as patient_email,
           u.phone as patient_phone,
           d.name as doctor_name,
           d.specialization
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.id 
    JOIN users u ON p.user_id = u.id 
    JOIN doctors d ON a.doctor_id = d.id 
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");

// Count statistics
$total_appointments = mysqli_num_rows($appointments);
$upcoming_appointments = mysqli_num_rows(mysqli_query($conn, "
    SELECT id FROM appointments WHERE appointment_date >= CURDATE() AND status != 'cancelled'
"));
$reports_ready = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM lab_reports WHERE status = 'ready'"));
$pending_payments = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COALESCE(SUM(amount),0) as total, COUNT(*) as count 
    FROM payments WHERE status = 'pending'
"));

// Get notifications
$notifications = mysqli_query($conn, "
    SELECT * FROM notifications 
    WHERE user_id = $current_user_id OR user_id = 0 
    ORDER BY created_at DESC LIMIT 5
");

// Get doctors for booking
$doctors = mysqli_query($conn, "SELECT * FROM doctors WHERE status != 'unavailable'");

// Handle AJAX requests
if(isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    // Update Profile
    if($_POST['action'] == 'update_profile') {
        $name = $conn->real_escape_string($_POST['name']);
        $phone = $conn->real_escape_string($_POST['phone']);
        
        $query = "UPDATE users SET name='$name', phone='$phone' WHERE id=$current_user_id";
        if(mysqli_query($conn, $query)) {
            $_SESSION['user_name'] = $name;
            $_SESSION['user_phone'] = $phone;
            echo json_encode(['success' => true, 'message' => 'Profile updated successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update profile']);
        }
        exit;
    }
    
    // Book Appointment
    if($_POST['action'] == 'book_appointment') {
        $doctor_id = (int)$_POST['doctor_id'];
        $patient_name = $conn->real_escape_string($_POST['patient_name']);
        $patient_email = $conn->real_escape_string($_POST['patient_email']);
        $patient_phone = $conn->real_escape_string($_POST['patient_phone']);
        $date = $conn->real_escape_string($_POST['date']);
        $time = $conn->real_escape_string($_POST['time']);
        $type = $conn->real_escape_string($_POST['type']);
        
        // Check if patient exists
        $check_patient = mysqli_query($conn, "SELECT id FROM users WHERE email='$patient_email' AND role='patient'");
        if(mysqli_num_rows($check_patient) > 0) {
            $patient_user = mysqli_fetch_assoc($check_patient);
            $user_id = $patient_user['id'];
            $patient_db = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM patients WHERE user_id=$user_id"));
            $patient_id = $patient_db['id'];
        } else {
            // Create new patient
            $password = md5('123456');
            mysqli_query($conn, "INSERT INTO users (name, email, password, role, phone, status) 
                                 VALUES ('$patient_name', '$patient_email', '$password', 'patient', '$patient_phone', 'active')");
            $user_id = $conn->insert_id;
            $patient_code = 'PAT-' . str_pad($user_id, 5, '0', STR_PAD_LEFT);
            mysqli_query($conn, "INSERT INTO patients (user_id, patient_id) VALUES ($user_id, '$patient_code')");
            $patient_id = $conn->insert_id;
        }
        
        $query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, type, status) 
                  VALUES ($patient_id, $doctor_id, '$date', '$time', '$type', 'pending')";
        
        if(mysqli_query($conn, $query)) {
            echo json_encode(['success' => true, 'message' => 'Appointment booked successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed: ' . mysqli_error($conn)]);
        }
        exit;
    }
    
    // Pay Now
    if($_POST['action'] == 'pay_now') {
        echo json_encode(['success' => true, 'message' => 'Payment gateway coming soon!']);
        exit;
    }
    
    // Download Report
    if($_POST['action'] == 'download_report') {
        echo json_encode(['success' => true, 'message' => 'Downloading report...']);
        exit;
    }
    
    // Mark Notification Read
    if($_POST['action'] == 'mark_read') {
        $notif_id = (int)$_POST['notif_id'];
        mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE id=$notif_id");
        echo json_encode(['success' => true]);
        exit;
    }
}

// Helper function for time elapsed
function time_elapsed_string($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    
    if($diff->y > 0) return $diff->y . ' years ago';
    if($diff->m > 0) return $diff->m . ' months ago';
    if($diff->d > 0) return $diff->d . ' days ago';
    if($diff->h > 0) return $diff->h . ' hours ago';
    if($diff->i > 0) return $diff->i . ' minutes ago';
    return 'Just now';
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
    <title>WellCare - Hospital Panel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #1a3a8f;
            --primary-light: #2d5be3;
            --accent: #00c6ff;
            --danger: #e24b4a;
            --success: #1D9E75;
            --warning: #EF9F27;
            --bg: #f0f4ff;
            --card: #ffffff;
            --text: #1a1a2e;
            --muted: #6b7280;
            --border: rgba(26,58,143,0.15);
        }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); }
        .dash-root { background: var(--bg); min-height: 100vh; padding: 0; }
        .topbar { background: linear-gradient(135deg, #0d1f5c 0%, #1a3a8f 60%, #2d5be3 100%); padding: 0 20px; display: flex; align-items: center; justify-content: space-between; height: 54px; }
        .topbar-logo { color: #fff; font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
        .topbar-logo span { color: var(--accent); }
        .topbar-user { display: flex; align-items: center; gap: 10px; color: #fff; font-size: 13px; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; color: #0d1f5c; }
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            margin-left: 10px;
            transition: all 0.2s;
        }
        .logout-btn:hover { background: rgba(255,255,255,0.35); }
        .content { padding: 20px; max-width: 1400px; margin: 0 auto; }
        .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: var(--card); border-radius: 12px; padding: 16px; border: 1px solid var(--border); transition: all 0.2s; cursor: pointer; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .stat-card .label { font-size: 11px; color: var(--muted); text-transform: uppercase; margin-bottom: 6px; }
        .stat-card .value { font-size: 28px; font-weight: 700; color: var(--primary); }
        .stat-card .sub { font-size: 11px; color: var(--muted); margin-top: 4px; }
        .stat-card.blue { border-left: 3px solid var(--primary-light); }
        .stat-card.green { border-left: 3px solid var(--success); }
        .stat-card.red { border-left: 3px solid var(--danger); }
        .stat-card.amber { border-left: 3px solid var(--warning); }
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }
        .card { background: var(--card); border-radius: 12px; padding: 18px; border: 1px solid var(--border); }
        .card-title { font-size: 14px; font-weight: 600; color: var(--primary); margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid var(--accent); padding-bottom: 8px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-success { background: #e8f8f3; color: #0F6E56; }
        .badge-danger { background: #fce8e8; color: #A32D2D; }
        .badge-warning { background: #fef3e2; color: #854F0B; }
        .badge-info { background: #e6f1fb; color: #185FA5; }
        .appt-row { display: flex; align-items: center; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); }
        .appt-row:last-child { border-bottom: none; }
        .appt-doc { font-weight: 500; color: var(--text); }
        .appt-date { color: var(--muted); font-size: 11px; margin-top: 3px; }
        .btn { padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-light); }
        .btn-outline { background: transparent; color: var(--primary); border: 1.5px solid var(--primary); }
        .btn-outline:hover { background: #e8eeff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-sm { padding: 4px 10px; font-size: 11px; }
        .form-row { margin-bottom: 12px; }
        .form-row label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 4px; }
        .form-row input, .form-row select { width: 100%; padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; background: var(--bg); }
        .notif { display: flex; gap: 10px; padding: 10px 0; border-bottom: 1px solid var(--border); align-items: flex-start; cursor: pointer; }
        .notif:hover { background: rgba(0,0,0,0.02); }
        .notif-dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }
        .notif-text { font-size: 13px; color: var(--text); }
        .notif-time { font-size: 11px; color: var(--muted); margin-top: 2px; }
        .section-header { font-size: 20px; font-weight: 700; color: var(--primary); margin-bottom: 20px; border-bottom: 2px solid var(--accent); display: inline-block; padding-bottom: 6px; }
        .user-info-row { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
        .big-avatar { width: 54px; height: 54px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 20px; color: #fff; }
        .action-btns { display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap; }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 24px;
            width: 90%;
            max-width: 500px;
        }
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--success);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            display: none;
            z-index: 1100;
            font-size: 13px;
        }
        .footer-bottom {
  text-align: center;
  padding: 20px;
  margin-top: 40px;
  border-top: 1px solid rgba(255,255,255,0.2);
  font-size: 14px;
  
  color: var(--muted);
}
        @media (max-width: 768px) { .grid2 { grid-template-columns: 1fr; } .stats-row { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
<div class="dash-root">
    <div class="topbar">
        <div class="topbar-logo">🏥 <span>WellCare</span> Hospital Portal</div>
        <div class="topbar-user">
            <div class="avatar"><?php echo $user_initial; ?></div>
            <span><?php echo htmlspecialchars($current_user_name); ?></span>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?')"><i class="ri-logout-box-line"></i> Logout</a>
        </div>
    </div>

    <div class="content">
        <div class="section-header">Hospital Dashboard</div>
        
        <!-- Stats Cards -->
        <div class="stats-row">
            <div class="stat-card blue">
                <div class="label">Appointments</div>
                <div class="value"><?php echo $total_appointments; ?></div>
                <div class="sub"><?php echo $upcoming_appointments; ?> upcoming</div>
            </div>
            <div class="stat-card green">
                <div class="label">Reports Ready</div>
                <div class="value"><?php echo $reports_ready; ?></div>
                <div class="sub">PDF available</div>
            </div>
            <div class="stat-card amber">
                <div class="label">Payments Due</div>
                <div class="value">PKR <?php echo number_format($pending_payments['total'], 0); ?></div>
                <div class="sub"><?php echo $pending_payments['count']; ?> pending</div>
            </div>
            <div class="stat-card red">
                <div class="label">Notifications</div>
                <div class="value"><?php echo mysqli_num_rows($notifications); ?></div>
                <div class="sub">Unread</div>
            </div>
        </div>

        <div class="grid2">
            <!-- My Profile Card -->
            <div class="card">
                <div class="card-title">My Profile <button class="btn btn-outline btn-sm" onclick="enableEditProfile()">Edit</button></div>
                <div class="user-info-row">
                    <div class="big-avatar"><?php echo strtoupper(substr($current_user_name, 0, 2)); ?></div>
                    <div>
                        <div style="font-weight:700;font-size:15px;color:var(--text)"><?php echo htmlspecialchars($current_user_name); ?></div>
                        <div style="font-size:12px;color:var(--muted)"><?php echo htmlspecialchars($current_user_email); ?></div>
                        <div style="font-size:12px;color:var(--muted)"><?php echo htmlspecialchars($current_user_phone ?: '+92 300 0000000'); ?></div>
                    </div>
                </div>
                <form id="profileForm">
                    <div class="form-row"><label>Full Name</label><input type="text" name="name" id="profile_name" value="<?php echo htmlspecialchars($current_user_name); ?>" disabled></div>
                    <div class="form-row"><label>Email</label><input type="email" value="<?php echo htmlspecialchars($current_user_email); ?>" disabled style="background:#f0f0f0"></div>
                    <div class="form-row"><label>Phone</label><input type="text" name="phone" id="profile_phone" value="<?php echo htmlspecialchars($current_user_phone ?: '+92 300 0000000'); ?>" disabled></div>
                    <div class="action-btns" id="profileActions" style="display:none">
                        <button type="button" class="btn btn-outline btn-sm" onclick="cancelEditProfile()">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                    </div>
                </form>
            </div>

            <!-- Book Appointment Card -->
            <div class="card">
                <div class="card-title">Book Appointment</div>
                <form id="bookingForm">
                    <div class="form-row"><label>Patient Name</label><input type="text" name="patient_name" id="patient_name" required></div>
                    <div class="form-row"><label>Patient Email</label><input type="email" name="patient_email" id="patient_email" required></div>
                    <div class="form-row"><label>Patient Phone</label><input type="text" name="patient_phone" id="patient_phone"></div>
                    <div class="form-row">
                        <label>Select Doctor</label>
                        <select name="doctor_id" id="doctor_id" required>
                            <option value="">Choose Doctor</option>
                            <?php while($doc = mysqli_fetch_assoc($doctors)): ?>
                                <option value="<?php echo $doc['id']; ?>"><?php echo $doc['name']; ?> – <?php echo $doc['specialization']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-row"><label>Date</label><input type="date" name="date" id="appointment_date" min="<?php echo date('Y-m-d'); ?>" required></div>
                    <div class="form-row">
                        <label>Time Slot</label>
                        <select name="time" id="appointment_time" required>
                            <option value="">Select Time</option>
                            <option value="09:00:00">09:00 AM</option>
                            <option value="11:00:00">11:00 AM</option>
                            <option value="14:00:00">02:00 PM</option>
                            <option value="16:00:00">04:00 PM</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <label>Appointment Type</label>
                        <select name="type" id="appointment_type" required>
                            <option value="COVID-19 Consultation">COVID-19 Consultation</option>
                            <option value="Follow-up">Follow-up</option>
                            <option value="Test Result Review">Test Result Review</option>
                        </select>
                    </div>
                    <div class="action-btns"><button type="submit" class="btn btn-primary">Confirm Booking</button></div>
                </form>
            </div>
        </div>

        <div class="grid2">
            <!-- Appointment History Card -->
            <div class="card">
                <div class="card-title">Appointment History</div>
                <?php if(mysqli_num_rows($appointments) > 0): ?>
                    <?php while($appt = mysqli_fetch_assoc($appointments)): ?>
                    <div class="appt-row">
                        <div>
                            <div class="appt-doc">Dr. <?php echo $appt['doctor_name']; ?></div>
                            <div class="appt-date"><?php echo date('d M Y', strtotime($appt['appointment_date'])); ?> – <?php echo date('h:i A', strtotime($appt['appointment_time'])); ?></div>
                            <div class="appt-date" style="font-size:10px">Patient: <?php echo $appt['patient_name']; ?></div>
                        </div>
                        <span class="badge badge-<?php echo $appt['status'] == 'completed' ? 'success' : ($appt['status'] == 'upcoming' ? 'info' : 'warning'); ?>">
                            <?php echo ucfirst($appt['status']); ?>
                        </span>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align:center;padding:20px;color:var(--muted)">No appointments found</div>
                <?php endif; ?>
            </div>

            <!-- Notifications Card -->
            <div class="card">
                <div class="card-title">Notifications</div>
                <?php 
                mysqli_data_seek($notifications, 0);
                if(mysqli_num_rows($notifications) > 0): ?>
                    <?php while($notif = mysqli_fetch_assoc($notifications)): ?>
                    <div class="notif" onclick="markRead(<?php echo $notif['id']; ?>)">
                        <div class="notif-dot" style="background:<?php echo $notif['is_read'] ? 'var(--muted)' : 'var(--success)'; ?>"></div>
                        <div>
                            <div class="notif-text"><?php echo $notif['message']; ?></div>
                            <div class="notif-time"><?php echo time_elapsed_string($notif['created_at']); ?></div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align:center;padding:20px;color:var(--muted)">No notifications</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid2">
            <!-- Payments Card -->
            <div class="card">
                <div class="card-title">Payments</div>
                <div class="appt-row">
                    <div><div class="appt-doc">Consultation – Dr. Sara Ahmed</div><div class="appt-date">15 Apr 2026</div></div>
                    <span class="badge badge-success">PKR 2,000 Paid</span>
                </div>
                <div class="appt-row">
                    <div><div class="appt-doc">Consultation – Dr. Bilal Raza</div><div class="appt-date">Pending</div></div>
                    <span class="badge badge-warning">PKR 2,500 Due</span>
                </div>
                <div class="action-btns"><button class="btn btn-primary" onclick="payNow()">Pay Now</button></div>
            </div>
            
            <!-- My Reports Card -->
            <div class="card">
                <div class="card-title">My Reports</div>
                <div class="appt-row">
                    <div><div class="appt-doc">COVID-19 PCR Report</div><div class="appt-date">15 Apr 2026</div></div>
                    <button class="btn btn-outline btn-sm" onclick="downloadReport(1)">📄 PDF</button>
                </div>
                <div class="appt-row">
                    <div><div class="appt-doc">Blood Panel Report</div><div class="appt-date">02 Mar 2026</div></div>
                    <button class="btn btn-outline btn-sm" onclick="downloadReport(2)">📄 PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="toast" class="toast"></div>
<footer>
    <div class="footer-bottom">
    <p>© 2026 Wellcare Center. All Rights Reserved.</p>
  </div>
</footer>
<script>
function showToast(message, isError = false) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.style.backgroundColor = isError ? 'var(--danger)' : 'var(--success)';
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 3000);
}

// Profile Edit Functions
function enableEditProfile() {
    document.getElementById('profile_name').disabled = false;
    document.getElementById('profile_phone').disabled = false;
    document.getElementById('profileActions').style.display = 'flex';
}

function cancelEditProfile() {
    document.getElementById('profile_name').disabled = true;
    document.getElementById('profile_phone').disabled = true;
    document.getElementById('profileActions').style.display = 'none';
    location.reload();
}

// Update Profile
document.getElementById('profileForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append('action', 'update_profile');
    formData.append('name', document.getElementById('profile_name').value);
    formData.append('phone', document.getElementById('profile_phone').value);
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData
    });
    const result = await response.json();
    showToast(result.message);
    if(result.success) setTimeout(() => location.reload(), 1500);
});

// Book Appointment
document.getElementById('bookingForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append('action', 'book_appointment');
    formData.append('patient_name', document.getElementById('patient_name').value);
    formData.append('patient_email', document.getElementById('patient_email').value);
    formData.append('patient_phone', document.getElementById('patient_phone').value);
    formData.append('doctor_id', document.getElementById('doctor_id').value);
    formData.append('date', document.getElementById('appointment_date').value);
    formData.append('time', document.getElementById('appointment_time').value);
    formData.append('type', document.getElementById('appointment_type').value);
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData
    });
    const result = await response.json();
    showToast(result.message);
    if(result.success) {
        document.getElementById('bookingForm').reset();
        setTimeout(() => location.reload(), 1500);
    }
});

// Pay Now
async function payNow() {
    const formData = new FormData();
    formData.append('action', 'pay_now');
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData
    });
    const result = await response.json();
    showToast(result.message);
}

// Download Report
async function downloadReport(reportId) {
    const formData = new FormData();
    formData.append('action', 'download_report');
    formData.append('report_id', reportId);
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData
    });
    const result = await response.json();
    showToast(result.message);
}

// Mark Notification Read
async function markRead(notifId) {
    const formData = new FormData();
    formData.append('action', 'mark_read');
    formData.append('notif_id', notifId);
    
    await fetch(window.location.href, {
        method: 'POST',
        body: formData
    });
}
</script>

</body>
</html>