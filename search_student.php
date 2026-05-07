<?php
include 'config.php';

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$sql = "SELECT * FROM students 
        WHERE student_number LIKE '%$search%'
        OR first_name LIKE '%$search%'
        OR middle_initial LIKE '%$search%'
        OR last_name LIKE '%$search%'
        OR course LIKE '%$search%'
        OR department LIKE '%$search%'
        OR section LIKE '%$search%'
        OR year_level LIKE '%$search%'
        OR student_status LIKE '%$search%'";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()):
?>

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
        echo "<span class='badge rejected'>Rejected</s pan>";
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