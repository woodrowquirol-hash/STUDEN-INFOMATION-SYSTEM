<?php
include 'config.php';

$error = "";

if(isset($_POST['submit'])){

    $student_number = $_POST['student_number'];

    $last_name = $_POST['last_name'];
    $first_name = $_POST['first_name'];
    $middle_initial = $_POST['middle_initial'];

    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];
    $guardian_name = $_POST['guardian_name'];
    $guardian_contact = $_POST['guardian_contact'];

    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $department = $_POST['department'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $section = $_POST['section'];
    $student_status = $_POST['student_status'];

    $email = $_POST['email'];
    $password_input = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $created_at = date("Y-m-d H:i:s");

    // ✅ PASSWORD CHECK
    if($password_input !== $confirm_password){
        $error = "Passwords do not match!";
    } else {

        // ✅ CHECK IF EMAIL EXISTS
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $error = "Email already registered!";
        } else {

            // ✅ HASH PASSWORD
            $password = password_hash($password_input, PASSWORD_DEFAULT);

            // ✅ INSERT INTO USERS (ACCOUNT)
            $stmt1 = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'student')");
            $stmt1->bind_param("ss", $email, $password);

            if($stmt1->execute()){

                $user_id = $conn->insert_id;

                // ✅ FILE UPLOAD
                $uploadDir = "uploads/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $cor = time() . "_" . $_FILES['cor']['name'];
                move_uploaded_file($_FILES['cor']['tmp_name'], $uploadDir . $cor);

                // ✅ INSERT INTO STUDENTS (INFO ONLY)
                $stmt2 = $conn->prepare("INSERT INTO students 
                (user_id, student_number, last_name, first_name, middle_initial, contact_number, address, guardian_name, guardian_contact, gender, birthdate, department, course, year_level, section, student_status, cor, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                $stmt2->bind_param(
                    "isssssssssssssssss",
                    $user_id,
                    $student_number,
                    $last_name,
                    $first_name,
                    $middle_initial,
                    $contact_number,
                    $address,
                    $guardian_name,
                    $guardian_contact,
                    $gender,
                    $birthdate,
                    $department,
                    $course,
                    $year_level,
                    $section,
                    $student_status,
                    $cor,
                    $created_at
                );

                if($stmt2->execute()){
                    header("Location: registration_success.php");
                    exit;
                } else {
                    $error = "Student error: " . $stmt2->error;
                }

                $stmt2->close();

            } else {
                $error = "User error: " . $stmt1->error;
            }

            $stmt1->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Registration</title>

<link rel="stylesheet" href="css/rg.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

<div class="container">

    <h2 class="page-header">STUDENT INFOMATION</h2>

    <form id="registrationForm" method="POST" enctype="multipart/form-data">

        <div class="form-grid">

            <div class="left">

                <input type="text" name="student_number" placeholder="Student ID No.">

                <div class="name-row">
                  <input type="text" name="last_name" placeholder="Last Name">
                  <input type="text" name="first_name" placeholder="First Name">
                  <input type="text" name="middle_initial" placeholder="M.I (OPTIONAL)">
                </div>

                <select name="gender">
                    <option value="">Sex</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <label>Birthdate:</label>
                <input type="date" name="birthdate">

                <input type="text" name="email" placeholder="Email">

                <input type="text" name="contact_number" placeholder="Contact No.">
                <input type="text" name="address" placeholder="Address">

                <input type="text" name="guardian_name" placeholder="Guardian's Name">


            </div>

            <!-- RIGHT SIDE (BALANCED) -->
            <div class="right">

                <input type="text" name="guardian_contact" placeholder="Guardian's Contact No.">

                <input type="text" name="department" placeholder="Department">
                <input type="text" name="course" placeholder="Course">
                <input type="text" name="section" placeholder="e.g. section. (Day or Night).">

                <select name="year_level">
                    <option value="">Select Year Level</option>
                    <option>1st Year</option>
                    <option>2nd Year</option>
                    <option>3rd Year</option>
                    <option>4th Year</option>
                </select>

                <select name="student_status">
                    <option value="">Select Status</option>
                    <option>Regular</option>
                    <option>Irregular</option>
                </select>

                <label>Note: Attach your COR he're:</label>
                <input type="file" name="cor">

            </div>

            <!-- FULL WIDTH -->
            <div class="full">

                <!-- PASSWORD -->
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" placeholder="Password">
                    <i class="fa-regular fa-eye toggle-password" id="togglePassword"></i>
                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="password-wrapper">
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
                    <i class="fa-regular fa-eye toggle-password" id="toggleConfirmPassword"></i>
                </div>

                <button type="submit" name="submit">Register</button>

            </div>

        </div>

    </form>

    <?php if($error) echo "<p class='error'>$error</p>"; ?>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const togglePassword = document.getElementById("togglePassword");
    const password = document.getElementById("password");

    const toggleConfirm = document.getElementById("toggleConfirmPassword");
    const confirmPassword = document.getElementById("confirm_password");

    togglePassword.addEventListener("click", function () {
        if (password.type === "password") {
            password.type = "text";
            this.classList.remove("fa-eye");
            this.classList.add("fa-eye-slash");
        } else {
            password.type = "password";
            this.classList.remove("fa-eye-slash");
            this.classList.add("fa-eye");
        }
    });

    toggleConfirm.addEventListener("click", function () {
        if (confirmPassword.type === "password") {
            confirmPassword.type = "text";
            this.classList.remove("fa-eye");
            this.classList.add("fa-eye-slash");
        } else {
            confirmPassword.type = "password";
            this.classList.remove("fa-eye-slash");
            this.classList.add("fa-eye");
        }
    });

});
</script>

<script src="js/rv.js"></script>

</body>
</html>