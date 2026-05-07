<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* FIX: get student + email from users table */
$stmt = $conn->prepare("
    SELECT students.*, users.email 
    FROM students 
    JOIN users ON students.user_id = users.id 
    WHERE students.user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if(!$student){
    echo "No student record found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link rel="stylesheet" href="css/studentdas.css">
</head>

<body>

<div class="container">

<div class="header-actions">

    <a href="change_password.php" class="action-btn change-btn">
        🔒 Change Password
    </a>

    <a href="student_logout.php" class="action-btn logout-btn"
       onclick="return confirm('Are you sure you want to logout?');">
        🚪 Logout
    </a>

</div>

<h2>
Welcome,
<?php echo htmlspecialchars($student['first_name'] . " " . $student['middle_initial'] . " " . $student['last_name']); ?>
</h2>

<h3>Your Information</h3>

<form method="POST" action="update_student_info.php">

<input type="hidden" name="id" value="<?php echo $student['id']; ?>">

<div class="form-grid">

<!-- LEFT -->
<div class="left">

<label>Full Name:</label>

<div class="name-row">
    <input type="text" name="last_name"
        value="<?php echo htmlspecialchars($student['last_name']); ?>">

    <input type="text" name="first_name"
        value="<?php echo htmlspecialchars($student['first_name']); ?>">

    <input type="text" name="middle_initial"
        value="<?php echo htmlspecialchars($student['middle_initial']); ?>">
</div>

<label>Email:</label>
<input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" readonly>

<label>Contact Number:</label>
<input type="text" name="contact_number" value="<?php echo htmlspecialchars($student['contact_number']); ?>">

<label>Address:</label>
<input type="text" name="address" value="<?php echo htmlspecialchars($student['address']); ?>">

<label>Department:</label>
<input type="text" name="department" value="<?php echo htmlspecialchars($student['department']); ?>">

<label>Course:</label>
<input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>">

<label>Section:</label>
<input type="text" name="section" value="<?php echo htmlspecialchars($student['section']); ?>">

</div>

<!-- RIGHT -->
<div class="right">

<label>Year Level:</label>
<select name="year_level">
    <option <?php if($student['year_level']=='1st Year') echo 'selected'; ?>>1st Year</option>
    <option <?php if($student['year_level']=='2nd Year') echo 'selected'; ?>>2nd Year</option>
    <option <?php if($student['year_level']=='3rd Year') echo 'selected'; ?>>3rd Year</option>
    <option <?php if($student['year_level']=='4th Year') echo 'selected'; ?>>4th Year</option>
</select>

<label>Status:</label>
<select name="student_status">
    <option <?php if($student['student_status']=='Regular') echo 'selected'; ?>>Regular</option>
    <option <?php if($student['student_status']=='Irregular') echo 'selected'; ?>>Irregular</option>
</select>

<label>Gender:</label>
<select name="gender">
    <option <?php if($student['gender']=='Male') echo 'selected'; ?>>Male</option>
    <option <?php if($student['gender']=='Female') echo 'selected'; ?>>Female</option>
</select>

<label>Birthdate:</label>
<input type="date" name="birthdate" value="<?php echo $student['birthdate']; ?>">

<label>Guardian Name:</label>
<input type="text" name="guardian_name" value="<?php echo htmlspecialchars($student['guardian_name']); ?>">

<label>Guardian Contact:</label>
<input type="text" name="guardian_contact" value="<?php echo htmlspecialchars($student['guardian_contact']); ?>">

</div>

</div>

</form>

<!-- ============================= -->
<!-- COR SECTION -->
<div class="cor-section">

<h3>Certificate of Registration (COR)</h3>

<div class="cor-card">

<!-- LEFT -->
<div class="cor-left">

<?php if(!empty($student['cor'])): ?>

<p class="cor-file">📄 COR Uploaded</p>

<div class="cor-buttons">
    <button type="button" onclick="openPreview('<?php echo $student['cor']; ?>')">
        Preview
    </button>

    <a href="uploads/<?php echo $student['cor']; ?>" download>
        Download
    </a>
</div>

<?php else: ?>
<p class="no-cor">No COR uploaded yet.</p>
<?php endif; ?>

</div>

<!-- RIGHT -->
<div class="cor-right">

<h4>Status</h4>

<?php
$status = (!empty($student['cor_status'])) ? $student['cor_status'] : 'Pending';
$class = "status-pending";

if($status == "Approved") $class = "status-approved";
if($status == "Rejected") $class = "status-rejected";
?>

<p class="cor-status <?php echo $class; ?>">
    <?php echo $status; ?>
</p>

</div>

</div>

<!-- COR UPLOAD -->
<div class="cor-upload">

<form action="upload_cor.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

    <div class="cor-upload-box">

        <input type="file" name="cor_file" id="cor_file" accept=".jpg,.jpeg,.png,.pdf" required>

        <label for="cor_file" class="file-btn">Choose File</label>

        <span id="file-name">No file chosen</span>

        <button type="submit" class="upload-btn">Upload COR</button>

    </div>

</form>

</div>

<div class="update-container">
    <button type="button" onclick="document.querySelector('form').submit();">
        Update Info
    </button>
</div>

</div>

</div>

<script>
function openPreview(file){
    window.open("uploads/" + file, "_blank");
}

document.getElementById("cor_file").addEventListener("change", function () {
    let fileName = this.files.length > 0 ? this.files[0].name : "No file chosen";
    document.getElementById("file-name").textContent = fileName;
});
</script>

</body>
</html>