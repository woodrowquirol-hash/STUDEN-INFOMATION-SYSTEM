<?php
session_start();
include 'config.php';

/* FIX: match your login session */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_FILES['cor_file'])){

    $file = $_FILES['cor_file'];
    $filename = time() . "_" . basename($file['name']);
    $target = "uploads/" . $filename;

    if(move_uploaded_file($file['tmp_name'], $target)){

        /* FIX: use user_id, NOT id from POST */
        $stmt = $conn->prepare("
            UPDATE students 
            SET cor = ?, cor_status = 'Pending' 
            WHERE user_id = ?
        ");

        $stmt->bind_param("si", $filename, $user_id);
        $stmt->execute();

        $stmt->close();

        header("Location: student_dashboard.php");
        exit;

    } else {
        echo "Upload failed.";
    }
}
?>