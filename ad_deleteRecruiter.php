<?php
include_once "config/database.php";

// Check if recruiter_id is set
if (!isset($_GET['recruiter_id'])) {
    die("Recruiter ID not specified.");
}

// Get recruiter ID from URL
$recruiterID = $_GET['recruiter_id'];

// Delete query
$sql = "DELETE FROM recruiter WHERE Recruiter_ID = '$recruiterID'";

if ($db->query($sql) === TRUE) {
    echo "<p>Recruiter deleted successfully!</p>";
} else {
    echo "Error deleting recruiter: " . $db->error;
}

// Redirect back to the manage recruiters page
header("Location: manageRecruiter.php");
exit;
