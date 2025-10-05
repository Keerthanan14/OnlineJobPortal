<?php 
include_once "navbar.php"; 
include_once "config/database.php"; 

if (!isset($_SESSION["RecruiterID"])) {
    echo "Please log in to view your profile.";
    exit;
}


$RecruiterID = $_SESSION["RecruiterID"];


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $nic = $_POST['nic'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $username = $_POST['username'];
    $password = $_POST['password']; 

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

  
    $updateQuery = "UPDATE Recruiter SET 
        FirstName = '$firstName', 
        LastName = '$lastName', 
        NIC = '$nic', 
        Email = '$email', 
        DOB = '$dob', 
        Gender = '$gender', 
        Phone = '$phone',
        Username = '$username',
        Password = '$hashedPassword' 
        WHERE Recruiter_ID = '$RecruiterID'";

    if (mysqli_query($db, $updateQuery)) {
       
        header("Location: rc_profile.php?status=success");
        exit;
    } else {
        echo "Error updating profile: " . mysqli_error($db);
    }
}


$query = "SELECT * FROM Recruiter WHERE Recruiter_ID = '$RecruiterID'";
$result = mysqli_query($db, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $Recruiter = mysqli_fetch_assoc($result);
} else {
    echo "Recruiter profile not found.";
    exit;
}
?>


<?php
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    echo "<p style='color:green; text-align: center;'>Profile updated successfully.</p>";
}
?>
<link rel="stylesheet" href="css/profile.css">

<h2><?php echo $_SESSION["Username"]; ?> Profile</h2>

<form class="profile-form" method="POST" action="">
    
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?php echo $Recruiter['Username']; ?>" class="editable" readonly><br>

    <label for="firstName">First Name</label>
    <input type="text" id="firstName" name="firstName" value="<?php echo $Recruiter['FirstName']; ?>" class="editable" readonly><br>

    <label for="lastName">Last Name</label>
    <input type="text" id="lastName" name="lastName" value="<?php echo $Recruiter['LastName']; ?>" class="editable" readonly><br>

    <label for="nic">NIC</label>
    <input type="text" id="nic" name="nic" value="<?php echo $Recruiter['NIC']; ?>" class="editable" readonly><br>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?php echo $Recruiter['Email']; ?>" class="editable" readonly><br>

    <label for="dob">DOB</label>
    <input type="date" id="dob" name="dob" value="<?php echo $Recruiter['DOB']; ?>" class="editable" readonly><br>

    <label for="gender">Gender</label>
    <input type="text" id="gender" name="gender" value="<?php echo $Recruiter['Gender']; ?>" class="editable" readonly><br>

    <label for="phone">Phone</label>
    <input type="text" id="phone" name="phone" value="<?php echo $Recruiter['Phone']; ?>" class="editable" readonly><br>

    <div class="password-field">
        <label id="password-label" for="password">Password</label>
        <input type="password" id="password" name="password" value="<?php echo $Recruiter['Username']; ?>" class="editable" style="display: none;"> 
    </div>
    <button type="button" id="edit-btn" onclick="enableEdit()">Edit Profile</button>
    <button type="submit" id="update-btn">Update</button>
    <button type="button" id="cancel-btn" onclick="cancelEdit()">Cancel</button>
</form>

<script>
    function enableEdit() {
      
        document.querySelectorAll('.editable').forEach(function(field) {
            field.removeAttribute('readonly');
            if (field.id === 'password') {
                field.style.display = 'block'; 
                document.getElementById('password-label').style.display = 'block'; 
            }
        });
 
        document.getElementById('update-btn').style.display = 'inline-block';
        document.getElementById('cancel-btn').style.display = 'inline-block';

        document.getElementById('edit-btn').style.display = 'none';
    }

    function cancelEdit() {

        document.querySelectorAll('.editable').forEach(function(field) {
            field.setAttribute('readonly', true);
            if (field.id === 'password') {
                field.style.display = 'none'; 
                document.getElementById('password-label').style.display = 'none'; 
            }
        });
      
        document.getElementById('update-btn').style.display = 'none';
        document.getElementById('cancel-btn').style.display = 'none';

        document.getElementById('edit-btn').style.display = 'inline-block';
    }
</script>

<?php include_once "dashboardM.php"; ?>
</body>
</html>
