<?php
include_once "config/database.php"; 
include_once "navbar.php";

// Check if the Seeker ID is set
if (!isset($_SESSION["SeekerID"])) {
    // Handle the case where the seeker is not logged in (redirect or show an error)
    header("Location: login.php"); // Redirect to login or show an error
    exit;
}

$seeker_id = $_SESSION["SeekerID"]; 

$error_message = '';

// SQL query to fetch applied jobs along with recruiter details
$sql = "SELECT j.Job_ID, j.JobName, j.Department, j.PostedDate, j.Deadline, j.Type, 
                j.JobDescription, j.Qualification, j.Skills, j.WorkLocation, j.ExperienceLevel, 
                j.Benefits, j.Bonus, j.Salary, sj.ApplicationDate, r.FirstName, r.LastName
                FROM seeker_job AS sj
                JOIN job AS j ON sj.Job_ID = j.Job_ID
                JOIN recruiter AS r ON j.Recruiter_ID = r.Recruiter_ID
                WHERE sj.Seeker_ID = ?";
        
$stmt = $db->prepare($sql);
$stmt->bind_param("s", $seeker_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Fetch all applied jobs
    $applied_jobs = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $error_message = "No applied jobs found for the provided Seeker ID.";
}

// HTML to display applied job details
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applied Jobs</title>
    <link rel="stylesheet" href="css/sk_manageJob.css">
</head>
<body>

<div class="job-container">
    <h2>Manage Applied Jobs</h2>
    <?php if ($error_message): ?>
        <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
    <?php else: ?>
        <?php foreach ($applied_jobs as $job): ?>
            <div class="job-card">
                <h3><?php echo htmlspecialchars($job['JobName']); ?></h3>
                <p><strong>Department:</strong> <?php echo htmlspecialchars($job['Department']); ?></p>
                <p><strong>Posted Date:</strong> <?php echo htmlspecialchars($job['PostedDate']); ?></p>
                <p><strong>Deadline:</strong> <?php echo htmlspecialchars($job['Deadline']); ?></p>
                <button class="view-button" onclick="openModal(<?php echo htmlspecialchars(json_encode($job)); ?>)">View Details</button>
                <button class="cancel-button" onclick="cancelApplication('<?php echo htmlspecialchars($job['Job_ID']); ?>')">Cancel Application</button>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal Structure -->
<div id="jobModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3 id="modalJobName"></h3>
        <div id="modalJobDetails"></div>
    </div>
</div>

<?php include_once "dashboardM.php"; ?>

<script>
    function openModal(job) {
        document.getElementById("modalJobName").innerText = job.JobName;

        const detailsHtml = `
            <p><strong>Job ID:</strong> ${job.Job_ID}</p>
            <p><strong>Department:</strong> ${job.Department}</p>
            <p><strong>Posted Date:</strong> ${job.PostedDate}</p>
            <p><strong>Deadline:</strong> ${job.Deadline}</p>
            <p><strong>Job Type:</strong> ${job.Type}</p>
            <p><strong>Job Description:</strong> ${job.JobDescription}</p>
            <p><strong>Qualification:</strong> ${job.Qualification}</p>
            <p><strong>Skills Required:</strong> ${job.Skills}</p>
            <p><strong>Work Location:</strong> ${job.WorkLocation}</p>
            <p><strong>Experience Level:</strong> ${job.ExperienceLevel}</p>
            <p><strong>Benefits:</strong> ${job.Benefits}</p>
            <p><strong>Bonus:</strong> ${job.Bonus}</p>
            <p><strong>Salary:</strong> ${job.Salary}</p>
            <p><strong>Recruiter:</strong> ${job.FirstName} ${job.LastName}</p>
        `;
        document.getElementById("modalJobDetails").innerHTML = detailsHtml;

        document.getElementById("jobModal").style.display = "block";
    }

    function closeModal() {
        document.getElementById("jobModal").style.display = "none";
    }

    // Close the modal when clicking outside of it
    window.onclick = function(event) {
        const modal = document.getElementById("jobModal");
        if (event.target == modal) {
            closeModal();
        }
    }

    function cancelApplication(jobId) {
        if (confirm("Are you sure you want to cancel your application for this job?")) {
            window.location.href = `sk_cancelApplication.php?job_id=${jobId}`;
        }
    }
</script>

<?php
// Close the database connection
$db->close();
?>
