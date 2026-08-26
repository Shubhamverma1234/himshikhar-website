<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "himshikhar_db";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $student_name = htmlspecialchars(strip_tags($_POST['student_name']));
    $class_name   = htmlspecialchars(strip_tags($_POST['admission_class']));
    $mobile       = htmlspecialchars(strip_tags($_POST['mobile']));
    $email        = htmlspecialchars(strip_tags($_POST['email']));
    $address      = htmlspecialchars(strip_tags($_POST['address']));

    // डेटाबेस में इन्सर्ट करें (Prepared Statement)
    $stmt = $conn->prepare("INSERT INTO admission_enquiries (student_name, class_name, mobile, email, address, submitted_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssss", $student_name, $class_name, $mobile, $email, $address);

    if ($stmt->execute()) {
       
        $to = "admission@himshikharvidyalaya.edu.in";
        $subject = "New Admission Enquiry: " . $student_name;
        $message = "Name: $student_name\nClass: $class_name\nPhone: $mobile\nEmail: $email\nAddress: $address";
        $headers = "From: noreply@himshikharvidyalaya.edu.in";
        
        @mail($to, $subject, $message, $headers);

        echo "<script>
                alert('धन्यवाद! आपका फॉर्म सफलतापुर्वक सबमिट हो गया है।');
                window.location.href='index.php';
              </script>";
    } else {
        echo "<script>
                alert('कुछ गड़बड़ हुई, कृपया दोबारा प्रयास करें।');
                window.history.back();
              </script>";
    }

    $stmt->close();
}
$conn->close();
?>