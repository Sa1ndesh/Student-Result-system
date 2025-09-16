<?php
// Create database connection
$con = mysqli_connect('localhost', 'root', '', 'srms');

// Check connection
if (mysqli_connect_errno()) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

// Drop the existing table if it exists
$drop_sql = "DROP TABLE IF EXISTS `admin_login`";
if (mysqli_query($con, $drop_sql)) {
    echo "Dropped existing admin_login table.<br>";
} else {
    echo "Error dropping table: " . mysqli_error($con) . "<br>";
}

// Create the table with correct structure
$create_sql = "CREATE TABLE `admin_login` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `emailid` VARCHAR(100) NOT NULL,
    `password` VARCHAR(100) NOT NULL,
    `username` VARCHAR(100) DEFAULT 'Admin',
    PRIMARY KEY (`id`),
    UNIQUE KEY `emailid` (`emailid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($con, $create_sql)) {
    echo "Created new admin_login table successfully.<br>";
    
    // Add default admin
    $default_email = 'admin@example.com';
    $default_password = 'admin123';
    $default_username = 'Admin';
    
    $insert_sql = "INSERT INTO `admin_login` (`emailid`, `password`, `username`) 
                  VALUES ('$default_email', '$default_password', '$default_username')";
    
    if (mysqli_query($con, $insert_sql)) {
        echo "Added default admin account:<br>";
        echo "Email: $default_email<br>";
        echo "Password: $default_password<br>";
    } else {
        echo "Error adding default admin: " . mysqli_error($con) . "<br>";
    }
} else {
    echo "Error creating table: " . mysqli_error($con) . "<br>";
}

// Show the structure of the table
$result = mysqli_query($con, "DESCRIBE `admin_login`");
echo "<h3>Table Structure:</h3>";
echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

mysqli_close($con);
?>

<h3>Next Steps:</h3>
<ol>
    <li>Try logging in again at: <a href='../service-pages/admin-login.html'>Admin Login</a></li>
    <li>Use these credentials to log in:
        <ul>
            <li>Email: admin@example.com</li>
            <li>Password: admin123</li>
        </ul>
    </li>
</ol>
