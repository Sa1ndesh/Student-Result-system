<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $emailid = $_POST['emailid'];
    $section = $_POST['section'];
    $rollno = $_POST['rollno'];
    $regno = $_POST['regno'];
    $math_2 = $_POST['math-2'];
    $dsa = $_POST['dsa'];
    $be = $_POST['be'];
    $chemistry = $_POST['chemistry'];
    $cetc = $_POST['cetc'];
    $subtotal = $_POST['subtotal'];
    $status = $_POST['status'];
    $fileToUpload = $_FILES['fileToUpload'];
    $fileName = $fileToUpload['name'];

    $con = mysqli_connect('localhost', 'root', '', 'student result management system');
    if ($con === false) {
        die("Error in database connection: " . mysqli_connect_error());
    }
    
    // First, check if the table exists
    $table_check = mysqli_query($con, "SHOW TABLES LIKE 'student_info'");
    if (mysqli_num_rows($table_check) == 0) {
        // Create the table if it doesn't exist
        $create_table = "CREATE TABLE IF NOT EXISTS `student_info` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(255) NOT NULL,
            `emailid` VARCHAR(255) NOT NULL,
            `image` VARCHAR(255) NOT NULL,
            `section` VARCHAR(10) NOT NULL,
            `rollno` VARCHAR(20) NOT NULL,
            `regno` VARCHAR(20) NOT NULL UNIQUE,
            `math-2` INT NOT NULL,
            `dsa` INT NOT NULL,
            `be` INT NOT NULL,
            `chemistry` INT NOT NULL,
            `cetc` INT NOT NULL,
            `total` INT NOT NULL,
            `status` VARCHAR(50) NOT NULL
        )";
        
        if (!mysqli_query($con, $create_table)) {
            die("Error creating table: " . mysqli_error($con));
        }
    }

    // Check if registration number already exists
    $select = $con->prepare("SELECT * FROM `student_info` WHERE `regno` = ?");
    $select->bind_param("s", $regno);
    $select->execute();
    $result = $select->get_result();
    
    if ($result->num_rows > 0) {
        echo '<script>
            alert("Registration number already exists!");
            window.open("../service-pages/admin-exam-details-upload.html", "_self");
        </script>';
        exit();
    } else {
        // Create the students directory if it doesn't exist
        $uploadDir = '../assets/students/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = uniqid() . '_' . basename($fileToUpload['name']);
        $fileDestination = $uploadDir . $fileName;
        $relativePath = 'assets/students/' . $fileName;
        
        // Move the uploaded file
        if (!move_uploaded_file($fileToUpload['tmp_name'], $fileDestination)) {
            die("Error uploading file");
        }

        // Insert the student record using prepared statement
        $insert = $con->prepare("INSERT INTO `student_info` 
            (`name`, `emailid`, `image`, `section`, `rollno`, `regno`, `math-2`, `dsa`, `be`, `chemistry`, `cetc`, `total`, `status`) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
        $insert->bind_param("sssssssssssss", 
            $name, $emailid, $relativePath, $section, $rollno, $regno, 
            $math_2, $dsa, $be, $chemistry, $cetc, $subtotal, $status
        );
        
        if ($insert->execute()) {
            echo '<script>
                alert("Details Added Successfully!");
                window.open("../service-pages/admin-exam-details-upload.html", "_self");
            </script>';
            exit();
        } else {
            echo '<script>
                alert("Error adding student: ' . $con->error . '");
                window.history.back();
            </script>';
            exit();
        }
    }
}
?>