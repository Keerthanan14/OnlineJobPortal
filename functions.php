<?php 
    function isLoggedIn() {
        return isset($_SESSION['Username']) ;
    }
    // if (!isset($_SESSION['Username'])) {
    //     header('Location: login.php'); // Redirect to login if not logged in
    //     exit();
    // }
    // Check if the user is a Seeker or Recruiter or Admin or Staff
    function isSeeker() {
        return isset($_SESSION['Username']) && $_SESSION['Role'] === 'Seeker';
    }
    // Check if the user is a Recruiter
    function isRecruiter() {
        return isset($_SESSION['Username']) && $_SESSION['Role'] === 'Recruiter';
    }
    // Check if the user is an Admin
    function isAdmin() {
        return isset($_SESSION['Username']) && $_SESSION['Role'] === 'Admin';
    }
    function isStaff() {
        return isset($_SESSION['Username'])&& $_SESSION['Role'] === 'Staff' ;
    }
?>