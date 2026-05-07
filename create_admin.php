<?php
include "config.php";

/* ADMIN */
$email = "admin@example.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$full_name = "Super Admin";
$role = "admin";

$conn->query("INSERT INTO admins (email,password,fullname,role)
VALUES ('$email','$password','$full_name','$role')");


echo "Admin accounts created!";
$conn->close();
?>