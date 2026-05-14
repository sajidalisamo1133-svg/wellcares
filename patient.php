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
    header("Location: patient.php");
    exit();
}

// Check if user is logged in, otherwise redirect to login
if(!isset($_SESSION['user_role'])) {
    // For demo, if no session, set default patient (Ali Khan)
    // In real scenario, redirect to login page
    $_SESSION['user_id'] = 2;
    $_SESSION['user_name'] = 'Ali Khan';
    $_SESSION['user_email'] = 'ali.khan@gmail.com';
    $_SESSION['user_role'] = 'patient';
    
    // Get patient_db_id from database
    $user_id = $_SESSION['user_id'];
    $pat_result = mysqli_query($conn, "SELECT id, patient_id FROM patients WHERE user_id = $user_id");
    if($pat_data = mysqli_fetch_assoc($pat_result)) {
        $_SESSION['patient_db_id'] = $pat_data['id'];
        $_SESSION['patient_id'] = $pat_data['patient_id'];
    } else {
        $_SESSION['patient_db_id'] = 1;
        $_SESSION['patient_id'] = 'PAT-00842';
    }
}

// Get current logged in user info
$current_user_name = $_SESSION['user_name'];
$current_user_email = $_SESSION['user_email'];
$current_user_role = $_SESSION['user_role'];

// Get user avatar initial
$user_initial = strtoupper(substr($current_user_name, 0, 1));

// Check if patient_db_id is set
if(!isset($_SESSION['patient_db_id'])) {
    $_SESSION['patient_db_id'] = 1;
    $_SESSION['patient_id'] = 'PAT-00842';
}

$patient_id = $_SESSION['patient_db_id'];

// Handle AJAX requests
if(isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    // Book Appointment
    if($_POST['action'] == 'book_appointment') {
        $doctor_id = (int)$_POST['doctor_id'];
        $date = $conn->real_escape_string($_POST['date']);
        $time = $conn->real_escape_string($_POST['time']);
        $type = $conn->real_escape_string($_POST['type']);
        
        $query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, type, status) 
                  VALUES ($patient_id, $doctor_id, '$date', '$time', '$type', 'pending')";
        
        if(mysqli_query($conn, $query)) {
            echo json_encode(['success' => true, 'message' => 'Appointment booked successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed: ' . mysqli_error($conn)]);
        }
        exit;
    }
    
    // Contact Doctor
    if($_POST['action'] == 'contact_doctor') {
        echo json_encode(['success' => true, 'message' => 'Doctor will contact you soon!']);
        exit;
    }
    
    // Download Report
    if($_POST['action'] == 'download_report') {
        echo json_encode(['success' => true, 'message' => 'Downloading report...']);
        exit;
    }
}

// Get patient data from database
$patient_query = "SELECT * FROM patients WHERE id = $patient_id";
$patient_result = mysqli_query($conn, $patient_query);
if(!$patient_result) {
    die("Query failed: " . mysqli_error($conn));
}
$patient_data = mysqli_fetch_assoc($patient_result);
if(!$patient_data) {
    // Default data if patient not found
    $patient_data = [
        'covid_status' => 'negative',
        'recovery_percentage' => 85,
        'oxygen_level' => 98,
        'temperature' => 98.4,
        'last_tested_date' => '2026-04-15'
    ];
}

// Get prescriptions from database
$prescriptions_query = "
    SELECT p.*, d.name as doctor_name 
    FROM prescriptions p 
    JOIN doctors d ON p.doctor_id = d.id 
    WHERE p.patient_id = $patient_id AND p.status = 'active'";
$prescriptions = mysqli_query($conn, $prescriptions_query);
if(!$prescriptions) {
    $prescriptions = false;
}

// Get lab reports from database
$reports_query = "
    SELECT * FROM lab_reports 
    WHERE patient_id = $patient_id 
    ORDER BY report_date DESC";
$reports = mysqli_query($conn, $reports_query);
if(!$reports) {
    $reports = false;
}

// Get appointments history
$appointments_query = "
    SELECT a.*, d.name as doctor_name, d.specialization 
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.id 
    WHERE a.patient_id = $patient_id 
    ORDER BY a.appointment_date DESC";
$appointments = mysqli_query($conn, $appointments_query);
if(!$appointments) {
    $appointments = false;
}

