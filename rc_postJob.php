<?php
include_once "config/database.php";
include_once "navbar.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $jobName = $_POST['jobName'];
    $department = $_POST['department'];
    $jobType = $_POST['jobType'];
    $workLocation = $_POST['workLocation'];
    $postedDate = $_POST['postedDate'];
    $deadline = $_POST['deadline'];
    $salary = $_POST['salary'];
    $experienceLevel = $_POST['experienceLevel'];
    $benefits = $_POST['benefits'];
    $skills = $_POST['skills'];
    $qualification = $_POST['qualification'];
    $bonus = $_POST['bonus'];
    $jobDescription = $_POST['jobDescription'];


    function generateJobID($db) {
        // Query to get the last Job_ID
        $sql = "SELECT Job_ID FROM job ORDER BY Job_ID DESC LIMIT 1";
        $result = $db->query($sql);
    
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $lastJobID = $row['Job_ID'];
    
            // Extract the numeric part and increment it
            $lastNumericPart = (int) substr($lastJobID, 4); 
            $newNumericPart = str_pad($lastNumericPart + 1, 3, '0', STR_PAD_LEFT); 
        } else {
            // If no records, start from Job001
            $newNumericPart = '001';
        }
    
        return 'Job' . $newNumericPart; // Return the new Job_ID
    }
    $newJobID = generateJobID($db);

    // insert query
    $sql = "INSERT INTO `job` (`Job_ID`, `JobName`, `Department`, `PostedDate`, `Deadline`, `Type`, `JobDescription`, `Qualification`, `Skills`, `WorkLocation`, `ExperienceLevel`, `Benefits`, `Bonus`, `Salary`, `Recruiter_ID`) VALUES
('$newJobID', '$jobName', '$department', '$postedDate', '$deadline', '$jobType', '$jobDescription', '$qualification', '$skills', ' $workLocation', '$experienceLevel', '$benefits ', '$bonus', $salary, '{$_SESSION["RecruiterID"]}')";
    $result = $db->query($sql);
    
    if (isset($result )) {
        echo "<script>alert('Job posted successfully!');</script>";
        header("Location: rc_manageJob.php");
    } else {
        echo "<script>alert('Error posting job: " . $db->error . "');</script>";
        header("Location: rc_postJob.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/rc_postJob.css">
    <style>
        body{
            overflow-x: hidden;
            margin-left: 150px;
        }
    </style>
</head>
<body>

    <form method="POST" action="">
        <h3 id ="heading">Job Details</h3>
        <hr>
        <div class="form-container">
            <div class="jfield">
                <i class="fas fa-briefcase"></i>
                <input type="text" id="jobName" name="jobName" required placeholder=" " aria-label="Job Name" />
                <label for="jobName">Job Name</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-building"></i>
                <input type="text" id="department" name="department" required placeholder=" " aria-label="Department" />
                <label for="department">Department</label>  
            </div>
            
            <div class="jfield">
                <i class="fas fa-clipboard-list"></i>
                <select id="jobType" name="jobType" required aria-label="Job Type">
                    <option value="" disabled selected>Job Type</option>
                    <option value="Full time">Full time</option>
                    <option value="Part time">Part time</option>
                    <option value="Freelancer">Freelancer</option>
                </select>
            </div>
            
            <div class="jfield">
                <i class="fas fa-map-marker-alt"></i>
                <select id="workLocation" name="workLocation" required aria-label="Work Location">
                    <option value="" disabled selected>Work Location</option>
                    <option value="Onsite">Onsite</option>
                    <option value="Hybrid">Hybrid</option>
                    <option value="Remote">Remote</option>
                </select>
            </div>
            
            <div class="jfield">
                <i class="fas fa-calendar-alt"></i>
                <input type="text" id="postedDate" name="postedDate" required readonly aria-label="Posted Date" />
                <label for="postedDate">Posted Date</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-calendar-alt"></i>
                <input type="text" id="deadline" name="deadline" required placeholder="" class="date-placeholder" 
                       onclick="this.type='date'; this.classList.remove('date-placeholder'); setMinDeadlineDate();" 
                       onblur="if (!this.value) { this.type='text'; this.classList.add('date-placeholder'); }" aria-label="Deadline" />
                <label for="deadline">Deadline</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-dollar-sign"></i>
                <input type="number" id="salary" name="salary" required placeholder=" " min="1" aria-label="Salary" />
                <label for="salary">Salary</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-level-up-alt"></i>
                <input type="text" id="experienceLevel" name="experienceLevel" required placeholder=" " aria-label="Experience Level" />
                <label for="experienceLevel">Experience Level</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-gift"></i>
                <textarea id="benefits" name="benefits" required placeholder=" " aria-label="Benefits"></textarea>
                <label for="benefits">Benefits</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-tools"></i>
                <textarea id="skills" name="skills" required placeholder=" " aria-label="Skills"></textarea>
                <label for="skills">Skills</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-graduation-cap"></i>
                <textarea id="qualification" name="qualification" required placeholder=" " aria-label="Qualification"></textarea>
                <label for="qualification">Qualification</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-star"></i>
                <textarea id="bonus" name="bonus" required placeholder=" " aria-label="Bonus"></textarea>
                <label for="bonus">Bonus</label>  
            </div>

            <div class="jfield">
                <i class="fas fa-tasks"></i>
                <textarea id="jobDescription" name="jobDescription" required placeholder=" " aria-label="Job Description"></textarea>
                <label for="jobDescription">Job Description</label>  
            </div>
        </div>
        <button type="submit" class="post-btn" onclick="return validateForm()">Submit</button>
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

    // Validate form before submission
    function validateForm() {
        const fields = [
            'jobName',
            'department',
            'jobType',
            'workLocation',
            'postedDate',
            'deadline',
            'salary',
            'experienceLevel',
            'benefits',
            'skills',
            'qualification',
            'bonus',
            'jobDescription'
        ];

        let valid = true;

        fields.forEach(field => {
            const input = document.getElementById(field);
            if (!input.value || (input.tagName === 'SELECT' && input.value === "")) {
                valid = false;
                input.classList.add('error'); 
            } else {
                input.classList.remove('error'); 
            }
        });

        
        const salaryInput = document.getElementById('salary');
        if (salaryInput.value < 1) {
            valid = false;
            alert("Salary must be a positive number.");
        }

      
        if (!valid) {
            alert("Please fill in all required fields.");
            return false; 
        }
        
        return true; 
    }
</script>

</body>
</html>
