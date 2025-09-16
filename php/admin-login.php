<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailid = trim($_POST['emailid'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Basic validation
    if (empty($emailid) || empty($password)) {
        die("Please enter both email and password.");
    }

    // Database connection
    $con = mysqli_connect('localhost', 'root', '', 'srms');
    
    if (mysqli_connect_errno()) {
        die("Failed to connect to database: " . mysqli_connect_error());
    }
    
    // Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($con, "SELECT * FROM `admin_login` WHERE `emailid` = ? AND `password` = ?");
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $emailid, $password);
        
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) > 0) {
                // Login successful
                $data = mysqli_fetch_assoc($result);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_email'] = $emailid;
                
                // Redirect to dashboard
                header('Location: admin-dashboard.php');
                exit();
            } else {
                // Invalid credentials
                header('Location: ../service-pages/admin-login.html?error=invalid_credentials');
                exit();
            }
        } else {
            die("Query execution failed: " . mysqli_error($con));
        }
        
        mysqli_stmt_close($stmt);
    } else {
        die("Failed to prepare statement: " . mysqli_error($con));
    }
    
    mysqli_close($con);
} else {
    // If someone tries to access this file directly
    header('Location: ../index.html');
    exit();
}
?>