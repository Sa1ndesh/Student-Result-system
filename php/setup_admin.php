<?php
// Create database connection
$con = mysqli_connect('localhost', 'root', '', 'srms');

// Check connection
if (mysqli_connect_errno()) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

// SQL to create admin_login table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS `admin_login` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `emailid` VARCHAR(100) NOT NULL,
    `password` VARCHAR(100) NOT NULL,
    `username` VARCHAR(100) DEFAULT 'Admin',
    PRIMARY KEY (`id`),
    UNIQUE KEY `emailid` (`emailid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// Execute query
if (mysqli_query($con, $sql)) {
    echo "Table admin_login created successfully or already exists.<br>";
    
    // Check if default admin exists
    $result = mysqli_query($con, "SELECT * FROM `admin_login` WHERE `emailid` = 'admin@example.com'");
    
    if (mysqli_num_rows($result) == 0) {
        // Add default admin
        $default_email = 'admin@example.com';
        $default_password = 'admin123'; // In a real application, this should be hashed
        $default_username = 'Admin';
        
        $insert_sql = "INSERT INTO `admin_login` (`emailid`, `password`, `username`) 
                      VALUES ('$default_email', '$default_password', '$default_username')";
        
        if (mysqli_query($con, $insert_sql)) {
            echo "Default admin account created successfully.<br>";
            echo "Email: admin@example.com<br>";
            echo "Password: admin123<br>";
        } else {
            echo "Error creating default admin: " . mysqli_error($con) . "<br>";
        }
    } else {
        echo "Admin account already exists.<br>";
    }
} else {
    echo "Error creating table: " . mysqli_error($con) . "<br>";
}

mysqli_close($con);
?>

<h2>Admin Setup Complete</h2>
<p>You can now <a href="../service-pages/admin-login.html">login to the admin panel</a>.</p>
