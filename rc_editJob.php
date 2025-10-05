<?php
include_once "config/database.php";
include_once"navbar.php";

// Check if job ID is provided
if (!isset($_GET['edit'])) {
    header("Location: manageJob.php"); // Redirect if no job ID is provided
    exit;
}

$job_id = $_GET['edit'];

// Fetch job details based on job ID
$query = "SELECT * FROM job WHERE Job_ID='$job_id'";
$result = $db->query($query);

if ($result->num_rows === 0) {
    header("Location: rc_manageJob.php"); // Redirect if job not found
    exit;
}

$row = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $jobName = $_POST['jobName'];
    $department = $_POST['department'];
    $postedDate = $_POST['postedDate'];
    $deadline = $_POST['deadline'];
    $type = $_POST['jobType']; // Updated to use 'jobType'
    $jobDescription = $_POST['jobDescription'];
    $qualification = $_POST['qualification'];
    $skills = $_POST['skills'];
    $workLocation = $_POST['workLocation'];
    $experienceLevel = $_POST['experienceLevel'];
    $benefits = $_POST['benefits'];
    $bonus = $_POST['bonus'];
    $salary = $_POST['salary'];

    // Update job details in the database
    $updateQuery = "UPDATE job SET JobName='$jobName', Department='$department', PostedDate='$postedDate', 
                    Deadline='$deadline', Type='$type', JobDescription='$jobDescription', 
                    Qualification='$qualification', Skills='$skills', WorkLocation='$workLocation', 
                    ExperienceLevel='$experienceLevel', Benefits='$benefits', Bonus='$bonus', 
                    Salary='$salary' WHERE Job_ID='$job_id'";

    if ($db->query($updateQuery) === TRUE) {
        header("Location: rc_manageJob.php?message=Job updated successfully");
        exit;
    } else {
        $error = "Error updating job: " . $db->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job Details</title>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/rc_editJob.css">
    <style>
        body{
            overflow-x: hidden;
            margin-left: 450px;
        }
    </style>
</head>
<body>
    <form method="POST">
        <h3>Edit Job Details</h3>
        <hr>
        <div class="form-container">
            <div class="jfield">
                <i class="fas fa-briefcase"></i>
                <input type="text" id="jobName" name="jobName" value="<?php echo $row['JobName']; ?>" required placeholder=" " />
                <label for="jobName">Job Name</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-building"></i>
                <input type="text" id="department" name="department" value="<?php echo $row['Department']; ?>" required placeholder=" " />
                <label for="department">Department</label>  
            </div>
            
            <div class="jfield">
                <i class="fas fa-clipboard-list"></i>
                <select id="jobType" name="jobType" required>
                    <option value="" disabled>Select Job Type</option>
                    <option value="Full-Time" <?php echo $row['Type'] === 'Full-Time' ? 'selected' : ''; ?>>Full-Time</option>
                    <option value="Part-Time" <?php echo $row['Type'] === 'Part-Time' ? 'selected' : ''; ?>>Part-Time</option>
                    <option value="Freelancer" <?php echo $row['Type'] === 'Freelancer' ? 'selected' : ''; ?>>Freelancer</option>
                </select>
                <label for="jobType">Job Type</label>
            </div>
            
            <div class="jfield">
                <i class="fas fa-map-marker-alt"></i>
                <select id="workLocation" name="workLocation" required>
                    <option value="" disabled>Select Work Location</option>
                    <option value="Onsite" <?php echo $row['WorkLocation'] === 'Onsite' ? 'selected' : ''; ?>>Onsite</option>
                    <option value="Hybrid" <?php echo $row['WorkLocation'] === 'Hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                    <option value="Remote" <?php echo $row['WorkLocation'] === 'Remote' ? 'selected' : ''; ?>>Remote</option>
                </select>
                <label for="workLocation">Work Location</label>
            </div>
            
            <div class="jfield">
                <i class="fas fa-calendar-alt"></i>
                <input type="text" id="postedDate" name="postedDate" required readonly />
                <label for="postedDate">Posted Date</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-calendar-alt"></i>
                <input type="date" id="deadline" name="deadline" required placeholder=" " value="<?php echo date('Y-m-d', strtotime($row['Deadline'])); ?>" />
                <label for="deadline">Deadline</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-dollar-sign"></i>
                <input type="number" id="salary" name="salary" value="<?php echo $row['Salary']; ?>" required placeholder=" " min="1" />
                <label for="salary">Salary</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-level-up-alt"></i>
                <input type="text" id="experienceLevel" name="experienceLevel" value="<?php echo $row['ExperienceLevel']; ?>" required placeholder=" " />
                <label for="experienceLevel">Experience Level</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-gift"></i>
                <textarea id="benefits" name="benefits" required placeholder=" "><?php echo $row['Benefits']; ?></textarea>
                <label for="benefits">Benefits</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-tools"></i>
                <textarea id="skills" name="skills" required placeholder=" "><?php echo $row['Skills']; ?></textarea>
                <label for="skills">Skills</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-graduation-cap"></i>
                <textarea id="qualification" name="qualification" required placeholder=" "><?php echo $row['Qualification']; ?></textarea>
                <label for="qualification">Qualification</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-star"></i>
                <textarea id="bonus" name="bonus" required placeholder=" "><?php echo $row['Bonus']; ?></textarea>
                <label for="bonus">Bonus</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-tasks"></i>
                <textarea id="jobDescription" name="jobDescription" required placeholder=" "><?php echo $row['JobDescription']; ?></textarea>
                <label for="jobDescription">Job Description</label>  
            </div>
        </div>
        <div class="btn-editjob">
            <button type="button" onclick="window.location.href='rc_manageJob.php'">Back</button>
            <button type="submit">Edit</button>
        </div>
    </form>
    
    <?php include_once"dashboardM.php";?>

    <script>
        // Automatically set the posted date to the current date and disable editing
        window.onload = function() {
            const postedDateInput = document.getElementById('postedDate');
            const today = new Date().toISOString().split('T')[0];
            postedDateInput.value = today;
        };

        // Set the minimum deadline date to be after the posted date
        function setMinDeadlineDate() {
            const postedDate = document.getElementById('postedDate').value;
            const deadlineInput = document.getElementById('deadline');
            deadlineInput.min = postedDate;
        }
    </script>
</body>
</html>
