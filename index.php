<?php
	include_once"config/database.php";
?>
<!DOCTYPE html>
<head>
    <title>Job Portal - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" >
    <link rel="stylesheet" href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' >
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body> 
    <?php include_once"navbar.php";?>
    <?php  include("home.php");?>
    <?php if (isLoggedIn()): ?>
        <?php include_once"dashboard.php";?>
    <?php endif; ?>

<!-- https://via.placeholder.com/50 -->
</body>
</html>
