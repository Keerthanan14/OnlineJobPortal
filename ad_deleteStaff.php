<?php
include_once "config/database.php";

// Get staff ID from URL
$staffID = $_GET['staff_id'];

// Delete staff from the database
$sql = "DELETE FROM staff WHERE Staff_ID = '$staffID'";
if ($db->query($sql) === TRUE) {
    echo "Staff deleted successfully.";
} else {
    echo "Error deleting staff: " . $db->error;
}

$db->close();
header("Location: ad_manageStaff.php"); // Redirect back to manage staff page
exit();
?>
