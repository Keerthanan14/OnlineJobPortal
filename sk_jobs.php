<?php include_once "navbar.php"; ?>
<?php include_once "config/database.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title> Job Listings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin-left: 170px;
            margin-top: 150px;
            background-color: #f9f9f9;
            overflow-x: hidden;
        }
        h1 {
            text-align: center;
            color: #000;
            font-size: 2.2rem;
            margin-bottom: 30px;
        }
        .container {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        .card {
            width: 40%;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s ease;
            display: flex;
            align-items: center;
            text-align: center;
        }
        .card:hover {
            transform: scale(1.02);
        }
        .card-content {
            padding: 20px;
            flex: 1;
        }
        .card-content h3 {
            margin: 0;
            font-size: 1.5rem;
            color: #000;
        }
        .card-content p {
            margin: 10px 0;
            font-size: 1rem;
            color: #555;
        }
        .salary {
            font-weight: bold;
            color: #28a745;
        }
        .btn-back {
            position: absolute;
            top: 100px;
            right: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 25px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            font-size: 1rem;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .btn-back:hover {
            background-color: #0056b3;
        }
        .btn-back i {
            margin-right: 10px;
        }
        .search-bar {
            width: 100%;
            max-width: 600px;
            margin: 0 auto 30px auto;
            text-align: center;
        }
        .search-container {
            display: flex;
            align-items: center;
            position: relative;
        }
        .search-bar input {
            width: 100%;
            padding: 10px 10px 10px 35px;
            font-size: 1.1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .search-icon {
            position: absolute;
            left: 10px;
            color: #007bff;
        }
        .filter-bar {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .filter-bar select {
            padding: 10px;
            font-size: 1.1rem;
            margin: 0 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        @media screen and (max-width: 768px) {
            body {
                margin-left: 0;
                margin-top: 50px;
            }
            .container {
                width: 90%;
            }
            .card {
                width: 100%;
            }
            h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
<h1>Available Job Listings</h1>

<div class="search-bar">
    <div class="search-container">
        <i class="fas fa-search search-icon"></i>
        <input type="text" id="searchInput" placeholder="Search for jobs by name">
    </div>
</div>

<div class="filter-bar">
    <select id="jobTypeFilter">
        <option value="">All Job Types</option>
        <option value="Full-Time">Full-Time</option>
        <option value="Part-Time">Part-Time</option>
    </select>
    <select id="workModeFilter">
        <option value="">All Work Modes</option>
        <option value="Onsite">Onsite</option>
        <option value="Hybrid">Hybrid</option>
        <option value="Remote">Remote</option>
    </select>
    <select id="deadlineFilter">
        <option value="">All Deadlines</option>
        <option value="Today">Today</option>
        <option value="This Week">This Week</option>
        <option value="This Month">This Month</option>
    </select>
</div>

<div class="container" id="jobContainer">
    <?php

    $sql = "SELECT job.Job_ID, job.JobName, job.Type, job.WorkLocation, job.Salary, job.Deadline, 
                   company.CompanyName, company.Company_ID
            FROM job
            JOIN recruiter ON job.Recruiter_ID = recruiter.Recruiter_ID
            JOIN company ON recruiter.Recruiter_ID = company.Manager_ID";
    
    $result = $db->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $companyID = $row['Company_ID'];
            echo "<a class='card' href='sk_applyCompanyJob.php?job_id=" . $row['Job_ID'] . "'>";
            echo "<div class='card-content'>";
            echo "<h3 class='jobName'>" . $row['JobName'] . "</h3>";
            echo "<p>Type: " . $row['Type'] . "</p>";
            echo "<p>Work Location: " . $row['WorkLocation'] . "</p>";
            echo "<p class='deadline'>Deadline: " . $row['Deadline'] . "</p>";
            echo "<p class='salary'>Salary: $" . $row['Salary'] . "</p>";
            echo "</div>";
            echo "</a>";
        }
    } else {
        echo "<p style='text-align:center; color:red;'>No jobs found.</p>";
    }

    $db->close();
    ?>
</div>

<?php include_once "dashboardM.php"; ?>

<script>
    // Function to filter jobs by name
    function filterJobs() {
        let filter = document.getElementById('searchInput').value.toLowerCase();
        let jobTypeFilter = document.getElementById('jobTypeFilter').value;
        let workModeFilter = document.getElementById('workModeFilter').value;
        let deadlineFilter = document.getElementById('deadlineFilter').value;

        let cards = document.querySelectorAll('.card');

        cards.forEach(function(card) {
            let jobName = card.querySelector('.jobName').textContent.toLowerCase();
            let jobType = card.querySelector('.card-content p').textContent.includes('Type:') ? card.querySelector('.card-content p').textContent.split('Type: ')[1] : '';
            let deadline = new Date(card.querySelector('.deadline').textContent.split(': ')[1]);
            let today = new Date();
            let endOfWeek = new Date();
            endOfWeek.setDate(today.getDate() + 7);
            let endOfMonth = new Date();
            endOfMonth.setMonth(today.getMonth() + 1);

            // Filtering logic
            let matchesSearch = jobName.includes(filter);
            let matchesJobType = jobTypeFilter ? jobType === jobTypeFilter : true;
            let matchesDeadline = true;

            if (deadlineFilter === 'Today') {
                matchesDeadline = deadline.toDateString() === today.toDateString();
            } else if (deadlineFilter === 'This Week') {
                matchesDeadline = deadline <= endOfWeek && deadline >= today;
            } else if (deadlineFilter === 'This Month') {
                matchesDeadline = deadline <= endOfMonth && deadline >= today;
            }

            if (matchesSearch && matchesJobType && matchesDeadline) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }
    document.getElementById('searchInput').addEventListener('keyup', filterJobs);
    document.getElementById('jobTypeFilter').addEventListener('change', filterJobs);
    document.getElementById('workModeFilter').addEventListener('change', filterJobs);
    document.getElementById('deadlineFilter').addEventListener('change', filterJobs);
</script>

</body>
</html>
