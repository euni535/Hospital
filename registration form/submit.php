<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture data from the form
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $id_num = $_POST['id_num'];
    $gender = $_POST['gender'];
    $diagnosis = $_POST['diagnosis'];
    $drug = $_POST['drug'];

    // SQL to insert data
    $sql = "INSERT INTO patients (first_name, last_name, id_number, gender, diagnosis, drug) 
            VALUES ('$fname', '$lname', '$id_num', '$gender', '$diagnosis', '$drug')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('New patient registered successfully'); window.location='hospital.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>