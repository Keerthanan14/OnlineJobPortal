<?php
include_once "config/database.php";

// Check if seeker_id is set
if (!isset($_GET['seeker_id'])) {
    die("Seeker ID not specified.");
}

// Get seeker ID from URL
$seekerID = $_GET['seeker_id'];

// Delete seeker from the database
$sql = "DELETE FROM seeker WHERE Seeker_ID = '$seekerID'";

if ($db->query($sql) === TRUE) {
    echo "Seeker deleted successfully.";
} else {
    echo "Error deleting seeker: " . $db->error;
}

$db->close();
header("Location: ad_manageSeeker.php"); // Redirect back to manage seekers page
exit();
?>
