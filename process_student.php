<?php
session_start();
include 'config.php';

if(isset($_POST['student_number']) && isset($_POST['full_name']) && isset($_POST['email']) && isset($_POST['password'])) {

    // Collect and sanitize inputs
    $student_number = trim($_POST['student_number']);
    $full_name = trim($_POST['full_name']);
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $department = trim($_POST['department']);
    $course = trim($_POST['course']);
    $year_level = $_POST['year_level'];
    $section = trim($_POST['section']);
    $student_status = $_POST['student_status'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO students (student_number, full_name, gender, birthdate, department, course, year_level, section, student_status, email, password, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssssssss", $student_number, $full_name, $gender, $birthdate, $department, $course, $year_level, $section, $student_status, $email, $hashed_password);

    if($stmt->execute()){
        // Registration successful → redirect
        header("Location: registration_success.php");
        exit;
    } else {
        // Registration failed
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    // If accessed directly, redirect to registration page
    header("Location: register_student.php");
    exit;
}
?>