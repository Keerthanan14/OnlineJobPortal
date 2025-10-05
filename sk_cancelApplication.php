<?php
include_once "config/database.php"; 
include_once "navbar.php";

if (isset($_GET['job_id'])) {
    $job_id = $_GET['job_id'];
    $seeker_id = $_SESSION["SeekerID"]; // Assuming the seeker ID is stored in the session

    // Prepare the DELETE statement using placeholders
    $sql = "DELETE FROM seeker_job WHERE Job_ID = ? AND Seeker_ID = ?";
    
    $stmt = $db->prepare($sql);
    if ($stmt) {
        // Bind parameters
        $stmt->bind_param("ss", $job_id, $seeker_id);

        // Execute the statement
        if ($stmt->execute()) {
            header("Location: sk_manageJob.php?success=1"); // Redirect back to manage jobs
            exit();
        } else {
            echo "Error: Could not cancel application.";
        }
        
        // Close the statement
        $stmt->close();
    } else {
        echo "Error preparing the statement: " . $db->error;
    }
}
// Close the database connection
$db->close();
?>
