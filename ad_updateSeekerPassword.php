<?php
include_once "config/database.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get seeker details from the form
    $seekerID = $_POST['seeker_id'];
    $newPassword = $_POST['password'];

    // Update seeker's password in the database
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT); // Hash the password
    $sql = "UPDATE seeker SET Password = '$hashedPassword' WHERE Seeker_ID = '$seekerID'";

    if ($db->query($sql) === TRUE) {
        echo "Password updated successfully.";
    } else {
        echo "Error updating password: " . $db->error;
    }

    $db->close();
    header("Location: ad_manageSeeker.php"); // Redirect back to manage seekers page
    exit();
}
?>
