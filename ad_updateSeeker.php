<?php
include_once "config/database.php";

// Check if seeker_id is set
if (!isset($_GET['seeker_id'])) {
    die("Seeker ID not specified.");
}

// Get seeker ID from URL
$seekerID = $_GET['seeker_id'];

// Fetch seeker details
$sql = "SELECT * FROM seeker WHERE Seeker_ID = '$seekerID'";
$result = $db->query($sql);
$seeker = $result->fetch_assoc();

if (!$seeker) {
    die("Seeker not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Seeker Password</title>
</head>
<body>

<h1>Update Password for <?php echo $seeker['FirstName'] . " " . $seeker['LastName']; ?></h1>
<form action="updateSeekerPassword.php" method="post">
    <input type="hidden" name="seeker_id" value="<?php echo $seeker['Seeker_ID']; ?>">

    <label for="password">New Password:</label>
    <input type="password" name="password" id="password" required>

    <input type="submit" value="Update Password">
</form>

<a class="btn" href="ad_manageSeeker.php">Back to Seekers</a>

</body>
</html>
