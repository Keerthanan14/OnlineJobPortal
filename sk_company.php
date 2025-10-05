<?php include_once "navbar.php"; ?>
<?php include_once "config/database.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Listings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/sk_company.css">
</head>
<body>

<h1>Companies</h1>

<!-- Search bar with icon -->
<div class="search-container">
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search for companies..." onkeyup="filterCompanies()">
        <div class="search-icon">
            <i class="fas fa-search"></i>
        </div>
    </div>
</div>
<?php
// Fetch all companies from the database
$sql = "SELECT Company_ID, CompanyName,Img FROM company";
$result = $db->query($sql);

if ($result->num_rows > 0) {
    echo "<div class='company-grid' id='companyGrid'>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<div class='company-card'>";
        echo  "<img  src=img/{$row['Img']} class='company-img'>";
        echo "<div class='company-name'>" . $row['CompanyName'] . "</div>";
        echo "<a class='btn-view' href='sk_companyJobs.php?company_id=" . $row['Company_ID'] . "'>View Jobs</a>";
        echo "</div>";
    }

    echo "</div>";
} else {
    echo "<p class='no-companies'>No companies found.</p>";
}

$db->close();
?>

<?php include_once "dashboardM.php"; ?>

<script>
    // Function to filter companies
    function filterCompanies() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let companyCards = document.querySelectorAll('.company-card');

        companyCards.forEach(function(card) {
            let companyName = card.querySelector('.company-name').textContent.toLowerCase();
            if (companyName.includes(input)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
</body>
</html>
