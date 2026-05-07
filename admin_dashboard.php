<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

/* DELETE MULTIPLE */
if(isset($_POST['delete_selected']) && !empty($_POST['selected_ids'])){
    $ids = array_map('intval', $_POST['selected_ids']);
    $ids = implode(',', $ids);

    $conn->query("DELETE FROM students WHERE id IN ($ids)");
    header("Location: admin_dashboard.php");
    exit;
}

/* FETCH DEFAULT */
$result = $conn->query("SELECT * FROM students");

/* STATS */
$total = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$regular = $conn->query("SELECT COUNT(*) as count FROM students WHERE student_status='Regular'")->fetch_assoc()['count'];
$irregular = $conn->query("SELECT COUNT(*) as count FROM students WHERE student_status='Irregular'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="css/admin.css">
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <h2 class="logo">SIS Admin</h2>

        <a href="#" class="active">Dashboard</a>
        
        <!-- STATS -->
        <div class="sidebar-stats">

            <div class="stat-box">
                <h4>Total Students</h4>
                <p><?php echo $total; ?></p>
            </div>

            <div class="stat-box">
                <h4>Regular Students</h4>
                <p><?php echo $regular; ?></p>
            </div>

            <div class="stat-box">
                <h4>Irregular Students</h4>
                <p><?php echo $irregular; ?></p>
            </div>

        </div>

        <a href="login.php" class="logout-button"
           onclick="return confirm('Are you sure you want to logout?');">
           Logout
        </a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <h2 class="page-header">
            Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>
        </h2>

        <!-- SEARCH -->
        <div class="search">
            <div class="search-wrapper">
                <input 
                    type="text" 
                    id="searchInput"
                    placeholder="Search student no., name, department, course, section..."
                >
            </div>
        </div>

        <form method="POST">

        <div class="table-container">

            <button type="submit" name="delete_selected"
            onclick="return confirmDelete();"
            class="delete-btn">
            Delete Selected
            </button>

            <table>
                <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>ID</th>
                    <th>Student No.</th>
                    <th>Full Name</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>Status</th>
                    <th>COR</th>
                    <th>Actions</th>
                </tr>
                </thead>

                <tbody id="tableBody">
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>

                    <td>
                        <input type="checkbox" name="selected_ids[]" value="<?php echo $row['id']; ?>">
                    </td>

                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['student_number']); ?></td>

                    <td>
                        <?php echo htmlspecialchars($row['first_name']." ".$row['middle_initial']." ".$row['last_name']); ?>
                    </td>

                    <td><?php echo htmlspecialchars($row['course']); ?></td>
                    <td><?php echo $row['year_level']; ?></td>
                    <td><?php echo $row['student_status']; ?></td>

                    <td>
                    <?php
                    $cor_status = !empty($row['cor_status']) ? $row['cor_status'] : 'Pending';

                    if($cor_status == "Approved"){
                        echo "<span class='badge approved'>Approved</span>";
                    }
                    elseif($cor_status == "Rejected"){
                        echo "<span class='badge rejected'>Rejected</span>";
                    }
                    else{
                        echo "<span class='badge pending'>Pending</span>";
                    }
                    ?>
                    </td>

                    <td class="actions">

                        <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="edit-button">View</a>

                        <a href="update_status.php?id=<?php echo $row['id']; ?>&cor_status=Approved" class="approve-btn">Approve</a>

                        <a href="update_status.php?id=<?php echo $row['id']; ?>&cor_status=Rejected" class="reject-btn">Reject</a>

                    </td>

                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>

        </div>

        </form>

    </main>

</div>

<script>
// SELECT ALL
document.getElementById("selectAll").addEventListener("change", function () {
    let boxes = document.querySelectorAll('input[name="selected_ids[]"]');
    boxes.forEach(cb => cb.checked = this.checked);
});

// SEARCH
const searchInput = document.getElementById("searchInput");
const tableBody = document.getElementById("tableBody");

searchInput.addEventListener("keyup", function () {
    let query = this.value;

    fetch("search_student.php?search=" + encodeURIComponent(query))
        .then(response => response.text())
        .then(data => {
            tableBody.innerHTML = data;
        });
});

// DELETE
function confirmDelete() {
    const selected = document.querySelectorAll('input[name="selected_ids[]"]:checked');

    if (selected.length === 0) {
        alert("Please select at least one student to delete.");
        return false;
    }

    return confirm("Are you sure you want to delete selected students?");
}
</script>

</body>
</html>