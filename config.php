 <?php
// Change 'wellcare' to match your database name
$conn = new mysqli("localhost", "root", "", "wellcare");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>