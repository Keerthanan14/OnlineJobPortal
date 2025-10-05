<?php
// Include the database connection file
include_once "config/database.php";
include_once "navbar.php";

// Check if a delete request has been made
if (isset($_GET['delete_id'])) {
    $deleteID = $_GET['delete_id'];
    
    // Prepare and execute the delete query
    $sqlDelete = "DELETE FROM contact WHERE Message_ID = '$deleteID'";
    if ($db->query($sqlDelete) === TRUE) {
        echo "<script>alert('Message deleted successfully!');</script>";
        // Redirect to refresh the page
        echo "<script>window.location.href = 'ad_viewFeedback.php';</script>";
        exit();
    } else {
        echo "Error deleting record: " . $db->error;
    }
}

// Fetch messages from the contact table
$sql = "SELECT * FROM contact";
$result = $db->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback</title>
   <link rel="stylesheet" href="css/ad_viewFeetback.css">
</head>
<body>

<h1>View Feedback</h1>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Sender Type</th>
            <th>Sender ID</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Check if there are any results
        if ($result->num_rows > 0) {
            // Loop through the results and display each row
            while ($row = $result->fetch_assoc()) {
                // Determine if the message is from a recruiter or a job seeker
                if ($row['Recruiter_ID']) {
                    $senderType = "Recruiter";
                    $senderID = $row['Recruiter_ID'];
                } else if ($row['Seeker_ID']) {
                    $senderType = "Job Seeker";
                    $senderID = $row['Seeker_ID'];
                } else {
                    $senderType = "Unknown";
                    $senderID = "N/A";
                }
        ?>
                <tr>
                    <td><?php echo $row['FirstName'].$row['LastName']; ?></td>
                    <td><?php echo $row['Email']; ?></td>
                    <td><?php echo $row['Message']; ?></td>
                    <td><?php echo $senderType; ?></td>
                    <td><?php echo $senderID; ?></td>
                    <td>
                        <a class="delete-btn" href="ad_viewFeedback.php?delete_id=<?php echo $row['Message_ID']; ?>" onclick="return confirm('Are you sure you want to delete this message?');">Delete</a>
                    </td>
                </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='8'>No feedback messages found.</td></tr>";
        }
        ?>
    </tbody>
</table>


<?php include_once "dashboardM.php"; ?>

</body>
</html>
