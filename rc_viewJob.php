<?php
include_once "config/database.php";
include_once "navbar.php";
// Check if jobId is set in the URL
if (isset($_GET['jobId'])) {
    $jobId = $_GET['jobId'];

    // Fetch job details from the database
    $query = "SELECT * FROM job WHERE Job_ID='$jobId'";
    $result = $db->query($query);

    if ($result->num_rows > 0) {
        $job = $result->fetch_assoc();
    } else {
        echo "Job not found.";
        exit;
    }
} else {
    echo "No job ID provided.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"> <!-- Custom Font -->
    <link rel="stylesheet" href="css/rc_viewJob.css">
</head>
<body>


<h2>Job Details</h2>

<div class="job-details">
    <p><strong>Job Name:</strong> <?php echo $job['JobName']; ?></p>
    <p><strong>Department:</strong> <?php echo $job['Department']; ?></p>
    <p><strong>Posted Date:</strong> <?php echo $job['PostedDate']; ?></p>
    <p><strong>Deadline:</strong> <?php echo $job['Deadline']; ?></p>
    <p><strong>Type:</strong> <?php echo $job['Type']; ?></p>
    <p><strong>Job Description:</strong> <?php echo nl2br($job['JobDescription']); ?></p> <!-- Added line breaks for better readability -->
    <p><strong>Qualification:</strong> <?php echo $job['Qualification']; ?></p>
    <p><strong>Skills:</strong> <?php echo $job['Skills']; ?></p>
    <p><strong>Work Location:</strong> <?php echo $job['WorkLocation']; ?></p>
    <p><strong>Experience Level:</strong> <?php echo $job['ExperienceLevel']; ?></p>
    <p><strong>Benefits:</strong> <?php echo $job['Benefits']; ?></p>
    <p><strong>Bonus:</strong> <?php echo $job['Bonus']; ?></p>
    <p><strong>Salary:</strong> <?php echo $job['Salary']; ?></p>
    <a href="rc_manageJob.php" class="btn">Back to Job List</a>
</div>
    <?php include_once "dashboardM.php";?>
</body>
</html>


<?php
$db->close();
?>
