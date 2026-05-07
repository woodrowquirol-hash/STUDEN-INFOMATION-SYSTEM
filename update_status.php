<?php
include 'config.php';

if(isset($_GET['id']) && isset($_GET['cor_status'])){

    $id = intval($_GET['id']);
    $status = $_GET['cor_status'];

    $stmt = $conn->prepare("UPDATE students SET cor_status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);

    if($stmt->execute()){
        header("Location: admin_dashboard.php");
        exit;
    } else {
        echo "Update failed!";
    }
}
?>