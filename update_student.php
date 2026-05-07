<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id = $_POST['id'];

    // INPUTS
    $student_number = $_POST['student_number'];

    $last_name = trim($_POST['last_name']);
    $first_name = trim($_POST['first_name']);
    $middle_initial = trim($_POST['middle_initial']);

    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $department = $_POST['department'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $section = $_POST['section'];
    $student_status = $_POST['student_status'];
    $email = trim($_POST['email']);

    // ✅ ADDED FIELDS
    $contact_number = $_POST['contact_number'] ?? '';
    $address = $_POST['address'] ?? '';

    // UPDATE QUERY
    $stmt = $conn->prepare("UPDATE students SET 
        student_number=?, 
        last_name=?, 
        first_name=?, 
        middle_initial=?, 
        gender=?, 
        birthdate=?, 
        department=?, 
        course=?, 
        year_level=?, 
        section=?, 
        student_status=?, 
        contact_number=?, 
        address=?, 
        email=?
        WHERE id=?");

    $stmt->bind_param(
        "ssssssssssssssi",
        $student_number,
        $last_name,
        $first_name,
        $middle_initial,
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
        $id
    );

    if($stmt->execute()){
        // ✅ STAY ON SAME STUDENT PAGE
        header("Location: edit_student.php?id=" . $id . "&updated=1");
        exit;
    } else {
        echo "Error updating student: " . $stmt->error;
    }

    $stmt->close();
}
?>