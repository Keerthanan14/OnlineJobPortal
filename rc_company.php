<?php 
include_once "config/database.php";
include_once "navbar.php";
include_once "rc_profile.php";
include_once "dashboardM.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            overflow-x: hidden;
            margin-top: 100px;
        }
        p {
            color: #000;
            font-size: 0.8rem;
        }
        hr {
            border: 1px solid #000;
        }
        .company-details {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<?php

// Fetch recruiter ID (Manager_ID) - you can change this to fetch dynamically from session or input
$recruiterID = $_SESSION["RecruiterID"]; // For example, recruiter with ID 'RC001'

// SQL query to retrieve company details for the recruiter
$sql = "SELECT * FROM company WHERE Manager_ID = '$recruiterID'";
$result = $db->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<hr>";
        echo "<div class='company-details'>";
        echo "<p>Company Name: " . $row['CompanyName'] . "</p>";
        echo "<p>Email: " . $row['Email'] . "</p>";
        echo "<p>Website: <a href='http://" . $row['CompanyWebsite'] . "' target='_blank'>" . $row['CompanyWebsite'] . "</a></p>";
        echo "<p>Phone: " . $row['Phone'] . "</p>";
        echo "<p>Address: " . $row['Address'] . "</p>";
        echo "<p>Description: " . $row['Description'] . "</p>";
        echo "<p>Company Type: " . $row['CompanyType'] . "</p>";
        echo "<hr>";
        echo "</div>";
    }
} else {
    echo "No companies found for this recruiter.";
}
// Close connection
$db->close();
?>


</body>
</html>
