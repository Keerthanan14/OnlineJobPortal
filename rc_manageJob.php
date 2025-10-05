<?php
include_once "config/database.php";
include_once "navbar.php";

$RecriterID = $_SESSION["RecruiterID"];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Jobs</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/rc_manageJob.css">
    <style>
        body{
            overflow-x: hidden;
            margin-left: 400px;
        }
        table{
            width: 65%;
        }
    </style>
  
    <!-- <link rel="stylesheet" href="../css/dashbored.css"> -->
</head>
<body>
<?php include_once"navbar.php";?>

<h2>Manage Jobs</h2>

<?php
// Pagination settings
$results_per_page = 3; // Number of results per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Current page
$start_from = ($page - 1) * $results_per_page; // Calculate the starting row for the query

// Count total jobs for pagination
$totalQuery = "SELECT COUNT(*) AS total FROM recruiter WHERE Recruiter_ID = '$RecriterID'";

$totalResult = $db->query($totalQuery);

$totalRow = $totalResult->fetch_assoc();
$total_jobs = $totalRow['total'];

$total_pages = ceil($total_jobs / $results_per_page); // Total number of pages

// Fetch jobs with pagination
$query = "SELECT * FROM job where Recruiter_ID = '$RecriterID' LIMIT $start_from, $results_per_page";
$result = $db->query($query);

// Handle deletion if confirmed
if (isset($_GET['delete']) && isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    $job_id = $_GET['delete'];
    $deleteQuery = "DELETE FROM job WHERE Job_ID='$job_id'";
    
    if ($db->query($deleteQuery) === TRUE) {
        $message = "Job with ID '$job_id' deleted successfully.";
    } else {
        $message = "Error deleting job: " . $db->error;
    }
}
?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Job Name</th>
            <th>Department</th>
            <th>Posted Date</th>
            <th>Deadline</th>
            <th>Type</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            $id=1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" .  $id. "</td>";
                echo "<td>" . $row['JobName'] . "</td>";
                echo "<td>" . $row['Department'] . "</td>";
                echo "<td>" . $row['PostedDate'] . "</td>";
                echo "<td>" . $row['Deadline'] . "</td>";
                echo "<td>" . $row['Type'] . "</td>";
                echo "<td class='btn-container'>
                    <a href='rc_editJob.php?edit=" . $row['Job_ID'] . "' class='btn btn-edit'>Edit</a>
                    <a href='rc_viewJob.php?jobId=" . $row['Job_ID'] . "' class='btn btn-view'>View</a>
                    <a href='#' class='btn btn-delete' onclick='confirmDeletion(\"" . $row['Job_ID'] . "\")'>Delete</a>
                </td>";
                echo "</tr>";
                $id++;
            }
        } else {
            echo "<tr><td colspan='7'>No jobs found</td></tr>";
        }
        ?>
    </tbody>
</table>

<!-- Pagination Controls -->
<div class="pagination">
    <?php
    // Previous Page Link
    if ($page > 1) {
        echo "<a href='manageJob.php?page=" . ($page - 1) . "'>« Previous</a>";
    }

    // Page Links
    for ($i = 1; $i <= $total_pages; $i++) {
        $active_class = $i == $page ? 'active' : '';
        echo "<a href='rc_manageJob.php?page=$i' class='$active_class'>$i</a>";
    }

    // Next Page Link
    if ($page < $total_pages) {
        echo "<a href='rc_manageJob.php?page=" . ($page + 1) . "'>Next »</a>";
    }
    ?>
</div>

<!-- Deletion Confirmation Modal -->
<div id="deleteConfirmation">
    <div class="modal-content">
        <span class="close" onclick="closeConfirmation()">&times;</span>
        <h2>Confirm Deletion</h2>
        <p id="confirmationMessage"></p>
        <form id="deleteForm" method="GET" action="">
            <input type="hidden" name="delete" id="jobIdToDelete" value="">
            <button type="submit" class="btn btn-delete" name="confirm" value="yes">Delete</button>
            <button type="button" class="btn" onclick="closeConfirmation()">Cancel</button>
        </form>
    </div>
</div>

<script>
    function confirmDeletion(jobId) {
        document.getElementById('jobIdToDelete').value = jobId;
        document.getElementById('confirmationMessage').innerText = "Are you sure you want to delete the job  "  + "?";
        document.getElementById('deleteConfirmation').style.display = 'block';
    }

    function closeConfirmation() {
        document.getElementById('deleteConfirmation').style.display = 'none';
    }
</script>
        <?php include_once"dashboardM.php";?>
</body>
</html>

<?php
$db->close();
?>
