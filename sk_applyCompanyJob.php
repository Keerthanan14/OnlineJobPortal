<?php include_once "navbar.php"; ?>
<?php include_once "config/database.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/sk_applyCompanyJob.css">
    <style>
    body {
        margin-left: 150px;
        overflow: hidden;
    }
    </style>
</head>
<body>

<div class="container">
    <h1>Job Details</h1>

    <?php
    if (isset($_GET['job_id'])) {
        $jobID = $_GET['job_id'];
        $sql = "SELECT j.JobName, j.Department, j.PostedDate, j.Deadline, j.Type, j.JobDescription, 
                       j.Qualification, j.Skills, j.WorkLocation, j.ExperienceLevel, j.Benefits, j.Bonus, 
                       j.Salary, r.FirstName, r.LastName 
                        FROM job j
                        JOIN recruiter r ON j.Recruiter_ID = r.Recruiter_ID
                        WHERE j.Job_ID = '$jobID'";
        $result = $db->query($sql);

        if ($result->num_rows > 0) {
            $job = $result->fetch_assoc();
            echo "<div class='details'>";
            echo "<div class='details-item'><i class='fas fa-briefcase'></i> <strong>Job Name:</strong> " . $job['JobName'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-building'></i><strong>Department:</strong> " . $job['Department'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-calendar-alt'></i><strong>Posted Date:</strong> " . $job['PostedDate'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-hourglass-end'></i><strong>Application Deadline:</strong> " . $job['Deadline'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-info-circle'></i><strong>Job Type:</strong> " . $job['Type'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-tools'></i><strong>Skills Required:</strong> " . $job['Skills'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-map-marker-alt'></i><strong>Work Location:</strong> " . $job['WorkLocation'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-level-up-alt'></i><strong>Experience Level:</strong> " . $job['ExperienceLevel'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-hand-holding-usd'></i><strong>Benefits:</strong> " . $job['Benefits'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-star'></i><strong>Bonus:</strong> " . $job['Bonus'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-dollar-sign'></i><strong>Salary:</strong> $" . number_format($job['Salary'], 2) . "</div>";
            echo "<div class='details-item'><i class='fas fa-graduation-cap'></i><strong>Qualifications:</strong> " . $job['Qualification'] . "</div>";
            echo "<div class='details-item'><i class='fas fa-list'></i><strong>Job Description:</strong> " . $job['JobDescription'] . "</div>";
            echo "</div>";
        } else {
            echo "<p>Job details not found.</p>";
        }

        if (isset($_POST['apply'])) {
            $seekerID = $_SESSION["SeekerID"];
            $applicationDate = date('Y-m-d');
            $applySql = "INSERT INTO seeker_job (Seeker_ID, Job_ID, ApplicationDate) 
                         VALUES ('$seekerID', '$jobID', '$applicationDate')";
            try{
                if ($db->query($applySql) === TRUE) {
                    echo "<p style='color:red; text-align:center ;'>Application successful!</p>";
                } else {
                    echo "<p>Error applying for job: " . $db->error . "</p>";
                }
            }
            catch(mysqli_sql_exception){
                echo "<p style='color:red; text-align:center ;'>You Already Applied For This Job!</p>";
            }
        }
    } else {
        echo "Invalid job selection.";
    }

    $db->close();
    ?>

    <div class="button-container">
        <form method="POST" style="display: inline;">
            <button type="submit" name="apply" class="btn-apply"><i class="fas fa-paper-plane"></i> Apply</button>
        </form>
        <a class="btn-back" href="javascript:history.back()"><i class="fas fa-arrow-left"></i> Back to Jobs</a>
    </div>
</div>

<?php include_once "dashboardM.php"; ?>
</body>
</html>
