<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";

if(isset($_POST['change'])){

    $user_id = $_SESSION['user_id'];
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if($new !== $confirm){
        $error = "New passwords do not match!";
    } else {

        // GET CURRENT PASSWORD
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($hashed);
        $stmt->fetch();
        $stmt->close();

        // VERIFY CURRENT PASSWORD
        if(!password_verify($current, $hashed)){
            $error = "Current password is incorrect!";
        } else {

            // HASH NEW PASSWORD
            $new_hashed = password_hash($new, PASSWORD_DEFAULT);

            // UPDATE PASSWORD
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $new_hashed, $user_id);

            if($stmt->execute()){
                $success = "Password changed successfully!";
            } else {
                $error = "Error updating password.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="css/cpass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="change-password-container">

    <!-- TOP BAR -->
    <div class="top-bar">
    <a href="student_dashboard.php" class="back-btn">← Back</a>
</div>

    <h2>Change Password</h2>

    <form method="POST">

    <div class="password-wrapper">
        <input type="password" name="current_password" id="current_password" placeholder="Current Password" required>
        <i class="fa-regular fa-eye toggle-password" id="toggleCurrentPassword"></i>
    </div>

    <div class="password-wrapper">
        <input type="password" name="new_password" id="new_password" placeholder="New Password" required>
        <i class="fa-regular fa-eye toggle-password" id="toggleNewPassword"></i>
    </div>

    <div class="password-wrapper">
        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
        <i class="fa-regular fa-eye toggle-password" id="toggleConfirmPassword"></i>
    </div>

    <button type="submit" name="change" class="change-btn">
        Change Password
    </button>

</form>
    <?php if(!empty($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if(!empty($success)): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

</div>
<script src="js/cpass.js"></script>
</body>
</html>