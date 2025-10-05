<?php
// Include the database configuration file
include_once "config/database.php";
include_once "navbar.php";

// Function to generate a new Staff_ID
function generateStaffID($db) {
    // Query to get the last Staff_ID from the staff table
    $sql = "SELECT Staff_ID FROM staff ORDER BY Staff_ID DESC LIMIT 1";
    $result = $db->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lastStaffID = $row['Staff_ID'];

        // Extract the numeric part after 'ST' and increment it
        $lastNumericPart = (int) substr($lastStaffID, 2); // Extract number after 'ST'
        $newNumericPart = str_pad($lastNumericPart + 1, 3, '0', STR_PAD_LEFT); // Increment and pad with zeros
    } else {
        // If no records, start from ST001
        $newNumericPart = '001';
    }

    return 'ST' . $newNumericPart; // Return the new Staff_ID
}

// Generate the new Staff_ID
$newStaffID = generateStaffID($db);

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form input
    $firstName = $_POST['FirstName'];
    $lastName = $_POST['LastName'];
    $nic = $_POST['NIC'];
    $email = $_POST['Email'];
    $dob = $_POST['DOB'];
    $gender = $_POST['Gender'];
    $salary = $_POST['Salary'];
    $hireDate = $_POST['HireDate'];
    $roleType = $_POST['Role_Type'];
    $username = $_POST['Username'];
    $password = password_hash($_POST['Password'], PASSWORD_DEFAULT); // Secure password hashing

    // SQL query to insert new staff record
    $sql = "INSERT INTO staff (Staff_ID, FirstName, LastName, NIC, Email, DOB, Gender, Salary, HireDate, Role_Type, Username, Password) 
            VALUES ('$newStaffID', '$firstName', '$lastName', '$nic', '$email', '$dob', '$gender', '$salary', '$hireDate', '$roleType', '$username', '$password')";

    if ($db->query($sql)) {
        echo "<script>alert('Staff member added successfully!'); window.location.href='ad_manageStaff.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $db->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Staff</title>
   <link rel="stylesheet" href="css/ad_addStaff.css">

<script>
        // Function to set the current date as the default value for HireDate
        function setHireDate() {
            const today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
            document.getElementById('HireDate').value = today;     // Set today's date as the value for HireDate
        }

        // Function to set the max date for Date of Birth to ensure age is at least 18 years
        function setMaxDOB() {
            const today = new Date();
            const eighteenYearsAgo = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());
            document.getElementById('DOB').max = eighteenYearsAgo.toISOString().split('T')[0]; // Set max date for DOB
        }

        // Call the functions when the page loads
        window.onload = function() {
            setHireDate();
            setMaxDOB();
        };
    </script>
</head>
<body>

<h1>Add New Staff</h1>
<form action="ad_addStaff.php" method="POST">

    <div class="form-group">
        <label for="Staff_ID">Staff ID (Auto-generated):</label>
        <input type="text" id="Staff_ID" name="Staff_ID" value="<?php echo $newStaffID; ?>" disabled>
    </div>

    <div class="form-group">
        <label for="FirstName">First Name:</label>
        <input type="text" id="FirstName" name="FirstName" required>
    </div>

    <div class="form-group">
        <label for="LastName">Last Name:</label>
        <input type="text" id="LastName" name="LastName" required>
    </div>

    <div class="form-group">
        <label for="NIC">NIC:</label>
        <input type="text" id="NIC" name="NIC" required>
    </div>

    <div class="form-group">
        <label for="Email">Email:</label>
        <input type="email" id="Email" name="Email" required>
    </div>

    <div class="form-group">
        <label for="DOB">Date of Birth:</label>
        <input type="date" id="DOB" name="DOB" required>
    </div>

    <div class="form-group">
        <label for="Gender">Gender:</label>
        <select id="Gender" name="Gender" required>
            <option value="M">Male</option>
            <option value="F">Female</option>
        </select>
    </div>

    <div class="form-group">
        <label for="Salary">Salary:</label>
        <input type="number" id="Salary" name="Salary" step="0.01" required>
    </div>

    <div class="form-group">
        <label for="HireDate">Hire Date:</label>
        <input type="date" id="HireDate" name="HireDate" required>
    </div>

    <div class="form-group">
        <label for="Role_Type">Role Type:</label>
        <select id="Role_Type" name="Role_Type" required>
            <option value="Admin">Admin</option>
            <option value="Staff">Staff</option>
        </select>
    </div>

    <div class="form-group">
        <label for="Username">Username:</label>
        <input type="text" id="Username" name="Username" required>
    </div>

    <div class="form-group">
        <label for="Password">Password:</label>
        <input type="password" id="Password" name="Password" required>
    </div>

    <button type="submit">Add Staff</button>
</form>


<?php include_once "dashboardM.php"; ?>

</body>
</html>
