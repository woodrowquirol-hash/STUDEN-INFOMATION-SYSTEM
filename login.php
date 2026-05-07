<?php
session_start();
include 'config.php';

$error = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password)){
        $error = "All fields are required!";
    } else {

        // ✅ ONLY check users table
        $stmt = $conn->prepare("SELECT id, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){

            $stmt->bind_result($id, $email_db, $hashed_password, $role);
            $stmt->fetch();

            if(password_verify($password, $hashed_password)){

                // ✅ SESSION
                $_SESSION['user_id'] = $id;
                $_SESSION['role'] = $role;

                // 🔥 REDIRECT
                if($role === 'admin'){
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: student_dashboard.php");
                }
                exit;

            } else {
                $error = "Incorrect password!";
            }

        } else {
            $error = "User not found!";
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="css/login.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
    <h2>User-Login</h2>

    <form method="POST" id="loginForm" novalidate>

        <input type="email" name="email" id="email" placeholder="Email">
        <p class="error" id="emailError"></p>

        <div class="password-wrapper">
            <input type="password" name="password" id="password" placeholder="Password">
            <i class="fa-regular fa-eye toggle-password" id="togglePassword"></i>
        </div>

        <p class="error" id="passwordError"></p>

        <a href="forgot_password.php">Forgot Password?</a>

        <button type="submit" name="login">Login</button>
    </form>

    <?php if($error != "") echo "<p class='error'>$error</p>"; ?>

    <p class="register-text">
        Don't have an account? <a href="register_student.php">Register as Student</a>
    </p>

    <p class="admin-info">
        Admin use: admin@example.com / admin123
    </p>
</div>

<script src="js/lv.js"></script>
</body>
</html>