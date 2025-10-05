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
    .btn-update, .btn-delete, .btn-view {
        padding: 10px 20px;
        color: white;
        border: none;
        margin: 4px;
        border-radius: 5px;
        text-decoration: none;
        transition: background-color 0.3s, transform 0.3s;
        cursor: pointer; 
    }
    .btn-view { background-color: green; }
    .btn-update { background-color: orange; }
    .btn-delete { background-color: red; }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5); /* Dim background */
        justify-content: center;
        align-items: center;
    }
    .modal-content {
        background-color: #fefefe;
        margin: auto;
        padding: 20px;
        border-radius: 8px;
        width: 40%; /* Adjust modal width */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .close {
        color: #ff5e5e;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s;
    }
    .close:hover, .close:focus {
        color: #ff2e2e;
    }

    /* Form Styles */
    form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    label {
        font-weight: bold;
        margin-bottom: 5px;
    }

    input[type="password"] {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }

    button[type="submit"] {
        padding: 12px 20px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button[type="submit"]:hover {
        background-color: #45a049;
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
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['Seeker_ID']; ?></td>
            <td><?php echo $row['FirstName'] . ' ' . $row['LastName']; ?></td>
            <td><?php echo $row['NIC']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td>
                <a class="btn-view" href="ad_viewSeeker.php?seeker_id=<?php echo $row['Seeker_ID']; ?>">View</a>
                <button class="btn-update" onclick="openModal('<?php echo $row['Seeker_ID']; ?>')">Edit</button>
                <a class="btn-delete" href="ad_deleteSeeker.php?seeker_id=<?php echo $row['Seeker_ID']; ?>" onclick="return confirm('Are you sure you want to delete this seeker?');">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

<!-- Modal for editing password -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Edit Seeker Password</h2>
        <form action="update_password.php" method="POST">
            <input type="hidden" name="seeker_id" id="seeker_id" value="">
            <label for="new_password">New Password:</label>
            <input type="password" name="new_password" id="new_password" required>
            <button type="submit">Save</button>
        </form>
    </div>
</div>

<script>
    // Function to open modal and pass seeker ID
    function openModal(seekerID) {
        document.getElementById("seeker_id").value = seekerID;
        document.getElementById("editModal").style.display = "flex";
    }

    // Function to close modal
    function closeModal() {
        document.getElementById("editModal").style.display = "none";
    }
</script>

<?php include_once "dashboardM.php"; ?>
</body>
</html>
