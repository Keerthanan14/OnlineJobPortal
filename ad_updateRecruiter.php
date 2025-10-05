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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword = $_POST['password'];

    // Update query to change only the password
    $updateSql = "UPDATE recruiter SET Password = '$newPassword' WHERE Recruiter_ID = '$recruiterID'";

    if ($db->query($updateSql) === TRUE) {
        echo "<p>Password updated successfully!</p>";
        echo "<a class='btn' href='manageRecruiter.php'>Back to Recruiters</a>";
        exit;
    } else {
        echo "Error updating password: " . $db->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Recruiter Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
        }
        input {
            margin-bottom: 20px;
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
        }
        .btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        .btn:hover {
            background-color: #218838;
        }
        .btn-back {
            background-color: #007bff;
        }
        .btn-back:hover {
            background-color: #0069d9;
        }
    </style>
</head>
<body>

<h1>Update Recruiter Password</h1>
<form method="POST">
    <label for="password">New Password:</label>
    <input type="password" id="password" name="password" required>

    <button class="btn" type="submit">Update Password</button>
</form>

<a class="btn btn-back" href="manageRecruiter.php">Back to Recruiters</a>
<?php include_once "dashboardM.php"; ?>
</body>
</html>
