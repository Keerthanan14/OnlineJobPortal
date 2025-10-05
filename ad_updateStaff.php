<?php
include_once "config/database.php";
include_once "navbar.php";
// Check if staff_id is set
if (!isset($_GET['staff_id'])) {
    die("Staff ID not specified.");
}

// Get staff ID from URL
$staffID = $_GET['staff_id'];

// Fetch staff details
$sql = "SELECT * FROM staff WHERE Staff_ID = '$staffID'";
$result = $db->query($sql);
$staff = $result->fetch_assoc();

if (!$staff) {
    die("Staff not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Staff</title>
    <link rel="stylesheet" href="css/ad_updateStaff.css">
</head>
<body>

<div class="form-container">
    <h1>Update Staff</h1>
    <form action="ad_updateStaffProcess.php" method="post">
        <input type="hidden" name="staff_id" value="<?php echo $staff['Staff_ID']; ?>">

        <div class="form-group">
            <label for="firstName">First Name:</label>
            <input type="text" name="first_name" id="firstName" value="<?php echo $staff['FirstName']; ?>" required>
        </div>

        <div class="form-group">
            <label for="lastName">Last Name:</label>
            <input type="text" name="last_name" id="lastName" value="<?php echo $staff['LastName']; ?>" required>
        </div>

        <div class="form-group">
            <label for="nic">NIC:</label>
            <input type="text" name="nic" id="nic" value="<?php echo $staff['NIC']; ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="<?php echo $staff['Email']; ?>" required>
        </div>

        <div class="form-group">
            <label for="dob">Date of Birth:</label>
            <input type="date" name="dob" id="dob" value="<?php echo $staff['DOB']; ?>" required>
        </div>

        <div class="form-group">
            <label for="gender">Gender:</label>
            <select name="gender" id="gender" required>
                <option value="M" <?php echo ($staff['Gender'] == 'M') ? 'selected' : ''; ?>>Male</option>
                <option value="F" <?php echo ($staff['Gender'] == 'F') ? 'selected' : ''; ?>>Female</option>
            </select>
        </div>

        <div class="form-group">
            <label for="salary">Salary:</label>
            <input type="number" name="salary" id="salary" value="<?php echo $staff['Salary']; ?>" required>
        </div>

        <div class="button-group">
            <a class="back-button" href="javascript:history.back()">Go Back</a>
            <input type="submit" value="Update Staff">
        </div>
    </form>
</div>

<script>
    // Restrict date of birth to be at least 16 years ago
    const dobField = document.getElementById('dob');
    const today = new Date();
    const maxDate = new Date(today.getFullYear() - 16, today.getMonth(), today.getDate());
    dobField.max = maxDate.toISOString().split("T")[0];
</script>

<?php include_once "dashboardM.php"; ?>
</body>
</html>
