<?php
include_once "config/database.php";
include_once "navbar.php";

// Fetch all recruiters
$sql = "SELECT * FROM recruiter";
$result = $db->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Recruiters</title>
    <link rel="stylesheet" href="css/ad_manageStaff.css">
    <style>
    .btn-update, .btn-delete,.btn-view {
    padding: 10px 20px;
    color: white;
    border: none;
    margin: 4px;
    border-radius: 5px;
    text-decoration: none;
    transition: background-color 0.3s, transform 0.3s;
    cursor: pointer; 
    }
    .btn-view{
        background-color: green;
    }
    </style>
</head>
<body>

<div class="container">
    <h1>Manage Recruiters</h1>
    <table>
        <tr>
            <th>Recruiter ID</th>
            <th>Name</th>
            <th>NIC</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['Recruiter_ID']; ?></td>
            <td><?php echo $row['FirstName'].$row['LastName']; ?></td>
            <td><?php echo $row['NIC']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td>
                <a class="btn-view" href="ad_viewRecruiter.php?recruiter_id=<?php echo $row['Recruiter_ID']; ?>">View</a>
                <!-- <a class="btn-update" href="ad_updateRecruiter.php?recruiter_id=<?php //echo $row['Recruiter_ID']; ?>">Update</a> -->
                <a class="btn-delete" href="ad_deleteRecruiter.php?recruiter_id=<?php echo $row['Recruiter_ID']; ?>" onclick="return confirm('Are you sure you want to delete this recruiter?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php include_once "dashboardM.php"; ?>
</body>
</html>
