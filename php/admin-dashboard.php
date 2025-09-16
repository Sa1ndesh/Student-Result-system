<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to login if not logged in
    header('Location: ../service-pages/admin-login.html');
    exit();
}

// Get the admin's email from session
$admin_email = isset($_SESSION['admin_email']) ? $_SESSION['admin_email'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Result Management System</title>
</head>
<body>
    <script>
        // Show welcome message
        alert('Welcome, <?php echo htmlspecialchars($admin_email); ?>!');
        // Redirect to admin dashboard
        window.location.href = '../service-pages/admin-exam-details-upload.html';
    </script>
</body>
</html>