// Get latest appointment for doctor notes
$latest_query = "
    SELECT a.*, d.name as doctor_name 
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.id 
    WHERE a.patient_id = $patient_id 
    ORDER BY a.appointment_date DESC 
    LIMIT 1";
$latest_result = mysqli_query($conn, $latest_query);
$latest_appointment = mysqli_fetch_assoc($latest_result);

// Get stats
$active_medications = ($prescriptions && mysqli_num_rows($prescriptions) > 0) ? mysqli_num_rows($prescriptions) : 0;

$next_query = "
    SELECT appointment_date FROM appointments 
    WHERE patient_id = $patient_id AND appointment_date >= CURDATE() 
    ORDER BY appointment_date ASC LIMIT 1";
$next_result = mysqli_query($conn, $next_query);
$next_appointment = mysqli_fetch_assoc($next_result);

// Calculate next visit days
$next_visit_days = 0;
if($next_appointment && isset($next_appointment['appointment_date'])) {
    $next_visit_days = ceil((strtotime($next_appointment['appointment_date']) - time()) / 86400);
    $next_visit_days = max(0, $next_visit_days);
}

// Get doctors for booking modal
$doctors_query = "SELECT * FROM doctors WHERE status != 'unavailable'";
$doctors = mysqli_query($conn, $doctors_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../frontend/images/animation virus.png">
    <title>WellCare - Patient Panel</title>
    <link
  href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css"
  rel="stylesheet"
/>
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
        .logout-btn:hover {
            background: rgba(255,255,255,0.35);
            transform: translateY(-1px);
        }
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
        .table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .table th { text-align: left; padding: 10px 8px; color: var(--muted); font-size: 11px; border-bottom: 1.5px solid var(--border); }
        .table td { padding: 10px 8px; border-bottom: 1px solid var(--border); }
        .progress-bar { height: 6px; border-radius: 3px; background: var(--bg); overflow: hidden; margin: 8px 0; }
        .progress-fill { height: 100%; border-radius: 3px; transition: width 0.5s; }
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
            max-width: 450px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            font-weight: 600;
            color: #666;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 13px;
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
        @media (max-width: 768px) { .grid2 { grid-template-columns: 1fr; } .stats-row { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
<div class="dash-root">
    <div class="topbar">
        <div class="topbar-logo">
            🏥 <span>WellCare</span> Patient Portal
        </div>
        <div class="topbar-user">
            <div class="avatar"><?php echo $user_initial; ?></div>
            <span><?php echo htmlspecialchars($current_user_name); ?></span>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?')"><i class="ri-logout-box-line"></i> Logout</a>
        </div>
    </div>


    <!-- PATIENT PANEL -->
    <div class="content">
        <div class="section-header">Patient Panel</div>
        
        <!-- Stats Row -->
        <div class="stats-row">
            <div class="stat-card blue">
                <div class="label">Test Status</div>
                <div class="value"><?php echo ucfirst($patient_data['covid_status'] ?? 'Negative'); ?></div>
                <div class="sub">Last tested <?php echo $patient_data['last_tested_date'] ?? 'Not tested'; ?></div>
            </div>
            <div class="stat-card green">
                <div class="label">Recovery</div>
                <div class="value"><?php echo $patient_data['recovery_percentage'] ?? 0; ?>%</div>
                <div class="sub">On track</div>
            </div>
            <div class="stat-card amber">
                <div class="label">Medications</div>
                <div class="value"><?php echo $active_medications; ?></div>
                <div class="sub">Active prescriptions</div>
            </div>
            <div class="stat-card red">
                <div class="label">Next Visit</div>
                <div class="value"><?php echo $next_visit_days > 0 ? $next_visit_days . ' Days' : ($next_visit_days == 0 ? 'Today' : 'No visit'); ?></div>
                <div class="sub"><?php echo $next_appointment && isset($next_appointment['appointment_date']) ? date('M d, Y', strtotime($next_appointment['appointment_date'])) : 'No upcoming'; ?></div>
            </div>
        </div>

        <div class="grid2">
            <!-- Health Status Card -->
            <div class="card">
                <div class="card-title">Health Status</div>
                <div class="user-info-row">
                    <div class="big-avatar" style="background:linear-gradient(135deg,#0F6E56,#1D9E75)"><?php echo strtoupper(substr($current_user_name, 0, 2)); ?></div>
                    <div>
                        <div style="font-weight:700;color:var(--text)"><?php echo htmlspecialchars($current_user_name); ?></div>
                        <div style="font-size:12px;color:var(--muted)">Patient ID: <?php echo $_SESSION['patient_id']; ?></div>
                        <div style="font-size:11px;color:var(--muted)">Email: <?php echo htmlspecialchars($current_user_email); ?></div>
                        <span class="badge badge-success" style="margin-top:4px">COVID <?php echo ucfirst($patient_data['covid_status'] ?? 'Negative'); ?></span>
                    </div>
                </div>
                <div style="margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                        <span>Oxygen Level</span>
                        <span style="font-weight:600;color:var(--success)"><?php echo $patient_data['oxygen_level'] ?? 98; ?>%</span>
                    </div>
                    <div class="progress-bar"><div class="progress-fill" style="width:<?php echo $patient_data['oxygen_level'] ?? 98; ?>%;background:var(--success)"></div></div>
                </div>
                <div style="margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                        <span>Temperature</span>
                        <span style="font-weight:600;color:var(--success)"><?php echo $patient_data['temperature'] ?? 98.4; ?>°F</span>
                    </div>
                    <div class="progress-bar"><div class="progress-fill" style="width:60%;background:var(--primary-light)"></div></div>
                </div>
                <div>
                    <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                        <span>Recovery Progress</span>
                        <span style="font-weight:600;color:var(--success)"><?php echo $patient_data['recovery_percentage'] ?? 0; ?>%</span>
                    </div>
                    <div class="progress-bar"><div class="progress-fill" style="width:<?php echo $patient_data['recovery_percentage'] ?? 0; ?>%;background:var(--success)"></div></div>
                </div>
            </div>

            <!-- Prescriptions Card -->
            <div class="card">
                <div class="card-title">Prescriptions</div>
                <?php 
                if($prescriptions && mysqli_num_rows($prescriptions) > 0):
                    while($pres = mysqli_fetch_assoc($prescriptions)): 
                    ?>
                    <div class="appt-row">
                        <div>
                            <div class="appt-doc"><?php echo $pres['medication_name'] ?? 'N/A'; ?> <?php echo $pres['dosage'] ?? ''; ?></div>
                            <div class="appt-date"><?php echo $pres['frequency'] ?? ''; ?> – <?php echo $pres['duration_days'] ?? 0; ?> days</div>
                        </div>
                        <span class="badge badge-success">Active</span>
                    </div>
                <?php endwhile; else: ?>
                    <div style="text-align:center;padding:20px;color:var(--muted)">No active prescriptions</div>
                <?php endif; ?>
                <div class="action-btns">
                    <button class="btn btn-outline btn-sm" onclick="showToast('Downloading prescriptions PDF...')">📄 Download PDF</button>
                </div>
            </div>
        </div>

        <div class="grid2">
            <!-- Lab Reports Card -->
            <div class="card">
                <div class="card-title">Lab Reports</div>
                <?php if($reports && mysqli_num_rows($reports) > 0): ?>
                    <?php while($report = mysqli_fetch_assoc($reports)): ?>
                    <div class="appt-row">
                        <div>
                            <div class="appt-doc"><?php echo $report['report_type']; ?></div>
                            <div class="appt-date"><?php echo date('d M Y', strtotime($report['report_date'])); ?> – Result: <?php echo $report['result']; ?></div>
                        </div>
                        <button class="btn btn-outline btn-sm" onclick="downloadReport(<?php echo $report['id']; ?>)">📄 PDF</button>
                    </div>
                <?php endwhile; else: ?>
                    <div style="text-align:center;padding:20px;color:var(--muted)">No lab reports available</div>
                <?php endif; ?>
            </div>

            <!-- Doctor Notes Card -->
            <div class="card">
                <div class="card-title">Doctor Notes</div>
                <div style="font-size:13px;color:var(--text);line-height:1.7;padding:12px;background:var(--bg);border-radius:8px;margin-bottom:12px">
                    <?php 
                    if($latest_appointment && isset($latest_appointment['appointment_date'])) {
                        echo "Patient is recovering well. Continue current medication schedule. Maintain hydration. Follow-up scheduled for " . date('M d, Y', strtotime($latest_appointment['appointment_date']));
                    } else {
                        echo "No recent doctor notes available. Please schedule a consultation.";
                    }
                    ?>
                </div>
                <div style="font-size:12px;color:var(--muted)">
                    <?php echo ($latest_appointment && isset($latest_appointment['doctor_name'])) ? "Dr. " . $latest_appointment['doctor_name'] . " – " . date('d M Y', strtotime($latest_appointment['appointment_date'])) : "No notes"; ?>
                </div>
                <div class="action-btns">
                    <button class="btn btn-primary btn-sm" onclick="openBookingModal()">📅 Book Follow-up</button>
                    <button class="btn btn-outline btn-sm" onclick="contactDoctor()">📞 Contact Doctor</button>
                </div>
            </div>
        </div>

        <!-- Appointment History Table -->
        <div class="card">
            <div class="card-title">Appointment History</div>
            <table class="table">
                <thead>
                    <tr><th>Date</th><th>Doctor</th><th>Type</th><th>Status</th><th>Report</th></tr>
                </thead>
                <tbody>
                    <?php if($appointments && mysqli_num_rows($appointments) > 0): ?>
                        <?php while($appt = mysqli_fetch_assoc($appointments)): ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($appt['appointment_date'])); ?> </td>
                            <td>Dr. <?php echo $appt['doctor_name']; ?> </td>
                            <td><?php echo $appt['type'] ?? 'Consultation'; ?> </td>
                            <td><span class="badge badge-<?php echo $appt['status'] == 'completed' ? 'success' : ($appt['status'] == 'upcoming' ? 'info' : 'warning'); ?>">
                                <?php echo ucfirst($appt['status']); ?>
                            </span></td>
                            <td><?php if($appt['status'] == 'completed'): ?>
                                <button class="btn btn-outline btn-sm" onclick="showToast('Downloading report...')">PDF</button>
                            <?php else: ?>—<?php endif; ?></td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="5" style="text-align:center">No appointments found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Booking Modal -->
<div id="bookingModal" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;color:var(--primary)">📅 Book New Appointment</h3>
        <form id="bookingForm">
            <div class="form-group">
                <label>Select Doctor</label>
                <select name="doctor_id" id="doctor_id" required>
                    <option value="">Choose Doctor</option>
                    <?php if($doctors && mysqli_num_rows($doctors) > 0): ?>
                        <?php while($doc = mysqli_fetch_assoc($doctors)): ?>
                            <option value="<?php echo $doc['id']; ?>"><?php echo $doc['name']; ?> - <?php echo $doc['specialization']; ?> (PKR <?php echo $doc['fee']; ?>)</option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option value="">No doctors available</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="date" id="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label>Time Slot</label>
                <select name="time" id="appointment_time" required>
                    <option value="">Select Time</option>
                    <option value="09:00:00">09:00 AM</option>
                    <option value="11:00:00">11:00 AM</option>
                    <option value="14:00:00">02:00 PM</option>
                    <option value="16:00:00">04:00 PM</option>
                </select>
            </div>
            <div class="form-group">
                <label>Appointment Type</label>
                <select name="type" id="appointment_type" required>
                    <option value="COVID-19 Consultation">COVID-19 Consultation</option>
                    <option value="Follow-up">Follow-up</option>
                    <option value="Test Result Review">Test Result Review</option>
                    <option value="General Checkup">General Checkup</option>
                </select>
            </div>
            <div class="action-btns" style="margin-top:20px">
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Confirm Booking</button>
            </div>
        </form>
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

function openBookingModal() {
    document.getElementById('bookingModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('bookingModal').style.display = 'none';
    document.getElementById('bookingForm').reset();
}

// Book Appointment Form Submit
document.getElementById('bookingForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('action', 'book_appointment');
    formData.append('doctor_id', document.getElementById('doctor_id').value);
    formData.append('date', document.getElementById('appointment_date').value);
    formData.append('time', document.getElementById('appointment_time').value);
    formData.append('type', document.getElementById('appointment_type').value);
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData
    });
    const result = await response.json();
    
    if(result.success) {
        showToast('✅ ' + result.message);
        setTimeout(() => location.reload(), 1500);
    } else {
        showToast('❌ ' + result.message, true);
    }
});

// Contact Doctor
async function contactDoctor() {
    const formData = new FormData();
    formData.append('action', 'contact_doctor');
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData
    });
    const result = await response.json();
    
    if(result.success) {
        showToast('📞 ' + result.message);
    }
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
    
    if(result.success) {
        showToast('📄 ' + result.message);
    }
}

// Close modal on outside click
window.onclick = function(event) {
    const modal = document.getElementById('bookingModal');
    if(event.target === modal) closeModal();
}
</script>

</body>
</html>