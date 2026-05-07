<?php
include 'config.php';

$error = "";
$showReset = false;
$user_id = 0;

if(isset($_POST['search'])){

    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        $stmt->bind_result($id);
        $stmt->fetch();

        $showReset = true;
        $user_id = $id;

    } else {
        $error = "Email not found!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>

    <link rel="stylesheet" href="css/cpass.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<div class="change-password-container">

    <!-- TOP BAR -->
    <div class="top-bar">
        <a href="login.php" class="back-btn">← Back</a>
    </div>

    <h2>Forgot Password</h2>

    <!-- STEP 1 -->
    <?php if(!$showReset): ?>

    <form method="POST">

        <input type="email"
               name="email"
               placeholder="Enter your email"
               required>

        <button type="submit" name="search">
            Search Email
        </button>

    </form>

    <?php if($error != ""): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php endif; ?>


    <!-- STEP 2 -->
    <?php if($showReset): ?>

    <form method="POST" action="reset_password.php">

        <input type="hidden"
               name="user_id"
               value="<?php echo $user_id; ?>">

        <!-- NEW PASSWORD -->
        <div class="password-wrapper">

            <input type="password"
                   name="new_password"
                   id="new_password"
                   placeholder="New Password"
                   required>

            <i class="fa-regular fa-eye toggle-password"
               id="toggleNewPassword"></i>

        </div>

        <!-- CONFIRM PASSWORD -->
        <div class="password-wrapper">

            <input type="password"
                   name="confirm_password"
                   id="confirm_password"
                   placeholder="Confirm Password"
                   required>

            <i class="fa-regular fa-eye toggle-password"
               id="toggleConfirmPassword"></i>

        </div>

        <button type="submit">
            Reset Password
        </button>

    </form>

    <?php endif; ?>

</div>

<script>

/* NEW PASSWORD */
const toggleNew = document.getElementById("toggleNewPassword");

if(toggleNew){

    toggleNew.addEventListener("click", function(){

        const password = document.getElementById("new_password");

        if(password.type === "password"){
            password.type = "text";
            this.classList.remove("fa-eye");
            this.classList.add("fa-eye-slash");
        } else {
            password.type = "password";
            this.classList.remove("fa-eye-slash");
            this.classList.add("fa-eye");
        }

    });
}

/* CONFIRM PASSWORD */
const toggleConfirm = document.getElementById("toggleConfirmPassword");

if(toggleConfirm){

    toggleConfirm.addEventListener("click", function(){

        const password = document.getElementById("confirm_password");

        if(password.type === "password"){
            password.type = "text";
            this.classList.remove("fa-eye");
            this.classList.add("fa-eye-slash");
        } else {
            password.type = "password";
            this.classList.remove("fa-eye-slash");
            this.classList.add("fa-eye");
        }

    });
}

</script>

</body>
</html>