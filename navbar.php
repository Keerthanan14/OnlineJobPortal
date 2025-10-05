<?php
session_start();
include_once"./functions.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/navbar.css">
    <title>Job Portal - Navbar</title>
</head>
<body>
<nav id="navbar">
    <a href="index.php"><img id="logo" src="img/logo.png" alt="Job Portal Logo"></a>
    <div class="menu">
        <a href="index.php" class="list   <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a>
        <a href="about.php" class="list   <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About</a>
        <a href="contact.php" class="list <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a>
    </div>
    <div class="menu">
        <?php if (isLoggedIn()): ?>
            <a href="logout.php" class="list">Logout</a>
        <?php else: ?>
            <a href="login.php" class="list">Login</a>
        <?php endif; ?>
    </div>
    <i id="bar" class="fa fa-bars"></i>
</nav>
<script>
    const bar = document.getElementById('bar');
    const menu = document.getElementsByClassName('menu');

    if (bar) {
        bar.addEventListener('click', () => {
            menu[0].classList.toggle('sidemenu');
        });
    }
</script>
</body>
</html>
