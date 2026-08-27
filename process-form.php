<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "himshikhar_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Error: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = $_POST['student_name'] ?? '';
    $class_name   = $_POST['admission_class'] ?? '';
    $mobile       = $_POST['mobile'] ?? '';
    $email        = $_POST['email'] ?? '';
    $address      = $_POST['address'] ?? '';

    $stmt = $conn->prepare("INSERT INTO admission_enquiries (student_name, class_name, mobile, email, address, submitted_at) VALUES (?, ?, ?, ?, ?, NOW())");
    
    if (!$stmt) {
        die("Query Prepare Failed: " . $conn->error);
    }

    $stmt->bind_param("sssss", $student_name, $class_name, $mobile, $email, $address);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data successfully saved in database!');
                window.location.href='index.php';
              </script>";
    } else {
        echo "Insert Error: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>