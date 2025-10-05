<?php
include_once "config/database.php";
include_once "navbar.php";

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
    <title>Seeker Details</title>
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
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        p {
            font-size: 16px;
            line-height: 1.5;
            color: #555;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Seeker Details</h1>
    <p><strong>First Name:</strong> <?php echo htmlspecialchars($seeker['FirstName']); ?></p>
    <p><strong>Last Name:</strong> <?php echo htmlspecialchars($seeker['LastName']); ?></p>
    <p><strong>NIC:</strong> <?php echo htmlspecialchars($seeker['NIC']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($seeker['Email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($seeker['Phone']); ?></p>
    <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($seeker['DOB']); ?></p>
    <p><strong>Gender:</strong> <?php echo htmlspecialchars($seeker['Gender']); ?></p>

    <a class="btn" href="ad_manageSeeker.php">Back to Seekers</a>
</div>

<?php include_once "dashboardM.php"; ?>
</body>
</html>
