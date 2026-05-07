<?php
include 'config.php';

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT cor FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();

if($row && !empty($row['cor'])){
    $file = "uploads/" . $row['cor'];
    if(file_exists($file)){
        unlink($file);
    }
}

$conn->query("UPDATE students SET cor=NULL WHERE id=$id");

header("Location: admin_dashboard.php");
exit;
?>