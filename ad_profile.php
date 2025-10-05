<?php 
// Include necessary files
include_once "navbar.php"; 
include_once "config/database.php"; 

// Check if the admin is logged in
if (!isset($_SESSION['StaffID'])) {
    echo "Please log in to view your profile.";
    exit;
}

// Get the logged-in admin's Staff_ID from the session
$staffID = $_SESSION['StaffID'];

// Handle form submission for updating profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve input
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $nic = $_POST['nic'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $salary = $_POST['salary'];
    $hireDate = $_POST['hireDate'];
    $username = $_POST['username'];
    $password = $_POST['password']; // Handle password change

    // Hash the password before saving it to the database
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Update the admin profile in the database
    $updateQuery = "UPDATE staff SET 
        FirstName = '$firstName', 
        LastName = '$lastName', 
        NIC = '$nic', 
        Email = '$email', 
        DOB = '$dob', 
        Gender = '$gender', 
        Salary = '$salary', 
        HireDate = '$hireDate', 
        Username = '$username',
        Password = '$hashedPassword' 
        WHERE Staff_ID = '$staffID'";

    if (mysqli_query($db, $updateQuery)) {
        // Redirect back to the profile page with a success message
        header("Location: ad_profile.php?status=success");
        exit;
    } else {
        echo "Error updating profile: " . mysqli_error($db);
    }
}

// Fetch the admin profile details from the database
$query = "SELECT * FROM staff WHERE Staff_ID = '$staffID'";
$result = mysqli_query($db, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
} else {
    echo "Admin profile not found.";
    exit;
}
?>

<!-- Display success message after profile update -->
<?php
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    echo "<p style='color:green; text-align: center;'>Profile updated successfully.</p>";
}
?>
<link rel="stylesheet" href="css/profile.css">
<!-- HTML form to display the admin profile -->
<h2>Admin Profile</h2>

<form class="profile-form" method="POST" action="">
    <label for="staffID">Staff ID</label>
    <input type="text" id="staffID" name="staffID" value="<?php echo $admin['Staff_ID']; ?>" readonly><br>

    <label for="firstName">First Name</label>
    <input type="text" id="firstName" name="firstName" value="<?php echo $admin['FirstName']; ?>" class="editable" readonly><br>

    <label for="lastName">Last Name</label>
    <input type="text" id="lastName" name="lastName" value="<?php echo $admin['LastName']; ?>" class="editable" readonly><br>

    <label for="nic">NIC</label>
    <input type="text" id="nic" name="nic" value="<?php echo $admin['NIC']; ?>" class="editable" readonly><br>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?php echo $admin['Email']; ?>" class="editable" readonly><br>

    <label for="dob">DOB</label>
    <input type="date" id="dob" name="dob" value="<?php echo $admin['DOB']; ?>" class="editable" readonly><br>

    <label for="gender">Gender</label>
    <input type="text" id="gender" name="gender" value="<?php echo $admin['Gender']; ?>" class="editable" readonly><br>

    <label for="salary">Salary</label>
    <input type="text" id="salary" name="salary" value="<?php echo $admin['Salary']; ?>" class="editable" readonly><br>

    <label for="hireDate">Hire Date</label>
    <input type="date" id="hireDate" name="hireDate" value="<?php echo $admin['HireDate']; ?>" class="editable" readonly><br>

    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?php echo $admin['Username']; ?>" class="editable" readonly><br>

    <div class="password-field">
        <label id="password-label" for="password">Password</label>
        <input type="password" id="password" name="password" value="<?php echo $admin['Username']; ?>" class="editable" style="display: none;"> <!-- Hidden by default -->
    </div>

    <button type="button" id="edit-btn" onclick="enableEdit()">Edit Profile</button>
    <button type="submit" id="update-btn">Update</button>
    <button type="button" id="cancel-btn" onclick="cancelEdit()">Cancel</button>
</form>

<script>
    function enableEdit() {
        // Enable all editable fields
        document.querySelectorAll('.editable').forEach(function(field) {
            field.removeAttribute('readonly');
            if (field.id === 'password') {
                field.style.display = 'block'; // Show the password field
                document.getElementById('password-label').style.display = 'block'; // Show the password label
            }
        });
        // Show the update and cancel buttons
        document.getElementById('update-btn').style.display = 'inline-block';
        document.getElementById('cancel-btn').style.display = 'inline-block';
        // Hide the edit button
        document.getElementById('edit-btn').style.display = 'none';
    }

    function cancelEdit() {
        // Disable form fields
        document.querySelectorAll('.editable').forEach(function(field) {
            field.setAttribute('readonly', true);
            if (field.id === 'password') {
                field.style.display = 'none'; // Hide the password field
                document.getElementById('password-label').style.display = 'none'; // Hide the password label
            }
        });
        // Hide the update and cancel buttons
        document.getElementById('update-btn').style.display = 'none';
        document.getElementById('cancel-btn').style.display = 'none';
        // Show the edit button
        document.getElementById('edit-btn').style.display = 'inline-block';
    }
</script>

<?php include_once "dashboardM.php"; ?>
</body>
</html>
