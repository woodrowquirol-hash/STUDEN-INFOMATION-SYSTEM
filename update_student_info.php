<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: student_login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $user_id = $_SESSION['user_id'];

    // INPUTS (SAFE)
    $first_name = $_POST['first_name'] ?? '';
    $middle_initial = $_POST['middle_initial'] ?? '';
    $last_name = $_POST['last_name'] ?? '';

    $gender = $_POST['gender'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $department = $_POST['department'] ?? '';
    $course = $_POST['course'] ?? '';
    $year_level = $_POST['year_level'] ?? '';
    $section = $_POST['section'] ?? '';
    $student_status = $_POST['student_status'] ?? '';
    $contact_number = $_POST['contact_number'] ?? '';
    $address = $_POST['address'] ?? '';

    // ✅ FIX EMAIL (IMPORTANT)
    $email = $_POST['email'] ?? '';

    if(empty($email)){
        die("Email is missing.");
    }

    // ✅ CHECK DUPLICATE EMAIL
    $check = $conn->prepare("SELECT user_id FROM students WHERE email = ? AND user_id != ?");
    $check->bind_param("si", $email, $user_id);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        die("Email already exists. Use another.");
    }

    // ✅ UPDATE STUDENT INFO
    $stmt = $conn->prepare("UPDATE students SET 
        first_name = ?,
        middle_initial = ?,
        last_name = ?,
        gender = ?,
        birthdate = ?,
        department = ?,
        course = ?,
        year_level = ?,
        section = ?,
        student_status = ?,
        contact_number = ?,
        address = ?,
        email = ?
        WHERE user_id = ?");

    $stmt->bind_param(
        "sssssssssssssi",
        $first_name,
        $middle_initial,
        $last_name,
        $gender,
        $birthdate,
        $department,
        $course,
        $year_level,
        $section,
        $student_status,
        $contact_number, 
        $address, 
        $email,
        $user_id
    );

    if($stmt->execute()){
        header("Location: student_dashboard.php");
        exit;
    } else {
        echo "Error updating info: " . $stmt->error;
    }

    $stmt->close();
}
?>