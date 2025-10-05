<!DOCTYPE html>
<html lang="en">
<head>
    <title>Responsive Sidebar with Menu Icon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link rel="stylesheet" href="css/dashbored.css">
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <!-- User Information -->
        <div class="user-info">
        <?php if (isRecruiter()): ?> 
            <a href="rc_profile.php"><?php echo  "<img  src=img/{$_SESSION['img']} >" ?></a>
            <a href="rc_profile.php" id="name" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'rc_profile.php' ? 'active' : ''; ?>"><?php echo $_SESSION["Username"] ?></a>
        <?php elseif (isSeeker()): ?>   
            <a href="sk_profile.php"><?php echo  "<img  src=img/{$_SESSION['img']} >" ?></a>
            <a href="sk_profile.php" id="name" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'sk_profile.php' ? 'active' : ''; ?>"><?php echo $_SESSION["Username"] ?></a>
        <?php elseif (isAdmin()): ?>
            <a href="ad_profile.php"><?php echo  "<img  src=img/{$_SESSION['img']} >" ?></a>
            <a href="ad_profile.php" id="name" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'ad_profile.php' ? 'active' : ''; ?>"><?php echo $_SESSION["Username"] ?></a>
        <?php endif; ?>

        </div>
        <!-- Navigation -->
                        <nav class="navigation">
                            <h3 id="dashboard"><i class='bx bxs-dashboard'></i>Dashboard</h3>
                            <div class="dashmenu">
                                     <?php if (isRecruiter()): ?>    
                                        <a href="rc_manageJob.php"  class ="<?php echo basename($_SERVER['PHP_SELF']) == 'rc_manageJob.php' ? 'active' : ''; ?>"><i class='bx bx-briefcase'></i>Manage Job</a>
                                        <a href="rc_postJob.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'rc_postJob.php' ? 'active' : ''; ?>"><i class='bx bx-pencil'></i>Post Job</a>
                                        <a href="rc_company.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'rc_company.php' ? 'active' : ''; ?>"><i class='bx bxs-buildings'></i>Company</a>
                                    <?php elseif (isSeeker()): ?>
                                        <a href="sk_manageJob.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'sk_manageJob.php' ? 'active' : ''; ?>"><i class='bx bx-briefcase'></i>MyJob</a>
                                        <a href="sk_jobs.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'sk_jobs.php' ? 'active' : ''; ?>"><i class='bx bx-briefcase'></i>Job</a>
                                        <a href="sk_Company.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'sk_Company.php' ? 'active' : ''; ?>"><i class='bx bxs-buildings'></i>Company</a>
                                    <?php elseif (isAdmin()): ?>
                                        <a href="ad_manageStaff.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'ad_manageStaff.php' ? 'active' : ''; ?>"><i class='bx bx-briefcase'></i>ManageStaff</a>
                                        <a href="ad_manageSeeker.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'ad_manageSeeker.php' ? 'active' : ''; ?>"><i class='bx bx-briefcase'></i>ManageSeeker</a>
                                        <a href="ad_manageRecruiter.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'ad_manageRecruiter.php' ? 'active' : ''; ?>"><i class='bx bx-briefcase'></i>ManageRecruiter</a>
                                        <a href="ad_addStaff.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'ad_addStaff.php' ? 'active' : ''; ?>"><i class='bx bx-briefcase'></i>AddStaff</a>
                                        <a href="ad_viewFeedback.php" class ="<?php echo basename($_SERVER['PHP_SELF']) == 'ad_viewFeedback.php' ? 'active' : ''; ?>"><i class='bx bxs-buildings'></i>ViewFeedback</a>
                                    <?php endif; ?>
                            </div>
                            <!-- <i id="bar" class="fa fa-bars"></i> -->
                        </nav>
    <!-- Menu Button (Hamburger Icon) -->
    <!-- <button id="menu-btn" onclick="toggleSidebar()">
        <i class='bx bx-menu-alt-left'></i>
    </button> -->
    <script>

// var sidebar = document.getElementById("sidebar");
//      console.log(sidebar);
//      sidebar.classList.toggle("hidden");
 // Toggle entire sidebar visibility with animation
//  function toggleSidebar() {
//      var sidebar = document.getElementById("sidebar");
//      console.log(sidebar);
//      sidebar.classList.toggle("hidden");
//      var toggleBtn = document.querySelector(".menu-btn i");
    //  toggleBtn.classList.toggle("fa-bars");
    //  toggleBtn.classList.toggle("fa-times");
//  }
</script>
    
</body>
</html>



