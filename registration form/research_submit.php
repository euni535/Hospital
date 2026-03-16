<?php
include 'connect.php';

if(isset($_POST['submit'])){

    $firstname = $_POST['firstname'];
    $secondname = $_POST['secondname'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Password validation
    if($password != $confirm_password){
        echo "<script>alert('Passwords do not match'); window.history.back();</script>";
        exit();
    }

    // Encrypt password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO malaria_registration 
            (firstname, secondname, phone, gender, age, password)
            VALUES 
            ('$firstname','$secondname','$phone','$gender','$age','$hashed_password')";

    if($conn->query($sql) === TRUE){
        echo "<script>alert('Registration Successful'); window.location='malaria_register.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>