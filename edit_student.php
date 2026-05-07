<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: admin_login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: admin_dashboard.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("
    SELECT students.*, users.email 
    FROM students 
    JOIN users ON students.user_id = users.id 
    WHERE students.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows != 1){
    echo "Student not found.";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Information</title>
    <link rel="stylesheet" href="css/edit.css">
</head>
<body>

<div class="container">

<!-- ============================= -->
<!-- TOP BACK BUTTON -->
<div class="top-bar">
    <a href="admin_dashboard.php" class="back-btn">← Back</a>
</div>

<h2>
Student Record: 
<?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?>
</h2>

<form action="update_student.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<div class="form-grid">

<!-- LEFT -->
<div class="left">

<label>Student Number:</label>
<input type="text" name="student_number" value="<?php echo htmlspecialchars($row['student_number']); ?>" required>

<label>Full Name:</label>
<div class="name-row">
    <input type="text" name="last_name" value="<?php echo htmlspecialchars($row['last_name']); ?>" required>
    <input type="text" name="first_name" value="<?php echo htmlspecialchars($row['first_name']); ?>" required>
    <input type="text" name="middle_initial" value="<?php echo htmlspecialchars($row['middle_initial']); ?>">
</div>

<label>Email:</label>
<input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" readonly>

<label>Contact Number:</label>
<input type="text" name="contact_number" value="<?php echo htmlspecialchars($row['contact_number']); ?>">

<label>Address:</label>
<input type="text" name="address" value="<?php echo htmlspecialchars($row['address']); ?>">

<label>Department:</label>
<input type="text" name="department" value="<?php echo htmlspecialchars($row['department']); ?>" required>

<label>Course:</label>
<input type="text" name="course" value="<?php echo htmlspecialchars($row['course']); ?>" required>

</div>

<!-- RIGHT -->
<div class="right">

<label>Section:</label>
<input type="text" name="section" value="<?php echo htmlspecialchars($row['section']); ?>" required>


<label>Year Level:</label>
<select name="year_level">
    <option <?php if($row['year_level']=='1st Year') echo 'selected'; ?>>1st Year</option>
    <option <?php if($row['year_level']=='2nd Year') echo 'selected'; ?>>2nd Year</option>
    <option <?php if($row['year_level']=='3rd Year') echo 'selected'; ?>>3rd Year</option>
    <option <?php if($row['year_level']=='4th Year') echo 'selected'; ?>>4th Year</option>
</select>

<label>Status:</label>
<select name="student_status">
    <option <?php if($row['student_status']=='Regular') echo 'selected'; ?>>Regular</option>
    <option <?php if($row['student_status']=='Irregular') echo 'selected'; ?>>Irregular</option>
</select>

<label>Gender:</label>
<select name="gender">
    <option <?php if($row['gender']=='Male') echo 'selected'; ?>>Male</option>
    <option <?php if($row['gender']=='Female') echo 'selected'; ?>>Female</option>
</select>

<label>Birthdate:</label>
<input type="date" name="birthdate" value="<?php echo htmlspecialchars($row['birthdate']); ?>">

<label>Guardian Name:</label>
<input type="text" name="guardian_name" value="<?php echo htmlspecialchars($row['guardian_name']); ?>">

<label>Guardian Contact:</label>
<input type="text" name="guardian_contact" value="<?php echo htmlspecialchars($row['guardian_contact']); ?>">

</div>

</div>

<!-- ============================= -->
<!-- COR SECTION -->
<div class="cor-section">

<h3>Certificate of Registration (COR)</h3>

<div class="cor-card">

<div class="cor-left">

<?php if(!empty($row['cor'])): ?>

<p class="cor-file">📄 COR Uploaded</p>

<div class="cor-buttons">
    <a href="uploads/<?php echo $row['cor']; ?>" target="_blank" class="cor-view-btn">
        Preview
    </a>

    <a href="uploads/<?php echo $row['cor']; ?>" download class="cor-download-btn">
        Download
    </a>
</div>

<?php else: ?>
<p class="cor-empty">No COR uploaded yet.</p>
<?php endif; ?>

</div>

<div class="cor-right">

<h4>Status</h4>

<?php
$status = (!empty($row['cor_status'])) ? $row['cor_status'] : 'Pending';
$class = "status-pending";

if($status == "Approved") $class = "status-approved";
if($status == "Rejected") $class = "status-rejected";
?>

<p class="cor-status <?php echo $class; ?>">
<?php echo $status; ?>
</p>

</div>

</div>
</div>

<!-- ============================= -->
<!-- ACTION BUTTONS -->
<div class="action-block">

<button type="submit" class="update-btn">
Update Student
</button>

</div>

</form>
</div>

</body>
</html>