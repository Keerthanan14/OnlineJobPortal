<?php
include_once "config/database.php";
include_once "navbar.php";
// Fetch all seekers from the database
$sql = "SELECT * FROM seeker";
$result = $db->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Seekers</title>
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

<h1>Manage Seekers</h1>
<table>
    <tr>
        <th>Seeker ID</th>
        <th>Name</th>
        <th>NIC</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>
    <?php 
     $sql = "SELECT Seeker_ID, FirstName, LastName, NIC,Email FROM seeker";
     ?>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['Seeker_ID']; ?></td>
            <td><?php echo $row['FirstName'].$row['LastName']; ?></td>
            <td><?php echo $row['NIC']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td>
                <a class="btn-view" href="ad_viewSeeker.php?seeker_id=<?php echo $row['Seeker_ID']; ?>">View</a>
                <!-- <a class="btn-update" href="ad_updateSeeker.php?seeker_id=<?php //echo $row['Seeker_ID']; ?>">Update</a> -->
                <a class="btn-delete" href="ad_deleteSeeker.php?seeker_id=<?php echo $row['Seeker_ID']; ?>" onclick="return confirm('Are you sure you want to delete this seeker?');">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>
<?php include_once "dashboardM.php";?>
</body>
</html>
