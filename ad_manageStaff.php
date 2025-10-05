<?php include_once "navbar.php"; ?>
<?php include_once "config/database.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Staff</title>
   <link rel="stylesheet" href="css/ad_manageStaff.css">
</head>
<body>

<h1>Manage Staff</h1>

<?php
// Fetch staff details
$sql = "SELECT Staff_ID, FirstName, LastName, NIC, HireDate,Email,DOB FROM staff WHERE Staff_ID != 'ST001'";
$result = $db->query($sql);

if ($result->num_rows > 0) {
    // Display staff information
    echo "<table>
            <tr>
                <th>Staff ID</th>
                <th> Name</th>
                <th>Email</th>
                <th>NIC</th>
                <th>Hire Date</th>
                <th>Action</th>
            </tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Staff_ID'] . "</td>";
        echo "<td>" . $row['FirstName'] .$row['LastName']."</td>";
        echo "<td>" . $row['Email'] . "</td>";
        echo "<td>" . $row['NIC'] . "</td>";
        echo "<td>" . $row['HireDate'] . "</td>";
        echo "<td>
                <a class='btn-update' href='ad_updateStaff.php?staff_id=" . $row['Staff_ID'] . "'>Update</a>
                <a class='btn-delete'onclick='deleteStaff(\"" . $row['Staff_ID'] . "\")'>Delete</a>
              </td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No staff found.</p>";
}
$db->close();
?>

<?php include_once "dashboardM.php"; ?>

<script>
function deleteStaff(staffID) {
    if (confirm('Are you sure you want to delete this staff member?')) {
        window.location.href = 'ad_deleteStaff.php?staff_id=' + staffID;
    }
}
</script>

</body>
</html>
