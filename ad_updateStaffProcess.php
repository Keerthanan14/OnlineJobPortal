<?php
include_once "config/database.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get staff details from the form
    $staffID = $_POST['staff_id'];
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $nic = $_POST['nic'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $salary = $_POST['salary'];

    // Update staff details in the database
    $sql = "UPDATE staff SET 
                FirstName = '$firstName', 
                LastName = '$lastName', 
                NIC = '$nic', 
                Email = '$email', 
                DOB = '$dob', 
                Gender = '$gender', 
                Salary = '$salary' 
            WHERE Staff_ID = '$staffID'";

    if ($db->query($sql) === TRUE) {
        echo "Staff updated successfully.";
    } else {
        echo "Error updating staff: " . $db->error;
    }

    $db->close();
    header("Location: ad_manageStaff.php"); // Redirect back to manage staff page
    exit();
}
?>
