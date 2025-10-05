<?php
	include_once"config/db.php";
	session_start();
	unset ($_SESSION["Username"]);
	unset ($_SESSION["Role"]);
	
	session_destroy();
	echo "<script>window.open('index.php','_self');</script>";

?>