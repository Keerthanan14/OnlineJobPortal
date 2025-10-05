<?php
include_once "config/database.php";
include_once "navbar.php";

// Check if recruiter_id is set
if (!isset($_GET['recruiter_id'])) {
    die("Recruiter ID not specified.");
}

// Get recruiter ID from URL
$recruiterID = $_GET['recruiter_id'];

// Fetch recruiter details
$sql = "SELECT * FROM recruiter WHERE Recruiter_ID = '$recruiterID'";
$result = $db->query($sql);
$recruiter = $result->fetch_assoc();

if (!$recruiter) {
    die("Recruiter not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recruiter Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
            overflow: hidden;
        }
        h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 20px;
        }
        p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 10px;
        }
        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            margin-top: 20px;
            display: inline-block;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .details-container {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        .details-container p {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="details-container">
    <h1>Recruiter Details</h1>
    <p><strong>First Name:</strong> <?php echo $recruiter['FirstName']; ?></p>
    <p><strong>Last Name:</strong> <?php echo $recruiter['LastName']; ?></p>
    <p><strong>NIC:</strong> <?php echo $recruiter['NIC']; ?></p>
    <p><strong>Email:</strong> <?php echo $recruiter['Email']; ?></p>
    <p><strong>Phone:</strong> <?php echo $recruiter['Phone']; ?></p>
    <p><strong>Date of Birth:</strong> <?php echo $recruiter['DOB']; ?></p>
    <p><strong>Gender:</strong> <?php echo $recruiter['Gender']; ?></p>

    <a class="btn" href="ad_manageRecruiter.php">Back to Recruiters</a>
</div>

<?php include_once "dashboardM.php"; ?>

</body>
</html>
