 <?php
session_start();
$conn = new mysqli("localhost", "root", "", "wellcare");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set admin session for demo
if(!isset($_SESSION['user_role'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Admin User';
    $_SESSION['user_role'] = 'admin';
}

// Handle search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_filter = '';
if(!empty($search)) {
    $search_filter = " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%') ";
}

// Handle all AJAX POST requests
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'] ?? '';
    
    // Add User
    if($action == 'add_user') {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $role = $conn->real_escape_string($_POST['role']);
        $password = md5($_POST['password']);
        
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if($check->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
            exit;
        }
        
        $conn->query("INSERT INTO users (name, email, password, role, phone, status) VALUES ('$name', '$email', '$password', '$role', '$phone', 'active')");
        $user_id = $conn->insert_id;
        
        if($role == 'patient') {
            $patient_id = 'PAT-' . str_pad($user_id, 5, '0', STR_PAD_LEFT);
            $conn->query("INSERT INTO patients (user_id, patient_id) VALUES ($user_id, '$patient_id')");
        }
        
        echo json_encode(['success' => true, 'message' => 'User added successfully']);
        exit;
    }
    
    // Update User Status
    if($action == 'update_status') {
        $user_id = (int)$_POST['user_id'];
        $status = $conn->real_escape_string($_POST['status']);
        $conn->query("UPDATE users SET status='$status' WHERE id=$user_id");
        echo json_encode(['success' => true]);
        exit;
    }
    
    // Confirm All Appointments
    if($action == 'confirm_all') {
        $conn->query("UPDATE appointments SET status='confirmed' WHERE status='pending' OR status='upcoming'");
        echo json_encode(['success' => true, 'message' => 'All appointments confirmed']);
        exit;
    }
    
    // Cancel All Pending Appointments
    if($action == 'cancel_all') {
        $conn->query("UPDATE appointments SET status='cancelled' WHERE status='pending'");
        echo json_encode(['success' => true, 'message' => 'All pending appointments cancelled']);
        exit;
    }
}

// Get real data from database
$total_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE status='active'")->fetch_assoc()['total'];
$today_appointments = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE appointment_date=CURDATE() AND status!='cancelled'")->fetch_assoc()['total'];
$pending_payments = $conn->query("SELECT COALESCE(SUM(amount),0) as total, COUNT(*) as count FROM payments WHERE status='pending'")->fetch_assoc();
$active_cases = $conn->query("SELECT COUNT(*) as total FROM patients WHERE covid_status='positive'")->fetch_assoc()['total'];

// Monthly revenue
$monthly_revenue = $conn->query("SELECT COALESCE(SUM(amount),0) as total FROM payments WHERE status='paid' AND MONTH(due_date)=MONTH(CURDATE())")->fetch_assoc()['total'];

// Doctor availability from database
$doctors = $conn->query("SELECT name, specialization, available_slots, status FROM doctors ORDER BY name");

// Users from database with search
$users_query = "SELECT id, name, email, phone, status FROM users WHERE (role='patient' OR role='hospital') $search_filter ORDER BY id DESC LIMIT 20";
$users = $conn->query($users_query);

// Appointments from database
$appointments = $conn->query("
    SELECT a.appointment_date, a.appointment_time, a.status, 
           u.name as patient_name, d.name as doctor_name 
    FROM appointments a 
    JOIN patients p ON a.patient_id=p.id 
    JOIN users u ON p.user_id=u.id 
    JOIN doctors d ON a.doctor_id=d.id 
    ORDER BY a.appointment_date DESC 
    LIMIT 10
");

// Weekly chart data
$weekly_counts = [];
$days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
for($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day = $days[date('N', strtotime($date)) - 1];
    $count = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE appointment_date='$date'")->fetch_assoc()['total'];
    $weekly_counts[$day] = $count;
}
$max_count = max($weekly_counts) ?: 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../frontend/images/animation virus.png">
    <title>WellCare Dashboard</title>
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
        .topbar-logo { color: #fff; font-size: 18px; font-weight: 700; letter-spacing: 1px; display: flex; align-items: center; gap: 8px; }
        .topbar-logo span { color: var(--accent); }
        .topbar-user { display: flex; align-items: center; gap: 10px; color: #fff; font-size: 13px; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; color: #0d1f5c; }
        .panel-tabs { display: flex; background: #0d1f5c; padding: 0 20px; gap: 4px; }
        .ptab { padding: 10px 20px; color: rgba(255,255,255,0.6); font-size: 13px; font-weight: 500; cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.2s; border-radius: 4px 4px 0 0; }
        .ptab:hover { color: #fff; background: rgba(255,255,255,0.08); }
        .ptab.active { color: var(--accent); border-bottom-color: var(--accent); background: rgba(0,198,255,0.08); }
        .content { padding: 20px; display: none; }
        .content.active { display: block; }
        .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px; margin-bottom: 20px; }
        .stat-card { background: var(--card); border-radius: 12px; padding: 16px; border: 1px solid var(--border); cursor: pointer; transition: all 0.2s; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .stat-card .label { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
        .stat-card .value { font-size: 24px; font-weight: 700; color: var(--primary); }
        .stat-card .sub { font-size: 11px; color: var(--muted); margin-top: 4px; }
        .stat-card.blue { border-left: 3px solid var(--primary-light); }
        .stat-card.green { border-left: 3px solid var(--success); }
        .stat-card.red { border-left: 3px solid var(--danger); }
        .stat-card.amber { border-left: 3px solid var(--warning); }
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
        .grid3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 20px; }
        .card { background: var(--card); border-radius: 12px; padding: 16px; border: 1px solid var(--border); }
        .card-title { font-size: 13px; font-weight: 600; color: var(--primary); margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-success { background: #e8f8f3; color: #0F6E56; }
        .badge-danger { background: #fce8e8; color: #A32D2D; }
        .badge-warning { background: #fef3e2; color: #854F0B; }
        .badge-info { background: #e6f1fb; color: #185FA5; }
        .appt-row { display: flex; align-items: center; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--border); font-size: 13px; }
        .appt-row:last-child { border-bottom: none; }
        .appt-doc { font-weight: 500; color: var(--text); }
        .appt-date { color: var(--muted); font-size: 12px; }
        .btn { padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: all 0.15s; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-light); }
        .btn-outline { background: transparent; color: var(--primary); border: 1.5px solid var(--primary); }
        .btn-outline:hover { background: #e8eeff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-sm { padding: 4px 10px; font-size: 11px; border-radius: 6px; }
        .form-row { margin-bottom: 12px; }
        .form-row label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 4px; }
        .form-row input, .form-row select { width: 100%; padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; color: var(--text); background: var(--bg); }
        .notif { display: flex; gap: 10px; padding: 10px 0; border-bottom: 1px solid var(--border); align-items: flex-start; }
        .notif:last-child { border-bottom: none; }
        .notif-dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }
        .notif-text { font-size: 13px; color: var(--text); }
        .notif-time { font-size: 11px; color: var(--muted); margin-top: 2px; }
        .table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .table th { text-align: left; padding: 8px 10px; color: var(--muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1.5px solid var(--border); }
        .table td { padding: 10px 10px; border-bottom: 1px solid var(--border); color: var(--text); vertical-align: middle; }
        .table tr:last-child td { border-bottom: none; }
        .progress-bar { height: 6px; border-radius: 3px; background: var(--bg); overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 3px; transition: width 0.5s; }
        .sidebar-nav { display: none; }
        .section-header { font-size: 16px; font-weight: 700; color: var(--primary); margin-bottom: 16px; padding-bottom: 8px; border-bottom: 2px solid var(--accent); display: inline-block; }
        .user-info-row { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
        .big-avatar { width: 54px; height: 54px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 20px; color: #fff; }
        .chart-bar-wrap { display: flex; align-items: flex-end; gap: 6px; height: 100px; margin-top: 8px; }
        .chart-bar { flex: 1; border-radius: 4px 4px 0 0; position: relative; transition: all 0.2s; }
        .chart-bar span { position: absolute; bottom: -22px; left: 50%; transform: translateX(-50%); font-size: 10px; color: var(--muted); white-space: nowrap; }
        .pills-row { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
        .pill { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; cursor: pointer; border: 1px solid var(--border); color: var(--muted); background: var(--card); transition: all 0.15s; }
        .pill.active { background: var(--primary); color: #fff; border-color: var(--primary); }
        .action-btns { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }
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
            background: var(--card);
            border-radius: 12px;
            padding: 24px;
            width: 90%;
            max-width: 450px;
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
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            margin-left: 10px;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            background: rgba(255,255,255,0.35);
            transform: translateY(-1px);
        }
        /* Search Bar Styles */
        .search-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .search-box {
            display: flex;
            align-items: center;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px 12px;
            gap: 8px;
        }
        .search-box input {
            border: none;
            background: none;
            padding: 8px 0;
            width: 220px;
            font-size: 13px;
            outline: none;
        }
        .search-box button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: var(--primary);
        }
        .clear-search {
            background: none;
            border: none;
            color: var(--danger);
            cursor: pointer;
            font-size: 16px;
        }
        .search-result-badge {
            background: var(--primary-light);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
<div class="topbar">
    <div class="topbar-logo">
        <span>🏥</span> <span>WellCare</span> Dashboard
    </div>
    <div class="topbar-user">
        <div class="avatar">A</div>
        <span><?php echo $_SESSION['user_name']; ?></span>
        <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?')"><i class="ri-logout-box-line"></i> Logout</a>
    </div>
</div>

<!-- ADMIN PANEL -->
<div id="panel-admin" class="content active">
    <div class="section-header">Admin Dashboard</div>
    
    <!-- Stats Cards -->
    <div class="stats-row">
        <div class="stat-card blue">
            <div class="label">Total Users</div>
            <div class="value"><?php echo $total_users; ?></div>
            <div class="sub">Active users</div>
        </div>
        <div class="stat-card green">
            <div class="label">Appointments Today</div>
            <div class="value"><?php echo $today_appointments; ?></div>
            <div class="sub"><?php echo date('M j, Y'); ?></div>
        </div>
        <div class="stat-card amber">
            <div class="label">Pending Payments</div>
            <div class="value">PKR <?php echo number_format($pending_payments['total']); ?></div>
            <div class="sub"><?php echo $pending_payments['count']; ?> invoices</div>
        </div>
        <div class="stat-card red">
            <div class="label">Active Cases</div>
            <div class="value"><?php echo $active_cases; ?></div>
            <div class="sub">COVID positive</div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid2">
        <div class="card">
            <div class="card-title">Appointments This Week</div>
            <div class="chart-bar-wrap">
                <?php foreach($weekly_counts as $day => $count): 
                    $height = ($count / $max_count) * 80;
                    $height = max(15, $height);
                    $bgColor = $day == 'Thu' ? 'var(--accent)' : 'var(--primary-light)';
                ?>
                    <div class="chart-bar" style="height:<?php echo $height; ?>%;background:<?php echo $bgColor; ?>">
                        <span><?php echo $day; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top:32px;font-size:12px;color:var(--muted);text-align:center">
                Total: <?php echo array_sum($weekly_counts); ?> appointments this week
            </div>
        </div>
        <div class="card">
            <div class="card-title">Doctor Availability</div>
            <?php while($doc = $doctors->fetch_assoc()): ?>
            <div class="appt-row">
                <div>
                    <div class="appt-doc"><?php echo $doc['name']; ?></div>
                    <div class="appt-date"><?php echo $doc['specialization']; ?> – <?php echo $doc['available_slots']; ?> slots free today</div>
                </div>
                <span class="badge badge-<?php echo $doc['status'] == 'available' ? 'success' : ($doc['status'] == 'limited' ? 'warning' : 'danger'); ?>">
                    <?php echo ucfirst($doc['status']); ?>
                </span>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Users Table with Search Bar -->
    <div class="card" style="margin-bottom:16px">
        <div class="card-title">
            <span>👥 All Users</span>
            <div class="search-container">
                <form method="GET" action="" id="searchForm" style="display: flex; gap: 10px;">
                    <div class="search-box">
                        <input type="text" name="search" id="searchInput" placeholder="Search by name, email or phone..." value="<?php echo htmlspecialchars($search); ?>">
                        <?php if(!empty($search)): ?>
                            <button type="button" class="clear-search" onclick="clearSearch()">✕</button>
                        <?php endif; ?>
                        <button type="submit">Search</button>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" onclick="openAddUserModal()">+ Add User</button>
                </form>
            </div>
        </div>
        
        <?php if(!empty($search)): ?>
            <div style="margin-bottom: 12px;">
                <span class="search-result-badge">Search results for: "<?php echo htmlspecialchars($search); ?>" (<?php echo $users->num_rows; ?> found)</span>
                <a href="?reset=1" style="margin-left: 10px; font-size: 12px; color: var(--primary); text-decoration: none;">Clear Search</a>
            </div>
        <?php endif; ?>
        
        <table class="table">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody id="usersTableBody">
                <?php if($users->num_rows > 0): ?>
                    <?php while($user = $users->fetch_assoc()): ?>
                    <tr id="user-row-<?php echo $user['id']; ?>">
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                        <td><span class="badge badge-<?php echo $user['status'] == 'active' ? 'success' : 'danger'; ?>" id="status-badge-<?php echo $user['id']; ?>"><?php echo ucfirst($user['status']); ?></span></td>
                        <td>
                            <button class="btn btn-outline btn-sm" onclick="toggleUserStatus(<?php echo $user['id']; ?>, '<?php echo $user['status']; ?>')">
                                <?php echo $user['status'] == 'active' ? 'Suspend' : 'Activate'; ?>
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 40px; color: var(--muted);">
                            😕 No users found matching "<strong><?php echo htmlspecialchars($search); ?></strong>"
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bottom Row -->
    <div class="grid2">
        <div class="card">
            <div class="card-title">All Appointments</div>
            <?php while($appt = $appointments->fetch_assoc()): ?>
            <div class="appt-row">
                <div>
                    <div class="appt-doc"><?php echo $appt['patient_name']; ?> → Dr. <?php echo $appt['doctor_name']; ?></div>
                    <div class="appt-date"><?php echo date('d M Y', strtotime($appt['appointment_date'])); ?> – <?php echo date('h:i A', strtotime($appt['appointment_time'])); ?></div>
                </div>
                <span class="badge badge-<?php echo $appt['status'] == 'confirmed' ? 'success' : ($appt['status'] == 'pending' ? 'warning' : 'info'); ?>">
                    <?php echo ucfirst($appt['status']); ?>
                </span>
            </div>
            <?php endwhile; ?>
            <div class="action-btns">
                <button class="btn btn-primary btn-sm" onclick="confirmAllAppointments()">Confirm All</button>
                <button class="btn btn-danger btn-sm" onclick="cancelAllAppointments()">Cancel Selected</button>
            </div>
        </div>
        <div class="card">
            <div class="card-title">Revenue Overview</div>
            <div style="margin-bottom:12px">
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                    <span>Consultations</span>
                    <span style="font-weight:600">PKR <?php echo number_format($monthly_revenue * 0.6, 0); ?></span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:75%;background:var(--primary-light)"></div></div>
            </div>
            <div style="margin-bottom:12px">
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                    <span>Lab Tests</span>
                    <span style="font-weight:600">PKR <?php echo number_format($monthly_revenue * 0.3, 0); ?></span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:45%;background:var(--success)"></div></div>
            </div>
            <div>
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                    <span>Pending</span>
                    <span style="font-weight:600;color:var(--warning)">PKR <?php echo number_format($pending_payments['total'], 0); ?></span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:55%;background:var(--warning)"></div></div>
            </div>
            <div style="margin-top:14px;font-size:13px;font-weight:700;color:var(--primary)">
                Total: PKR <?php echo number_format($monthly_revenue, 0); ?> this month
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:15px;color:var(--primary)">Add New User</h3>
        <form id="addUserForm">
            <div class="form-row">
                <label>Full Name</label>
                <input type="text" name="name" id="userName" required>
            </div>
            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" id="userEmail" required>
            </div>
            <div class="form-row">
                <label>Phone</label>
                <input type="text" name="phone" id="userPhone">
            </div>
            <div class="form-row">
                <label>Role</label>
                <select name="role" id="userRole">
                    <option value="patient">Patient</option>
                    <option value="hospital">Hospital</option>
                </select>
            </div>
            <div class="form-row">
                <label>Password</label>
                <input type="password" name="password" id="userPassword" required>
            </div>
            <div class="action-btns" style="margin-top:15px">
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Add User</button>
            </div>
        </form>
    </div>
</div>

<div id="toast" class="toast"></div>

<script>
function showToast(message, isError = false) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.style.backgroundColor = isError ? 'var(--danger)' : 'var(--success)';
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 3000);
}

function openAddUserModal() {
    document.getElementById('addUserModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('addUserModal').style.display = 'none';
    document.getElementById('addUserForm').reset();
}

// Clear Search
function clearSearch() {
    window.location.href = window.location.pathname;
}

// Add User
document.getElementById('addUserForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'add_user');
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    const result = await response.json();
    
    if(result.success) {
        showToast('✅ User added successfully!');
        setTimeout(() => location.reload(), 1500);
    } else {
        showToast('❌ ' + result.message, true);
    }
});

// Toggle User Status
async function toggleUserStatus(userId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'suspended' : 'active';
    if(!confirm(`Are you sure to ${newStatus === 'active' ? 'activate' : 'suspend'} this user?`)) return;
    
    const formData = new FormData();
    formData.append('action', 'update_status');
    formData.append('user_id', userId);
    formData.append('status', newStatus);
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    const result = await response.json();
    
    if(result.success) {
        showToast('✅ Status updated!');
        setTimeout(() => location.reload(), 1000);
    }
}

// Confirm All Appointments
async function confirmAllAppointments() {
    if(!confirm('Confirm all pending appointments?')) return;
    
    const formData = new FormData();
    formData.append('action', 'confirm_all');
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    const result = await response.json();
    
    if(result.success) {
        showToast('✅ ' + result.message);
        setTimeout(() => location.reload(), 1000);
    }
}

// Cancel All Appointments
async function cancelAllAppointments() {
    if(!confirm('Cancel all pending appointments?')) return;
    
    const formData = new FormData();
    formData.append('action', 'cancel_all');
    
    const response = await fetch(window.location.href, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    const result = await response.json();
    
    if(result.success) {
        showToast('✅ ' + result.message);
        setTimeout(() => location.reload(), 1000);
    }
}

function switchPanel(name) {
    document.querySelectorAll('.content').forEach(c => c.classList.remove('active'));
    document.querySelectorAll('.ptab').forEach(t => t.classList.remove('active'));
    document.getElementById('panel-' + name).classList.add('active');
    if(event && event.target) event.target.classList.add('active');
}

// Search on Enter
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if(e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('searchForm').submit();
    }
});

// Close modal on outside click
window.onclick = function(event) {
    const modal = document.getElementById('addUserModal');
    if(event.target === modal) closeModal();
}
</script>

</body>
</html>