<?php
// Test database connection and table structure
error_reporting(E_ALL);
ini_set('display_errors', 1);

$con = mysqli_connect("localhost", "root", "", "srms");

if (mysqli_connect_errno()) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

echo "<h2>Database Connection Successful!</h2>";

// Check if admin_login table exists
$result = mysqli_query($con, "SHOW TABLES LIKE 'admin_login'");
if (mysqli_num_rows($result) > 0) {
    echo "<h3>Table 'admin_login' exists</h3>";
    
    // Show table structure
    $columns = mysqli_query($con, "DESCRIBE admin_login");
    echo "<h4>Table Structure:</h4>";
    echo "<table border='1'>
        <tr>
            <th>Field</th>
            <th>Type</th>
            <th>Null</th>
            <th>Key</th>
            <th>Default</th>
            <th>Extra</th>
        </tr>";
    
    while($row = mysqli_fetch_assoc($columns)) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Show sample data (first 5 rows)
    $data = mysqli_query($con, "SELECT * FROM admin_login LIMIT 5");
    echo "<h4>Sample Data (first 5 rows):</h4>";
    if (mysqli_num_rows($data) > 0) {
        echo "<table border='1'>
            <tr>";
        // Table header
        $field_info = mysqli_fetch_fields($data);
        foreach ($field_info as $field) {
            echo "<th>" . $field->name . "</th>";
        }
        echo "</tr>";
        
        // Table data
        mysqli_data_seek($data, 0);
        while($row = mysqli_fetch_assoc($data)) {
            echo "<tr>";
            foreach($row as $value) {
                echo "<td>" . htmlspecialchars($value) . "&nbsp;</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No data found in admin_login table.";
    }
    
} else {
    echo "<h3 style='color:red;'>Table 'admin_login' does not exist!</h3>";
    
    // Show all tables in the database
    $tables = mysqli_query($con, "SHOW TABLES");
    if (mysqli_num_rows($tables) > 0) {
        echo "<h4>Available tables in database:</h4>";
        echo "<ul>";
        while($table = mysqli_fetch_row($tables)) {
            echo "<li>" . $table[0] . "</li>";
        }
        echo "</ul>";
    } else {
        echo "No tables found in the database.";
    }
}

mysqli_close($con);
?>
