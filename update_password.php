<?php
include_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $seeker_id = $_POST['seeker_id'];
    $new_password = $_POST['new_password'];

    // Hash the new password
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

    // Update the seeker's password in the database
    $sql = "UPDATE seeker SET Password = ? WHERE Seeker_ID = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param('ss', $hashed_password, $seeker_id);

    if ($stmt->execute()) {
        echo "<script>alert('Password updated successfully!'); </script>";
        header("Location: ad_updateSeeker.php");
        echo "<script>alert('Password updated successfully!'); </script>";
    } else {
        echo "<script>alert('Error updating password.'); window.location.href = 'manage_seekers.php';</script>";
    }

    $stmt->close();
    $db->close();
}
?>
